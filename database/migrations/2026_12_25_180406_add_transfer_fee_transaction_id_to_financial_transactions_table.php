<?php

use App\Models\FinancialTransaction;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('financial_transactions', function (Blueprint $table): void {
            $table->foreignIdFor(FinancialTransaction::class, 'transfer_fee_transaction_id')
                ->nullable()
                ->after('transfer_pair_id')
                ->index()
                ->constrained('financial_transactions')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('financial_transactions', function (Blueprint $table): void {
            $table->dropForeign(['transfer_fee_transaction_id']);
            $table->dropIndex(['transfer_fee_transaction_id']);
            $table->dropColumn('transfer_fee_transaction_id');
        });
    }
};
