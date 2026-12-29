<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AdvanceTransaction;
use App\Models\BankAccount;
use App\Models\Bill;
use App\Models\BillSerialNumber;
use App\Models\Cheque;
use App\Models\Company;
use App\Models\Department;
use App\Models\DepartmentBillingLedgerEntry;
use App\Models\DepartmentBudgetHead;
use App\Models\Epad;
use App\Models\ErpBackup;
use App\Models\ErpSystemSetting;
use App\Models\Expense;
use App\Models\FuelRate;
use App\Models\Product;
use App\Models\Tender;
use App\Models\Todo;
use App\Models\TspPurchase;
use App\Models\TspSale;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DashboardWidgetService
{
    public const DEFAULT_KEYS = [
        'todo_list',
        'budget_utilization',
        'recent_invoices',
        'recent_advances',
    ];

    public const SETTING_CATEGORY = 'dashboard_widgets';
    public const SETTING_KEY = 'bottom_four_widgets';

    /**
     * Complete catalog covering every module across software navigation.
     */
    public static function catalog(): array
    {
        return [
            'todo_list' => [
                'key' => 'todo_list',
                'title' => 'To-Do List',
                'group' => 'To-Do List',
                'description' => 'Task summary counters (Total, Completed, In Progress, Overdue) & upcoming 5 tasks.',
                'icon' => 'fa-solid fa-list-check',
                'route' => 'todos.index',
                'permissions' => ['dashboard.todos', 'todos.view', 'todos.manage'],
            ],
            'budget_utilization' => [
                'key' => 'budget_utilization',
                'title' => 'Budget Utilization Overview',
                'group' => 'Budget & Finance',
                'description' => 'Live 3D ring donut chart, utilized vs remaining PKR & overall progress bar.',
                'icon' => 'fa-solid fa-chart-pie',
                'route' => 'department-budgets.index',
                'permissions' => ['dashboard.budget', 'departments.view', 'departments.manage'],
            ],
            'recent_invoices' => [
                'key' => 'recent_invoices',
                'title' => 'Recent Invoices',
                'group' => 'Billing & Cheques',
                'description' => 'Latest 5 ready-to-print / submitted bills with department and net amount.',
                'icon' => 'fa-solid fa-file-invoice-dollar',
                'route' => 'bills.ready-to-print',
                'permissions' => ['dashboard.invoices', 'bills.view', 'bills.create', 'bills.edit'],
            ],
            'recent_advances' => [
                'key' => 'recent_advances',
                'title' => 'Recent Advance Transactions',
                'group' => 'Advance Payment',
                'description' => 'Latest 5 advance payment records with Adjusted, Outstanding & settlement badge.',
                'icon' => 'fa-solid fa-coins',
                'route' => 'advance-payments.register',
                'permissions' => ['dashboard.advances', 'advance_payments.view', 'advance_payments.manage'],
            ],
            'tender_register' => [
                'key' => 'tender_register',
                'title' => 'Tender Register',
                'group' => 'Tender Management',
                'description' => 'Latest 5 tenders from register with department, deadline and current status.',
                'icon' => 'fa-solid fa-clipboard-list',
                'route' => 'tenders.index',
                'permissions' => ['tenders.view', 'tenders.create', 'tenders.manage'],
            ],
            'tender_contract_mgmt' => [
                'key' => 'tender_contract_mgmt',
                'title' => 'Tender & Contract Management',
                'group' => 'Tender Management',
                'description' => 'Processed & awarded contracts summary with work order values and document state.',
                'icon' => 'fa-solid fa-file-signature',
                'route' => 'tenders.reports',
                'permissions' => ['tenders.view', 'tenders.create', 'tenders.manage'],
            ],
            'tender_profitability' => [
                'key' => 'tender_profitability',
                'title' => 'Tender Sales & Purchase',
                'group' => 'Tender Management',
                'description' => 'Tender-wise purchase cost, supply sales amount, gross profit and margin %.',
                'icon' => 'fa-solid fa-cart-shopping',
                'route' => 'tsp.profitability',
                'permissions' => ['tsp.manage'],
            ],
            'epads_records' => [
                'key' => 'epads_records',
                'title' => 'e-PADS Records & Reports',
                'group' => 'e-PADS 2.0 Management',
                'description' => 'Latest 5 e-PADS 2.0 submissions with department, deadline and bid status.',
                'icon' => 'fa-solid fa-layer-group',
                'route' => 'epads.index',
                'permissions' => ['epads.view', 'epads.manage'],
            ],
            'daily_billing_report' => [
                'key' => 'daily_billing_report',
                'title' => 'Daily Billing Report',
                'group' => 'Billing & Cheques',
                'description' => 'Recent bills breakdown with company, tax mode, GST/SST rate and total amount.',
                'icon' => 'fa-solid fa-chart-column',
                'route' => 'bills.daily-report',
                'permissions' => ['bills.view', 'bills.create', 'bills.edit'],
            ],
            'pol_bills' => [
                'key' => 'pol_bills',
                'title' => 'POL Fuel Bills',
                'group' => 'Billing & Cheques',
                'description' => 'Recent POL fuel bills with vehicle number, department, date and net payable.',
                'icon' => 'fa-solid fa-gas-pump',
                'route' => 'bills.create-pol',
                'permissions' => ['bills.create', 'bills.fuel_rates', 'bills.view'],
            ],
            'fuel_rates' => [
                'key' => 'fuel_rates',
                'title' => 'Daily Fuel Rates',
                'group' => 'Billing & Cheques',
                'description' => 'Latest Petrol, Diesel & CNG rates plus recent 5 daily rate history entries.',
                'icon' => 'fa-solid fa-gauge-high',
                'route' => 'fuel-rates.index',
                'permissions' => ['bills.fuel_rates', 'bills.create'],
            ],
            'cheque_details' => [
                'key' => 'cheque_details',
                'title' => 'Cheque Details',
                'group' => 'Billing & Cheques',
                'description' => 'Recent cheque reconciliation records with token number, department & cheque amount.',
                'icon' => 'fa-solid fa-money-check-dollar',
                'route' => 'cheques.index',
                'permissions' => ['cheques.view', 'cheques.create'],
            ],
            'departments_cost_centre' => [
                'key' => 'departments_cost_centre',
                'title' => 'Departments & Cost Centres',
                'group' => 'Billing & Cheques',
                'description' => 'Active departments directory with cost centre codes and allocated budget.',
                'icon' => 'fa-solid fa-building',
                'route' => 'departments.index',
                'permissions' => ['departments.view', 'departments.manage'],
            ],
            'product_catalog' => [
                'key' => 'product_catalog',
                'title' => 'Product & Item Catalogue',
                'group' => 'Billing & Cheques',
                'description' => 'Latest products & catalogue items with code, unit, account head and price.',
                'icon' => 'fa-solid fa-boxes-stacked',
                'route' => 'products.index',
                'permissions' => ['products.view', 'products.manage'],
            ],
            'department_billing_ledger' => [
                'key' => 'department_billing_ledger',
                'title' => 'Department Billing Ledger',
                'group' => 'Billing & Cheques',
                'description' => 'Recent department billing ledger directory items with FY, vendor and rate.',
                'icon' => 'fa-solid fa-book-open',
                'route' => 'department-billing-ledger.index',
                'permissions' => ['bills.ledger', 'bills.view'],
            ],
            'operational_expenses' => [
                'key' => 'operational_expenses',
                'title' => 'Operational Expenses',
                'group' => 'Budget & Finance',
                'description' => 'Latest 5 operational expense vouchers with category, date, amount and status.',
                'icon' => 'fa-solid fa-receipt',
                'route' => 'expenses.module.dashboard',
                'permissions' => ['finance.expenses', 'finance.expenses.view', 'finance.view'],
            ],
            'bank_accounts' => [
                'key' => 'bank_accounts',
                'title' => 'Bank Account Details',
                'group' => 'Budget & Finance',
                'description' => 'Active bank accounts & company vaults showing live available balances.',
                'icon' => 'fa-solid fa-building-columns',
                'route' => 'banks.index',
                'permissions' => ['finance.banks', 'finance.banks.addedit', 'finance.bankvaults.view', 'finance.view'],
            ],
            'bidding_companies' => [
                'key' => 'bidding_companies',
                'title' => 'Bidding Companies',
                'group' => 'Master Data Management',
                'description' => 'Registered bidding companies with vendor number, tax status and billed invoices.',
                'icon' => 'fa-solid fa-city',
                'route' => 'companies.index',
                'permissions' => ['companies.view', 'companies.manage'],
            ],
            'invoice_serials' => [
                'key' => 'invoice_serials',
                'title' => 'Invoice Number Management',
                'group' => 'Master Data Management',
                'description' => 'Latest invoice serial numbers across companies with Available / Used status.',
                'icon' => 'fa-solid fa-list-ol',
                'route' => 'bill-serials.index',
                'permissions' => ['bill_serials.manage'],
            ],
            'users_permissions' => [
                'key' => 'users_permissions',
                'title' => 'Users & Permissions',
                'group' => 'Master Data Management',
                'description' => 'Active ERP system accounts showing role, last login time (PKT) and status.',
                'icon' => 'fa-solid fa-users-gear',
                'route' => 'users.index',
                'permissions' => ['users.view', 'users.manage'],
            ],
            'activity_logs' => [
                'key' => 'activity_logs',
                'title' => 'Users Activity Logs',
                'group' => 'Master Data Management',
                'description' => 'Real-time system audit trail displaying recent user actions in PKT.',
                'icon' => 'fa-solid fa-clipboard-check',
                'route' => 'activity-logs.index',
                'permissions' => ['activity_logs.view'],
            ],
            'advance_dashboard' => [
                'key' => 'advance_dashboard',
                'title' => 'Advance Payment Summary',
                'group' => 'Advance Payment',
                'description' => 'Overall advance given, recovered credits, balance & 5 recent received payments.',
                'icon' => 'fa-solid fa-hand-holding-dollar',
                'route' => 'advance-payments.dashboard',
                'permissions' => ['advance_payments.view', 'advance_payments.manage'],
            ],
            'system_backups' => [
                'key' => 'system_backups',
                'title' => 'Complete Data Backup',
                'group' => 'System Settings',
                'description' => 'Latest system backups showing snapshot date (PKT), file size and status.',
                'icon' => 'fa-solid fa-database',
                'route' => 'system.backup.index',
                'permissions' => ['settings.backup'],
            ],
        ];
    }

    /**
     * Resolve exactly 4 distinct widget keys configured for the dashboard bottom area.
     */
    public static function resolveSelectedKeys(): array
    {
        $catalog = self::catalog();
        $saved = [];

        if (Schema::hasTable('erp_system_settings')) {
            $raw = ErpSystemSetting::where('category', self::SETTING_CATEGORY)
                ->where('scope_type', 'global')
                ->where('setting_key', self::SETTING_KEY)
                ->value('setting_value');

            if ($raw) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $k) {
                        $k = (string) $k;
                        if (isset($catalog[$k]) && !in_array($k, $saved, true)) {
                            $saved[] = $k;
                        }
                    }
                }
            }
        }

        foreach (self::DEFAULT_KEYS as $def) {
            if (count($saved) >= 4) {
                break;
            }
            if (!in_array($def, $saved, true)) {
                $saved[] = $def;
            }
        }

        foreach (array_keys($catalog) as $fallbackKey) {
            if (count($saved) >= 4) {
                break;
            }
            if (!in_array($fallbackKey, $saved, true)) {
                $saved[] = $fallbackKey;
            }
        }

        return array_slice($saved, 0, 4);
    }

    /**
     * Build up to 4 rendered widget payloads for the logged-in user (never > 4 boxes).
     */
    public static function buildWidgetsForDashboard(?User $user, array $prefetched = []): array
    {
        $catalog = self::catalog();
        $selectedKeys = self::resolveSelectedKeys();
        $result = [];

        foreach ($selectedKeys as $key) {
            if (count($result) >= 4) {
                break;
            }
            $meta = $catalog[$key] ?? null;
            if (!$meta) {
                continue;
            }

            if ($user && !$user->isAdmin()) {
                if (!$user->hasAnyPermission($meta['permissions'] ?? [])) {
                    continue;
                }
            }

            $result[] = array_merge($meta, [
                'data' => self::loadWidgetData($key, $user, $prefetched),
            ]);
        }

        return array_slice($result, 0, 4);
    }

    private static function loadWidgetData(string $key, ?User $user, array $prefetched): array
    {
        return match ($key) {
            'todo_list' => [
                'kind' => 'todo_list',
                'stats' => $prefetched['todosStats'] ?? ['total' => 0, 'completed' => 0, 'in_progress' => 0, 'overdue' => 0],
                'rows' => $prefetched['upcomingTodos'] ?? collect(),
            ],
            'budget_utilization' => [
                'kind' => 'budget_utilization',
                'summary' => $prefetched['budgetSummary'] ?? ['utilized' => 0, 'remaining' => 0, 'utilization_pct' => 0],
            ],
            'recent_invoices' => [
                'kind' => 'table',
                'headers' => ['Sr. No.', 'Invoice No.', 'Invoice Date', 'Department / Customer', 'Bill Amount'],
                'rows' => collect($prefetched['recentInvoices'] ?? [])->take(5)->values()->map(function ($bill, $idx) {
                    $invText = $bill->bill_number ? ('INV-' . $bill->bill_number) : ('INV-' . str_pad((string) $bill->id, 4, '0', STR_PAD_LEFT));
                    $dateText = $bill->invoice_date ? $bill->invoice_date->format('d-M-Y') : ($bill->created_at?->format('d-M-Y') ?? '-');
                    $deptText = $bill->department?->name ?? ($bill->company?->name ?? 'General Department');
                    return [
                        ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                        ['text' => $invText, 'url' => route('bills.show', $bill->id), 'style' => 'color:#0866D9;font-weight:800;'],
                        ['text' => $dateText, 'style' => 'font-size:12px;'],
                        ['text' => $deptText, 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                        ['text' => 'Rs. ' . number_format((float) $bill->net_amount, 0), 'style' => 'font-weight:800;color:#0F172A;'],
                    ];
                })->all(),
                'empty' => 'No Recent Invoices Found',
            ],
            'recent_advances' => [
                'kind' => 'table',
                'headers' => ['Sr. No.', 'Advance Date', 'Department / Project', 'Advance Amt', 'Adjusted Amt', 'Outstanding', 'Status'],
                'rows' => collect($prefetched['recentAdvances'] ?? [])->take(5)->values()->map(function ($adv, $idx) {
                    $badgeStyle = match ($adv->status) {
                        'Adjusted' => 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;',
                        'Partial' => 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;',
                        default => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;',
                    };
                    return [
                        ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                        ['text' => $adv->advance_date, 'style' => 'font-size:11.5px;'],
                        ['text' => $adv->department_name, 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                        ['text' => 'Rs. ' . number_format($adv->advance_amount, 0), 'style' => 'font-weight:700;'],
                        ['text' => 'Rs. ' . number_format($adv->adjusted_amount, 0), 'style' => 'font-weight:700;color:#15803D;'],
                        ['text' => 'Rs. ' . number_format($adv->outstanding, 0), 'style' => 'font-weight:700;color:' . ($adv->outstanding > 0 ? '#DC2626' : '#64748B') . ';'],
                        ['badge' => $adv->status, 'badge_style' => $badgeStyle],
                    ];
                })->all(),
                'empty' => 'No Recent Advance Transactions Found',
            ],
            'tender_register' => self::buildTenderRegisterData(),
            'tender_contract_mgmt' => self::buildTenderContractData(),
            'tender_profitability' => self::buildTenderProfitabilityData(),
            'epads_records' => self::buildEpadsData(),
            'daily_billing_report' => self::buildDailyBillingData($user),
            'pol_bills' => self::buildPolBillsData($user),
            'fuel_rates' => self::buildFuelRatesData(),
            'cheque_details' => self::buildChequesData(),
            'departments_cost_centre' => self::buildDepartmentsData(),
            'product_catalog' => self::buildProductsData(),
            'department_billing_ledger' => self::buildBillingLedgerData(),
            'operational_expenses' => self::buildExpensesData(),
            'bank_accounts' => self::buildBankAccountsData(),
            'bidding_companies' => self::buildCompaniesData(),
            'invoice_serials' => self::buildSerialsData(),
            'users_permissions' => self::buildUsersData(),
            'activity_logs' => self::buildActivityLogsData(),
            'advance_dashboard' => self::buildAdvanceDashboardData(),
            'system_backups' => self::buildBackupsData(),
            default => ['kind' => 'table', 'headers' => ['Sr. No.', 'Module'], 'rows' => [], 'empty' => 'No Data Found'],
        };
    }

    private static function buildTenderRegisterData(): array
    {
        $rows = Tender::with('department')->latest('id')->take(5)->get()->values()->map(function ($t, $idx) {
            $status = $t->isWon() ? 'Awarded' : ($t->isLost() ? 'Not Awarded' : ($t->status === 'cancelled' ? 'Cancelled' : ucfirst($t->status ?: 'Open')));
            $badge = match ($status) {
                'Awarded' => 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;',
                'Not Awarded', 'Cancelled' => 'background:#FEE2E2;color:#DC2626;border:1px solid #FCA5A5;',
                default => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;',
            };
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $t->effective_tender_no ?: ('T-' . $t->id), 'url' => route('tenders.show', $t->id), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => Str::limit($t->title ?: 'Tender', 28), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $t->department?->name ?? 'General', 'trunc' => true, 'align' => 'left'],
                ['text' => $t->submission_deadline ? $t->submission_deadline->format('d-M-Y') : '-'],
                ['badge' => $status, 'badge_style' => $badge],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Tender No.', 'Tender Title', 'Department', 'Deadline', 'Status'],
            'rows' => $rows,
            'empty' => 'No Tender Records Found',
        ];
    }

    private static function buildTenderContractData(): array
    {
        $rows = Tender::with('department')
            ->where(function ($q) {
                $q->where('is_fully_processed', true)
                    ->orWhere('tender_outcome', 'won')
                    ->orWhere('status', 'awarded')
                    ->orWhereNotNull('awarded_amount');
            })
            ->latest('id')
            ->take(5)
            ->get()
            ->values()
            ->map(function ($t, $idx) {
                $award = (float) ($t->contract_value ?: ($t->awarded_amount ?: ($t->budget ?: 0)));
                $status = $t->isWon() ? 'Awarded' : ($t->isLost() ? 'Not Awarded' : 'Pending');
                $badge = $t->isWon()
                    ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;'
                    : 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;';
                return [
                    ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                    ['text' => $t->effective_tender_no ?: ('T-' . $t->id), 'url' => route('tenders.reports'), 'style' => 'color:#0866D9;font-weight:800;'],
                    ['text' => $t->department?->name ?? 'General', 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                    ['text' => 'Rs. ' . number_format($award, 0), 'style' => 'font-weight:800;color:#0F172A;'],
                    ['badge' => $status, 'badge_style' => $badge],
                ];
            })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Tender No.', 'Department / Org', 'Award Value', 'Status'],
            'rows' => $rows,
            'empty' => 'No Awarded Contracts Found',
        ];
    }

    private static function buildTenderProfitabilityData(): array
    {
        $tenders = Tender::where('tender_outcome', 'won')->orWhere('status', 'awarded')->latest('id')->take(5)->get();
        $rows = $tenders->values()->map(function ($t, $idx) {
            $purchase = (float) TspPurchase::with('items')->where('tender_id', $t->id)->get()->sum(fn ($p) => $p->total_amount);
            $sales = (float) TspSale::with('items')->where('tender_id', $t->id)->get()->sum(fn ($s) => $s->total_amount);
            $profit = $sales - $purchase;
            $margin = $sales > 0 ? number_format(($profit / $sales) * 100, 1) . '%' : '-';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $t->effective_tender_no, 'url' => route('tsp.profitability'), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => 'Rs. ' . number_format($purchase, 0), 'style' => 'font-weight:700;'],
                ['text' => 'Rs. ' . number_format($sales, 0), 'style' => 'font-weight:700;'],
                ['text' => 'Rs. ' . number_format($profit, 0), 'style' => 'font-weight:800;color:' . ($profit >= 0 ? '#15803D' : '#DC2626') . ';'],
                ['badge' => $margin, 'badge_style' => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Tender No.', 'Purchase', 'Sales', 'Gross Profit', 'Margin'],
            'rows' => $rows,
            'empty' => 'No Sales & Purchase Data Found',
        ];
    }

    private static function buildEpadsData(): array
    {
        $rows = Epad::with('department')->latest('id')->take(5)->get()->values()->map(function ($e, $idx) {
            $status = ucfirst(str_replace('_', ' ', (string) ($e->tender_outcome ?: ($e->status ?: 'Submitted'))));
            $badge = $e->isWon()
                ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;'
                : 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $e->effective_tender_no ?: ('EP-' . $e->id), 'url' => route('epads.index'), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => Str::limit($e->title ?: 'e-PADS Bid', 26), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $e->department?->name ?? 'General', 'trunc' => true, 'align' => 'left'],
                ['badge' => $status, 'badge_style' => $badge],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'EPAD No.', 'Title', 'Department', 'Status'],
            'rows' => $rows,
            'empty' => 'No e-PADS 2.0 Records Found',
        ];
    }

    private static function buildDailyBillingData(?User $user): array
    {
        $q = Bill::with(['department', 'company'])->latest('invoice_date')->latest('id');
        if ($user && $user->isVendor()) {
            $q->where('vendor_id', $user->id);
        }
        $rows = $q->take(5)->get()->values()->map(function ($b, $idx) {
            $tax = $b->gst_rate > 0 ? (rtrim(rtrim(number_format((float) $b->gst_rate, 2), '0'), '.') . '% ' . strtoupper((string) ($b->tax_type ?: 'GST'))) : '0%';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $b->bill_number ? ('#' . $b->bill_number) : ('#' . $b->id), 'url' => route('bills.invoice-design', $b->id), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => $b->company?->name ?? 'Company', 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $b->department?->name ?? 'General', 'trunc' => true, 'align' => 'left'],
                ['badge' => $tax, 'badge_style' => 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;'],
                ['text' => 'Rs. ' . number_format((float) $b->net_amount, 0), 'style' => 'font-weight:800;color:#0F172A;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Bill #', 'Company', 'Department', 'Tax', 'Net Amount'],
            'rows' => $rows,
            'empty' => 'No Bills Found',
        ];
    }

    private static function buildPolBillsData(?User $user): array
    {
        $q = Bill::with('department')->whereNotNull('pol_table_type')->latest('invoice_date')->latest('id');
        if ($user && $user->isVendor()) {
            $q->where('vendor_id', $user->id);
        }
        $rows = $q->take(5)->get()->values()->map(function ($b, $idx) {
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $b->bill_number ?: ('POL-' . $b->id), 'url' => route('bills.invoice-design', $b->id), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => $b->pol_vehicle_no ?: ($b->pol_vehicle_type ?: '-'), 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $b->department?->name ?? 'General', 'trunc' => true, 'align' => 'left'],
                ['text' => $b->invoice_date ? $b->invoice_date->format('d-M-Y') : '-'],
                ['text' => 'Rs. ' . number_format((float) $b->net_amount, 0), 'style' => 'font-weight:800;color:#15803D;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Bill #', 'Vehicle / Type', 'Department', 'Bill Date', 'Amount'],
            'rows' => $rows,
            'empty' => 'No POL Bills Found',
        ];
    }

    private static function buildFuelRatesData(): array
    {
        $rates = FuelRate::orderByDesc('rate_date')->take(5)->get();
        $latest = $rates->first();
        $kpis = [
            ['label' => 'Petrol Rate', 'value' => $latest ? ('Rs. ' . number_format((float) $latest->premier_rate, 2)) : '0.00', 'icon' => 'fa-solid fa-gas-pump', 'bg' => 'linear-gradient(180deg,#1E88E5 0%,#0866D9 100%)', 'valColor' => '#0B2863', 'cls' => 'is-blue'],
            ['label' => 'Diesel Rate', 'value' => $latest ? ('Rs. ' . number_format((float) $latest->diesel_rate, 2)) : '0.00', 'icon' => 'fa-solid fa-truck', 'bg' => 'linear-gradient(180deg,#FBBF24 0%,#D97706 100%)', 'valColor' => '#B45309', 'cls' => 'is-amber'],
            ['label' => 'CNG Rate', 'value' => $latest ? ('Rs. ' . number_format((float) $latest->cng_rate, 2)) : '0.00', 'icon' => 'fa-solid fa-fire-flame-simple', 'bg' => 'linear-gradient(180deg,#22C55E 0%,#15803D 100%)', 'valColor' => '#15803D', 'cls' => 'is-green'],
        ];
        $rows = $rates->values()->map(function ($r, $idx) {
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $r->rate_date ? $r->rate_date->format('d-M-Y') : '-', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => 'Rs. ' . number_format((float) $r->premier_rate, 2), 'style' => 'font-weight:700;'],
                ['text' => 'Rs. ' . number_format((float) $r->diesel_rate, 2), 'style' => 'font-weight:700;'],
                ['text' => 'Rs. ' . number_format((float) $r->cng_rate, 2), 'style' => 'font-weight:700;color:#15803D;'],
            ];
        })->all();

        return [
            'kind' => 'kpis_table',
            'kpis' => $kpis,
            'headers' => ['Sr. No.', 'Rate Date', 'Petrol', 'Diesel', 'CNG'],
            'rows' => $rows,
            'empty' => 'No Daily Fuel Rates Found',
        ];
    }

    private static function buildChequesData(): array
    {
        $rows = Cheque::with('department')->latest('id')->take(5)->get()->values()->map(function ($c, $idx) {
            $status = $c->bill_id ? 'Matched' : ($c->agpr_status ?: 'Pending');
            $badge = $c->bill_id
                ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;'
                : 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $c->token_number ?: ($c->document_number ?: ('CHQ-' . $c->id)), 'url' => route('cheques.index'), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => $c->department?->name ?? ($c->department_name ?: 'General'), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => 'Rs. ' . number_format((float) $c->cheque_amount, 0), 'style' => 'font-weight:800;color:#0F172A;'],
                ['badge' => ucfirst((string) $status), 'badge_style' => $badge],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Token / Doc #', 'Department', 'Cheque Amt', 'Status'],
            'rows' => $rows,
            'empty' => 'No Cheque Records Found',
        ];
    }

    private static function buildDepartmentsData(): array
    {
        $rows = Department::orderByDesc('id')->take(5)->get()->values()->map(function ($d, $idx) {
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $d->code ?: '-', 'style' => 'font-weight:800;color:#0866D9;'],
                ['text' => $d->name, 'url' => route('departments.show', $d->id), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $d->city ?: '-'],
                ['text' => 'Rs. ' . number_format((float) $d->budget_allocated, 0), 'style' => 'font-weight:800;color:#15803D;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Cost Centre', 'Department Name', 'City', 'Budget'],
            'rows' => $rows,
            'empty' => 'No Departments Found',
        ];
    }

    private static function buildProductsData(): array
    {
        $rows = Product::latest('id')->take(5)->get()->values()->map(function ($p, $idx) {
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $p->item_code ?: ('PRD-' . $p->id), 'style' => 'font-weight:800;color:#0866D9;'],
                ['text' => Str::limit($p->description ?: '-', 30), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $p->unit ?: 'Nos'],
                ['text' => 'Rs. ' . number_format((float) $p->default_price, 0), 'style' => 'font-weight:800;color:#0F172A;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Item Code', 'Description', 'Unit', 'Default Price'],
            'rows' => $rows,
            'empty' => 'No Catalogue Items Found',
        ];
    }

    private static function buildBillingLedgerData(): array
    {
        $rows = DepartmentBillingLedgerEntry::with('department')->latest('id')->take(5)->get()->values()->map(function ($e, $idx) {
            $total = (float) ($e->quantity ?: 1) * (float) ($e->rate ?: 0);
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $e->financial_year ?: '-'],
                ['text' => $e->department?->name ?? ($e->organization ?: 'Department'), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $e->vendor_name ?: '-', 'trunc' => true, 'align' => 'left'],
                ['text' => 'Rs. ' . number_format($total, 0), 'style' => 'font-weight:800;color:#0F172A;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'FY', 'Organization / Dept', 'Vendor', 'Amount'],
            'rows' => $rows,
            'empty' => 'No Billing Ledger Entries Found',
        ];
    }

    private static function buildExpensesData(): array
    {
        $rows = Expense::with('department')->latest('expense_date')->latest('id')->take(5)->get()->values()->map(function ($e, $idx) {
            $status = ucfirst((string) ($e->status ?: 'Paid'));
            $badge = in_array(strtolower($status), ['paid', 'approved'], true)
                ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;'
                : 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $e->voucher_no ?: ('EXP-' . $e->id), 'url' => route('expenses.module.show', $e->id), 'style' => 'color:#0866D9;font-weight:800;'],
                ['text' => Str::limit($e->title ?: 'Expense', 28), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => 'Rs. ' . number_format((float) $e->amount, 0), 'style' => 'font-weight:800;color:#DC2626;'],
                ['badge' => $status, 'badge_style' => $badge],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Voucher #', 'Expense Title', 'Amount', 'Status'],
            'rows' => $rows,
            'empty' => 'No Operational Expenses Found',
        ];
    }

    private static function buildBankAccountsData(): array
    {
        $rows = BankAccount::orderByDesc('is_default')->orderBy('bank_name')->take(5)->get()->values()->map(function ($b, $idx) {
            $typeLabel = $b->is_vault ? 'Cash Vault' : 'Bank Account';
            $badge = $b->is_vault
                ? 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;'
                : 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $b->bank_name, 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $b->account_title, 'trunc' => true, 'align' => 'left'],
                ['badge' => $typeLabel, 'badge_style' => $badge],
                ['text' => 'Rs. ' . number_format((float) $b->current_balance, 0), 'style' => 'font-weight:800;color:#15803D;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Bank / Vault', 'Account Title', 'Type', 'Balance'],
            'rows' => $rows,
            'empty' => 'No Bank Accounts Found',
        ];
    }

    private static function buildCompaniesData(): array
    {
        $rows = Company::withCount('bills')->orderBy('company_name')->take(5)->get()->values()->map(function ($c, $idx) {
            $active = ($c->status ?? 'active') === 'active';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $c->company_name ?: $c->name, 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $c->vendor_no ?: '-', 'style' => 'font-weight:700;color:#0866D9;'],
                ['text' => (string) ($c->bills_count ?? 0), 'style' => 'font-weight:700;'],
                ['badge' => $active ? 'Active' : 'Inactive', 'badge_style' => $active ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;' : 'background:#F1F5F9;color:#475569;border:1px solid #CBD5E1;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Company Name', 'Vendor No.', 'Bills', 'Status'],
            'rows' => $rows,
            'empty' => 'No Bidding Companies Found',
        ];
    }

    private static function buildSerialsData(): array
    {
        $rows = BillSerialNumber::with('company')->latest('id')->take(5)->get()->values()->map(function ($s, $idx) {
            $st = ucfirst((string) ($s->status ?: 'available'));
            $badge = match (strtolower($st)) {
                'available' => 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;',
                'used' => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;',
                default => 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;',
            };
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $s->company?->name ?? 'Company', 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $s->bill_no ?: ($s->serial_no ?: '-'), 'style' => 'font-weight:800;color:#0866D9;'],
                ['text' => $s->used_in_bill ?: '-'],
                ['badge' => $st, 'badge_style' => $badge],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Company', 'Serial / Bill #', 'Used In', 'Status'],
            'rows' => $rows,
            'empty' => 'No Invoice Serials Found',
        ];
    }

    private static function buildUsersData(): array
    {
        $rows = User::latest('id')->take(5)->get()->values()->map(function ($u, $idx) {
            $active = ($u->status ?? 'active') === 'active';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $u->name, 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $u->getRoleDisplayName(), 'style' => 'font-weight:700;color:#0866D9;'],
                ['text' => $u->last_login_at ? $u->last_login_at->copy()->timezone('Asia/Karachi')->format('d-M h:i A') : 'Never', 'style' => 'font-size:11.5px;'],
                ['badge' => $active ? 'Active' : 'Inactive', 'badge_style' => $active ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;' : 'background:#FEE2E2;color:#DC2626;border:1px solid #FCA5A5;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'User Name', 'Role', 'Last Login (PKT)', 'Status'],
            'rows' => $rows,
            'empty' => 'No Users Found',
        ];
    }

    private static function buildActivityLogsData(): array
    {
        $rows = ActivityLog::with('user')->latest('id')->take(5)->get()->values()->map(function ($log, $idx) {
            $time = $log->created_at ? $log->created_at->copy()->timezone('Asia/Karachi')->format('d-M h:i A') : '-';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => $time, 'style' => 'font-size:11.5px;'],
                ['text' => $log->user?->name ?? 'System', 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['badge' => ucfirst((string) $log->action), 'badge_style' => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;'],
                ['text' => $log->module ?: '-', 'trunc' => true],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Time (PKT)', 'User', 'Action', 'Module'],
            'rows' => $rows,
            'empty' => 'No Activity Logs Found',
        ];
    }

    private static function buildAdvanceDashboardData(): array
    {
        $totalDebit = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_DEBIT)->sum('debit_amount');
        if ($totalDebit <= 0) {
            $totalDebit = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_DEBIT)->sum('amount');
        }
        $totalCredit = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)->sum('credit_amount');
        if ($totalCredit <= 0) {
            $totalCredit = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)->sum('amount');
        }
        $outstanding = max(0, $totalDebit - $totalCredit);

        $kpis = [
            ['label' => 'Total Advances', 'value' => 'Rs. ' . number_format($totalDebit, 0), 'icon' => 'fa-solid fa-coins', 'bg' => 'linear-gradient(180deg,#1E88E5 0%,#0866D9 100%)', 'valColor' => '#0B2863', 'cls' => 'is-blue'],
            ['label' => 'Recovered', 'value' => 'Rs. ' . number_format($totalCredit, 0), 'icon' => 'fa-solid fa-check', 'bg' => 'linear-gradient(180deg,#22C55E 0%,#15803D 100%)', 'valColor' => '#15803D', 'cls' => 'is-green'],
            ['label' => 'Outstanding', 'value' => 'Rs. ' . number_format($outstanding, 0), 'icon' => 'fa-solid fa-hourglass-half', 'bg' => 'linear-gradient(180deg,#EF4444 0%,#DC2626 100%)', 'valColor' => '#DC2626', 'cls' => 'is-red'],
        ];

        $rows = AdvanceTransaction::with('department')
            ->where('transaction_type', AdvanceTransaction::TYPE_CREDIT)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get()
            ->values()
            ->map(function ($t, $idx) {
                $amt = (float) ($t->credit_amount > 0 ? $t->credit_amount : $t->amount);
                return [
                    ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                    ['text' => $t->transaction_date ? $t->transaction_date->format('d-M-Y') : '-'],
                    ['text' => $t->department?->name ?? 'General', 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                    ['text' => $t->reference_no ?: '-'],
                    ['text' => 'Rs. ' . number_format($amt, 0), 'style' => 'font-weight:800;color:#15803D;'],
                ];
            })->all();

        return [
            'kind' => 'kpis_table',
            'kpis' => $kpis,
            'headers' => ['Sr. No.', 'Date', 'Department', 'Ref #', 'Received Amt'],
            'rows' => $rows,
            'empty' => 'No Received Advance Payments Found',
        ];
    }

    private static function buildBackupsData(): array
    {
        $rows = ErpBackup::latest('id')->take(5)->get()->values()->map(function ($b, $idx) {
            $ok = strtolower((string) $b->status) === 'completed';
            return [
                ['text' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT), 'style' => 'font-weight:700;color:#475569;'],
                ['text' => Str::limit($b->name ?: 'Backup', 24), 'trunc' => true, 'align' => 'left', 'style' => 'font-weight:700;color:#0B2863;'],
                ['text' => $b->created_at ? $b->created_at->copy()->timezone('Asia/Karachi')->format('d-M h:i A') : '-'],
                ['text' => $b->humanSize(), 'style' => 'font-weight:700;'],
                ['badge' => ucfirst((string) ($b->status ?: 'Completed')), 'badge_style' => $ok ? 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;' : 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;'],
            ];
        })->all();

        return [
            'kind' => 'table',
            'headers' => ['Sr. No.', 'Backup Name', 'Created (PKT)', 'Size', 'Status'],
            'rows' => $rows,
            'empty' => 'No System Backups Found',
        ];
    }
}
