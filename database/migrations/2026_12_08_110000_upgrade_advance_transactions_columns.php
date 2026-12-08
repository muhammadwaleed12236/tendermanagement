<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('advance_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('advance_transactions', 'advance_no')) {
                $table->string('advance_no', 30)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('advance_transactions', 'contact_person')) {
                $table->string('contact_person', 180)->nullable()->after('company_id');
            }
            if (!Schema::hasColumn('advance_transactions', 'contact_no')) {
                $table->string('contact_no', 40)->nullable()->after('contact_person');
            }
            if (!Schema::hasColumn('advance_transactions', 'cost_centre')) {
                $table->string('cost_centre', 60)->nullable()->after('contact_no');
            }
            if (!Schema::hasColumn('advance_transactions', 'debit_amount')) {
                $table->decimal('debit_amount', 15, 2)->default(0)->after('amount');
            }
            if (!Schema::hasColumn('advance_transactions', 'credit_amount')) {
                $table->decimal('credit_amount', 15, 2)->default(0)->after('debit_amount');
            }
            if (!Schema::hasColumn('advance_transactions', 'payment_mode')) {
                $table->string('payment_mode', 60)->nullable()->after('credit_amount');
            }
            if (!Schema::hasColumn('advance_transactions', 'reference_no')) {
                $table->string('reference_no', 120)->nullable()->after('payment_mode');
            }
            if (!Schema::hasColumn('advance_transactions', 'remarks')) {
                $table->text('remarks')->nullable()->after('description');
            }
        });

        // Safely backfill existing records so nothing breaks and numbering starts cleanly
        $rows = DB::table('advance_transactions')->orderBy('id')->get();
        $advSeq = 1;
        $rcpSeq = 1;
        foreach ($rows as $row) {
            $dept = DB::table('departments')->where('id', $row->department_id)->first();
            $isReceipt = ($row->entry_source === 'receive_payment');
            $voucher = $row->advance_no;
            if (!$voucher) {
                $voucher = $isReceipt
                    ? ('RCP-' . str_pad((string) $rcpSeq++, 6, '0', STR_PAD_LEFT))
                    : ('ADV-' . str_pad((string) $advSeq++, 6, '0', STR_PAD_LEFT));
            }
            $debit = $row->transaction_type === 'debit' ? (float) $row->amount : 0.00;
            $credit = $row->transaction_type === 'credit' ? (float) $row->amount : 0.00;

            DB::table('advance_transactions')->where('id', $row->id)->update([
                'advance_no' => $voucher,
                'contact_person' => $row->contact_person ?: ($dept?->head_of_department ?: $dept?->name),
                'contact_no' => $row->contact_no ?: ($dept?->contact_no ?: null),
                'cost_centre' => $row->cost_centre ?: ($dept?->code ?: null),
                'debit_amount' => $debit,
                'credit_amount' => $credit,
                'payment_mode' => $row->payment_mode ?: ($isReceipt ? 'Cash' : null),
                'reference_no' => $row->reference_no ?: null,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('advance_transactions', function (Blueprint $table) {
            foreach (['advance_no', 'contact_person', 'contact_no', 'cost_centre', 'debit_amount', 'credit_amount', 'payment_mode', 'reference_no', 'remarks'] as $col) {
                if (Schema::hasColumn('advance_transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
