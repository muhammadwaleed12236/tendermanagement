<?php

namespace App\Services;

use App\Models\ErpSystemSetting;
use App\Models\QuickAccessButton;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ErpThemeService
{
    public const GLOBAL_MODULE_KEY = '_global';

    public static function modules(): array
    {
        return [
            'dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-solid fa-gauge-high'],
            'master_data' => ['label' => 'Master Data', 'icon' => 'fa-solid fa-database'],
            'purchase' => ['label' => 'Purchase', 'icon' => 'fa-solid fa-cart-shopping'],
            'advance_payment' => ['label' => 'Advance Payment', 'icon' => 'fa-solid fa-wallet'],
            'billing_cheques' => ['label' => 'Billing & Cheques', 'icon' => 'fa-solid fa-file-invoice-dollar'],
            'tender_management' => ['label' => 'Tender Management', 'icon' => 'fa-solid fa-gavel'],
            'accounts_finance' => ['label' => 'Accounts & Finance', 'icon' => 'fa-solid fa-landmark'],
            'reports' => ['label' => 'Reports', 'icon' => 'fa-solid fa-chart-column'],
            'system_settings' => ['label' => 'System Settings', 'icon' => 'fa-solid fa-gear'],
        ];
    }

    public static function defaultColors(): array
    {
        return [
            'active_preset' => 'blue',
            // Page & Layout
            'top_main_heading' => '#0866D9',
            'page_bg' => '#F5F8FE',
            'card_bg' => '#FFFFFF',
            'section_bg' => '#E3F2FD',
            'border_line' => '#1565C0',
            // Headings
            'main_heading_color' => '#FFFFFF',
            'section_heading_bg' => '#0866D9',
            'section_heading_text' => '#FFFFFF',
            'subsection_heading_color' => '#0D47A1',
            'heading_text' => '#0D47A1',
            'heading_bg_color' => '#0866D9',
            // Tables
            'table_header_bg' => '#0866D9',
            'table_header_text' => '#FFFFFF',
            'table_body_bg' => '#F5F8FE',
            'table_body_text' => '#1F2937',
            'table_border' => '#1565C0',
            'table_row_hover' => '#EAF3FF',
            'table_total_bg' => '#E3F2FD',
            'table_total_text' => '#0B2863',
            // Buttons
            'btn_primary' => '#0866D9',
            'btn_secondary' => '#E3F2FD',
            'btn_save' => '#0866D9',
            'btn_edit' => '#F59E0B',
            'btn_delete' => '#DC2626',
            'btn_view' => '#16A34A',
            'btn_print' => '#0D47A1',
            'btn_pdf' => '#B91C1C',
            'btn_import' => '#0284C7',
            'btn_export' => '#0D9488',
            'btn_document' => '#4F46E5',
            'btn_cancel' => '#64748B',
            'btn_text' => '#FFFFFF',
            'btn_border' => '#1565C0',
            'btn_hover' => '#0052B4',
            // Text & Links
            'normal_text' => '#1F2937',
            'label_text' => '#0B2863',
            'placeholder_text' => '#94A3B8',
            'accent_link' => '#0288D1',
            'icon_color' => '#0866D9',
            // Cards & Other UI
            'card_border' => '#C9E1FF',
            'card_heading' => '#0B2863',
            'card_desc' => '#64748B',
            'summary_number' => '#0866D9',
            'summary_icon' => '#0866D9',
            'success_color' => '#16A34A',
            'warning_color' => '#F59E0B',
            'danger_color' => '#DC2626',
            'info_color' => '#0288D1',
            'input_bg' => '#FFFFFF',
            'input_border' => '#9DC0EC',
            'input_text' => '#0F172A',
            'input_focus_border' => '#0866D9',
            'dropdown_bg' => '#FFFFFF',
        ];
    }

    public static function predefinedThemes(): array
    {
        return [
            'blue' => [
                'name' => 'Blue (Default)',
                'swatch' => '#0866D9',
                'soft' => '#E3F2FD',
                'colors' => [
                    'top_main_heading' => '#0866D9',
                    'section_heading_bg' => '#0866D9',
                    'section_bg' => '#E3F2FD',
                    'page_bg' => '#F5F8FE',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#C9E1FF',
                    'table_header_bg' => '#0866D9',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#F5F8FE',
                    'table_total_bg' => '#E3F2FD',
                    'table_total_text' => '#0B2863',
                    'table_border' => '#1565C0',
                    'table_row_hover' => '#EAF3FF',
                    'border_line' => '#1565C0',
                    'btn_primary' => '#0866D9',
                    'btn_secondary' => '#E3F2FD',
                    'btn_save' => '#0866D9',
                    'btn_hover' => '#0052B4',
                    'btn_border' => '#1565C0',
                    'btn_print' => '#0D47A1',
                    'accent_link' => '#0288D1',
                    'heading_text' => '#0D47A1',
                    'subsection_heading_color' => '#0D47A1',
                    'card_heading' => '#0B2863',
                    'label_text' => '#0B2863',
                    'icon_color' => '#0866D9',
                    'summary_number' => '#0866D9',
                    'summary_icon' => '#0866D9',
                    'input_border' => '#9DC0EC',
                    'input_focus_border' => '#0866D9',
                ],
            ],
            'teal' => [
                'name' => 'Teal',
                'swatch' => '#0F766E',
                'soft' => '#CCFBF1',
                'colors' => [
                    'top_main_heading' => '#0F766E',
                    'section_heading_bg' => '#0D9488',
                    'section_bg' => '#CCFBF1',
                    'page_bg' => '#F0FDFA',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#99F6E4',
                    'table_header_bg' => '#0F766E',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#F4FFFD',
                    'table_total_bg' => '#CCFBF1',
                    'table_total_text' => '#115E59',
                    'table_border' => '#0D9488',
                    'table_row_hover' => '#E6FFFA',
                    'border_line' => '#0D9488',
                    'btn_primary' => '#0F766E',
                    'btn_secondary' => '#CCFBF1',
                    'btn_save' => '#0F766E',
                    'btn_hover' => '#115E59',
                    'btn_border' => '#0D9488',
                    'btn_print' => '#134E4A',
                    'accent_link' => '#0D9488',
                    'heading_text' => '#115E59',
                    'subsection_heading_color' => '#115E59',
                    'card_heading' => '#134E4A',
                    'label_text' => '#134E4A',
                    'icon_color' => '#0F766E',
                    'summary_number' => '#0F766E',
                    'summary_icon' => '#0F766E',
                    'input_border' => '#5EEAD4',
                    'input_focus_border' => '#0F766E',
                ],
            ],
            'green' => [
                'name' => 'Green',
                'swatch' => '#15803D',
                'soft' => '#DCFCE7',
                'colors' => [
                    'top_main_heading' => '#15803D',
                    'section_heading_bg' => '#16A34A',
                    'section_bg' => '#DCFCE7',
                    'page_bg' => '#F0FDF4',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#BBF7D0',
                    'table_header_bg' => '#15803D',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#F5FEF8',
                    'table_total_bg' => '#DCFCE7',
                    'table_total_text' => '#14532D',
                    'table_border' => '#16A34A',
                    'table_row_hover' => '#E8FDF0',
                    'border_line' => '#16A34A',
                    'btn_primary' => '#15803D',
                    'btn_secondary' => '#DCFCE7',
                    'btn_save' => '#15803D',
                    'btn_hover' => '#166534',
                    'btn_border' => '#16A34A',
                    'btn_print' => '#14532D',
                    'accent_link' => '#16A34A',
                    'heading_text' => '#14532D',
                    'subsection_heading_color' => '#14532D',
                    'card_heading' => '#14532D',
                    'label_text' => '#14532D',
                    'icon_color' => '#15803D',
                    'summary_number' => '#15803D',
                    'summary_icon' => '#15803D',
                    'input_border' => '#86EFAC',
                    'input_focus_border' => '#15803D',
                ],
            ],
            'purple' => [
                'name' => 'Purple',
                'swatch' => '#6D28D9',
                'soft' => '#EDE9FE',
                'colors' => [
                    'top_main_heading' => '#6D28D9',
                    'section_heading_bg' => '#7C3AED',
                    'section_bg' => '#EDE9FE',
                    'page_bg' => '#FAF5FF',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#DDD6FE',
                    'table_header_bg' => '#6D28D9',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#FBF8FF',
                    'table_total_bg' => '#EDE9FE',
                    'table_total_text' => '#4C1D95',
                    'table_border' => '#7C3AED',
                    'table_row_hover' => '#F3EEFF',
                    'border_line' => '#7C3AED',
                    'btn_primary' => '#6D28D9',
                    'btn_secondary' => '#EDE9FE',
                    'btn_save' => '#6D28D9',
                    'btn_hover' => '#5B21B6',
                    'btn_border' => '#7C3AED',
                    'btn_print' => '#4C1D95',
                    'accent_link' => '#7C3AED',
                    'heading_text' => '#4C1D95',
                    'subsection_heading_color' => '#4C1D95',
                    'card_heading' => '#4C1D95',
                    'label_text' => '#4C1D95',
                    'icon_color' => '#6D28D9',
                    'summary_number' => '#6D28D9',
                    'summary_icon' => '#6D28D9',
                    'input_border' => '#C4B5FD',
                    'input_focus_border' => '#6D28D9',
                ],
            ],
            'orange' => [
                'name' => 'Orange',
                'swatch' => '#D9530F',
                'soft' => '#FFEDD5',
                'colors' => [
                    'top_main_heading' => '#D9530F',
                    'section_heading_bg' => '#EA580C',
                    'section_bg' => '#FFEDD5',
                    'page_bg' => '#FFF7ED',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#FED7AA',
                    'table_header_bg' => '#D9530F',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#FFFAF5',
                    'table_total_bg' => '#FFEDD5',
                    'table_total_text' => '#9A3412',
                    'table_border' => '#EA580C',
                    'table_row_hover' => '#FFF1E6',
                    'border_line' => '#EA580C',
                    'btn_primary' => '#D9530F',
                    'btn_secondary' => '#FFEDD5',
                    'btn_save' => '#D9530F',
                    'btn_hover' => '#C2410C',
                    'btn_border' => '#EA580C',
                    'btn_print' => '#9A3412',
                    'accent_link' => '#EA580C',
                    'heading_text' => '#9A3412',
                    'subsection_heading_color' => '#9A3412',
                    'card_heading' => '#9A3412',
                    'label_text' => '#9A3412',
                    'icon_color' => '#D9530F',
                    'summary_number' => '#D9530F',
                    'summary_icon' => '#D9530F',
                    'input_border' => '#FDBA74',
                    'input_focus_border' => '#D9530F',
                ],
            ],
            'red' => [
                'name' => 'Red',
                'swatch' => '#B91C1C',
                'soft' => '#FEE2E2',
                'colors' => [
                    'top_main_heading' => '#B91C1C',
                    'section_heading_bg' => '#DC2626',
                    'section_bg' => '#FEE2E2',
                    'page_bg' => '#FEF2F2',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#FECACA',
                    'table_header_bg' => '#B91C1C',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#FFF8F8',
                    'table_total_bg' => '#FEE2E2',
                    'table_total_text' => '#7F1D1D',
                    'table_border' => '#DC2626',
                    'table_row_hover' => '#FEECEC',
                    'border_line' => '#DC2626',
                    'btn_primary' => '#B91C1C',
                    'btn_secondary' => '#FEE2E2',
                    'btn_save' => '#B91C1C',
                    'btn_hover' => '#991B1B',
                    'btn_border' => '#DC2626',
                    'btn_print' => '#7F1D1D',
                    'accent_link' => '#DC2626',
                    'heading_text' => '#7F1D1D',
                    'subsection_heading_color' => '#7F1D1D',
                    'card_heading' => '#7F1D1D',
                    'label_text' => '#7F1D1D',
                    'icon_color' => '#B91C1C',
                    'summary_number' => '#B91C1C',
                    'summary_icon' => '#B91C1C',
                    'input_border' => '#FCA5A5',
                    'input_focus_border' => '#B91C1C',
                ],
            ],
            'slate' => [
                'name' => 'Slate',
                'swatch' => '#334155',
                'soft' => '#E2E8F0',
                'colors' => [
                    'top_main_heading' => '#334155',
                    'section_heading_bg' => '#475569',
                    'section_bg' => '#E2E8F0',
                    'page_bg' => '#F8FAFC',
                    'card_bg' => '#FFFFFF',
                    'card_border' => '#CBD5E1',
                    'table_header_bg' => '#334155',
                    'table_header_text' => '#FFFFFF',
                    'table_body_bg' => '#F8FAFC',
                    'table_total_bg' => '#E2E8F0',
                    'table_total_text' => '#0F172A',
                    'table_border' => '#475569',
                    'table_row_hover' => '#F1F5F9',
                    'border_line' => '#475569',
                    'btn_primary' => '#334155',
                    'btn_secondary' => '#E2E8F0',
                    'btn_save' => '#334155',
                    'btn_hover' => '#1E293B',
                    'btn_border' => '#475569',
                    'btn_print' => '#0F172A',
                    'accent_link' => '#475569',
                    'heading_text' => '#0F172A',
                    'subsection_heading_color' => '#0F172A',
                    'card_heading' => '#0F172A',
                    'label_text' => '#0F172A',
                    'icon_color' => '#334155',
                    'summary_number' => '#334155',
                    'summary_icon' => '#334155',
                    'input_border' => '#94A3B8',
                    'input_focus_border' => '#334155',
                ],
            ],
        ];
    }

    public static function defaultFonts(): array
    {
        return [
            'font_family' => 'Inter',
            'font_size' => '14',
            'heading_weight' => '700',
            'heading_size' => '16',
            'section_heading_weight' => '600',
            'section_heading_size' => '14',
            'table_heading_weight' => '600',
            'table_heading_size' => '14',
            'body_weight' => '400',
            'body_size' => '14',
            'amount_weight' => '700',
            'amount_size' => '14',
            'button_weight' => '700',
            'button_size' => '14',
            'label_weight' => '500',
            'label_size' => '14',
        ];
    }

    public static function supportedFontFamilies(): array
    {
        $fonts = [
            // Existing System & Modern Fonts
            'Inter' => 'Inter (System Default)',
            'Plus Jakarta Sans' => 'Plus Jakarta Sans',
            'Roboto' => 'Roboto',
            'Poppins' => 'Poppins',
            'Open Sans' => 'Open Sans',
            'Figtree' => 'Figtree',
            // Company Letterhead & Invoice Template Fonts
            'Arial' => 'Arial',
            'Arial Narrow' => 'Arial Narrow',
            'Bahnschrift' => 'Bahnschrift',
            'Bahnschrift SemiBold' => 'Bahnschrift SemiBold',
            'Barlow Semi Condensed' => 'Barlow Semi Condensed',
            'Calibri' => 'Calibri',
            'Calibri Light' => 'Calibri Light',
            'Carlito' => 'Carlito (Calibri Match)',
            'Eras Demi ITC' => 'Eras Demi ITC',
            'Eras Medium ITC' => 'Eras Medium ITC',
            'Gadugi' => 'Gadugi',
            'Georgia' => 'Georgia',
            'Lora' => 'Lora',
            'Maiandra GD' => 'Maiandra GD',
            'Myriad Pro' => 'Myriad Pro',
            'Noto Sans' => 'Noto Sans',
            'Segoe UI' => 'Segoe UI',
            'Times New Roman' => 'Times New Roman',
            'Trebuchet MS' => 'Trebuchet MS',
        ];

        foreach (self::getCustomUploadedFonts() as $cf) {
            if (!empty($cf['name'])) {
                $fonts[$cf['name']] = $cf['name'] . ' (Uploaded Font)';
            }
        }

        return $fonts;
    }

    public static function companyTemplateFontFamilies(): array
    {
        return [
            'Calibri Light' => ['label' => 'Calibri Light (Headings)', 'css' => "'Calibri Light', 'Carlito', 'Segoe UI', Arial, sans-serif"],
            'Calibri' => ['label' => 'Calibri (Body)', 'css' => "Calibri, 'Carlito', 'Segoe UI', Arial, sans-serif"],
            'Inter' => ['label' => 'Inter (Modern Default)', 'css' => "'Inter', system-ui, sans-serif"],
            'Plus Jakarta Sans' => ['label' => 'Plus Jakarta Sans', 'css' => "'Plus Jakarta Sans', 'Inter', sans-serif"],
            'Roboto' => ['label' => 'Roboto', 'css' => "Roboto, Arial, sans-serif"],
            'Poppins' => ['label' => 'Poppins', 'css' => "'Poppins', 'Segoe UI', Arial, sans-serif"],
            'Open Sans' => ['label' => 'Open Sans', 'css' => "'Open Sans', 'Segoe UI', Arial, sans-serif"],
            'Figtree' => ['label' => 'Figtree', 'css' => "'Figtree', 'Inter', sans-serif"],
            'Myriad Pro' => ['label' => 'Myriad Pro (Al-Madina)', 'css' => "'Myriad Pro', 'Open Sans', 'Segoe UI', Arial, sans-serif"],
            'Gadugi' => ['label' => 'Gadugi (Al-Mehran Enterprises)', 'css' => "'Gadugi', 'Noto Sans', 'Segoe UI', Arial, sans-serif"],
            'Noto Sans' => ['label' => 'Noto Sans', 'css' => "'Noto Sans', 'Segoe UI', Arial, sans-serif"],
            'Maiandra GD' => ['label' => 'Maiandra GD (Al-Mehran Enterprises)', 'css' => "'Maiandra GD', 'Trebuchet MS', 'Segoe UI', sans-serif"],
            'Trebuchet MS' => ['label' => 'Trebuchet MS', 'css' => "'Trebuchet MS', Helvetica, sans-serif"],
            'Arial' => ['label' => 'Arial', 'css' => "Arial, Helvetica, sans-serif"],
            'Arial Narrow' => ['label' => 'Arial Narrow', 'css' => "'Arial Narrow', 'Barlow Semi Condensed', Arial, sans-serif"],
            'Carlito' => ['label' => 'Carlito', 'css' => "'Carlito', Calibri, Arial, sans-serif"],
            'Bahnschrift' => ['label' => 'Bahnschrift (Comzon)', 'css' => "'Bahnschrift', 'Barlow Semi Condensed', sans-serif"],
            'Bahnschrift SemiBold' => ['label' => 'Bahnschrift SemiBold (Comzon)', 'css' => "'Bahnschrift SemiBold', 'Bahnschrift', 'Barlow Semi Condensed', sans-serif"],
            'Barlow Semi Condensed' => ['label' => 'Barlow Semi Condensed', 'css' => "'Barlow Semi Condensed', Arial, sans-serif"],
            'Eras Demi ITC' => ['label' => 'Eras Demi ITC (Hayah)', 'css' => "'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif"],
            'Eras Medium ITC' => ['label' => 'Eras Medium ITC (Hayah)', 'css' => "'Eras Medium ITC', 'Trebuchet MS', Arial, sans-serif"],
            'Lora' => ['label' => 'Lora (Shaheen)', 'css' => "'Lora', Georgia, 'Times New Roman', serif"],
            'Georgia' => ['label' => 'Georgia', 'css' => "Georgia, serif"],
            'Times New Roman' => ['label' => 'Times New Roman', 'css' => "'Times New Roman', Times, serif"],
            'Segoe UI' => ['label' => 'Segoe UI', 'css' => "'Segoe UI', Tahoma, Geneva, sans-serif"],
        ];
    }

    public static function googleFontFamilies(): array
    {
        return [
            'Inter',
            'Plus Jakarta Sans',
            'Roboto',
            'Poppins',
            'Open Sans',
            'Figtree',
            'Noto Sans',
            'Carlito',
            'Barlow Semi Condensed',
            'Lora',
        ];
    }

    public static function getCustomUploadedFonts(): array
    {
        try {
            if (!Schema::hasTable('erp_system_settings')) {
                return [];
            }
            $raw = ErpSystemSetting::where('category', 'font_system')
                ->where('scope_type', 'custom_fonts')
                ->where('module_id', 'uploaded_fonts')
                ->where('setting_key', 'list_json')
                ->value('setting_value');
            $decoded = $raw ? json_decode($raw, true) : [];
            if (!is_array($decoded)) {
                return [];
            }
            return array_values(array_filter($decoded, fn ($item) => is_array($item) && !empty($item['name']) && !empty($item['file_path'])));
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function fontWeights(): array
    {
        return [
            '100' => 'Thin (100)',
            '200' => 'Extra Light (200)',
            '300' => 'Light (300)',
            '400' => 'Regular (400)',
            '500' => 'Medium (500)',
            '600' => 'Semi Bold (600)',
            '700' => 'Bold (700)',
            '800' => 'Extra Bold (800)',
            '900' => 'Black (900)',
        ];
    }

    public static function fontSizes(): array
    {
        return [12, 13, 14, 15, 16, 17, 18, 20, 22, 24, 26, 28, 30];
    }

    public static function resolveModuleFromRequest(?Request $request): string
    {
        if (!$request) {
            return 'dashboard';
        }
        $routeName = (string) optional($request->route())->getName();

        return match (true) {
            str_starts_with($routeName, 'dashboard') || str_starts_with($routeName, 'company.profile') || str_starts_with($routeName, 'profile.') => 'dashboard',
            str_starts_with($routeName, 'tsp.') => 'purchase',
            str_starts_with($routeName, 'tenders.') || str_starts_with($routeName, 'epads.') || str_starts_with($routeName, 'todos.') => 'tender_management',
            str_starts_with($routeName, 'advance-payments.') => 'advance_payment',
            str_starts_with($routeName, 'bills.') || str_starts_with($routeName, 'fuel-rates.') || str_starts_with($routeName, 'cheques.') || str_starts_with($routeName, 'departments.') || str_starts_with($routeName, 'products.') || str_starts_with($routeName, 'department-billing-ledger.') => 'billing_cheques',
            str_starts_with($routeName, 'department-budgets.') || str_starts_with($routeName, 'releases.') || str_starts_with($routeName, 'expenses.module.') || str_starts_with($routeName, 'banks.') || str_starts_with($routeName, 'finance.') => 'accounts_finance',
            str_starts_with($routeName, 'companies.') || str_starts_with($routeName, 'bill-serials.') || str_starts_with($routeName, 'users.') || str_starts_with($routeName, 'roles.') || str_starts_with($routeName, 'activity-logs.') => 'master_data',
            str_starts_with($routeName, 'reports.') => 'reports',
            str_starts_with($routeName, 'settings.') || str_starts_with($routeName, 'system.backup.') => 'system_settings',
            default => 'dashboard',
        };
    }

    public static function getSettings(string $category, ?string $moduleId = null): array
    {
        $defaults = $category === 'color_theme' ? self::defaultColors() : self::defaultFonts();

        if (!Schema::hasTable('erp_system_settings')) {
            return $defaults;
        }

        $globalRows = ErpSystemSetting::where('category', $category)
            ->where('scope_type', 'global')
            ->where('module_id', self::GLOBAL_MODULE_KEY)
            ->pluck('setting_value', 'setting_key')
            ->toArray();

        $merged = array_merge($defaults, $globalRows);

        if ($moduleId && $moduleId !== self::GLOBAL_MODULE_KEY) {
            $moduleRows = ErpSystemSetting::where('category', $category)
                ->where('scope_type', 'module')
                ->where('module_id', $moduleId)
                ->pluck('setting_value', 'setting_key')
                ->toArray();
            $merged = array_merge($merged, $moduleRows);
        }

        return $merged;
    }

    public static function hasCustomOverrides(?string $moduleId = null): array
    {
        if (!Schema::hasTable('erp_system_settings')) {
            return ['color' => false, 'font' => false];
        }

        $hasColor = ErpSystemSetting::where('category', 'color_theme')
            ->when($moduleId, fn ($q) => $q->where('module_id', $moduleId))
            ->exists();

        $hasFont = ErpSystemSetting::where('category', 'font_system')
            ->when($moduleId, fn ($q) => $q->where('module_id', $moduleId))
            ->exists();

        return ['color' => $hasColor, 'font' => $hasFont];
    }

    /**
     * Catalog of all available modules for Quick Access Customize Modal.
     */
    public static function availableQuickAccessCatalog(): array
    {
        return [
            ['module_key' => 'add_product', 'title' => 'Add Product', 'route_name' => 'products.index', 'icon_class' => 'fa-solid fa-box-open', 'accent_color' => '#0866D9'],
            ['module_key' => 'add_purchase', 'title' => 'Add Purchase', 'route_name' => 'tsp.purchases.create', 'icon_class' => 'fa-solid fa-cart-plus', 'accent_color' => '#0284C7'],
            ['module_key' => 'receive_payment', 'title' => 'Receive Payment', 'route_name' => 'advance-payments.receive-payment.create', 'icon_class' => 'fa-solid fa-hand-holding-dollar', 'accent_color' => '#16A34A'],
            ['module_key' => 'create_tender', 'title' => 'Create Tender', 'route_name' => 'tenders.create', 'icon_class' => 'fa-solid fa-gavel', 'accent_color' => '#0052B4'],
            ['module_key' => 'advance_payment', 'title' => 'Advance Payment', 'route_name' => 'advance-payments.dashboard', 'icon_class' => 'fa-solid fa-coins', 'accent_color' => '#F59E0B'],
            ['module_key' => 'ledger', 'title' => 'Ledger', 'route_name' => 'advance-payments.ledger', 'icon_class' => 'fa-solid fa-book-open', 'accent_color' => '#0866D9'],
            ['module_key' => 'reports', 'title' => 'Reports', 'route_name' => 'bills.daily-report', 'icon_class' => 'fa-solid fa-chart-column', 'accent_color' => '#0D9488'],
            ['module_key' => 'data_backup', 'title' => 'Data Backup', 'route_name' => 'system.backup.index', 'icon_class' => 'fa-solid fa-database', 'accent_color' => '#DC2626'],
            ['module_key' => 'vendors', 'title' => 'Vendors', 'route_name' => 'companies.index', 'icon_class' => 'fa-solid fa-users', 'accent_color' => '#0284C7'],
            ['module_key' => 'customers', 'title' => 'Departments / Customers', 'route_name' => 'departments.index', 'icon_class' => 'fa-solid fa-building-user', 'accent_color' => '#D97706'],
            ['module_key' => 'create_invoice', 'title' => 'Create Invoice', 'route_name' => 'bills.create', 'icon_class' => 'fa-solid fa-file-invoice', 'accent_color' => '#0866D9'],
            ['module_key' => 'billing_cheques', 'title' => 'Billing & Cheques', 'route_name' => 'cheques.index', 'icon_class' => 'fa-solid fa-money-check-dollar', 'accent_color' => '#0D9488'],
            ['module_key' => 'inventory', 'title' => 'Product Catalog', 'route_name' => 'products.index', 'icon_class' => 'fa-solid fa-cubes', 'accent_color' => '#16A34A'],
            ['module_key' => 'tender_management', 'title' => 'Tender Management', 'route_name' => 'tenders.index', 'icon_class' => 'fa-solid fa-folder-open', 'accent_color' => '#EAB308'],
            ['module_key' => 'advance_register', 'title' => 'Advance Register', 'route_name' => 'advance-payments.register', 'icon_class' => 'fa-solid fa-receipt', 'accent_color' => '#EA580C'],
            ['module_key' => 'transaction_history', 'title' => 'Transaction History', 'route_name' => 'advance-payments.history', 'icon_class' => 'fa-solid fa-clock-rotate-left', 'accent_color' => '#0D9488'],
            ['module_key' => 'financial_overview', 'title' => 'Operational Expenses', 'route_name' => 'expenses.module.dashboard', 'icon_class' => 'fa-solid fa-chart-pie', 'accent_color' => '#0866D9'],
            ['module_key' => 'budget_utilization', 'title' => 'Budget Utilization', 'route_name' => 'department-budgets.index', 'icon_class' => 'fa-solid fa-chart-line', 'accent_color' => '#0F172A'],
            ['module_key' => 'reports_analytics', 'title' => 'Tender & Contract Reports', 'route_name' => 'tenders.reports', 'icon_class' => 'fa-solid fa-file-contract', 'accent_color' => '#16A34A'],
            ['module_key' => 'settings', 'title' => 'Theme & System Settings', 'route_name' => 'settings.color-theme', 'icon_class' => 'fa-solid fa-sliders', 'accent_color' => '#475569'],
            ['module_key' => 'pol_bill', 'title' => 'Create POL Bill', 'route_name' => 'bills.create-pol', 'icon_class' => 'fa-solid fa-gas-pump', 'accent_color' => '#0866D9'],
            ['module_key' => 'epads', 'title' => 'EPADS 2.0 Records', 'route_name' => 'epads.index', 'icon_class' => 'fa-solid fa-laptop-code', 'accent_color' => '#BE123C'],
            ['module_key' => 'bank_accounts', 'title' => 'Bank Accounts Details', 'route_name' => 'banks.index', 'icon_class' => 'fa-solid fa-building-columns', 'accent_color' => '#C2410C'],
            ['module_key' => 'todos', 'title' => 'To-Do List', 'route_name' => 'todos.index', 'icon_class' => 'fa-solid fa-list-check', 'accent_color' => '#1D4ED8'],
        ];
    }

    public static function getQuickAccessButtons(?int $userId = null): \Illuminate\Support\Collection
    {
        if (!Schema::hasTable('quick_access_buttons')) {
            return collect(array_slice(self::availableQuickAccessCatalog(), 0, 8))->map(fn ($i, $idx) => (object) array_merge($i, ['id' => $idx + 1, 'user_id' => $userId, 'is_visible' => true, 'sort_order' => $idx]));
        }

        if ($userId !== null) {
            $userItems = QuickAccessButton::where('user_id', $userId)->orderBy('sort_order')->orderBy('id')->get();
            if ($userItems->isNotEmpty()) {
                return $userItems;
            }

            // First visit for this user: clone global defaults into their own private Quick Access rows
            $templateItems = QuickAccessButton::whereNull('user_id')->orderBy('sort_order')->orderBy('id')->get();
            if ($templateItems->isEmpty()) {
                $templateItems = collect(array_slice(self::availableQuickAccessCatalog(), 0, 8))->map(fn ($item, $idx) => (object) array_merge($item, [
                    'sort_order' => $idx,
                    'is_visible' => true,
                ]));
            }

            foreach ($templateItems as $idx => $item) {
                QuickAccessButton::create([
                    'user_id' => $userId,
                    'module_key' => $item->module_key,
                    'title' => $item->title,
                    'route_name' => $item->route_name,
                    'icon_class' => $item->icon_class,
                    'accent_color' => $item->accent_color ?? '#0866D9',
                    'sort_order' => (int) ($item->sort_order ?? $idx),
                    'is_visible' => (bool) ($item->is_visible ?? true),
                ]);
            }

            return QuickAccessButton::where('user_id', $userId)->orderBy('sort_order')->orderBy('id')->get();
        }

        $items = QuickAccessButton::whereNull('user_id')->orderBy('sort_order')->orderBy('id')->get();
        if ($items->isEmpty()) {
            $defaults = array_slice(self::availableQuickAccessCatalog(), 0, 8);
            foreach ($defaults as $idx => $item) {
                QuickAccessButton::create([
                    'user_id' => null,
                    'module_key' => $item['module_key'],
                    'title' => $item['title'],
                    'route_name' => $item['route_name'],
                    'icon_class' => $item['icon_class'],
                    'accent_color' => $item['accent_color'],
                    'sort_order' => $idx,
                    'is_visible' => true,
                ]);
            }
            $items = QuickAccessButton::whereNull('user_id')->orderBy('sort_order')->orderBy('id')->get();
        }

        return $items;
    }
}
