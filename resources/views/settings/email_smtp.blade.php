<x-app-layout>
    <style>
        .em-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, sans-serif);
            background: var(--erp-page-bg, linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 55%, #E7F1FC 100%));
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
        }
        .em-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .em-wrap {
            max-width: 1320px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .em-banner {
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(95deg, #0052B4 0%, #0866D9 52%, #0EA5E9 100%);
            padding: 15px 22px;
            color: #FFFFFF;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 6px 20px rgba(0, 82, 180, 0.20);
        }
        .em-card {
            background: #FFFFFF;
            border: 2px solid var(--erp-border-line, #1565C0);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 16px rgba(21, 101, 192, 0.10);
        }
        .em-sec-bar {
            background: var(--erp-section-bg, #F5F8FE);
            border-bottom: 2px solid var(--erp-border-line, #1565C0);
            min-height: 44px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .em-tab-group { display: inline-flex; align-items: stretch; }
        .em-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 18px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
        }
        .em-curved-tab-cap { display: block; width: 28px; height: 44px; flex-shrink: 0; }
        .em-preset-btn {
            border: 1.5px solid #BFDBFE;
            background: #F8FBFF;
            color: #0B2863;
            border-radius: 10px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.15s ease;
        }
        .em-preset-btn:hover {
            border-color: #0866D9;
            background: #EFF6FF;
            transform: translateY(-1px);
        }
        .em-input {
            width: 100%;
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid var(--erp-input-border, #9DC0EC);
            padding: 0 12px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
            outline: none;
        }
        .em-input:focus {
            border-color: var(--erp-input-focus-border, #0866D9);
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
        .em-lbl {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 5px;
        }
        .em-tab-ico {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #FFFFFF;
            color: var(--erp-icon-color, #0866D9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .em-back-btn {
            padding: 7px 14px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            color: #0052B4;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 2px 6px rgba(0, 35, 85, 0.14);
        }
        .em-back-btn:hover { background: #EFF6FF; }
        .em-banner-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: transparent;
            border: 0;
        }
        .em-banner-div {
            width: 2px;
            height: 40px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }
        .em-btn-save {
            padding: 0 20px;
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid #00449E;
            background: linear-gradient(135deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 82, 180, 0.28);
            transition: transform 0.15s ease, filter 0.15s ease;
        }
        .em-btn-save:hover { transform: translateY(-1px); filter: brightness(1.06); }
        .em-btn-test {
            padding: 0 20px;
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid #047857;
            background: linear-gradient(135deg, #047857 0%, #16A34A 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.28);
            white-space: nowrap;
            transition: transform 0.15s ease, filter 0.15s ease;
        }
        .em-btn-test:hover { transform: translateY(-1px); filter: brightness(1.06); }
    </style>

    <div class="em-shell" x-data="emailSettingsPage()">
        <div class="em-wrap">
            <!-- Master Header Banner -->
            <div class="em-banner erp-master-banner">
                <div class="flex items-center gap-3.5">
                    <span class="em-banner-icon" aria-hidden="true">
                        <x-master-icon type="email_smtp" :size="48" />
                    </span>
                    <span class="em-banner-div" aria-hidden="true"></span>
                    <div>
                        <h1 class="text-[20px] font-extrabold tracking-tight text-white m-0">Email &amp; SMTP Setting</h1>
                        <p class="text-[12.5px] font-medium text-sky-100 m-0 mt-0.5">
                            Configure outgoing SMTP credentials so Password Reset emails &amp; security alerts deliver reliably to user inboxes.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1.5 rounded-lg bg-white/15 border border-white/30 text-xs font-extrabold text-white">
                        Active Mailer: {{ strtoupper($effectiveMailer) }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="em-back-btn">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border-2 border-emerald-400 text-emerald-900 font-bold text-sm flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border-2 border-rose-400 text-rose-900 font-bold text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Card 1: Outgoing SMTP Configuration -->
            <div class="em-card">
                <div class="em-sec-bar">
                    <div class="em-tab-group">
                        <div class="em-curved-tab">
                            <span class="em-tab-ico"><i class="fa-solid fa-server" aria-hidden="true"></i></span>
                            <span>Outgoing Mail Server Configuration</span>
                        </div>
                        <svg class="em-curved-tab-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L4,0 C18,0 14,44 28,44 L0,44 Z" fill="#0866D9"/>
                        </svg>
                    </div>
                </div>

                <div class="p-5 space-y-5">
                    <!-- Quick Presets -->
                    <div>
                        <div class="text-xs font-extrabold text-slate-600 uppercase tracking-wider mb-2">Quick Setup Presets</div>
                        <div class="flex flex-wrap gap-2.5">
                            <button type="button" class="em-preset-btn" @click="applyPreset('cpanel_ssl')">
                                <i class="fa-solid fa-shield-halved text-blue-600"></i>
                                <span>cPanel Webmail (SSL 465)</span>
                            </button>
                            <button type="button" class="em-preset-btn" @click="applyPreset('gmail_tls')">
                                <i class="fa-solid fa-envelope text-rose-600"></i>
                                <span>Gmail SMTP (App Password 587)</span>
                            </button>
                            <button type="button" class="em-preset-btn" @click="applyPreset('phpmail')">
                                <i class="fa-solid fa-server text-emerald-600"></i>
                                <span>Hosting PHP Mail (cPanel Default)</span>
                            </button>
                            <button type="button" class="em-preset-btn" @click="applyPreset('auto')">
                                <i class="fa-solid fa-wand-magic-sparkles text-sky-600"></i>
                                <span>Auto Smart Mode</span>
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('settings.email-smtp.save') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label for="driver" class="em-lbl">Mail Delivery Driver</label>
                                <select id="driver" name="driver" x-model="form.driver" class="em-input">
                                    <option value="auto">Auto (SMTP if filled / Server Mail)</option>
                                    <option value="smtp">SMTP Mail Server (Recommended)</option>
                                    <option value="phpmail">Hosting PHP mail() (cPanel Exim)</option>
                                    <option value="sendmail">Linux Sendmail Binary</option>
                                    <option value="log">Log Only (Local Testing)</option>
                                </select>
                            </div>
                            <div>
                                <label for="host" class="em-lbl">SMTP Host</label>
                                <input id="host" type="text" name="host" x-model="form.host" placeholder="e.g. smtp.gmail.com or mail.binsultansweet.com" class="em-input">
                            </div>
                            <div>
                                <label for="port" class="em-lbl">SMTP Port</label>
                                <input id="port" type="number" name="port" x-model="form.port" placeholder="587 or 465" class="em-input">
                            </div>
                            <div>
                                <label for="encryption" class="em-lbl">Encryption</label>
                                <select id="encryption" name="encryption" x-model="form.encryption" class="em-input">
                                    <option value="tls">TLS / STARTTLS (Port 587)</option>
                                    <option value="ssl">SSL / SMTPS (Port 465)</option>
                                    <option value="none">None</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label for="username" class="em-lbl">SMTP Username / Email</label>
                                <input id="username" type="text" name="username" x-model="form.username" placeholder="e.g. noreply@almadina.binsultansweet.com" class="em-input">
                            </div>
                            <div>
                                <label for="password" class="em-lbl">
                                    SMTP Password / App Password
                                    @if($settings['has_password'])
                                        <span class="text-emerald-700 font-bold text-[11px] ml-1">(Saved)</span>
                                    @endif
                                </label>
                                <div class="relative">
                                    <input id="password" :type="showPwd ? 'text' : 'password'" name="password" x-model="form.password" value="" placeholder="{{ $settings['has_password'] ? 'Leave blank to keep saved password' : 'Enter SMTP / App password' }}" class="em-input pr-10">
                                    <button type="button" @click="showPwd = !showPwd" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-700 bg-transparent border-0 cursor-pointer">
                                        <i class="fa-solid" :class="showPwd ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="from_address" class="em-lbl">From Email Address</label>
                                <input id="from_address" type="email" name="from_address" x-model="form.from_address" placeholder="noreply@almadina.binsultansweet.com" class="em-input">
                            </div>
                            <div>
                                <label for="from_name" class="em-lbl">From Sender Name</label>
                                <input id="from_name" type="text" name="from_name" x-model="form.from_name" placeholder="Al-Madina Enterprises | ERP" class="em-input">
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-slate-100">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="allow_self_signed" value="1" x-model="form.allow_self_signed" class="w-4 h-4 rounded border-slate-300 text-blue-600">
                                <span>Allow Self-Signed SSL Certificate (useful on some shared cPanel mail servers)</span>
                            </label>

                            <button type="submit" class="em-btn-save">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Save Email Settings</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card 2: Instant Test Email Diagnostics -->
            <div class="em-card">
                <div class="em-sec-bar">
                    <div class="em-tab-group">
                        <div class="em-curved-tab">
                            <span class="em-tab-ico"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i></span>
                            <span>Test Password Reset &amp; Mail Delivery</span>
                        </div>
                        <svg class="em-curved-tab-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L4,0 C18,0 14,44 28,44 L0,44 Z" fill="#0866D9"/>
                        </svg>
                    </div>
                </div>

                <div class="p-5">
                    <form method="POST" action="{{ route('settings.email-smtp.test') }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <input type="hidden" name="driver" :value="form.driver">
                        <input type="hidden" name="host" :value="form.host">
                        <input type="hidden" name="port" :value="form.port">
                        <input type="hidden" name="encryption" :value="form.encryption">
                        <input type="hidden" name="username" :value="form.username">
                        <input type="hidden" name="password" :value="form.password">
                        <input type="hidden" name="from_address" :value="form.from_address">
                        <input type="hidden" name="from_name" :value="form.from_name">
                        <input type="hidden" name="allow_self_signed" :value="form.allow_self_signed ? '1' : '0'">

                        <div class="flex-1 min-w-[260px]">
                            <label for="test_email" class="em-lbl">Recipient Email for Live Test</label>
                            <input id="test_email" type="email" name="test_email" value="{{ old('test_email', auth()->user()?->email) }}" required placeholder="Enter inbox email to test delivery" class="em-input">
                        </div>

                        <button type="submit" id="sendTestEmailBtn" class="em-btn-test">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Send Test Email</span>
                        </button>
                    </form>
                    <p class="text-[11.5px] font-medium text-slate-500 mt-2.5 mb-0">
                        Note: For Gmail SMTP, enable 2-Step Verification and generate a 16-character Google App Password (do not use your normal Gmail password). For cPanel Webmail, create an email account (e.g. noreply@binsultansweet.com) and use port 465 SSL.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function emailSettingsPage() {
            return {
                showPwd: false,
                form: {
                    driver: @json(old('driver', $settings['driver'])),
                    host: @json(old('host', $settings['host'])),
                    port: @json(old('port', $settings['port'])),
                    encryption: @json(old('encryption', $settings['encryption'])),
                    username: @json(old('username', $settings['username'])),
                    password: '',
                    from_address: @json(old('from_address', $settings['from_address'])),
                    from_name: @json(old('from_name', $settings['from_name'])),
                    allow_self_signed: @json((bool) old('allow_self_signed', $settings['allow_self_signed'])),
                },
                applyPreset(key) {
                    if (key === 'cpanel_ssl') {
                        this.form.driver = 'smtp';
                        this.form.host = 'mail.' + window.location.hostname.replace(/^www\./, '').replace(/^almadina\./, '');
                        this.form.port = '465';
                        this.form.encryption = 'ssl';
                        this.form.allow_self_signed = true;
                    } else if (key === 'gmail_tls') {
                        this.form.driver = 'smtp';
                        this.form.host = 'smtp.gmail.com';
                        this.form.port = '587';
                        this.form.encryption = 'tls';
                        this.form.allow_self_signed = false;
                    } else if (key === 'phpmail') {
                        this.form.driver = 'phpmail';
                    } else {
                        this.form.driver = 'auto';
                    }
                }
            };
        }
    </script>
</x-app-layout>
