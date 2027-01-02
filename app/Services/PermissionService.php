<?php

namespace App\Services;

use App\Models\RolePermissionSetting;
use Illuminate\Support\Facades\Schema;

class PermissionService
{
    /**
     * All available roles in the system
     */
    public const ROLES = [
        'admin' => [
            'key' => 'admin',
            'name' => 'Administrator',
            'badge' => 'bg-rose-100 text-rose-800 border-rose-200',
            'dot' => 'bg-rose-500',
            'description' => 'Unrestricted access to all modules, financial data, user management, and system logs.',
        ],
        'manager' => [
            'key' => 'manager',
            'name' => 'Operations Manager',
            'badge' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'dot' => 'bg-indigo-500',
            'description' => 'Can manage Bills, Cheques, Departments, Companies, Products, and view activity logs.',
        ],
        'accountant' => [
            'key' => 'accountant',
            'name' => 'Accountant / Treasury Officer',
            'badge' => 'bg-blue-100 text-blue-800 border-blue-200',
            'dot' => 'bg-blue-500',
            'description' => 'Can create and process Bills, generate Invoices, manage AGPR Cheques and deductions.',
        ],
        'operator' => [
            'key' => 'operator',
            'name' => 'Data Entry Operator',
            'badge' => 'bg-amber-100 text-amber-800 border-amber-200',
            'dot' => 'bg-amber-500',
            'description' => 'Can enter new bills, upload products, and enter cheque details. Cannot delete or change system settings.',
        ],
        'auditor' => [
            'key' => 'auditor',
            'name' => 'Auditor / Inspector',
            'badge' => 'bg-purple-100 text-purple-800 border-purple-200',
            'dot' => 'bg-purple-500',
            'description' => 'Read-only access to all financial statements, bills, cheques, and the complete audit trail.',
        ],
        'vendor' => [
            'key' => 'vendor',
            'name' => 'Vendor / Supplier',
            'badge' => 'bg-slate-100 text-slate-800 border-slate-200',
            'dot' => 'bg-slate-500',
            'description' => 'Limited supplier portal access to view their own bills and tenders.',
        ],
    ];

    /**
     * All system permissions categorized by module
     */
    public const PERMISSIONS = [
        'Dashboard Sections' => [
            'dashboard.welcome' => 'Show Welcome Banner & Firm Profile Shortcut',
            'dashboard.quick_access' => 'Show Quick Access Shortcut Buttons',
            'dashboard.todos' => 'Show To-Do List KPIs & Recent Tasks',
            'dashboard.budget' => 'Show Budget Utilization Overview Chart & KPIs',
            'dashboard.invoices' => 'Show Recent Invoices Table on Dashboard',
            'dashboard.advances' => 'Show Recent Advance Transactions Table on Dashboard',
        ],
        'Tender Management System' => [
            'tenders.view' => 'View Tender Register, Contracts & Pipeline',
            'tenders.create' => 'Create & Float New Tenders',
            'tenders.manage' => 'Edit, Award & Manage Tender Documents',
            'tsp.manage' => 'Access Tender Sales & Purchase (Purchases, Sales & Profit)',
        ],
        'EPADS 2.0 Management' => [
            'epads.view' => 'View EPADS Records & Reports',
            'epads.manage' => 'Create, Edit & Manage EPADS Records',
        ],
        'Bills & Invoices' => [
            'bills.view' => 'View bills, invoices, daily reports & print queue',
            'bills.create' => 'Create bills, POL bills & generate invoices',
            'bills.edit' => 'Edit bills, items & prices',
            'bills.status' => 'Change bill payment status (Draft/Pending/Paid)',
            'bills.delete' => 'Delete bills and invoice records',
            'bills.fuel_rates' => 'View & manage Daily Fuel Rates',
            'bills.ledger' => 'View & export Department Billing Ledger',
        ],
        'Cheques & AGPR Deductions' => [
            'cheques.view' => 'View cheques & AGPR reconciliation statement',
            'cheques.create' => 'Record cheques, tokens & tax deductions',
            'cheques.delete' => 'Delete cheque records',
        ],
        'Departments & Budget' => [
            'departments.view' => 'View departments and budget status',
            'departments.manage' => 'Manage departments, budget releases & head codes',
        ],
        'Companies & Letterheads' => [
            'companies.view' => 'View Bidding Companies setup',
            'companies.manage' => 'Add/Edit bidding companies & profiles',
            'letterheads.manage' => 'Access Official Letterheads & Inner Body Designer',
            'bill_serials.manage' => 'Access Invoice Number Management (Bill & Serial Numbers)',
        ],
        'Products Catalog' => [
            'products.view' => 'Browse products and pricing catalog',
            'products.manage' => 'Add, import CSV and delete products',
        ],
        'Finance, Expenses & Banks' => [
            'finance.view' => 'View finance dashboard, bank accounts & cashbook',
            'finance.expenses' => 'Access Expense Management System overview & ledgers',
            'finance.expenses.view' => 'View expense ledgers, cost center & cash flow trackers',
            'finance.expenses.create' => 'Create new expense entries & schedule reminders',
            'finance.expenses.edit' => 'Edit expense records & record payments',
            'finance.expenses.delete' => 'Cancel/reverse or remove expense records',
            'finance.expenses.export' => 'Export expense ledgers, cost centers & cash flows',
            'finance.expenses.attachments' => 'Upload, view & download expense vouchers',
            'finance.expenses.freeze' => 'Freeze / unfreeze paid expense records',
            'finance.banks' => 'Add and manage bank accounts & opening balances',
            'finance.transfers' => 'Execute fund transfers between bank accounts',
            'finance.banks.addedit' => 'Add / Edit Bank Accounts',
            'finance.bankvaults.view' => 'View Bank Accounts & Vaults',
            'finance.vaults.addedit' => 'Add / Edit Vaults (Cash Vault)',
            'finance.bankvaults.transactions' => 'View Bank & Vault Transactions (Register)',
            'finance.bankvaults.depositwithdraw' => 'Deposit & Withdraw Funds (Bank / Vault)',
            'finance.bankvaults.reports' => 'Export Bank & Vault Reports',
            'finance.bankvaults.reverse' => 'Delete / Reverse Transactions (With Authorization)',
        ],
        'Advance Payment Management' => [
            'advance_payments.view' => 'View Advance Payment Dashboard, Register & Statements',
            'advance_payments.manage' => 'Record, Edit & Manage Advances and Payments',
        ],
        'To-Do List & Tasks' => [
            'todos.view' => 'View To-Do List & Reminders',
            'todos.manage' => 'Create, Complete & Delete Tasks',
        ],
        'System Settings' => [
            'settings.color_theme' => 'Color Theme Setting (Custom Colors & Module Themes)',
            'settings.font_system' => 'Font System Setting (Font Family, Size & Weights)',
            'settings.popup_language' => 'Popup Language Setting (English / Roman Urdu)',
            'settings.email_smtp' => 'Email & SMTP Setting (Password Reset & Mail Server)',
            'settings.dashboard_widgets' => 'Dashboard Widgets Setup (Customize Bottom 4 Boxes)',
            'settings.backup' => 'Complete Data Backup & Safe Restore',
            'company.profile' => 'Company Profile & Overview',
        ],
        'User Management' => [
            'users.view' => 'View system user accounts',
            'users.manage' => 'Create, edit, suspend users and assign roles',
        ],
        'Audit Trail & Activity Log' => [
            'activity_logs.view' => 'View complete system audit trail',
            'activity_logs.bankvaults' => 'View Bank & Vault Security Logs (Account, vault, balance view & transaction logs)',
        ],
    ];

    /**
     * Default permissions mapped to each role
     */
    public static function getDefaultRolePermissions(string $role): array
    {
        $allPermissions = array_keys(self::getAllPermissionsFlat());

        return match ($role) {
            'admin' => $allPermissions,
            'manager' => [
                'dashboard.welcome', 'dashboard.quick_access', 'dashboard.todos', 'dashboard.budget', 'dashboard.invoices', 'dashboard.advances',
                'tenders.view', 'tenders.create', 'tenders.manage', 'tsp.manage',
                'epads.view', 'epads.manage',
                'bills.view', 'bills.create', 'bills.edit', 'bills.status', 'bills.fuel_rates', 'bills.ledger',
                'cheques.view', 'cheques.create',
                'departments.view', 'departments.manage',
                'companies.view', 'companies.manage', 'letterheads.manage', 'bill_serials.manage',
                'products.view', 'products.manage',
                'finance.view', 'finance.expenses', 'finance.banks', 'finance.transfers',
                'advance_payments.view', 'advance_payments.manage',
                'todos.view', 'todos.manage',
                'settings.backup', 'company.profile',
                'users.view',
                'activity_logs.view',
            ],
            'accountant' => [
                'dashboard.welcome', 'dashboard.quick_access', 'dashboard.todos', 'dashboard.budget', 'dashboard.invoices', 'dashboard.advances',
                'bills.view', 'bills.create', 'bills.edit', 'bills.status', 'bills.fuel_rates', 'bills.ledger',
                'cheques.view', 'cheques.create',
                'departments.view',
                'companies.view', 'bill_serials.manage',
                'products.view', 'products.manage',
                'finance.view', 'finance.expenses', 'finance.banks', 'finance.transfers',
                'finance.banks.addedit', 'finance.bankvaults.view', 'finance.vaults.addedit',
                'finance.bankvaults.transactions', 'finance.bankvaults.depositwithdraw', 'finance.bankvaults.reports',
                'advance_payments.view', 'advance_payments.manage',
                'todos.view', 'todos.manage',
                'company.profile',
                'activity_logs.view', 'activity_logs.bankvaults',
            ],
            'operator' => [
                'dashboard.welcome', 'dashboard.quick_access', 'dashboard.todos', 'dashboard.budget', 'dashboard.invoices', 'dashboard.advances',
                'tenders.view', 'tenders.create',
                'epads.view', 'epads.manage',
                'bills.view', 'bills.create', 'bills.fuel_rates',
                'cheques.view', 'cheques.create',
                'departments.view',
                'companies.view',
                'products.view',
                'finance.view', 'finance.expenses',
                'advance_payments.view',
                'todos.view', 'todos.manage',
                'company.profile',
            ],
            'auditor' => [
                'dashboard.welcome', 'dashboard.quick_access', 'dashboard.todos', 'dashboard.budget', 'dashboard.invoices', 'dashboard.advances',
                'tenders.view',
                'epads.view',
                'bills.view', 'bills.ledger',
                'cheques.view',
                'finance.view',
                'departments.view',
                'companies.view',
                'products.view',
                'advance_payments.view',
                'todos.view',
                'company.profile',
                'users.view',
                'activity_logs.view',
            ],
            'vendor' => [
                'dashboard.welcome',
                'tenders.view',
                'bills.view',
                'company.profile',
            ],
            default => ['dashboard.welcome', 'bills.view'],
        };
    }

    /**
     * Return flat list of permission key => label
     */
    public static function getAllPermissionsFlat(): array
    {
        $flat = [];
        foreach (self::PERMISSIONS as $group => $items) {
            foreach ($items as $key => $label) {
                $flat[$key] = $label;
            }
        }
        return $flat;
    }

    /**
     * Get active permissions for a given role (checking database override or fallback)
     */
    public static function getPermissionsForRole(string $role): array
    {
        if ($role === 'admin') {
            return array_keys(self::getAllPermissionsFlat());
        }

        try {
            if (Schema::hasTable('role_permission_settings')) {
                $setting = RolePermissionSetting::where('role', $role)->first();
                if ($setting && is_array($setting->permissions)) {
                    return $setting->permissions;
                }
            }
        } catch (\Throwable) {
            // fallback
        }

        return self::getDefaultRolePermissions($role);
    }
}
