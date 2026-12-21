<?php

use App\Http\Controllers\AdvancePaymentController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentBillingLedgerController;
use App\Http\Controllers\DepartmentBudgetAllocationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EpadController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TenderController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TenderSalesPurchaseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Departments Management
    Route::get('/departments/{department}/report', [DepartmentController::class, 'exportReport'])->name('departments.report');
    Route::resource('departments', DepartmentController::class);

    // Head-wise Budget Allocations Bulk Delete
    Route::delete('/departments/{department}/budget-heads/bulk-destroy', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'bulkDestroy'])->name('departments.budget-heads.bulk-destroy');

    // Department Budget Allocations & Imports
    Route::get('/department-budget-allocations', [DepartmentBudgetAllocationController::class, 'index'])->name('department-budgets.index');
    Route::get('/department-budget-allocations/bulk-import', [DepartmentBudgetAllocationController::class, 'bulkImport'])->name('department-budgets.bulk-import');
    Route::post('/department-budget-allocations/bulk-import', [DepartmentBudgetAllocationController::class, 'storeBulkImport'])->name('department-budgets.bulk-import.store');
    Route::post('/department-budget-allocations/parse-excel', [DepartmentBudgetAllocationController::class, 'parseExcel'])->name('department-budgets.parse-excel');
    Route::post('/departments/{department}/quarterly-import', [DepartmentBudgetAllocationController::class, 'storeDepartmentQuarterImport'])->name('departments.quarterly-import.store');
    Route::get('/department-budget-allocations/individual-import', [DepartmentBudgetAllocationController::class, 'individualImport'])->name('department-budgets.individual-import');
    Route::post('/department-budget-allocations/individual-import', [DepartmentBudgetAllocationController::class, 'storeIndividualImport'])->name('department-budgets.individual-import.store');
    Route::get('/department-budget-allocations/{department}/edit', [DepartmentBudgetAllocationController::class, 'edit'])->name('department-budgets.edit');
    Route::put('/department-budget-allocations/{department}', [DepartmentBudgetAllocationController::class, 'update'])->name('department-budgets.update');
    Route::get('/budget-releases', [\App\Http\Controllers\BudgetReleaseController::class, 'index'])->name('releases.index');
    Route::post('/budget-releases', [\App\Http\Controllers\BudgetReleaseController::class, 'store'])->name('releases.store');
    Route::post('/departments/{department}/releases', [\App\Http\Controllers\BudgetReleaseController::class, 'store'])->name('departments.releases.store');
    Route::delete('/releases/{release}', [\App\Http\Controllers\BudgetReleaseController::class, 'destroy'])->name('releases.destroy');

    // Head-wise Budget Allocations (Detail Object Desc)
    Route::get('/departments/{department}/budget-heads', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'index'])->name('departments.budget-heads.index');
    Route::post('/departments/{department}/budget-heads', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'store'])->name('departments.budget-heads.store');
    Route::put('/budget-heads/{budgetHead}', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'update'])->name('budget-heads.update');
    Route::get('/budget-heads/{budgetHead}', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'show'])->name('budget-heads.show');
    Route::delete('/budget-heads/{budgetHead}', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'destroy'])->name('budget-heads.destroy');

    // Admin Tender Management & Reporting (Create, Reports & Pipeline before {tender})
    Route::get('/tenders/reports', [TenderController::class, 'reports'])->name('tenders.reports');
    Route::get('/tenders/reports/export', [TenderController::class, 'exportReports'])->name('tenders.reports.export');
    Route::get('/tenders/pipeline', [TenderController::class, 'pipeline'])->name('tenders.pipeline');
    Route::get('/tenders/create', [TenderController::class, 'create'])->name('tenders.create');
    Route::post('/tenders', [TenderController::class, 'store'])->name('tenders.store');
    Route::get('/tenders/{tender}/bidding-prep', [TenderController::class, 'biddingPrep'])->name('tenders.bidding-prep');
    Route::post('/tenders/{tender}/bidding-prep', [TenderController::class, 'saveBiddingPrep'])->name('tenders.bidding-prep.store');
    Route::get('/tenders/{tender}/award-documents', [TenderController::class, 'awardDocuments'])->name('tenders.award-documents');
    Route::post('/tenders/{tender}/award-documents/loi', [TenderController::class, 'saveLoi'])->name('tenders.award-documents.loi');
    Route::post('/tenders/{tender}/award-documents/performance-security', [TenderController::class, 'saveAwardPerformanceSecurity'])->name('tenders.award-documents.ps');
    Route::post('/tenders/{tender}/award-documents/award-letter', [TenderController::class, 'saveAwardLetter'])->name('tenders.award-documents.award');
    Route::post('/tenders/{tender}/award-documents/contract', [TenderController::class, 'saveContractDetails'])->name('tenders.award-documents.contract');
    Route::get('/tenders/{tender}/award-documents/print/{tab}', [TenderController::class, 'printAwardDocument'])->name('tenders.award-documents.print');
    Route::patch('/tenders/{tender}/invoice-status', [TenderController::class, 'updateInvoiceStatus'])->name('tenders.invoice-status');
    Route::post('/tenders/{tender}/interest-status', [TenderController::class, 'updateInterestStatus'])->name('tenders.interest-status');
    Route::get('/tenders/{tender}/edit', [TenderController::class, 'edit'])->name('tenders.edit');
    Route::put('/tenders/{tender}', [TenderController::class, 'update'])->name('tenders.update');
    Route::post('/tenders/{tender}/stage-status', [TenderController::class, 'updateStageStatus'])->name('tenders.stage-status');
    Route::post('/tenders/{tender}/post-award-documents', [TenderController::class, 'updatePostAwardDocuments'])->name('tenders.post-award-documents');
    Route::post('/tenders/{tender}/financial-securities', [TenderController::class, 'updateFinancialSecurities'])->name('tenders.financial-securities');
    Route::post('/tenders/{tender}/release-bid-security', [TenderController::class, 'releaseBidSecurity'])->name('tenders.release-bid-security');
    Route::post('/tenders/{tender}/performance-security', [TenderController::class, 'updatePerformanceSecurity'])->name('tenders.performance-security');
    Route::post('/tenders/{tender}/descriptions', [TenderController::class, 'updateDescriptions'])->name('tenders.descriptions.update');
    Route::delete('/tenders/{tender}', [TenderController::class, 'destroy'])->name('tenders.destroy');
    Route::prefix('tender-sales-purchase')->name('tsp.')->middleware(['auth'])->group(function () {
        Route::get('/dashboard', [TenderSalesPurchaseController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard/export', [TenderSalesPurchaseController::class, 'exportDashboard'])->name('dashboard.export');

        // Vendors Quick Create
        Route::post('/vendors', [TenderSalesPurchaseController::class, 'storeVendor'])->name('vendors.store');

        // Screen 5.2 & 5.3: Purchases
        Route::get('/purchases', [TenderSalesPurchaseController::class, 'purchaseRegister'])->name('purchases.index');
        Route::get('/purchases/export', [TenderSalesPurchaseController::class, 'exportPurchases'])->name('purchases.export');
        Route::get('/purchases/create', [TenderSalesPurchaseController::class, 'createPurchase'])->name('purchases.create');
        Route::post('/purchases', [TenderSalesPurchaseController::class, 'storePurchase'])->name('purchases.store');
        Route::get('/purchases/{purchase}/edit', [TenderSalesPurchaseController::class, 'editPurchase'])->name('purchases.edit');
        Route::put('/purchases/{purchase}', [TenderSalesPurchaseController::class, 'updatePurchase'])->name('purchases.update');
        Route::delete('/purchases/{purchase}', [TenderSalesPurchaseController::class, 'destroyPurchase'])->name('purchases.destroy');

        // Screen 5.4, 5.5, 5.6: Sales & Invoices
        Route::get('/sales', [TenderSalesPurchaseController::class, 'salesRegister'])->name('sales.index');
        Route::get('/sales/export', [TenderSalesPurchaseController::class, 'exportSales'])->name('sales.export');
        Route::get('/sales/create', [TenderSalesPurchaseController::class, 'createSale'])->name('sales.create');
        Route::post('/sales', [TenderSalesPurchaseController::class, 'storeSale'])->name('sales.store');
        Route::get('/sales/{sale}', [TenderSalesPurchaseController::class, 'showSale'])->name('sales.show');
        Route::get('/sales/{sale}/export', [TenderSalesPurchaseController::class, 'exportSaleInvoice'])->name('sales.export-single');
        Route::get('/sales/{sale}/edit', [TenderSalesPurchaseController::class, 'editSale'])->name('sales.edit');
        Route::put('/sales/{sale}', [TenderSalesPurchaseController::class, 'updateSale'])->name('sales.update');
        Route::delete('/sales/{sale}', [TenderSalesPurchaseController::class, 'destroySale'])->name('sales.destroy');

        // Screen 5.7, 5.8, 5.9: Profitability, Analysis & Complete Report
        Route::get('/profitability', [TenderSalesPurchaseController::class, 'profitability'])->name('profitability');
        Route::get('/profitability/export', [TenderSalesPurchaseController::class, 'exportProfitability'])->name('profitability.export');
        Route::get('/analysis', [TenderSalesPurchaseController::class, 'analysis'])->name('analysis');
        Route::get('/analysis/export', [TenderSalesPurchaseController::class, 'exportAnalysis'])->name('analysis.export');
        Route::get('/complete-report', [TenderSalesPurchaseController::class, 'completeReport'])->name('complete-report');
        Route::get('/complete-report/export', [TenderSalesPurchaseController::class, 'exportCompleteReport'])->name('complete-report.export');
    });

    // ePads 2.0 Module (Dedicated & Completely Separate)
    Route::get('/epads', [EpadController::class, 'index'])->name('epads.index');
    Route::get('/epads/create', [EpadController::class, 'create'])->name('epads.create');
    Route::post('/epads', [EpadController::class, 'store'])->name('epads.store');
    Route::get('/epads/reports', [EpadController::class, 'reports'])->name('epads.reports');
    Route::get('/epads/reports/export', [EpadController::class, 'exportReports'])->name('epads.reports.export');
    Route::get('/epads/export', [EpadController::class, 'exportReports'])->name('epads.export');
    Route::get('/epads/{epad}', [EpadController::class, 'show'])->name('epads.show');
    Route::get('/epads/{epad}/edit', [EpadController::class, 'edit'])->name('epads.edit');
    Route::put('/epads/{epad}', [EpadController::class, 'update'])->name('epads.update');
    Route::patch('/epads/{epad}/ref', [EpadController::class, 'updateRef'])->name('epads.update-ref');
    Route::patch('/epads/{epad}/status', [EpadController::class, 'updateStatus'])->name('epads.update-status');
    Route::get('/epads/{epad}/download-loi', [EpadController::class, 'downloadLoi'])->name('epads.download-loi');
    Route::get('/epads/{epad}/attachments/{attachment}/view', [EpadController::class, 'viewAttachment'])->name('epads.attachments.view');
    Route::get('/epads/{epad}/attachments/{attachment}/download', [EpadController::class, 'downloadAttachment'])->name('epads.attachments.download');
    Route::delete('/epads/{epad}/attachments/{attachment}', [EpadController::class, 'destroyAttachment'])->name('epads.attachments.destroy');
    Route::delete('/epads/{epad}', [EpadController::class, 'destroy'])->name('epads.destroy');

    // Bids
    Route::post('/tenders/{tender}/bid', [BidController::class, 'store'])->name('bids.store');
    Route::get('/my-bids', [BidController::class, 'myBids'])->name('bids.my');
    Route::patch('/bids/{bid}/status', [BidController::class, 'updateStatus'])->name('bids.status');

    // Evaluations
    Route::post('/bids/{bid}/evaluate', [EvaluationController::class, 'store'])->name('evaluations.store');

    // Billing & Invoice Generation System
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/ready-to-print', [BillController::class, 'readyToPrint'])->name('bills.ready-to-print');
    Route::get('/bills/bulk-print', [BillController::class, 'bulkPrint'])->name('bills.bulk-print');
    Route::post('/bills/save-studio-settings', [BillController::class, 'saveStudioSettings'])->name('bills.save-studio-settings');
    Route::post('/bills/{bill}/mark-printed', [BillController::class, 'markPrinted'])->name('bills.mark-printed');
    Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::get('/bills/create-pol', [BillController::class, 'createPol'])->name('bills.create-pol');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::get('/bills/daily-report', [BillController::class, 'dailyReport'])->name('bills.daily-report');
    Route::get('/bills/daily-report/export', [BillController::class, 'exportDailyReport'])->name('bills.daily-report.export');
    Route::post('/bills/{bill}/quick-update-dispatch', [BillController::class, 'quickUpdateDispatch'])->name('bills.quick-update-dispatch');
    Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
    Route::get('/bills/{bill}/edit', [BillController::class, 'edit'])->name('bills.edit');
    Route::put('/bills/{bill}', [BillController::class, 'update'])->name('bills.update');
    Route::delete('/bills/{bill}', [BillController::class, 'destroy'])->name('bills.destroy');
    Route::get('/bills/{bill}/print', [BillController::class, 'print'])->name('bills.print');
    Route::get('/bills/{bill}/sales-tax-invoice', [BillController::class, 'salesTaxInvoice'])->name('bills.sales-tax-invoice');
    Route::get('/bills/{bill}/sindh-sales-tax-invoice', [BillController::class, 'sindhSalesTaxInvoice'])->name('bills.sindh-sales-tax-invoice');
    Route::get('/bills/{bill}/delivery-challan', [BillController::class, 'deliveryChallan'])->name('bills.delivery-challan');
    Route::get('/bills/{bill}/bill-cash-memo', [BillController::class, 'billCashMemo'])->name('bills.bill-cash-memo');
    Route::get('/bills/{bill}/work-completion-certificate', [BillController::class, 'workCompletionCertificate'])->name('bills.work-completion-certificate');
    Route::get('/bills/{bill}/quotation/{vendor_num?}', [BillController::class, 'quotation'])->name('bills.quotation');
    Route::get('/bills/{bill}/preview-document', [BillController::class, 'previewDocument'])->name('bills.preview-document');
    Route::get('/bills/{bill}/comparative-statement', [BillController::class, 'comparativeStatement'])->name('bills.comparative-statement');
    Route::get('/bills/{bill}/invoice-design/{template?}', [BillController::class, 'invoiceDesign'])->name('bills.invoice-design');
    Route::patch('/bills/{bill}/status', [BillController::class, 'updateStatus'])->name('bills.status');

    // Al-Mahran Daily Fuel Rates & Excel/CSV Importer
    Route::get('/fuel-rates', [\App\Http\Controllers\FuelRateController::class, 'index'])->name('fuel-rates.index');
    Route::get('/fuel-rates/holidays', [\App\Http\Controllers\FuelRateController::class, 'holidays'])->name('fuel-rates.holidays');
    Route::post('/fuel-rates/holidays', [\App\Http\Controllers\FuelRateController::class, 'storeHoliday'])->name('fuel-rates.holidays.store');
    Route::delete('/fuel-rates/holidays/{fuelRate}', [\App\Http\Controllers\FuelRateController::class, 'destroyHoliday'])->name('fuel-rates.holidays.destroy');
    Route::get('/fuel-rates/settings', [\App\Http\Controllers\FuelRateController::class, 'settings'])->name('fuel-rates.settings');
    Route::post('/fuel-rates/settings', [\App\Http\Controllers\FuelRateController::class, 'saveSettings'])->name('fuel-rates.settings.save');
    Route::get('/fuel-rates/export', [\App\Http\Controllers\FuelRateController::class, 'exportRates'])->name('fuel-rates.export');
    Route::get('/fuel-rates/reports', [\App\Http\Controllers\FuelRateController::class, 'reportsJson'])->name('fuel-rates.reports');
    Route::post('/fuel-rates/import/undo', [\App\Http\Controllers\FuelRateController::class, 'undoImport'])->name('fuel-rates.import.undo');
    Route::get('/fuel-rates/lookup', [\App\Http\Controllers\FuelRateController::class, 'lookup'])->name('fuel-rates.lookup');
    Route::get('/fuel-rates/sample', [\App\Http\Controllers\FuelRateController::class, 'sampleDownload'])->name('fuel-rates.sample');
    Route::post('/fuel-rates', [\App\Http\Controllers\FuelRateController::class, 'store'])->name('fuel-rates.store');
    Route::put('/fuel-rates/{fuelRate}', [\App\Http\Controllers\FuelRateController::class, 'update'])->name('fuel-rates.update');
    Route::delete('/fuel-rates/{fuelRate}', [\App\Http\Controllers\FuelRateController::class, 'destroy'])->name('fuel-rates.destroy');
    Route::post('/fuel-rates/import/parse', [\App\Http\Controllers\FuelRateController::class, 'parseImport'])->name('fuel-rates.import.parse');
    Route::post('/fuel-rates/import/confirm', [\App\Http\Controllers\FuelRateController::class, 'confirmImport'])->name('fuel-rates.import.confirm');
    Route::post('/fuel-rates/import/cancel', [\App\Http\Controllers\FuelRateController::class, 'cancelImport'])->name('fuel-rates.import.cancel');

    // Cheques & Deductions Management (Two-Sheet Module)
    Route::get('/cheques', [\App\Http\Controllers\ChequeController::class, 'index'])->name('cheques.index');
    Route::get('/cheques/create', [\App\Http\Controllers\ChequeController::class, 'create'])->name('cheques.create');
    Route::post('/cheques', [\App\Http\Controllers\ChequeController::class, 'store'])->name('cheques.store');
    Route::get('/cheques/edit', [\App\Http\Controllers\ChequeController::class, 'edit'])->name('cheques.edit');
    Route::get('/cheques/list', [\App\Http\Controllers\ChequeController::class, 'recordsList'])->name('cheques.list');
    Route::get('/cheques/list/export', [\App\Http\Controllers\ChequeController::class, 'exportList'])->name('cheques.list.export');
    Route::get('/cheques/backup', [\App\Http\Controllers\ChequeController::class, 'backupData'])->name('cheques.backup');
    Route::post('/cheques/backup/create', [\App\Http\Controllers\ChequeController::class, 'createBackup'])->name('cheques.backup.create');
    Route::get('/cheques/backup/download/{filename}', [\App\Http\Controllers\ChequeController::class, 'downloadBackup'])->name('cheques.backup.download');
    Route::post('/cheques/backup/restore', [\App\Http\Controllers\ChequeController::class, 'restoreBackup'])->name('cheques.backup.restore');
    Route::post('/cheques/backup/settings', [\App\Http\Controllers\ChequeController::class, 'saveBackupSettings'])->name('cheques.backup.settings');
    Route::delete('/cheques/backup/{filename}', [\App\Http\Controllers\ChequeController::class, 'deleteBackup'])->name('cheques.backup.destroy');
    Route::get('/cheques/template', [\App\Http\Controllers\ChequeController::class, 'downloadTemplate'])->name('cheques.template');
    Route::post('/cheques/import-sheet', [\App\Http\Controllers\ChequeController::class, 'parseImportSheet'])->name('cheques.import-sheet');
    Route::get('/cheques/advance-summary', [\App\Http\Controllers\ChequeController::class, 'advanceByDeptJson'])->name('cheques.advance-summary');
    Route::get('/cheques/reports/details', [\App\Http\Controllers\ChequeController::class, 'detailsReport'])->name('cheques.reports.details');
    Route::get('/cheques/reports/details/export', [\App\Http\Controllers\ChequeController::class, 'exportDetailsReport'])->name('cheques.reports.details.export');
    Route::get('/cheques/reports/summary', [\App\Http\Controllers\ChequeController::class, 'summaryReport'])->name('cheques.reports.summary');
    Route::get('/cheques/reports/summary/export', [\App\Http\Controllers\ChequeController::class, 'exportSummaryReport'])->name('cheques.reports.summary.export');
    Route::get('/cheques/{batch}/edit', [\App\Http\Controllers\ChequeController::class, 'edit'])->name('cheques.batch.edit');
    Route::put('/cheques/{batch}', [\App\Http\Controllers\ChequeController::class, 'update'])->name('cheques.batch.update');
    Route::delete('/cheques/batches/{batch}', [\App\Http\Controllers\ChequeController::class, 'destroyBatch'])->name('cheques.batch.destroy');
    Route::delete('/cheques/{cheque}', [\App\Http\Controllers\ChequeController::class, 'destroy'])->name('cheques.destroy');

    // Products Catalog & Bill Import System
    Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/export', [\App\Http\Controllers\ProductController::class, 'export'])->name('products.export');
    Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
    Route::post('/products/import', [\App\Http\Controllers\ProductController::class, 'import'])->name('products.import');
    Route::get('/products/sample-csv', [\App\Http\Controllers\ProductController::class, 'sampleCsv'])->name('products.sample-csv');
    Route::get('/products/sample-excel', [\App\Http\Controllers\ProductController::class, 'sampleExcel'])->name('products.sample-excel');
    Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/product-categories', [\App\Http\Controllers\ProductController::class, 'storeCategory'])->name('product-categories.store');

    // Department Billing Ledger
    Route::get('/department-billing-ledger', [DepartmentBillingLedgerController::class, 'index'])->name('department-billing-ledger.index');
    Route::get('/department-billing-ledger/export', [DepartmentBillingLedgerController::class, 'export'])->name('department-billing-ledger.export');
    Route::get('/department-billing-ledger/sample-excel', [DepartmentBillingLedgerController::class, 'sampleExcel'])->name('department-billing-ledger.sample-excel');
    Route::post('/department-billing-ledger/parse-excel', [DepartmentBillingLedgerController::class, 'parseExcel'])->name('department-billing-ledger.parse-excel');
    Route::post('/department-billing-ledger/bulk-import', [DepartmentBillingLedgerController::class, 'storeBulkImport'])->name('department-billing-ledger.bulk-import.store');
    Route::put('/department-billing-ledger/{sourceType}/{sourceId}', [DepartmentBillingLedgerController::class, 'updateEntry'])->name('department-billing-ledger.update');
    Route::delete('/department-billing-ledger/{sourceType}/{sourceId}', [DepartmentBillingLedgerController::class, 'destroyEntry'])->name('department-billing-ledger.destroy');

    // Companies & Supplier Setup & Letterhead Management
    Route::get('/companies/export', [\App\Http\Controllers\CompanyController::class, 'exportReport'])->name('companies.export');
    Route::get('/companies/export-pdf', [\App\Http\Controllers\CompanyController::class, 'exportPdf'])->name('companies.export-pdf');
    Route::get('/companies/invoice-gallery', [\App\Http\Controllers\CompanyController::class, 'invoiceGallery'])->name('companies.invoice-gallery');
    Route::post('/companies/assign-template', [\App\Http\Controllers\CompanyController::class, 'assignTemplate'])->name('companies.assign-template');
    Route::get('/companies/letterheads', [\App\Http\Controllers\CompanyController::class, 'allLetterheads'])->name('companies.letterheads');
    Route::get('/companies/{company}/letterhead', [\App\Http\Controllers\CompanyController::class, 'letterhead'])->name('companies.letterhead');
    Route::post('/companies/{company}/letterhead', [\App\Http\Controllers\CompanyController::class, 'updateLetterhead'])->name('companies.letterhead.update');
    Route::post('/companies/{company}/letterhead/remove-image', [\App\Http\Controllers\CompanyController::class, 'removeLetterheadImage'])->name('companies.letterhead.remove-image');
    Route::resource('companies', \App\Http\Controllers\CompanyController::class);
    Route::patch('/companies/{company}/set-default', [\App\Http\Controllers\CompanyController::class, 'setDefault'])->name('companies.set-default');

    // Invoice Number Management (Bill & Serial Number Management)
    Route::get('/bill-serials', [\App\Http\Controllers\BillSerialNumberController::class, 'index'])->name('bill-serials.index');
    Route::get('/bill-serials/company-stats', [\App\Http\Controllers\BillSerialNumberController::class, 'companyStats'])->name('bill-serials.company-stats');
    Route::post('/bill-serials/parse', [\App\Http\Controllers\BillSerialNumberController::class, 'parse'])->name('bill-serials.parse');
    Route::post('/bill-serials', [\App\Http\Controllers\BillSerialNumberController::class, 'store'])->name('bill-serials.store');
    Route::get('/bill-serials/export', [\App\Http\Controllers\BillSerialNumberController::class, 'export'])->name('bill-serials.export');
    Route::delete('/bill-serials/{billSerialNumber}', [\App\Http\Controllers\BillSerialNumberController::class, 'destroy'])->name('bill-serials.destroy');

    // User & Role Management
    Route::get('/roles', [\App\Http\Controllers\UserController::class, 'roles'])->name('roles.index');
    Route::post('/roles/permissions', [\App\Http\Controllers\UserController::class, 'updateRolePermissions'])->name('roles.update-permissions');
    Route::resource('users', \App\Http\Controllers\UserController::class);

    // Audit Trail & Activity Logs ("Kis ne konsa kaam kiya hai")
    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::post('/activity-logs/purge', [\App\Http\Controllers\ActivityLogController::class, 'purge'])->name('activity-logs.purge');

    // Reports & Analytics Hub & Master Data Management
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/master-data', [\App\Http\Controllers\ReportController::class, 'masterData'])->name('reports.master-data');
    Route::get('/reports/master-data/export', [\App\Http\Controllers\ReportController::class, 'exportMasterData'])->name('reports.master-data.export');

    // Finance, Cashbook & Bank Accounts
    Route::get('/finance', [\App\Http\Controllers\FinanceController::class, 'index'])->name('finance.index');
    Route::get('/finance/cashbook', [\App\Http\Controllers\FinanceController::class, 'cashbook'])->name('finance.cashbook');
    Route::post('/finance/transfer', [\App\Http\Controllers\FinanceController::class, 'transfer'])->name('finance.transfer');

    // Bank Accounts & Vaults (Bank Accounts Details)
    Route::get('/banks', [\App\Http\Controllers\BankAccountController::class, 'index'])->name('banks.index');
    Route::post('/banks/unlock-balance', [\App\Http\Controllers\BankAccountController::class, 'unlockBalance'])->name('banks.unlock');
    Route::post('/banks/lock-balance', [\App\Http\Controllers\BankAccountController::class, 'lockBalance'])->name('banks.lock');
    Route::get('/banks/manage', [\App\Http\Controllers\BankAccountController::class, 'manage'])->name('banks.manage');
    Route::get('/banks/transactions', [\App\Http\Controllers\BankAccountController::class, 'transactions'])->name('banks.transactions');
    Route::post('/banks/transactions', [\App\Http\Controllers\BankAccountController::class, 'storeTransaction'])->name('banks.transactions.store');
    Route::post('/banks/transfer', [\App\Http\Controllers\BankAccountController::class, 'transferFunds'])->name('banks.transfer');
    Route::get('/banks/reports', [\App\Http\Controllers\BankAccountController::class, 'reports'])->name('banks.reports');
    Route::get('/banks/reports/export', [\App\Http\Controllers\BankAccountController::class, 'exportReport'])->name('banks.reports.export');
    Route::get('/banks/security', [\App\Http\Controllers\BankAccountController::class, 'security'])->name('banks.security');
    Route::get('/banks/audit-logs', [\App\Http\Controllers\BankAccountController::class, 'auditLogs'])->name('banks.audit-logs');
    Route::post('/banks', [\App\Http\Controllers\BankAccountController::class, 'store'])->name('banks.store');
    Route::get('/banks/{bank}/statement', [\App\Http\Controllers\BankAccountController::class, 'statement'])->name('banks.statement');
    Route::put('/banks/{bank}', [\App\Http\Controllers\BankAccountController::class, 'update'])->name('banks.update');
    Route::delete('/banks/{bank}', [\App\Http\Controllers\BankAccountController::class, 'destroy'])->name('banks.destroy');

    // Expenses & Vouchers
    Route::get('/expenses/categories', [\App\Http\Controllers\ExpenseController::class, 'categories'])->name('expenses.categories');
    Route::post('/expenses/categories', [\App\Http\Controllers\ExpenseController::class, 'storeCategory'])->name('expenses.categories.store');
    Route::delete('/expenses/categories/{category}', [\App\Http\Controllers\ExpenseController::class, 'destroyCategory'])->name('expenses.categories.destroy');
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class);

    // Expenses Module (Integrated 5-category Expense Management, Reminders, Cost Center & Cash Flow)
    Route::prefix('expenses-module')->name('expenses.module.')->middleware('permission:finance.expenses')->group(function () {
        Route::get('/', [\App\Http\Controllers\ExpenseModuleController::class, 'dashboard'])->name('dashboard');
        Route::get('/reminders', [\App\Http\Controllers\ExpenseModuleController::class, 'reminders'])->name('reminders');
        Route::get('/reminders/{expense}', [\App\Http\Controllers\ExpenseModuleController::class, 'showReminder'])->name('reminders.show');
        Route::post('/reminders/{expense}/action', [\App\Http\Controllers\ExpenseModuleController::class, 'reminderAction'])->name('reminders.action');

        // Dynamic Cost Center Summary & Expenditure / Cash Flow Tracker (must precede /{category})
        Route::get('/cost-center-summary', [\App\Http\Controllers\ExpenseModuleController::class, 'costCenterSummary'])->name('cost-center-summary');
        Route::get('/cost-center-summary/print', [\App\Http\Controllers\ExpenseModuleController::class, 'costCenterPrint'])->name('cost-center-summary.print');
        Route::get('/cost-center-summary/export', [\App\Http\Controllers\ExpenseModuleController::class, 'costCenterExport'])->name('cost-center-summary.export');

        Route::get('/cash-flow', [\App\Http\Controllers\ExpenseModuleController::class, 'cashFlowTracker'])->name('cash-flow');
        Route::post('/cash-flow/credit', [\App\Http\Controllers\ExpenseModuleController::class, 'storeCashFlowCredit'])->name('cash-flow.credit');
        Route::get('/cash-flow/print', [\App\Http\Controllers\ExpenseModuleController::class, 'cashFlowPrint'])->name('cash-flow.print');
        Route::get('/cash-flow/export', [\App\Http\Controllers\ExpenseModuleController::class, 'cashFlowExport'])->name('cash-flow.export');

        Route::get('/{category}/form-id', [\App\Http\Controllers\ExpenseModuleController::class, 'formId'])->name('form-id');
        Route::get('/{category}/export', [\App\Http\Controllers\ExpenseModuleController::class, 'export'])->name('export');
        Route::get('/{category}/print', [\App\Http\Controllers\ExpenseModuleController::class, 'printList'])->name('print-list');
        Route::post('/{category}/settings', [\App\Http\Controllers\ExpenseModuleController::class, 'saveSettings'])->name('settings');
        Route::get('/{category}', [\App\Http\Controllers\ExpenseModuleController::class, 'category'])->name('category');
        Route::post('/{category}', [\App\Http\Controllers\ExpenseModuleController::class, 'store'])->name('store');
        Route::get('/{category}/{expense}', [\App\Http\Controllers\ExpenseModuleController::class, 'show'])->name('show');
        Route::get('/{category}/{expense}/edit', [\App\Http\Controllers\ExpenseModuleController::class, 'edit'])->name('edit');
        Route::get('/{category}/{expense}/attachment', [\App\Http\Controllers\ExpenseModuleController::class, 'attachment'])->name('attachment');
        Route::post('/{category}/{expense}/attachment', [\App\Http\Controllers\ExpenseModuleController::class, 'uploadAttachment'])->name('attachment.upload');
        Route::get('/{category}/{expense}/print', [\App\Http\Controllers\ExpenseModuleController::class, 'printVoucher'])->name('print');
        Route::post('/{category}/{expense}/freeze', [\App\Http\Controllers\ExpenseModuleController::class, 'toggleFreeze'])->name('freeze');
        Route::post('/{category}/{expense}/cancel', [\App\Http\Controllers\ExpenseModuleController::class, 'cancelRecord'])->name('cancel');
        Route::put('/{category}/{expense}', [\App\Http\Controllers\ExpenseModuleController::class, 'update'])->name('update');
        Route::delete('/{category}/{expense}', [\App\Http\Controllers\ExpenseModuleController::class, 'destroy'])->name('destroy');
    });

    // System Notifications Center
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/clear-read', [\App\Http\Controllers\NotificationController::class, 'clearRead'])->name('notifications.clear-read');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/api/notifications/feed', [\App\Http\Controllers\NotificationController::class, 'apiFeed'])->name('notifications.api.feed');

    // Advance Payment Management Module
    Route::prefix('advance-payment')->name('advance-payments.')->group(function () {
        Route::get('/dashboard', [AdvancePaymentController::class, 'dashboard'])->name('dashboard');

        // Advance Register + New / Edit / Details / Bulk Import / Export
        Route::get('/register', [AdvancePaymentController::class, 'register'])->name('register');
        Route::get('/register/create', [AdvancePaymentController::class, 'createRegister'])->name('register.create');
        Route::post('/register', [AdvancePaymentController::class, 'store'])->name('register.store');
        Route::get('/register/bulk-import', [AdvancePaymentController::class, 'bulkImportForm'])->name('bulk-import');
        Route::post('/register/bulk-import', [AdvancePaymentController::class, 'bulkImportStore'])->name('bulk-import.store');
        Route::get('/register/sample-template', [AdvancePaymentController::class, 'downloadImportTemplate'])->name('bulk-import.template');
        Route::get('/register/export', [AdvancePaymentController::class, 'exportRegister'])->name('register.export');

        Route::get('/transactions/{transaction}', [AdvancePaymentController::class, 'showTransaction'])->name('transactions.show');
        Route::get('/transactions/{transaction}/print', [AdvancePaymentController::class, 'printTransaction'])->name('transactions.print');
        Route::get('/transactions/{transaction}/edit', [AdvancePaymentController::class, 'editTransaction'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [AdvancePaymentController::class, 'update'])->name('transactions.update');
        Route::delete('/transactions/{transaction}', [AdvancePaymentController::class, 'destroy'])->name('transactions.destroy');

        // Customer Statement (Ledger)
        Route::get('/ledger', [AdvancePaymentController::class, 'ledger'])->name('ledger');
        Route::post('/ledger', [AdvancePaymentController::class, 'storeLedger'])->name('ledger.store');
        Route::get('/ledger/print', [AdvancePaymentController::class, 'printLedger'])->name('ledger.print');
        Route::get('/ledger/export', [AdvancePaymentController::class, 'exportLedger'])->name('ledger.export');

        // Receive Payment (List, New, Edit, Receipt View, Export)
        Route::get('/receive-payment', [AdvancePaymentController::class, 'receivePayment'])->name('receive-payment');
        Route::get('/receive-payment/create', [AdvancePaymentController::class, 'createPayment'])->name('receive-payment.create');
        Route::post('/receive-payment', [AdvancePaymentController::class, 'storePayment'])->name('receive-payment.store');
        Route::get('/receive-payment/export', [AdvancePaymentController::class, 'exportReceivePayments'])->name('receive-payment.export');
        Route::get('/receive-payment/{transaction}', [AdvancePaymentController::class, 'showPaymentReceipt'])->name('receive-payment.show');
        Route::get('/receive-payment/{transaction}/print', [AdvancePaymentController::class, 'printPaymentReceipt'])->name('receive-payment.print');
        Route::get('/receive-payment/{transaction}/edit', [AdvancePaymentController::class, 'editPayment'])->name('receive-payment.edit');
        Route::put('/receive-payment/{transaction}', [AdvancePaymentController::class, 'updatePayment'])->name('receive-payment.update');
        Route::delete('/receive-payment/{transaction}', [AdvancePaymentController::class, 'destroyPayment'])->name('receive-payment.destroy');

        // Transaction History + Exports + Detail Modals
        Route::get('/transaction-history', [AdvancePaymentController::class, 'history'])->name('history');
        Route::get('/transaction-history/export', [AdvancePaymentController::class, 'exportHistory'])->name('history.export');
        Route::get('/transaction-history/{transaction}/details', [AdvancePaymentController::class, 'historyDetailJson'])->name('history.details');
    });

    // To-Do List & Task Management
    Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
    Route::get('/todos/create', [TodoController::class, 'create'])->name('todos.create');
    Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
    Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])->name('todos.edit');
    Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
    Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggleComplete'])->name('todos.toggle');
    Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public tender browsing
Route::get('/tenders', [TenderController::class, 'index'])->name('tenders.index');
Route::get('/tenders/{tender}/download-document', [TenderController::class, 'downloadDocument'])->name('tenders.download-document');
Route::get('/tenders/{tender}', [TenderController::class, 'show'])->name('tenders.show');

require __DIR__.'/auth.php';
