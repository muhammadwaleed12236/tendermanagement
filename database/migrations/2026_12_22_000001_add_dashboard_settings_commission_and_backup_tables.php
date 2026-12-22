<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'avatar_path')) {
                $table->string('avatar_path')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('users', 'designation')) {
                $table->string('designation', 120)->nullable()->after('avatar_path');
            }
            if (!Schema::hasColumn('users', 'company_established')) {
                $table->string('company_established', 60)->nullable()->after('designation');
            }
            if (!Schema::hasColumn('users', 'notification_preferences')) {
                $table->json('notification_preferences')->nullable()->after('company_established');
            }
        });

        Schema::table('departments', function (Blueprint $table) {
            if (!Schema::hasColumn('departments', 'commission_applicable')) {
                $table->boolean('commission_applicable')->default(false)->after('status');
            }
            if (!Schema::hasColumn('departments', 'commission_type')) {
                $table->string('commission_type', 20)->nullable()->after('commission_applicable');
            }
            if (!Schema::hasColumn('departments', 'commission_basis')) {
                $table->string('commission_basis', 20)->nullable()->after('commission_type');
            }
            if (!Schema::hasColumn('departments', 'commission_rate')) {
                $table->decimal('commission_rate', 8, 2)->nullable()->after('commission_basis');
            }
            if (!Schema::hasColumn('departments', 'commission_fixed_amount')) {
                $table->decimal('commission_fixed_amount', 15, 2)->nullable()->after('commission_rate');
            }
        });

        Schema::table('department_budget_heads', function (Blueprint $table) {
            if (!Schema::hasColumn('department_budget_heads', 'max_one_bill_limit')) {
                $table->decimal('max_one_bill_limit', 15, 2)->nullable()->after('client_released_balance');
            }
        });

        Schema::table('bills', function (Blueprint $table) {
            if (!Schema::hasColumn('bills', 'cheque_amount')) {
                $table->decimal('cheque_amount', 15, 2)->nullable()->after('net_amount');
            }
            if (!Schema::hasColumn('bills', 'commission_applicable')) {
                $table->boolean('commission_applicable')->default(false)->after('cheque_amount');
            }
            if (!Schema::hasColumn('bills', 'commission_type')) {
                $table->string('commission_type', 20)->nullable()->after('commission_applicable');
            }
            if (!Schema::hasColumn('bills', 'commission_basis')) {
                $table->string('commission_basis', 20)->nullable()->after('commission_type');
            }
            if (!Schema::hasColumn('bills', 'commission_rate')) {
                $table->decimal('commission_rate', 8, 2)->nullable()->after('commission_basis');
            }
            if (!Schema::hasColumn('bills', 'commission_amount')) {
                $table->decimal('commission_amount', 15, 2)->nullable()->after('commission_rate');
            }
            if (!Schema::hasColumn('bills', 'commission_status')) {
                $table->string('commission_status', 30)->nullable()->after('commission_amount');
            }
            if (!Schema::hasColumn('bills', 'account_head_bill_limit')) {
                $table->decimal('account_head_bill_limit', 15, 2)->nullable()->after('commission_status');
            }
            if (!Schema::hasColumn('bills', 'bill_limit_exceeded')) {
                $table->boolean('bill_limit_exceeded')->default(false)->after('account_head_bill_limit');
            }
            if (!Schema::hasColumn('bills', 'bill_limit_warning_message')) {
                $table->string('bill_limit_warning_message', 500)->nullable()->after('bill_limit_exceeded');
            }
        });

        if (!Schema::hasTable('erp_system_settings')) {
            Schema::create('erp_system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('category', 40); // color_theme, font_system, company_profile, backup
                $table->string('scope_type', 20)->default('global'); // global, module, backup_snapshot
                $table->string('module_id', 60)->nullable();
                $table->boolean('sub_pages_scope')->default(true);
                $table->string('setting_key', 100);
                $table->longText('setting_value')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->unique(['category', 'scope_type', 'module_id', 'setting_key'], 'erp_sys_set_unique');
                $table->index(['category', 'scope_type', 'module_id'], 'erp_sys_set_lookup_idx');
            });
        }

        if (!Schema::hasTable('quick_access_buttons')) {
            Schema::create('quick_access_buttons', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('module_key', 80);
                $table->string('title', 100);
                $table->string('route_name', 120);
                $table->string('icon_class', 100)->default('fa-solid fa-layer-group');
                $table->string('accent_color', 20)->default('#0866D9');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();

                $table->index(['sort_order', 'is_visible']);
            });
        }

        if (!Schema::hasTable('erp_backups')) {
            Schema::create('erp_backups', function (Blueprint $table) {
                $table->id();
                $table->string('name', 190);
                $table->string('backup_type', 40)->default('full'); // full, module, custom, scheduled, safety_snapshot
                $table->string('format', 20)->default('zip'); // zip, sql
                $table->string('file_path', 500)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->json('modules_json')->nullable();
                $table->integer('table_count')->default(0);
                $table->integer('record_count')->default(0);
                $table->boolean('includes_files')->default(true);
                $table->string('status', 30)->default('Success'); // Success, Failed
                $table->text('notes')->nullable();
                $table->string('error_message', 500)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('erp_backup_schedules')) {
            Schema::create('erp_backup_schedules', function (Blueprint $table) {
                $table->id();
                $table->string('name', 160);
                $table->string('backup_type', 40)->default('full'); // full, module, db_files
                $table->string('frequency', 20)->default('daily'); // daily, weekly, monthly
                $table->string('run_time', 20)->default('23:00');
                $table->string('storage_location', 255)->default('Local Storage + Safe Vault');
                $table->integer('retention_days')->default(30);
                $table->boolean('zip_compression')->default(true);
                $table->boolean('run_in_background')->default(true);
                $table->boolean('notify_success')->default(true);
                $table->boolean('notify_failure')->default(true);
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_run_at')->nullable();
                $table->timestamp('next_run_at')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('erp_backup_schedules');
        Schema::dropIfExists('erp_backups');
        Schema::dropIfExists('quick_access_buttons');
        Schema::dropIfExists('erp_system_settings');

        Schema::table('bills', function (Blueprint $table) {
            foreach ([
                'cheque_amount', 'commission_applicable', 'commission_type', 'commission_basis',
                'commission_rate', 'commission_amount', 'commission_status',
                'account_head_bill_limit', 'bill_limit_exceeded', 'bill_limit_warning_message',
            ] as $col) {
                if (Schema::hasColumn('bills', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('department_budget_heads', function (Blueprint $table) {
            if (Schema::hasColumn('department_budget_heads', 'max_one_bill_limit')) {
                $table->dropColumn('max_one_bill_limit');
            }
        });

        Schema::table('departments', function (Blueprint $table) {
            foreach ([
                'commission_applicable', 'commission_type', 'commission_basis',
                'commission_rate', 'commission_fixed_amount',
            ] as $col) {
                if (Schema::hasColumn('departments', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach (['avatar_path', 'designation', 'company_established', 'notification_preferences'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
