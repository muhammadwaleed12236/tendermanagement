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
    Route::get('/auth/session-status', fn () => response()->json(['active' => true]))->name('auth.session-status');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/weather', [DashboardController::class, 'liveWeather'])->name('dashboard.weather');

    // Departments & Budget Management
    Route::middleware(['permission:departments.view|departments.manage'])->group(function () {
        Route::get('/departments/{department}/report', [DepartmentController::class, 'exportReport'])->name('departments.report');
        Route::resource('departments', DepartmentController::class);
        Route::get('/department-budget-allocations', [DepartmentBudgetAllocationController::class, 'index'])->name('department-budgets.index');
        Route::get('/budget-releases', [\App\Http\Controllers\BudgetReleaseController::class, 'index'])->name('releases.index');
        Route::get('/departments/{department}/budget-heads', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'index'])->name('departments.budget-heads.index');
        Route::get('/budget-heads/{budgetHead}', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'show'])->name('budget-heads.show');
    });
    Route::middleware(['permission:departments.manage'])->group(function () {
        Route::delete('/departments/{department}/budget-heads/bulk-destroy', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'bulkDestroy'])->name('departments.budget-heads.bulk-destroy');
        Route::post('/departments/bulk-delete', [DepartmentController::class, 'bulkDestroy'])->name('departments.bulk-destroy');
        Route::get('/department-budget-allocations/bulk-import', [DepartmentBudgetAllocationController::class, 'bulkImport'])->name('department-budgets.bulk-import');
        Route::post('/department-budget-allocations/bulk-import', [DepartmentBudgetAllocationController::class, 'storeBulkImport'])->name('department-budgets.bulk-import.store');
        Route::post('/department-budget-allocations/parse-excel', [DepartmentBudgetAllocationController::class, 'parseExcel'])->name('department-budgets.parse-excel');
        Route::post('/departments/{department}/quarterly-import', [DepartmentBudgetAllocationController::class, 'storeDepartmentQuarterImport'])->name('departments.quarterly-import.store');
        Route::get('/department-budget-allocations/individual-import', [DepartmentBudgetAllocationController::class, 'individualImport'])->name('department-budgets.individual-import');
        Route::post('/department-budget-allocations/individual-import', [DepartmentBudgetAllocationController::class, 'storeIndividualImport'])->name('department-budgets.individual-import.store');
        Route::get('/department-budget-allocations/{department}/edit', [DepartmentBudgetAllocationController::class, 'edit'])->name('department-budgets.edit');
        Route::put('/department-budget-allocations/{department}', [DepartmentBudgetAllocationController::class, 'update'])->name('department-budgets.update');
        Route::post('/budget-releases', [\App\Http\Controllers\BudgetReleaseController::class, 'store'])->name('releases.store');
        Route::post('/departments/{department}/releases', [\App\Http\Controllers\BudgetReleaseController::class, 'store'])->name('departments.releases.store');
        Route::post('/releases/bulk-delete', [\App\Http\Controllers\BudgetReleaseController::class, 'bulkDestroy'])->name('releases.bulk-destroy');
        Route::delete('/releases/{release}', [\App\Http\Controllers\BudgetReleaseController::class, 'destroy'])->name('releases.destroy');
        Route::post('/departments/{department}/budget-heads', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'store'])->name('departments.budget-heads.store');
        Route::put('/budget-heads/{budgetHead}', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'update'])->name('budget-heads.update');
        Route::delete('/budget-heads/{budgetHead}', [\App\Http\Controllers\DepartmentBudgetHeadController::class, 'destroy'])->name('budget-heads.destroy');
    });

    // Admin Tender Management & Reporting
    Route::middleware(['permission:tenders.view|tenders.create|tenders.manage'])->group(function () {
        Route::get('/tenders/reports', [TenderController::class, 'reports'])->name('tenders.reports');
        Route::get('/tenders/reports/export', [TenderController::class, 'exportReports'])->name('tenders.reports.export');
        Route::get('/tenders/pipeline', [TenderController::class, 'pipeline'])->name('tenders.pipeline');
    });
    Route::middleware(['permission:tenders.create|tenders.manage'])->group(function () {
        Route::get('/tenders/create', [TenderController::class, 'create'])->name('tenders.create');
        Route::post('/tenders', [TenderController::class, 'store'])->name('tenders.store');
    });
    Route::middleware(['permission:tenders.manage|tenders.create'])->group(function () {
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
        Route::post('/tenders/bulk-delete', [TenderController::class, 'bulkDestroy'])->name('tenders.bulk-destroy');
        Route::delete('/tenders/{tender}', [TenderController::class, 'destroy'])->name('tenders.destroy');
    });
    Route::prefix('tender-sales-purchase')->name('tsp.')->middleware(['auth', 'permission:tsp.manage'])->group(function () {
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
        Route::post('/purchases/bulk-delete', [TenderSalesPurchaseController::class, 'bulkDestroyPurchases'])->name('purchases.bulk-destroy');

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
        Route::post('/sales/bulk-delete', [TenderSalesPurchaseController::class, 'bulkDestroySales'])->name('sales.bulk-destroy');

        // Screen 5.7, 5.8, 5.9: Profitability, Analysis & Complete Report
        Route::get('/profitability', [TenderSalesPurchaseController::class, 'profitability'])->name('profitability');
        Route::delete('/profitability/tender/{tender}', [TenderSalesPurchaseController::class, 'destroyProfitabilityTender'])->name('profitability.destroy-tender');
        Route::get('/profitability/export', [TenderSalesPurchaseController::class, 'exportProfitability'])->name('profitability.export');
        Route::get('/analysis', [TenderSalesPurchaseController::class, 'analysis'])->name('analysis');
        Route::get('/analysis/export', [TenderSalesPurchaseController::class, 'exportAnalysis'])->name('analysis.export');
        Route::get('/complete-report', [TenderSalesPurchaseController::class, 'completeReport'])->name('complete-report');
        Route::get('/complete-report/export', [TenderSalesPurchaseController::class, 'exportCompleteReport'])->name('complete-report.export');
    });

    // ePads 2.0 Module (Dedicated & Completely Separate)
    Route::middleware(['permission:epads.manage'])->group(function () {
        Route::get('/epads/create', [EpadController::class, 'create'])->name('epads.create');
        Route::post('/epads', [EpadController::class, 'store'])->name('epads.store');
        Route::get('/epads/{epad}/edit', [EpadController::class, 'edit'])->name('epads.edit');
        Route::put('/epads/{epad}', [EpadController::class, 'update'])->name('epads.update');
        Route::patch('/epads/{epad}/ref', [EpadController::class, 'updateRef'])->name('epads.update-ref');
        Route::patch('/epads/{epad}/status', [EpadController::class, 'updateStatus'])->name('epads.update-status');
        Route::delete('/epads/{epad}/attachments/{attachment}', [EpadController::class, 'destroyAttachment'])->name('epads.attachments.destroy');
        Route::post('/epads/bulk-delete', [EpadController::class, 'bulkDestroy'])->name('epads.bulk-destroy');
        Route::delete('/epads/{epad}', [EpadController::class, 'destroy'])->name('epads.destroy');
    });
    Route::middleware(['permission:epads.view|epads.manage'])->group(function () {
        Route::get('/epads', [EpadController::class, 'index'])->name('epads.index');
        Route::get('/epads/reports', [EpadController::class, 'reports'])->name('epads.reports');
        Route::get('/epads/reports/export', [EpadController::class, 'exportReports'])->name('epads.reports.export');
        Route::get('/epads/export', [EpadController::class, 'exportReports'])->name('epads.export');
        Route::get('/epads/{epad}', [EpadController::class, 'show'])->name('epads.show');
        Route::get('/epads/{epad}/download-loi', [EpadController::class, 'downloadLoi'])->name('epads.download-loi');
        Route::get('/epads/{epad}/attachments/{attachment}/view', [EpadController::class, 'viewAttachment'])->name('epads.attachments.view');
        Route::get('/epads/{epad}/attachments/{attachment}/download', [EpadController::class, 'downloadAttachment'])->name('epads.attachments.download');
    });

    // Bids
    Route::post('/tenders/{tender}/bid', [BidController::class, 'store'])->name('bids.store');
    Route::get('/my-bids', [BidController::class, 'myBids'])->name('bids.my');
    Route::patch('/bids/{bid}/status', [BidController::class, 'updateStatus'])->name('bids.status');

    // Evaluations
    Route::post('/bids/{bid}/evaluate', [EvaluationController::class, 'store'])->name('evaluations.store');

    // Billing & Invoice Generation System
    Route::middleware(['permission:bills.create|bills.edit'])->group(function () {
        Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    });
    Route::middleware(['permission:bills.create'])->group(function () {
        Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    });
    Route::middleware(['permission:bills.create|bills.fuel_rates'])->group(function () {
        Route::get('/bills/create-pol', [BillController::class, 'createPol'])->name('bills.create-pol');
    });
    Route::middleware(['permission:bills.edit|bills.create'])->group(function () {
        Route::post('/bills/save-studio-settings', [BillController::class, 'saveStudioSettings'])->name('bills.save-studio-settings');
        Route::post('/bills/{bill}/mark-printed', [BillController::class, 'markPrinted'])->name('bills.mark-printed');
        Route::post('/bills/{bill}/quick-update-dispatch', [BillController::class, 'quickUpdateDispatch'])->name('bills.quick-update-dispatch');
        Route::get('/bills/{bill}/edit', [BillController::class, 'edit'])->name('bills.edit');
        Route::put('/bills/{bill}', [BillController::class, 'update'])->name('bills.update');
    });
    Route::patch('/bills/{bill}/status', [BillController::class, 'updateStatus'])->middleware(['permission:bills.status|bills.edit'])->name('bills.status');
    Route::delete('/bills/{bill}', [BillController::class, 'destroy'])->middleware(['permission:bills.delete'])->name('bills.destroy');
    Route::post('/bills/bulk-delete', [BillController::class, 'bulkDestroy'])->middleware(['permission:bills.delete'])->name('bills.bulk-destroy');
    Route::middleware(['permission:bills.view|bills.create|bills.edit'])->group(function () {
        Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
        Route::get('/bills/ready-to-print', [BillController::class, 'readyToPrint'])->name('bills.ready-to-print');
        Route::get('/bills/bulk-print', [BillController::class, 'bulkPrint'])->name('bills.bulk-print');
        Route::post('/bills/bulk-print/render', [BillController::class, 'bulkPrintRender'])->name('bills.bulk-print.render');
        Route::get('/bills/daily-report', [BillController::class, 'dailyReport'])->name('bills.daily-report');
        Route::get('/bills/daily-report/export', [BillController::class, 'exportDailyReport'])->name('bills.daily-report.export');
        Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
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
    });

    // Al-Mahran Daily Fuel Rates & Excel/CSV Importer
    Route::get('/fuel-rates/lookup', [\App\Http\Controllers\FuelRateController::class, 'lookup'])->middleware(['permission:bills.fuel_rates|bills.create'])->name('fuel-rates.lookup');
    Route::middleware(['permission:bills.fuel_rates'])->group(function () {
        Route::get('/fuel-rates', [\App\Http\Controllers\FuelRateController::class, 'index'])->name('fuel-rates.index');
        Route::get('/fuel-rates/holidays', [\App\Http\Controllers\FuelRateController::class, 'holidays'])->name('fuel-rates.holidays');
        Route::post('/fuel-rates/holidays', [\App\Http\Controllers\FuelRateController::class, 'storeHoliday'])->name('fuel-rates.holidays.store');
        Route::delete('/fuel-rates/holidays/{fuelRate}', [\App\Http\Controllers\FuelRateController::class, 'destroyHoliday'])->name('fuel-rates.holidays.destroy');
        Route::post('/fuel-rates/holidays/bulk-delete', [\App\Http\Controllers\FuelRateController::class, 'bulkDestroyHolidays'])->name('fuel-rates.holidays.bulk-destroy');
        Route::get('/fuel-rates/settings', [\App\Http\Controllers\FuelRateController::class, 'settings'])->name('fuel-rates.settings');
        Route::post('/fuel-rates/settings', [\App\Http\Controllers\FuelRateController::class, 'saveSettings'])->name('fuel-rates.settings.save');
        Route::get('/fuel-rates/export', [\App\Http\Controllers\FuelRateController::class, 'exportRates'])->name('fuel-rates.export');
        Route::get('/fuel-rates/reports', [\App\Http\Controllers\FuelRateController::class, 'reportsJson'])->name('fuel-rates.reports');
        Route::post('/fuel-rates/import/undo', [\App\Http\Controllers\FuelRateController::class, 'undoImport'])->name('fuel-rates.import.undo');
        Route::get('/fuel-rates/sample', [\App\Http\Controllers\FuelRateController::class, 'sampleDownload'])->name('fuel-rates.sample');
        Route::post('/fuel-rates', [\App\Http\Controllers\FuelRateController::class, 'store'])->name('fuel-rates.store');
        Route::delete('/fuel-rates/bulk-destroy', [\App\Http\Controllers\FuelRateController::class, 'bulkDestroy'])->name('fuel-rates.bulk-destroy');
        Route::put('/fuel-rates/{fuelRate}', [\App\Http\Controllers\FuelRateController::class, 'update'])->name('fuel-rates.update');
        Route::delete('/fuel-rates/{fuelRate}', [\App\Http\Controllers\FuelRateController::class, 'destroy'])->name('fuel-rates.destroy');
        Route::post('/fuel-rates/import/parse', [\App\Http\Controllers\FuelRateController::class, 'parseImport'])->name('fuel-rates.import.parse');
        Route::post('/fuel-rates/import/confirm', [\App\Http\Controllers\FuelRateController::class, 'confirmImport'])->name('fuel-rates.import.confirm');
        Route::post('/fuel-rates/import/cancel', [\App\Http\Controllers\FuelRateController::class, 'cancelImport'])->name('fuel-rates.import.cancel');
    });

    // Cheques & Deductions Management (Two-Sheet Module)
    Route::middleware(['permission:cheques.view|cheques.create'])->group(function () {
        Route::get('/cheques', [\App\Http\Controllers\ChequeController::class, 'index'])->name('cheques.index');
        Route::get('/cheques/list', [\App\Http\Controllers\ChequeController::class, 'recordsList'])->name('cheques.list');
        Route::get('/cheques/list/export', [\App\Http\Controllers\ChequeController::class, 'exportList'])->name('cheques.list.export');
        Route::get('/cheques/backup', [\App\Http\Controllers\ChequeController::class, 'backupData'])->name('cheques.backup');
        Route::get('/cheques/backup/download/{filename}', [\App\Http\Controllers\ChequeController::class, 'downloadBackup'])->name('cheques.backup.download');
        Route::get('/cheques/advance-summary', [\App\Http\Controllers\ChequeController::class, 'advanceByDeptJson'])->name('cheques.advance-summary');
        Route::get('/cheques/agpr-template', [\App\Http\Controllers\ChequeController::class, 'downloadAgprTemplate'])->name('cheques.agpr.template');
        Route::get('/cheques/reconcile-data', [\App\Http\Controllers\ChequeController::class, 'reconcileDepartmentJson'])->name('cheques.reconcile-data');
        Route::get('/cheques/lookup-token', [\App\Http\Controllers\ChequeController::class, 'lookupTokenJson'])->name('cheques.lookup-token');
        Route::post('/cheques/find-closest-matches', [\App\Http\Controllers\ChequeController::class, 'findClosestMatchesJson'])->name('cheques.find-closest-matches');
        Route::get('/cheques/reports/details', [\App\Http\Controllers\ChequeController::class, 'detailsReport'])->name('cheques.reports.details');
        Route::get('/cheques/reports/details/export', [\App\Http\Controllers\ChequeController::class, 'exportDetailsReport'])->name('cheques.reports.details.export');
    Route::post('/cheques/export-live', [\App\Http\Controllers\ChequeController::class, 'exportLiveExcel'])->name('cheques.export-live');
        Route::get('/cheques/reports/summary', [\App\Http\Controllers\ChequeController::class, 'summaryReport'])->name('cheques.reports.summary');
        Route::get('/cheques/reports/summary/export', [\App\Http\Controllers\ChequeController::class, 'exportSummaryReport'])->name('cheques.reports.summary.export');
        Route::get('/cheques/reports/pending-bills', [\App\Http\Controllers\ChequeController::class, 'pendingBillsReport'])->name('cheques.reports.pending-bills');
        Route::get('/cheques/reports/pending-bills/export', [\App\Http\Controllers\ChequeController::class, 'exportPendingBillsReport'])->name('cheques.reports.pending-bills.export');
    });
    Route::middleware(['permission:cheques.create'])->group(function () {
        Route::get('/cheques/create', [\App\Http\Controllers\ChequeController::class, 'create'])->name('cheques.create');
        Route::post('/cheques', [\App\Http\Controllers\ChequeController::class, 'store'])->name('cheques.store');
        Route::post('/cheques/agpr-parse', [\App\Http\Controllers\ChequeController::class, 'parseAgprIntake'])->name('cheques.agpr.parse');
        Route::post('/cheques/agpr-store', [\App\Http\Controllers\ChequeController::class, 'storeAgprIntake'])->name('cheques.agpr.store');
        Route::get('/cheques/edit', [\App\Http\Controllers\ChequeController::class, 'edit'])->name('cheques.edit');
        Route::post('/cheques/backup/create', [\App\Http\Controllers\ChequeController::class, 'createBackup'])->name('cheques.backup.create');
        Route::post('/cheques/backup/restore', [\App\Http\Controllers\ChequeController::class, 'restoreBackup'])->name('cheques.backup.restore');
        Route::post('/cheques/backup/settings', [\App\Http\Controllers\ChequeController::class, 'saveBackupSettings'])->name('cheques.backup.settings');
        Route::get('/cheques/template', [\App\Http\Controllers\ChequeController::class, 'downloadTemplate'])->name('cheques.template');
        Route::post('/cheques/import-sheet', [\App\Http\Controllers\ChequeController::class, 'parseImportSheet'])->name('cheques.import-sheet');
        Route::get('/cheques/{batch}/edit', [\App\Http\Controllers\ChequeController::class, 'edit'])->name('cheques.batch.edit');
        Route::put('/cheques/{batch}', [\App\Http\Controllers\ChequeController::class, 'update'])->name('cheques.batch.update');
    });
    Route::middleware(['permission:cheques.delete'])->group(function () {
        Route::delete('/cheques/backup/{filename}', [\App\Http\Controllers\ChequeController::class, 'deleteBackup'])->name('cheques.backup.destroy');
        Route::delete('/cheques/agpr-group', [\App\Http\Controllers\ChequeController::class, 'destroyAgprGroup'])->name('cheques.agpr.destroy-group');
        Route::delete('/cheques/agpr/{entry}', [\App\Http\Controllers\ChequeController::class, 'destroyAgprEntry'])->name('cheques.agpr.destroy');
        Route::post('/cheques/batches/bulk-delete', [\App\Http\Controllers\ChequeController::class, 'bulkDestroyBatches'])->name('cheques.batches.bulk-destroy');
        Route::delete('/cheques/batches/{batch}', [\App\Http\Controllers\ChequeController::class, 'destroyBatch'])->name('cheques.batch.destroy');
        Route::delete('/cheques/{cheque}', [\App\Http\Controllers\ChequeController::class, 'destroy'])->name('cheques.destroy');
    });

    // Products Catalog & Bill Import System
    Route::middleware(['permission:products.view|products.manage|bills.create'])->group(function () {
        Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
        Route::get('/products/export', [\App\Http\Controllers\ProductController::class, 'export'])->name('products.export');
        Route::get('/products/sample-csv', [\App\Http\Controllers\ProductController::class, 'sampleCsv'])->name('products.sample-csv');
        Route::get('/products/sample-excel', [\App\Http\Controllers\ProductController::class, 'sampleExcel'])->name('products.sample-excel');
    });
    Route::middleware(['permission:products.manage|bills.create'])->group(function () {
        Route::post('/products/import', [\App\Http\Controllers\ProductController::class, 'import'])->name('products.import');
    });
    Route::middleware(['permission:products.manage'])->group(function () {
        Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
        Route::post('/products/bulk-delete', [\App\Http\Controllers\ProductController::class, 'bulkDestroy'])->name('products.bulk-destroy');
        Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
        Route::post('/product-categories', [\App\Http\Controllers\ProductController::class, 'storeCategory'])->name('product-categories.store');
    });

    // Department Billing Ledger
    Route::middleware(['permission:bills.ledger|bills.view'])->group(function () {
        Route::get('/department-billing-ledger', [DepartmentBillingLedgerController::class, 'index'])->name('department-billing-ledger.index');
        Route::get('/department-billing-ledger/export', [DepartmentBillingLedgerController::class, 'export'])->name('department-billing-ledger.export');
        Route::get('/department-billing-ledger/sample-excel', [DepartmentBillingLedgerController::class, 'sampleExcel'])->name('department-billing-ledger.sample-excel');
        Route::post('/department-billing-ledger/parse-excel', [DepartmentBillingLedgerController::class, 'parseExcel'])->name('department-billing-ledger.parse-excel');
        Route::post('/department-billing-ledger/bulk-import', [DepartmentBillingLedgerController::class, 'storeBulkImport'])->name('department-billing-ledger.bulk-import.store');
        Route::post('/department-billing-ledger/bulk-destroy', [DepartmentBillingLedgerController::class, 'bulkDestroy'])->name('department-billing-ledger.bulk-destroy');
        Route::put('/department-billing-ledger/{sourceType}/{sourceId}', [DepartmentBillingLedgerController::class, 'updateEntry'])->name('department-billing-ledger.update');
        Route::delete('/department-billing-ledger/{sourceType}/{sourceId}', [DepartmentBillingLedgerController::class, 'destroyEntry'])->name('department-billing-ledger.destroy');
    });

    // Companies & Supplier Setup & Letterhead Management
    Route::middleware(['permission:companies.view|companies.manage'])->group(function () {
        Route::get('/companies/export', [\App\Http\Controllers\CompanyController::class, 'exportReport'])->name('companies.export');
        Route::get('/companies/export-pdf', [\App\Http\Controllers\CompanyController::class, 'exportPdf'])->name('companies.export-pdf');
        Route::get('/companies/invoice-gallery', [\App\Http\Controllers\CompanyController::class, 'invoiceGallery'])->name('companies.invoice-gallery');
    });
    Route::middleware(['permission:letterheads.manage|companies.manage'])->group(function () {
        Route::get('/companies/letterheads', [\App\Http\Controllers\CompanyController::class, 'allLetterheads'])->name('companies.letterheads');
        Route::get('/companies/{company}/letterhead', [\App\Http\Controllers\CompanyController::class, 'letterheadDesigner'])->withTrashed()->name('companies.letterhead');
        Route::get('/companies/{company}/letterhead/preview', [\App\Http\Controllers\CompanyController::class, 'previewLetterheadDocument'])->withTrashed()->name('companies.letterhead.preview');
        Route::post('/companies/{company}/letterhead', [\App\Http\Controllers\CompanyController::class, 'updateLetterhead'])->withTrashed()->name('companies.letterhead.update');
        Route::post('/companies/{company}/letterhead/design', [\App\Http\Controllers\CompanyController::class, 'saveDocumentDesign'])->withTrashed()->name('companies.letterhead.design.save');
        Route::post('/companies/{company}/letterhead/design/reset', [\App\Http\Controllers\CompanyController::class, 'resetDocumentDesign'])->withTrashed()->name('companies.letterhead.design.reset');
        Route::post('/companies/{company}/letterhead/remove-image', [\App\Http\Controllers\CompanyController::class, 'removeLetterheadImage'])->withTrashed()->name('companies.letterhead.remove-image');
    });
    Route::post('/companies/verify-admin-password', [\App\Http\Controllers\CompanyController::class, 'verifyAdminPassword'])->middleware(['permission:companies.manage'])->name('companies.verify-admin-password');
    Route::post('/companies/assign-template', [\App\Http\Controllers\CompanyController::class, 'assignTemplate'])->middleware(['permission:companies.manage'])->name('companies.assign-template');
    Route::get('/companies/{company}/pdf-preview', [\App\Http\Controllers\CompanyController::class, 'pdfPreview'])->middleware(['permission:companies.view|companies.manage'])->name('companies.pdf-preview');
    Route::get('/companies', [\App\Http\Controllers\CompanyController::class, 'index'])->middleware(['permission:companies.view|companies.manage|bills.create'])->name('companies.index');
    Route::post('/companies', [\App\Http\Controllers\CompanyController::class, 'store'])->middleware(['permission:companies.manage'])->name('companies.store');
    Route::put('/companies/{company}', [\App\Http\Controllers\CompanyController::class, 'update'])->middleware(['permission:companies.manage'])->name('companies.update');
    Route::delete('/companies/{company}', [\App\Http\Controllers\CompanyController::class, 'destroy'])->middleware(['permission:companies.manage'])->name('companies.destroy');
    Route::patch('/companies/{company}/set-default', [\App\Http\Controllers\CompanyController::class, 'setDefault'])->middleware(['permission:companies.manage'])->name('companies.set-default');

    // Invoice Number Management (Bill & Serial Number Management)
    Route::get('/bill-serials/company-stats', [\App\Http\Controllers\BillSerialNumberController::class, 'companyStats'])->middleware(['permission:bill_serials.manage|bills.create'])->name('bill-serials.company-stats');
    Route::middleware(['permission:bill_serials.manage'])->group(function () {
        Route::get('/bill-serials', [\App\Http\Controllers\BillSerialNumberController::class, 'index'])->name('bill-serials.index');
        Route::post('/bill-serials/parse', [\App\Http\Controllers\BillSerialNumberController::class, 'parse'])->name('bill-serials.parse');
        Route::post('/bill-serials/single', [\App\Http\Controllers\BillSerialNumberController::class, 'storeSingle'])->name('bill-serials.store-single');
        Route::post('/bill-serials', [\App\Http\Controllers\BillSerialNumberController::class, 'store'])->name('bill-serials.store');
        Route::get('/bill-serials/export', [\App\Http\Controllers\BillSerialNumberController::class, 'export'])->name('bill-serials.export');
        Route::delete('/bill-serials/bulk-destroy', [\App\Http\Controllers\BillSerialNumberController::class, 'bulkDestroy'])->name('bill-serials.bulk-destroy');
        Route::delete('/bill-serials/{billSerialNumber}', [\App\Http\Controllers\BillSerialNumberController::class, 'destroy'])->name('bill-serials.destroy');
    });

    // User & Role Management
    Route::middleware(['permission:users.view|users.manage'])->group(function () {
        Route::get('/roles', [\App\Http\Controllers\UserController::class, 'roles'])->name('roles.index');
        Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    });
    Route::middleware(['permission:users.manage'])->group(function () {
        Route::post('/roles/permissions', [\App\Http\Controllers\UserController::class, 'updateRolePermissions'])->name('roles.update-permissions');
        Route::get('/users/create', [\App\Http\Controllers\UserController::class, 'create'])->name('users.create');
        Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [\App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [\App\Http\Controllers\UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/bulk-delete', [\App\Http\Controllers\UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
    });

    // Audit Trail & Activity Logs
    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->middleware(['permission:activity_logs.view'])->name('activity-logs.index');
    Route::post('/activity-logs/purge', [\App\Http\Controllers\ActivityLogController::class, 'purge'])->middleware(['permission:activity_logs.view'])->name('activity-logs.purge');

    // Reports & Analytics Hub & Master Data Management
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/master-data', [\App\Http\Controllers\ReportController::class, 'masterData'])->name('reports.master-data');
    Route::get('/reports/master-data/export', [\App\Http\Controllers\ReportController::class, 'exportMasterData'])->name('reports.master-data.export');

    // Finance, Cashbook & Bank Accounts
    Route::middleware(['permission:finance.view|finance.banks|finance.transfers|finance.expenses'])->group(function () {
        Route::get('/finance', [\App\Http\Controllers\FinanceController::class, 'index'])->name('finance.index');
        Route::get('/finance/cashbook', [\App\Http\Controllers\FinanceController::class, 'cashbook'])->name('finance.cashbook');
        Route::post('/finance/transfer', [\App\Http\Controllers\FinanceController::class, 'transfer'])->name('finance.transfer');
    });

    // Bank Accounts & Vaults (Bank Accounts Details)
    Route::middleware(['permission:finance.banks|finance.banks.addedit|finance.bankvaults.view|finance.vaults.addedit|finance.bankvaults.transactions|finance.bankvaults.depositwithdraw|finance.bankvaults.reports|finance.transfers|finance.view'])->group(function () {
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
        Route::post('/banks/bulk-delete', [\App\Http\Controllers\BankAccountController::class, 'bulkDestroy'])->name('banks.bulk-destroy');
    });

    // Expenses & Vouchers
    Route::get('/expenses/categories', [\App\Http\Controllers\ExpenseController::class, 'categories'])->name('expenses.categories');
    Route::post('/expenses/categories', [\App\Http\Controllers\ExpenseController::class, 'storeCategory'])->name('expenses.categories.store');
    Route::delete('/expenses/categories/{category}', [\App\Http\Controllers\ExpenseController::class, 'destroyCategory'])->name('expenses.categories.destroy');
    Route::post('/expenses/bulk-delete', [\App\Http\Controllers\ExpenseController::class, 'bulkDestroy'])->name('expenses.bulk-destroy');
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
        Route::put('/cash-flow/{cashFlow}', [\App\Http\Controllers\ExpenseModuleController::class, 'updateCashFlow'])->name('cash-flow.update');
        Route::delete('/cash-flow/{cashFlow}', [\App\Http\Controllers\ExpenseModuleController::class, 'destroyCashFlow'])->name('cash-flow.destroy');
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
        Route::post('/{category}/bulk-delete', [\App\Http\Controllers\ExpenseModuleController::class, 'bulkDestroy'])->name('bulk-destroy');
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
        Route::middleware(['permission:advance_payments.view|advance_payments.manage'])->group(function () {
            Route::get('/dashboard', [AdvancePaymentController::class, 'dashboard'])->name('dashboard');
            Route::get('/register', [AdvancePaymentController::class, 'register'])->name('register');
            Route::get('/register/export', [AdvancePaymentController::class, 'exportRegister'])->name('register.export');
            Route::get('/transactions/{transaction}', [AdvancePaymentController::class, 'showTransaction'])->whereNumber('transaction')->name('transactions.show');
            Route::get('/transactions/{transaction}/print', [AdvancePaymentController::class, 'printTransaction'])->whereNumber('transaction')->name('transactions.print');
            Route::get('/transactions/{transaction}/attachment', [AdvancePaymentController::class, 'showAttachment'])->whereNumber('transaction')->name('transactions.attachment');
            Route::get('/ledger', [AdvancePaymentController::class, 'ledger'])->name('ledger');
            Route::get('/ledger/print', [AdvancePaymentController::class, 'printLedger'])->name('ledger.print');
            Route::get('/ledger/export', [AdvancePaymentController::class, 'exportLedger'])->name('ledger.export');
            Route::get('/receive-payment', [AdvancePaymentController::class, 'receivePayment'])->name('receive-payment');
            Route::get('/receive-payment/export', [AdvancePaymentController::class, 'exportReceivePayments'])->name('receive-payment.export');
            Route::get('/receive-payment/{transaction}', [AdvancePaymentController::class, 'showPaymentReceipt'])->whereNumber('transaction')->name('receive-payment.show');
            Route::get('/receive-payment/{transaction}/print', [AdvancePaymentController::class, 'printPaymentReceipt'])->whereNumber('transaction')->name('receive-payment.print');
            Route::get('/transaction-history', [AdvancePaymentController::class, 'history'])->name('history');
            Route::get('/transaction-history/export', [AdvancePaymentController::class, 'exportHistory'])->name('history.export');
            Route::get('/transaction-history/{transaction}/details', [AdvancePaymentController::class, 'historyDetailJson'])->name('history.details');
        });
        Route::middleware(['permission:advance_payments.manage'])->group(function () {
            Route::get('/register/create', [AdvancePaymentController::class, 'createRegister'])->name('register.create');
            Route::post('/register', [AdvancePaymentController::class, 'store'])->name('register.store');
            Route::get('/register/bulk-import', [AdvancePaymentController::class, 'bulkImportForm'])->name('bulk-import');
            Route::post('/register/bulk-import', [AdvancePaymentController::class, 'bulkImportStore'])->name('bulk-import.store');
            Route::get('/register/sample-template', [AdvancePaymentController::class, 'downloadImportTemplate'])->name('bulk-import.template');
            Route::get('/transactions/{transaction}/edit', [AdvancePaymentController::class, 'editTransaction'])->name('transactions.edit');
            Route::put('/transactions/{transaction}', [AdvancePaymentController::class, 'update'])->name('transactions.update');
            Route::post('/transactions/bulk-delete', [AdvancePaymentController::class, 'bulkDestroyTransactions'])->name('transactions.bulk-destroy');
            Route::delete('/transactions/{transaction}', [AdvancePaymentController::class, 'destroy'])->name('transactions.destroy');
            Route::post('/ledger', [AdvancePaymentController::class, 'storeLedger'])->name('ledger.store');
            Route::get('/receive-payment/create', [AdvancePaymentController::class, 'createPayment'])->name('receive-payment.create');
            Route::post('/receive-payment', [AdvancePaymentController::class, 'storePayment'])->name('receive-payment.store');
            Route::get('/receive-payment/{transaction}/edit', [AdvancePaymentController::class, 'editPayment'])->name('receive-payment.edit');
            Route::put('/receive-payment/{transaction}', [AdvancePaymentController::class, 'updatePayment'])->name('receive-payment.update');
            Route::delete('/receive-payment/{transaction}', [AdvancePaymentController::class, 'destroyPayment'])->name('receive-payment.destroy');
        });
    });

    // To-Do List & Task Management
    Route::middleware(['permission:todos.view|todos.manage'])->group(function () {
        Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
    });
    Route::middleware(['permission:todos.manage|todos.view'])->group(function () {
        Route::get('/todos/create', [TodoController::class, 'create'])->name('todos.create');
        Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
        Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])->name('todos.edit');
        Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
        Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggleComplete'])->name('todos.toggle');
        Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
        Route::post('/todos/bulk-delete', [TodoController::class, 'bulkDestroy'])->name('todos.bulk-destroy');
    });

    // Tender Register & Public Browsing (Protected by user module permissions)
    Route::middleware(['permission:tenders.view|tenders.create|tenders.manage'])->group(function () {
        Route::get('/tenders', [TenderController::class, 'index'])->name('tenders.index');
        Route::get('/tenders/{tender}/download-document', [TenderController::class, 'downloadDocument'])->name('tenders.download-document');
        Route::get('/tenders/{tender}', [TenderController::class, 'show'])->name('tenders.show');
    });

    // Dashboard Quick Access Customization
    Route::post('/dashboard/quick-access/save', [\App\Http\Controllers\QuickAccessController::class, 'save'])->name('dashboard.quick-access.save');
    Route::post('/dashboard/quick-access/reset', [\App\Http\Controllers\QuickAccessController::class, 'reset'])->name('dashboard.quick-access.reset');

    // Company Profile
    Route::get('/company-profile', [\App\Http\Controllers\CompanyProfileController::class, 'index'])->name('company.profile');
    Route::post('/company-profile/update-section', [\App\Http\Controllers\CompanyProfileController::class, 'updateSection'])->name('company.profile.update-section');
    Route::get('/company-profile/official-pdf', [\App\Http\Controllers\CompanyProfileController::class, 'officialPdf'])->name('company.profile.official');
    Route::get('/company-profile/download', [\App\Http\Controllers\CompanyProfileController::class, 'downloadPdf'])->name('company.profile.download');
    Route::post('/company-profile/upload-pdf', [\App\Http\Controllers\CompanyProfileController::class, 'uploadPdf'])->name('company.profile.upload-pdf');

    // System Settings: Color Theme & Font System
    Route::get('/settings/color-theme', [\App\Http\Controllers\ThemeSettingsController::class, 'index'])->name('settings.color-theme');
    Route::post('/settings/color-theme/save', [\App\Http\Controllers\ThemeSettingsController::class, 'save'])->name('settings.color-theme.save');
    Route::post('/settings/color-theme/restore', [\App\Http\Controllers\ThemeSettingsController::class, 'restoreDefault'])->name('settings.color-theme.restore');

    Route::get('/settings/font-system', [\App\Http\Controllers\FontSettingsController::class, 'index'])->name('settings.font-system');
    Route::post('/settings/font-system/save', [\App\Http\Controllers\FontSettingsController::class, 'save'])->name('settings.font-system.save');
    Route::post('/settings/font-system/restore', [\App\Http\Controllers\FontSettingsController::class, 'restoreDefault'])->name('settings.font-system.restore');
    Route::post('/settings/font-system/upload-font', [\App\Http\Controllers\FontSettingsController::class, 'uploadFont'])->name('settings.font-system.upload');
    Route::delete('/settings/font-system/delete-font/{slug}', [\App\Http\Controllers\FontSettingsController::class, 'deleteUploadedFont'])->name('settings.font-system.delete-font');

    // Popup Language Setting (English <-> Roman Urdu)
    Route::get('/settings/popup-language', [\App\Http\Controllers\PopupLanguageSettingsController::class, 'index'])->name('settings.popup-language');
    Route::post('/settings/popup-language/save', [\App\Http\Controllers\PopupLanguageSettingsController::class, 'save'])->name('settings.popup-language.save');

    // Outgoing Email & SMTP Setting (Password Reset & Mail Delivery)
    Route::get('/settings/email-smtp', [\App\Http\Controllers\EmailSettingsController::class, 'index'])->name('settings.email-smtp');
    Route::post('/settings/email-smtp/save', [\App\Http\Controllers\EmailSettingsController::class, 'save'])->name('settings.email-smtp.save');
    Route::post('/settings/email-smtp/test', [\App\Http\Controllers\EmailSettingsController::class, 'sendTest'])->name('settings.email-smtp.test');

    // Dashboard 4-Box Widgets Customization Setup
    Route::get('/settings/dashboard-widgets', [\App\Http\Controllers\DashboardWidgetController::class, 'index'])->name('settings.dashboard-widgets');
    Route::post('/settings/dashboard-widgets/save', [\App\Http\Controllers\DashboardWidgetController::class, 'save'])->name('settings.dashboard-widgets.save');
    Route::post('/settings/dashboard-widgets/reset', [\App\Http\Controllers\DashboardWidgetController::class, 'reset'])->name('settings.dashboard-widgets.reset');

    // Complete Data Backup, Export & Safe Restore
    Route::get('/system/backup', [\App\Http\Controllers\SystemBackupController::class, 'index'])->name('system.backup.index');
    Route::post('/system/backup/create', [\App\Http\Controllers\SystemBackupController::class, 'createBackup'])->name('system.backup.create');
    Route::get('/system/backup/download/{backup}', [\App\Http\Controllers\SystemBackupController::class, 'download'])->name('system.backup.download');
    Route::get('/system/backup/inspect/{backup}', [\App\Http\Controllers\SystemBackupController::class, 'inspect'])->name('system.backup.inspect');
    Route::post('/system/backup/restore', [\App\Http\Controllers\SystemBackupController::class, 'restore'])->name('system.backup.restore');
    Route::post('/system/backup/schedule', [\App\Http\Controllers\SystemBackupController::class, 'saveSchedule'])->name('system.backup.schedule.save');
    Route::patch('/system/backup/schedule/{schedule}/toggle', [\App\Http\Controllers\SystemBackupController::class, 'toggleSchedule'])->name('system.backup.schedule.toggle');
    Route::delete('/system/backup/schedule/{schedule}', [\App\Http\Controllers\SystemBackupController::class, 'destroySchedule'])->name('system.backup.schedule.destroy');
    Route::delete('/system/backup/bulk-destroy', [\App\Http\Controllers\SystemBackupController::class, 'bulkDestroy'])->name('system.backup.bulk-destroy');
    Route::delete('/system/backup/{backup}', [\App\Http\Controllers\SystemBackupController::class, 'destroy'])->name('system.backup.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::get('/profile/avatar/{user}', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::post('/profile/notifications', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
