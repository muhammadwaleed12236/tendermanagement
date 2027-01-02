<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DepartmentBudgetHead;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\XlsxExporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class ProductController extends Controller
{
    /**
     * Display redesigned Product & Item Catalog directory and creation/import hub
     */
    public function index(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $ajaxSearch = trim((string) $request->query('search', ''));
            $ajaxQuery = Product::query()->latest();
            if ($ajaxSearch !== '') {
                $ajaxQuery->where(function ($q) use ($ajaxSearch) {
                    $q->where('description', 'like', "%{$ajaxSearch}%")
                      ->orWhere('item_code', 'like', "%{$ajaxSearch}%")
                      ->orWhere('head_of_account', 'like', "%{$ajaxSearch}%")
                      ->orWhere('head_description', 'like', "%{$ajaxSearch}%");
                });
            }
            return response()->json([
                'products' => $ajaxQuery->take(100)->get(['id', 'description', 'quantity', 'unit', 'default_price', 'head_of_account', 'head_description', 'category_id', 'item_code']),
            ]);
        }

        $query = Product::with('category');
        $this->applyFiltersAndSorting($query, $request);

        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $products = $query->paginate($perPage)->withQueryString();
        $totalCount = Product::count();

        $activeHeadsCount = Product::whereNotNull('head_of_account')
            ->where('head_of_account', '!=', '')
            ->distinct('head_of_account')
            ->count('head_of_account');

        $lastImportLog = ActivityLog::where('module', 'Products')
            ->where('action', 'imported')
            ->latest()
            ->first();
        $lastImportCount = (int) ($lastImportLog?->properties['count'] ?? 0);
        $lastImportDate = $lastImportLog?->created_at ?? Product::latest('created_at')->value('created_at');
        $lastImportSub = $lastImportLog
            ? (str_pad((string) $lastImportCount, 2, '0', STR_PAD_LEFT) . ' items successfully processed')
            : ($totalCount > 0 ? (str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) . ' catalog items active') : 'No bulk import run yet');

        $categories = ProductCategory::orderBy('name')->get();

        $productHeads = Product::whereNotNull('head_of_account')
            ->where('head_of_account', '!=', '')
            ->distinct()
            ->orderBy('head_of_account')
            ->pluck('head_of_account');

        $budgetHeadCodes = DepartmentBudgetHead::whereNotNull('head_code')
            ->where('head_code', '!=', '')
            ->distinct()
            ->orderBy('head_code')
            ->pluck('head_code');

        $allAccountHeads = $productHeads->merge($budgetHeadCodes)
            ->merge($categories->pluck('head_of_account')->filter())
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $productHeadDescriptions = Product::whereNotNull('head_description')
            ->where('head_description', '!=', '')
            ->distinct()
            ->orderBy('head_description')
            ->pluck('head_description');

        $budgetHeadNames = DepartmentBudgetHead::whereNotNull('head_name')
            ->where('head_name', '!=', '')
            ->get(['head_code', 'head_name'])
            ->map(function ($bh) {
                $name = trim((string) $bh->head_name);
                $code = trim((string) $bh->head_code);
                if ($code !== '') {
                    $name = preg_replace('/^' . preg_quote($code, '/') . '\s*[-–—:]\s*/iu', '', $name) ?: $name;
                }
                return trim($name);
            })
            ->filter();

        $allHeadDescriptions = $productHeadDescriptions
            ->merge($budgetHeadNames)
            ->merge($categories->pluck('name')->filter())
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $allUnits = Product::whereNotNull('unit')
            ->where('unit', '!=', '')
            ->distinct()
            ->orderBy('unit')
            ->pluck('unit');

        $standardUnits = collect(['Nos', 'Units', 'Pcs', 'Box', 'Pack', 'Ream', 'Roll', 'Kg', 'Ltr', 'Meters', 'Set', 'Bottle', 'Packet', 'Bundle', 'LumpSum'])
            ->merge($allUnits)
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->values();

        $distinctOptions = [
            'head_of_account' => Product::whereNotNull('head_of_account')->where('head_of_account', '!=', '')->distinct()->orderBy('head_of_account')->pluck('head_of_account')->values(),
            'head_description' => Product::whereNotNull('head_description')->where('head_description', '!=', '')->distinct()->orderBy('head_description')->pluck('head_description')->values(),
            'description' => Product::whereNotNull('description')->where('description', '!=', '')->distinct()->orderBy('description')->pluck('description')->values(),
            'quantity' => Product::select('quantity')->distinct()->orderBy('quantity')->pluck('quantity')->map(fn ($v) => number_format((float) $v, 0, '.', ''))->unique()->values(),
            'default_price' => Product::select('default_price')->distinct()->orderBy('default_price')->pluck('default_price')->map(fn ($v) => number_format((float) $v, 0, '.', ''))->unique()->values(),
            'unit' => $allUnits->values(),
        ];

        $headAccountMap = $this->buildHeadAccountMap();

        return view('products.index', [
            'products' => $products,
            'perPage' => $perPage,
            'totalCount' => $totalCount,
            'activeHeadsCount' => $activeHeadsCount,
            'lastImportDate' => $lastImportDate,
            'lastImportSub' => $lastImportSub,
            'categories' => $categories,
            'productHeads' => $productHeads,
            'allAccountHeads' => $allAccountHeads,
            'allHeadDescriptions' => $allHeadDescriptions,
            'allUnits' => $allUnits,
            'standardUnits' => $standardUnits,
            'distinctOptions' => $distinctOptions,
            'headAccountMap' => $headAccountMap,
            'search' => trim((string) $request->query('search', '')),
            'selectedHead' => trim((string) $request->query('head_of_account', '')),
            'selectedCategory' => trim((string) $request->query('category_id', '')),
            'selectedUnit' => trim((string) $request->query('unit', '')),
            'sortBy' => (string) $request->query('sort_by', ''),
            'sortDir' => strtolower((string) $request->query('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc',
            'colFilters' => $request->query('col_filter', []),
        ]);
    }

    /**
     * Build a lookup of saved Head Account values for Quick Add auto-fill.
     *
     * @return array<string, array{head_description?: string, category_id?: int}>
     */
    private function buildHeadAccountMap(): array
    {
        $map = [];

        $categories = ProductCategory::query()
            ->whereNotNull('head_of_account')
            ->where('head_of_account', '!=', '')
            ->orderBy('id')
            ->get(['id', 'head_of_account', 'name']);

        foreach ($categories as $category) {
            $code = strtoupper(trim((string) $category->head_of_account));
            if ($code === '') {
                continue;
            }
            if (empty($map[$code]['category_id'])) {
                $map[$code]['category_id'] = (int) $category->id;
            }
        }

        $budgetHeads = DepartmentBudgetHead::query()
            ->whereNotNull('head_code')
            ->where('head_code', '!=', '')
            ->orderByDesc('id')
            ->get(['head_code', 'head_name']);

        foreach ($budgetHeads as $budgetHead) {
            $code = strtoupper(trim((string) $budgetHead->head_code));
            if ($code === '') {
                continue;
            }
            if (!isset($map[$code])) {
                $map[$code] = [];
            }
            if (empty($map[$code]['head_description'])) {
                $headName = trim((string) $budgetHead->head_name);
                if ($headName !== '') {
                    $cleanName = preg_replace('/^' . preg_quote(trim((string) $budgetHead->head_code), '/') . '\s*[-–—:]\s*/iu', '', $headName);
                    $map[$code]['head_description'] = trim((string) $cleanName) ?: $headName;
                }
            }
        }

        $products = Product::query()
            ->whereNotNull('head_of_account')
            ->where('head_of_account', '!=', '')
            ->orderByDesc('id')
            ->get(['head_of_account', 'head_description', 'category_id']);

        foreach ($products as $product) {
            $code = strtoupper(trim((string) $product->head_of_account));
            if ($code === '') {
                continue;
            }
            if (!isset($map[$code])) {
                $map[$code] = [];
            }
            if (empty($map[$code]['head_description']) && trim((string) $product->head_description) !== '') {
                $map[$code]['head_description'] = trim((string) $product->head_description);
            }
            if (empty($map[$code]['category_id']) && $product->category_id) {
                $map[$code]['category_id'] = (int) $product->category_id;
            }
        }

        return $map;
    }

    /**
     * Store a new product category cleanly without duplicates
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:product_categories,name',
            'head_of_account' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:255',
        ], [
            'name.unique' => 'A category with this name already exists.',
        ]);

        $category = ProductCategory::create([
            'name' => trim($validated['name']),
            'head_of_account' => !empty($validated['head_of_account']) ? strtoupper(trim($validated['head_of_account'])) : null,
            'description' => !empty($validated['description']) ? trim($validated['description']) : null,
            'created_by' => Auth::id(),
        ]);

        ActivityLog::record(
            action: 'created',
            module: 'Products',
            description: "Added product category [{$category->name}].",
            subject: $category
        );

        return redirect()->route('products.index')->with('success', "Category '{$category->name}' added successfully!");
    }

    /**
     * Store a single newly created product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:20000',
            'head_of_account' => 'nullable|string|max:255',
            'head_description' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:product_categories,id',
            'quantity' => 'nullable|numeric|min:0.01',
            'unit' => 'nullable|string|max:50',
            'default_price' => 'nullable|numeric|min:0',
            'item_code' => 'nullable|string|max:100',
        ]);

        $category = !empty($validated['category_id']) ? ProductCategory::find($validated['category_id']) : null;
        $headOfAccount = !empty($validated['head_of_account']) ? trim($validated['head_of_account']) : ($category?->head_of_account ?: null);
        $headDescription = !empty($validated['head_description']) ? trim($validated['head_description']) : ($category?->name ?: null);

        $product = Product::create([
            'description' => trim($validated['description']),
            'head_of_account' => $headOfAccount,
            'head_description' => $headDescription,
            'category_id' => $category?->id,
            'quantity' => round((float) ($validated['quantity'] ?? 1), 2),
            'unit' => $validated['unit'] ?: 'Nos',
            'default_price' => round((float) ($validated['default_price'] ?? 0), 2),
            'item_code' => $validated['item_code'] ?? null,
            'created_by' => Auth::id(),
        ]);

        ActivityLog::record(
            action: 'created',
            module: 'Products',
            description: "Added product [{$product->description}] to catalog (Head: {$product->head_of_account}, Qty: {$product->quantity}, Unit: {$product->unit}, Price: PKR " . number_format($product->default_price, 2) . ").",
            subject: $product
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product created successfully!',
                'product' => $product,
            ]);
        }

        return redirect()->route('products.index')->with('success', "Product '{$product->description}' saved to catalog!");
    }

    /**
     * Update an existing product
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:20000',
            'head_of_account' => 'nullable|string|max:255',
            'head_description' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:product_categories,id',
            'quantity' => 'nullable|numeric|min:0.01',
            'unit' => 'nullable|string|max:50',
            'default_price' => 'nullable|numeric|min:0',
            'item_code' => 'nullable|string|max:100',
        ]);

        $product->update([
            'description' => trim($validated['description']),
            'head_of_account' => !empty($validated['head_of_account']) ? trim($validated['head_of_account']) : null,
            'head_description' => !empty($validated['head_description']) ? trim($validated['head_description']) : null,
            'category_id' => $validated['category_id'] ?? null,
            'quantity' => round((float) ($validated['quantity'] ?? ($product->quantity ?: 1)), 2),
            'unit' => $validated['unit'] ?: 'Nos',
            'default_price' => round((float) ($validated['default_price'] ?? 0), 2),
            'item_code' => $validated['item_code'] ?? null,
        ]);

        ActivityLog::record(
            action: 'updated',
            module: 'Products',
            description: "Updated product [{$product->description}] (Head: {$product->head_of_account}, Desc: {$product->head_description}, Unit: {$product->unit}, Price: PKR " . number_format($product->default_price, 2) . ").",
            subject: $product
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully!',
                'product' => $product,
            ]);
        }

        return redirect()->route('products.index')->with('success', "Product '{$product->description}' updated successfully!");
    }

    /**
     * Export all matching catalog products as Product_Item_Catalog.xlsx
     */
    public function export(Request $request)
    {
        $query = Product::with('category');
        $this->applyFiltersAndSorting($query, $request);
        $products = $query->get();

        $headers = [
            'Head of Account',
            'Head Description',
            'Product Description',
            'Qty',
            'Rate (PKR)',
            'Unit',
        ];

        $rows = [];
        foreach ($products as $prod) {
            $rows[] = [
                $prod->head_of_account ?: '-',
                $prod->head_description ?: ($prod->category?->name ?: '-'),
                $prod->description ?: '-',
                round((float) ($prod->quantity ?? 1), 2),
                round((float) ($prod->default_price ?? 0), 2),
                $prod->unit ?: 'Nos',
            ];
        }

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Product Item Catalog', [3]);

        return response()->download($tmpFile, 'Product_Item_Catalog.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Import products via CSV/Excel file or Bulk Text Paste with duplicate protection
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'nullable|file|mimes:csv,txt,xlsx,xls|max:5120',
            'paste_text' => 'nullable|string',
            'default_unit' => 'nullable|string|max:50',
            'items' => 'nullable|array',
        ], [
            'file.max' => 'Uploaded file must not exceed 5 MB.',
        ]);

        $defaultUnit = $request->input('default_unit', 'Nos');
        $items = [];
        $errors = [];

        if (is_array($request->input('items')) && count($request->input('items')) > 0) {
            foreach ($request->input('items') as $rawItem) {
                if (!is_array($rawItem)) {
                    continue;
                }
                $desc = trim((string) ($rawItem['name'] ?? ($rawItem['description'] ?? '')));
                if ($desc === '') {
                    continue;
                }
                $items[] = [
                    'description' => $desc,
                    'head_of_account' => !empty($rawItem['head_of_account']) ? trim((string) $rawItem['head_of_account']) : null,
                    'head_description' => !empty($rawItem['head_description']) ? trim((string) $rawItem['head_description']) : null,
                    'quantity' => max(0.01, (float) ($rawItem['quantity'] ?? ($rawItem['qty'] ?? 1))),
                    'unit' => !empty($rawItem['unit']) ? trim((string) $rawItem['unit']) : $defaultUnit,
                    'default_price' => max(0, (float) ($rawItem['unit_price'] ?? ($rawItem['default_price'] ?? 0))),
                ];
            }
        }

        if ($request->filled('paste_text')) {
            $lines = preg_split('/\r\n|\r|\n/', $request->input('paste_text'));
            $pasteColMap = null;
            $seenHeader = false;
            foreach ($lines as $lineIndex => $line) {
                $line = trim($line);
                if ($line === '') continue;

                $delimiter = str_contains($line, "\t") ? "\t" : (str_contains($line, ',') ? ',' : (str_contains($line, '|') ? '|' : null));
                if ($delimiter) {
                    $parts = array_map('trim', explode($delimiter, $line));
                    $lowered = array_map(fn ($v) => strtolower(trim((string) $v)), $parts);

                    if (!$seenHeader) {
                        $seenHeader = true;
                        $hasHeaderKeyword = collect($lowered)->contains(fn ($v) =>
                            str_contains($v, 'product description') ||
                            str_contains($v, 'head of account') ||
                            $v === 'description' ||
                            str_contains($v, 'rate (pkr)')
                        );
                        if ($hasHeaderKeyword) {
                            $pasteColMap = [];
                            foreach ($lowered as $idx => $colName) {
                                if (str_contains($colName, 'head') && str_contains($colName, 'desc')) {
                                    $pasteColMap['head_description'] = $idx;
                                } elseif (str_contains($colName, 'head') || str_contains($colName, 'account')) {
                                    $pasteColMap['head_of_account'] = $idx;
                                } elseif (str_contains($colName, 'desc') || str_contains($colName, 'item') || str_contains($colName, 'product')) {
                                    $pasteColMap['description'] = $idx;
                                } elseif ($colName === 'qty' || str_contains($colName, 'quantity')) {
                                    $pasteColMap['quantity'] = $idx;
                                } elseif (str_contains($colName, 'unit') || str_contains($colName, 'uom')) {
                                    $pasteColMap['unit'] = $idx;
                                } elseif (str_contains($colName, 'price') || str_contains($colName, 'rate')) {
                                    $pasteColMap['price'] = $idx;
                                } elseif ($colName !== '') {
                                    $errors[] = "Unsupported header column '{$parts[$idx]}' in Product import. Allowed columns: Product Description, Head of Account, Head Description, Qty, Rate, Unit.";
                                }
                            }
                            continue;
                        }
                    }

                    if (count($parts) > 6) {
                        $errors[] = 'Row ' . ($lineIndex + 1) . ': Column mismatch — Product import accepts at most 6 columns (found ' . count($parts) . ').';
                        continue;
                    }

                    if (!empty($pasteColMap) && isset($pasteColMap['description'])) {
                        $desc = trim((string) ($parts[$pasteColMap['description']] ?? ''));
                        if ($desc === '') continue;
                        $items[] = [
                            'description' => $desc,
                            'head_of_account' => trim((string) ($parts[$pasteColMap['head_of_account'] ?? -1] ?? '')) ?: null,
                            'head_description' => trim((string) ($parts[$pasteColMap['head_description'] ?? -1] ?? '')) ?: null,
                            'quantity' => isset($pasteColMap['quantity']) && is_numeric(str_replace(',', '', $parts[$pasteColMap['quantity']] ?? '1')) ? max(0.01, (float) str_replace(',', '', $parts[$pasteColMap['quantity']])) : 1,
                            'unit' => trim((string) ($parts[$pasteColMap['unit'] ?? -1] ?? '')) ?: $defaultUnit,
                            'default_price' => isset($pasteColMap['price']) ? $this->parsePrice($parts[$pasteColMap['price']] ?? 0, $lineIndex + 1, $errors) : 0,
                        ];
                    } else {
                        $parsed = $this->mapProductLineParts($parts, $defaultUnit, $lineIndex + 1, $errors);
                        if ($parsed) {
                            $items[] = $parsed;
                        }
                    }
                } else {
                    $seenHeader = true;
                    $items[] = [
                        'description' => $line,
                        'head_of_account' => null,
                        'head_description' => null,
                        'quantity' => 1,
                        'unit' => $defaultUnit,
                        'default_price' => 0,
                    ];
                }
            }
        }

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());
            $path = $file->getRealPath();

            if (in_array($extension, ['csv', 'txt'], true)) {
                $items = array_merge($items, $this->parseCsvFile($path, $defaultUnit, $errors));
            } elseif ($extension === 'xlsx') {
                $items = array_merge($items, $this->parseXlsxFile($path, $defaultUnit, $errors));
            } else {
                $errors[] = 'Legacy .xls binary format is not supported directly; please save as .xlsx or .csv.';
            }
        }

        if (!empty($errors)) {
            return back()->with('error', implode(' ', array_slice($errors, 0, 3)));
        }

        if (empty($items)) {
            return back()->with('error', 'No valid product rows were found to import. Please check your file or pasted text.');
        }

        $importedCount = 0;
        $skippedDuplicates = 0;

        DB::transaction(function () use ($items, $defaultUnit, &$importedCount, &$skippedDuplicates) {
            $seenKeys = [];

            foreach ($items as $item) {
                $desc = trim((string) ($item['description'] ?? ''));
                if ($desc === '') continue;

                $head = !empty($item['head_of_account']) ? trim((string) $item['head_of_account']) : null;
                $headDesc = !empty($item['head_description']) ? trim((string) $item['head_description']) : null;
                $unit = !empty($item['unit']) ? trim((string) $item['unit']) : $defaultUnit;
                $qty = max(0.01, round((float) ($item['quantity'] ?? 1), 2));
                $price = max(0, round((float) ($item['default_price'] ?? 0), 2));

                $key = mb_strtolower($desc . '|' . ($head ?? '') . '|' . $unit);
                if (isset($seenKeys[$key])) {
                    $skippedDuplicates++;
                    continue;
                }
                $seenKeys[$key] = true;

                $exists = Product::whereRaw('LOWER(description) = ?', [mb_strtolower($desc)])
                    ->whereRaw('LOWER(COALESCE(head_of_account, "")) = ?', [mb_strtolower($head ?? '')])
                    ->whereRaw('LOWER(COALESCE(unit, "nos")) = ?', [mb_strtolower($unit)])
                    ->exists();

                if ($exists) {
                    $skippedDuplicates++;
                    continue;
                }

                Product::create([
                    'description' => $desc,
                    'head_of_account' => $head,
                    'head_description' => $headDesc,
                    'quantity' => $qty,
                    'unit' => $unit,
                    'default_price' => $price,
                    'created_by' => Auth::id(),
                ]);
                $importedCount++;
            }
        });

        if ($importedCount > 0) {
            ActivityLog::record(
                action: 'imported',
                module: 'Products',
                description: "Imported {$importedCount} products into catalog" . ($skippedDuplicates > 0 ? " ({$skippedDuplicates} duplicates skipped)" : '') . '.',
                properties: ['count' => $importedCount, 'skipped' => $skippedDuplicates]
            );
        }

        $msg = "Successfully imported {$importedCount} product(s) into catalog!";
        if ($skippedDuplicates > 0) {
            $msg .= " ({$skippedDuplicates} duplicate row(s) skipped.)";
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'count' => $importedCount,
            ]);
        }

        return redirect()->route('products.index')->with('success', $msg);
    }

    /**
     * Download sample Excel (.xlsx) template matching Image 3 column guidelines
     */
    public function sampleExcel()
    {
        $headers = ['Head of Account', 'Head Description', 'Product Description', 'Qty', 'Rate (PKR)', 'Unit'];
        $rows = [
            ['A03901', 'Stationery', 'A4 Offset Printing Paper 80gsm - Ream', 1, 1450.00, 'Ream'],
            ['A03919', 'Computer Hardware & IT', 'Cat6 Shielded Ethernet Cable 305m Roll', 1, 18500.00, 'Roll'],
            ['A03901', 'Stationery', 'HP LaserJet Printer Toner 151A Original', 1, 24000.00, 'Nos'],
        ];

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Catalog Import Template', [3]);

        return response()->download($tmpFile, 'Product_Catalog_Sample_Template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Download sample CSV template
     */
    public function sampleCsv()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products_import_sample.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Head of Account', 'Head Description', 'Product Description', 'Qty', 'Rate (PKR)', 'Unit']);
            fputcsv($handle, ['A03901', 'Stationery', 'A4 Offset Printing Paper 80gsm - Ream', '1', '1450.00', 'Ream']);
            fputcsv($handle, ['A03919', 'Computer Hardware & IT', 'Cat6 Shielded Ethernet Cable 305m Roll', '1', '18500.00', 'Roll']);
            fputcsv($handle, ['A03901', 'Stationery', 'HP LaserJet Printer Toner 151A Original', '1', '24000.00', 'Nos']);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete a product
     */
    public function destroy(Request $request, Product $product)
    {
        $desc = $product->description;
        $product->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Products',
            description: "Deleted product [{$desc}] from catalog.",
            properties: ['description' => $desc]
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully!',
            ]);
        }

        return back()->with('success', "Product '{$desc}' removed from catalog.");
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $products = Product::whereIn('id', $ids)->get();
        if ($products->isEmpty()) {
            return back()->with('error', 'No matching active records found to delete.');
        }

        $deletedDescs = [];
        \Illuminate\Support\Facades\DB::transaction(function () use ($products, &$deletedDescs) {
            foreach ($products as $prod) {
                $deletedDescs[] = $prod->description;
                $prod->delete();
            }
        });

        $deletedCount = count($deletedDescs);
        ActivityLog::record(
            action: 'deleted',
            module: 'Products',
            description: "Bulk deleted {$deletedCount} product(s) from catalog.",
            properties: ['count' => $deletedCount]
        );

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', "{$deletedCount} selected product(s) deleted successfully.");
        }

        return redirect()->route('products.index')->with('success', "{$deletedCount} selected product(s) deleted successfully.");
    }

    private function applyFiltersAndSorting(Builder $query, Request $request): void
    {
        $search = trim((string) $request->query('search', ''));
        $head = trim((string) $request->query('head_of_account', ''));
        $catId = trim((string) $request->query('category_id', ''));
        $unit = trim((string) $request->query('unit', ''));
        $colFilters = $request->query('col_filter', []);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%")
                  ->orWhere('head_of_account', 'like', "%{$search}%")
                  ->orWhere('head_description', 'like', "%{$search}%")
                  ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($head !== '') {
            $query->where('head_of_account', $head);
        }
        if ($catId !== '') {
            $query->where('category_id', $catId);
        }
        if ($unit !== '') {
            $query->where('unit', $unit);
        }

        if (is_array($colFilters)) {
            $allowedCols = ['head_of_account', 'head_description', 'description', 'quantity', 'default_price', 'unit'];
            foreach ($colFilters as $field => $vals) {
                if (!in_array($field, $allowedCols, true) || !is_array($vals) || count($vals) === 0) {
                    continue;
                }
                if ($field === 'quantity' || $field === 'default_price') {
                    $nums = array_map(fn ($v) => (float) $v, $vals);
                    $query->whereIn($field, $nums);
                } else {
                    $query->whereIn($field, $vals);
                }
            }
        }

        $sortBy = (string) $request->query('sort_by', '');
        $sortDir = strtolower((string) $request->query('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $sortable = ['head_of_account', 'head_description', 'description', 'quantity', 'default_price', 'unit'];

        if (in_array($sortBy, $sortable, true)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->latest('id');
        }
    }

    private function mapProductLineParts(array $parts, string $defaultUnit, int $rowNum, array &$errors): ?array
    {
        $desc = trim((string) ($parts[0] ?? ''));
        if ($desc === '') {
            $errors[] = "Row {$rowNum}: Product Description is required.";
            return null;
        }

        $headOfAccount = null;
        $headDescription = null;
        $qty = 1;
        $unit = $defaultUnit;
        $price = 0;

        if (count($parts) >= 6) {
            $col0 = trim((string) ($parts[0] ?? ''));
            $col2 = trim((string) ($parts[2] ?? ''));
            $looksLikeTemplateOrder = ($col0 === '-' || preg_match('/^[A-Z0-9-]{2,16}$/i', $col0)) && $col2 !== '' && !is_numeric($col2);
            if ($looksLikeTemplateOrder) {
                $headOfAccount = ($col0 !== '' && $col0 !== '-') ? $col0 : null;
                $headDescription = (!empty($parts[1]) && $parts[1] !== '-') ? $parts[1] : null;
                $desc = $col2;
                $qty = is_numeric(str_replace(',', '', $parts[3] ?? '1')) ? (float) str_replace(',', '', $parts[3]) : 1;
                $price = $this->parsePrice($parts[4] ?? 0, $rowNum, $errors);
                $unit = $parts[5] ?: $defaultUnit;
            } else {
                $headOfAccount = $parts[1] ?: null;
                $headDescription = $parts[2] ?: null;
                $qty = is_numeric(str_replace(',', '', $parts[3] ?? '1')) ? (float) str_replace(',', '', $parts[3]) : 1;
                $price = $this->parsePrice($parts[4] ?? 0, $rowNum, $errors);
                $unit = $parts[5] ?: $defaultUnit;
            }
        } elseif (count($parts) === 5) {
            $headOfAccount = $parts[1] ?: null;
            $headDescription = $parts[2] ?: null;
            $col3 = trim((string) ($parts[3] ?? ''));
            if (is_numeric(str_replace(',', '', $col3))) {
                $qty = (float) str_replace(',', '', $col3);
                $price = $this->parsePrice($parts[4] ?? 0, $rowNum, $errors);
            } else {
                $unit = $col3 ?: $defaultUnit;
                $price = $this->parsePrice($parts[4] ?? 0, $rowNum, $errors);
            }
        } elseif (count($parts) === 4) {
            $headOfAccount = $parts[1] ?: null;
            $unit = $parts[2] ?: $defaultUnit;
            $price = $this->parsePrice($parts[3] ?? 0, $rowNum, $errors);
        } elseif (count($parts) === 3) {
            $middle = $parts[1] ?? '';
            $third = str_replace([',', 'PKR', 'Rs', ' '], '', $parts[2] ?? '');
            if (!is_numeric($middle) && is_numeric($third)) {
                $headOfAccount = $middle ?: null;
                $price = (float) $third;
            } else {
                $qty = is_numeric($middle) ? (float) $middle : 1;
                $price = is_numeric($third) ? (float) $third : 0;
            }
        } elseif (count($parts) === 2) {
            $valStr = str_replace([',', 'PKR', 'Rs', ' '], '', $parts[1] ?? '');
            if (is_numeric($valStr)) {
                $price = (float) $valStr;
            } else {
                $headOfAccount = $parts[1] ?: null;
            }
        }

        return [
            'description' => $desc,
            'head_of_account' => $headOfAccount,
            'head_description' => $headDescription,
            'quantity' => max(0.01, $qty),
            'unit' => $unit,
            'default_price' => max(0, $price),
        ];
    }

    private function parsePrice($raw, int $rowNum, array &$errors): float
    {
        $str = trim((string) $raw);
        if ($str === '' || $str === '-') return 0.0;
        $clean = str_replace([',', 'PKR', 'Rs.', 'Rs', ' '], '', $str);
        if (!is_numeric($clean)) {
            $errors[] = "Row {$rowNum}: Invalid numeric Rate '{$raw}'.";
            return 0.0;
        }
        $val = (float) $clean;
        if ($val < 0) {
            $errors[] = "Row {$rowNum}: Rate cannot be negative.";
            return 0.0;
        }
        return $val;
    }

    private function parseCsvFile(string $path, string $defaultUnit, array &$errors): array
    {
        $items = [];
        if (($handle = fopen($path, 'r')) !== false) {
            $descIndex = 0;
            $headIndex = null;
            $headDescIndex = null;
            $qtyIndex = null;
            $unitIndex = null;
            $priceIndex = null;
            $isFirstRow = true;
            $rowNum = 0;

            while (($row = fgetcsv($handle, 4096, ',')) !== false) {
                $rowNum++;
                if (count($row) === 1 && str_contains($row[0], "\t")) {
                    $row = explode("\t", $row[0]);
                }

                if ($isFirstRow) {
                    $isFirstRow = false;
                    $lowered = array_map(fn ($v) => strtolower(trim((string) $v)), $row);
                    $hasHeader = collect($lowered)->contains(fn ($v) => str_contains($v, 'desc') || str_contains($v, 'item') || str_contains($v, 'product') || str_contains($v, 'head'));
                    if ($hasHeader) {
                        foreach ($lowered as $idx => $colName) {
                            if (str_contains($colName, 'head_desc') || (str_contains($colName, 'head') && str_contains($colName, 'desc'))) {
                                $headDescIndex = $idx;
                            } elseif (str_contains($colName, 'head') || str_contains($colName, 'account')) {
                                $headIndex = $idx;
                            } elseif (str_contains($colName, 'desc') || str_contains($colName, 'item') || str_contains($colName, 'product') || str_contains($colName, 'title') || str_contains($colName, 'name')) {
                                $descIndex = $idx;
                            } elseif ($colName === 'qty' || str_contains($colName, 'quantity')) {
                                $qtyIndex = $idx;
                            } elseif (str_contains($colName, 'unit') || str_contains($colName, 'uom')) {
                                $unitIndex = $idx;
                            } elseif (str_contains($colName, 'price') || str_contains($colName, 'rate')) {
                                $priceIndex = $idx;
                            } elseif ($colName !== '') {
                                $errors[] = "Unsupported column header '{$row[$idx]}' in CSV. Allowed columns: Description, Head of Account, Head Description, Qty, Rate, Unit.";
                            }
                        }
                        continue;
                    }
                }

                if (count($row) > 6) {
                    $errors[] = "Row {$rowNum}: Column mismatch — Product CSV accepts at most 6 columns (found " . count($row) . ").";
                    continue;
                }

                $desc = isset($row[$descIndex]) ? trim((string) $row[$descIndex]) : '';
                if ($desc === '') continue;

                $items[] = [
                    'description' => $desc,
                    'head_of_account' => ($headIndex !== null && isset($row[$headIndex]) && trim((string) $row[$headIndex]) !== '') ? trim((string) $row[$headIndex]) : null,
                    'head_description' => ($headDescIndex !== null && isset($row[$headDescIndex]) && trim((string) $row[$headDescIndex]) !== '') ? trim((string) $row[$headDescIndex]) : null,
                    'quantity' => ($qtyIndex !== null && isset($row[$qtyIndex]) && is_numeric(str_replace(',', '', $row[$qtyIndex]))) ? max(0.01, (float) str_replace(',', '', $row[$qtyIndex])) : 1,
                    'unit' => ($unitIndex !== null && isset($row[$unitIndex]) && trim((string) $row[$unitIndex]) !== '') ? trim((string) $row[$unitIndex]) : $defaultUnit,
                    'default_price' => ($priceIndex !== null && isset($row[$priceIndex])) ? $this->parsePrice($row[$priceIndex], $rowNum, $errors) : 0,
                ];
            }
            fclose($handle);
        }
        return $items;
    }

    private function parseXlsxFile(string $path, string $defaultUnit, array &$errors): array
    {
        $items = [];
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            $errors[] = 'Unable to open .xlsx file.';
            return [];
        }

        $sharedStrings = [];
        if (($xmlString = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $xml = @simplexml_load_string($xmlString);
            if ($xml) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $buf = '';
                        foreach ($si->r as $r) {
                            $buf .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $buf;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        if (($xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml')) !== false) {
            $sheet = @simplexml_load_string($xmlSheet);
            if ($sheet && isset($sheet->sheetData->row)) {
                $isFirstRow = true;
                $colMap = [];
                $rowNum = 0;

                foreach ($sheet->sheetData->row as $row) {
                    $rowNum++;
                    $rowCells = [];
                    foreach ($row->c as $c) {
                        $ref = (string) ($c['r'] ?? '');
                        $colIdx = 0;
                        if (preg_match('/^([A-Z]+)/i', $ref, $m)) {
                            $letters = strtoupper($m[1]);
                            for ($k = 0; $k < strlen($letters); $k++) {
                                $colIdx = $colIdx * 26 + (ord($letters[$k]) - 64);
                            }
                            $colIdx = max(0, $colIdx - 1);
                        }
                        while (count($rowCells) < $colIdx) {
                            $rowCells[] = '';
                        }
                        $t = (string) ($c['t'] ?? '');
                        if ($t === 'inlineStr') {
                            $val = (string) ($c->is->t ?? '');
                        } elseif ($t === 's') {
                            $val = $sharedStrings[(int) $c->v] ?? '';
                        } else {
                            $val = (string) ($c->v ?? '');
                        }
                        $rowCells[$colIdx] = trim($val);
                    }

                    if (empty(array_filter($rowCells, fn ($v) => $v !== ''))) continue;

                    if ($isFirstRow) {
                        $isFirstRow = false;
                        $lowered = array_map(fn ($v) => strtolower(trim((string) $v)), $rowCells);
                        if (collect($lowered)->contains(fn ($v) => str_contains($v, 'desc') || str_contains($v, 'item') || str_contains($v, 'product') || str_contains($v, 'head'))) {
                            foreach ($lowered as $idx => $colName) {
                                if (str_contains($colName, 'head') && str_contains($colName, 'desc')) {
                                    $colMap['head_description'] = $idx;
                                } elseif (str_contains($colName, 'head') || str_contains($colName, 'account')) {
                                    $colMap['head_of_account'] = $idx;
                                } elseif (str_contains($colName, 'desc') || str_contains($colName, 'item') || str_contains($colName, 'product')) {
                                    $colMap['description'] = $idx;
                                } elseif ($colName === 'qty' || str_contains($colName, 'quantity')) {
                                    $colMap['quantity'] = $idx;
                                } elseif (str_contains($colName, 'unit') || str_contains($colName, 'uom')) {
                                    $colMap['unit'] = $idx;
                                } elseif (str_contains($colName, 'price') || str_contains($colName, 'rate')) {
                                    $colMap['price'] = $idx;
                                } elseif ($colName !== '') {
                                    $errors[] = "Unsupported column header '{$rowCells[$idx]}' in Excel file. Allowed columns: Description, Head of Account, Head Description, Qty, Rate, Unit.";
                                }
                            }
                            continue;
                        }
                    }

                    if (count($rowCells) > 6) {
                        $errors[] = "Row {$rowNum}: Column mismatch — Product Excel accepts at most 6 columns (found " . count($rowCells) . ").";
                        continue;
                    }

                    if (!empty($colMap)) {
                        $desc = trim((string) ($rowCells[$colMap['description'] ?? 0] ?? ''));
                        if ($desc === '') continue;
                        $items[] = [
                            'description' => $desc,
                            'head_of_account' => trim((string) ($rowCells[$colMap['head_of_account'] ?? -1] ?? '')) ?: null,
                            'head_description' => trim((string) ($rowCells[$colMap['head_description'] ?? -1] ?? '')) ?: null,
                            'quantity' => isset($colMap['quantity']) && is_numeric(str_replace(',', '', $rowCells[$colMap['quantity']] ?? '1')) ? max(0.01, (float) str_replace(',', '', $rowCells[$colMap['quantity']])) : 1,
                            'unit' => trim((string) ($rowCells[$colMap['unit'] ?? -1] ?? '')) ?: $defaultUnit,
                            'default_price' => isset($colMap['price']) ? $this->parsePrice($rowCells[$colMap['price']] ?? 0, $rowNum, $errors) : 0,
                        ];
                    } else {
                        $parsed = $this->mapProductLineParts($rowCells, $defaultUnit, $rowNum, $errors);
                        if ($parsed) {
                            $items[] = $parsed;
                        }
                    }
                }
            }
        }
        $zip->close();
        return $items;
    }
}
