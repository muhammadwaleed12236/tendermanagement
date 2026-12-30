import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const [, , browserPath, manifestPath] = process.argv;

if (!browserPath || !manifestPath || !fs.existsSync(browserPath) || !fs.existsSync(manifestPath)) {
    console.error('Usage: node html_to_pdf_batch.mjs <browserPath> <manifestJsonPath>');
    process.exit(1);
}

const tasks = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
if (!Array.isArray(tasks) || tasks.length === 0) {
    process.exit(0);
}

const profileDir = fs.mkdtempSync(path.join(os.tmpdir(), 'erp_pdf_cdp_'));

function fileUri(p) {
    const resolved = path.resolve(p).replace(/\\/g, '/');
    return resolved.startsWith('/') ? `file://${resolved}` : `file:///${resolved}`;
}

function createCdpClient(wsUrl) {
    return new Promise((resolve, reject) => {
        const ws = new WebSocket(wsUrl);
        let nextId = 1;
        const pending = new Map();
        const listeners = new Map();

        ws.addEventListener('open', () => resolve({
            send(method, params = {}) {
                const id = nextId++;
                return new Promise((res, rej) => {
                    const timer = setTimeout(() => {
                        pending.delete(id);
                        rej(new Error(`CDP timeout on ${method}`));
                    }, 20000);
                    pending.set(id, {
                        resolve: (val) => { clearTimeout(timer); res(val); },
                        reject: (err) => { clearTimeout(timer); rej(err); },
                    });
                    ws.send(JSON.stringify({ id, method, params }));
                });
            },
            waitForEvent(eventName, timeoutMs = 4000) {
                return new Promise((res) => {
                    const list = listeners.get(eventName) || [];
                    const entry = { done: false };
                    const timer = setTimeout(() => {
                        if (!entry.done) {
                            entry.done = true;
                            res(false);
                        }
                    }, timeoutMs);
                    entry.fn = () => {
                        if (!entry.done) {
                            entry.done = true;
                            clearTimeout(timer);
                            res(true);
                        }
                    };
                    list.push(entry);
                    listeners.set(eventName, list);
                });
            },
            close() {
                try { ws.close(); } catch {}
            },
        }));

        ws.addEventListener('message', (evt) => {
            let msg;
            try { msg = JSON.parse(String(evt.data)); } catch { return; }
            if (msg.id && pending.has(msg.id)) {
                const h = pending.get(msg.id);
                pending.delete(msg.id);
                if (msg.error) h.reject(new Error(msg.error.message || 'CDP error'));
                else h.resolve(msg.result);
            } else if (msg.method && listeners.has(msg.method)) {
                const arr = listeners.get(msg.method);
                listeners.delete(msg.method);
                arr.forEach((item) => item.fn());
            }
        });

        ws.addEventListener('error', (err) => reject(err));
    });
}

async function startBrowserAndGetPort() {
    const args = [
        '--headless=new',
        '--disable-gpu',
        '--no-sandbox',
        '--disable-dev-shm-usage',
        '--disable-extensions',
        '--disable-background-networking',
        '--allow-file-access-from-files',
        '--remote-debugging-port=0',
        `--user-data-dir=${profileDir}`,
        'about:blank',
    ];

    const proc = spawn(browserPath, args, {
        stdio: ['ignore', 'ignore', 'pipe'],
        windowsHide: true,
    });

    const port = await new Promise((resolve, reject) => {
        let stderrText = '';
        const timer = setTimeout(() => reject(new Error('Timed out waiting for headless browser DevTools port')), 15000);
        proc.stderr.on('data', (chunk) => {
            stderrText += chunk.toString('utf8');
            const m = stderrText.match(/ws:\/\/127\.0\.0\.1:(\d+)\//);
            if (m) {
                clearTimeout(timer);
                resolve(Number(m[1]));
            }
        });
        proc.on('exit', (code) => {
            clearTimeout(timer);
            reject(new Error(`Browser exited early with code ${code}: ${stderrText.slice(0, 300)}`));
        });
    });

    return { proc, port };
}

async function main() {
    const { proc, port } = await startBrowserAndGetPort();
    let client;
    try {
        const res = await fetch(`http://127.0.0.1:${port}/json/list`);
        const targets = await res.json();
        const pageTarget = targets.find((t) => t.type === 'page') || targets[0];
        if (!pageTarget?.webSocketDebuggerUrl) {
            throw new Error('No page WebSocket target found');
        }

        client = await createCdpClient(pageTarget.webSocketDebuggerUrl);
        await client.send('Page.enable');
        await client.send('Runtime.enable');

        for (const task of tasks) {
            if (!task?.htmlPath || !task?.pdfPath || !fs.existsSync(task.htmlPath)) {
                continue;
            }
            const loadPromise = client.waitForEvent('Page.loadEventFired', 3500);
            await client.send('Page.navigate', { url: fileUri(task.htmlPath) });
            await loadPromise;

            // Brief font/layout settle (never blocks long offline)
            await client.send('Runtime.evaluate', {
                expression: 'Promise.race([document.fonts ? document.fonts.ready : Promise.resolve(), new Promise(r => setTimeout(r, 250))])',
                awaitPromise: true,
            }).catch(() => {});

            const pdfResult = await client.send('Page.printToPDF', {
                printBackground: true,
                preferCSSPageSize: task.preferCssPageSize !== false,
                landscape: Boolean(task.landscape),
                paperWidth: 8.27,
                paperHeight: 11.69,
                marginTop: typeof task.marginInches === 'number' ? task.marginInches : 0.2,
                marginBottom: typeof task.marginInches === 'number' ? task.marginInches : 0.2,
                marginLeft: typeof task.marginInches === 'number' ? task.marginInches : 0.2,
                marginRight: typeof task.marginInches === 'number' ? task.marginInches : 0.2,
            });

            if (pdfResult?.data) {
                fs.mkdirSync(path.dirname(task.pdfPath), { recursive: true });
                fs.writeFileSync(task.pdfPath, Buffer.from(pdfResult.data, 'base64'));
            }
        }
    } finally {
        try { client?.close(); } catch {}
        try { proc.kill('SIGKILL'); } catch {}
        try { fs.rmSync(profileDir, { recursive: true, force: true }); } catch {}
    }
}

main().catch((err) => {
    console.error(err?.stack || String(err));
    process.exit(1);
});
