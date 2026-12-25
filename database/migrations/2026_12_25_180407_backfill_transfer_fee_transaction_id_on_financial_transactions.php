<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('financial_transactions')
            ->whereNotNull('transfer_pair_id')
            ->where('type', 'expense')
            ->whereNull('transfer_fee_transaction_id')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->eachById(function (object $expense): void {
                $feeId = DB::table('financial_transactions')
                    ->where('financial_account_id', $expense->financial_account_id)
                    ->where('type', 'expense')
                    ->whereDate('date', $expense->date)
                    ->where('description', 'Taxa/imposto — '.$expense->description)
                    ->whereNull('transfer_pair_id')
                    ->whereNull('deleted_at')
                    ->whereNotExists(function ($query): void {
                        $query->selectRaw('1')
                            ->from('financial_transactions as linked_transfers')
                            ->whereColumn('linked_transfers.transfer_fee_transaction_id', 'financial_transactions.id');
                    })
                    ->orderBy('id')
                    ->value('id');

                if ($feeId !== null) {
                    DB::table('financial_transactions')
                        ->where('id', $expense->id)
                        ->update(['transfer_fee_transaction_id' => $feeId]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Backfilled references cannot be safely distinguished from explicitly created ones.
    }
};
