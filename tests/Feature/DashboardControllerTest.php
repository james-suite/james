<?php

use App\Enums\FinancialAccountType;
use App\Enums\SettlementType;
use App\Enums\TransactionStatus;
use App\Models\Contact;
use App\Models\FinancialAccount;
use App\Models\FinancialCreditCard;
use App\Models\FinancialCreditCardInvoice;
use App\Models\FinancialTransaction;
use App\Models\Settlement;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('shows module summaries using the effective net settlement balance', function () {
    Carbon::setTestNow('2026-09-17 10:00:00');

    $account = FinancialAccount::factory()->create([
        'type' => FinancialAccountType::Checking,
    ]);

    FinancialTransaction::factory()->create([
        'financial_account_id' => $account->id,
        'type' => 'income',
        'amount' => 1000,
        'date' => Carbon::today(),
        'status' => TransactionStatus::Posted,
        'description' => 'Salário',
    ]);

    $contact = Contact::factory()->create(['name' => 'Maria Silva']);
    Settlement::factory()->create([
        'contact_id' => $contact->id,
        'type' => SettlementType::TheyOwe->value,
        'amount' => 79.05,
        'description' => 'Jantar',
        'date' => Carbon::today(),
    ]);
    Settlement::factory()->create([
        'contact_id' => $contact->id,
        'type' => SettlementType::IOwe->value,
        'amount' => 78.36,
        'description' => 'Compras',
        'date' => Carbon::today(),
    ]);

    $this->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewIs('dashboard')
        ->assertViewHas('financialSummary', fn (array $summary): bool => $summary['currentBalance'] === 1000.0)
        ->assertViewHas('settlementSummary', fn (array $summary): bool => $summary['toReceive'] === 0.69
            && $summary['toPay'] === 0.0
            && $summary['netBalance'] === 0.69
            && $summary['pendingCount'] === 1)
        ->assertViewHas('contactCount', 1);
});

it('ignores an excess settlement payment before calculating a future dashboard debt', function () {
    $contact = Contact::factory()->create(['name' => 'Maria Silva']);

    Settlement::factory()->create([
        'contact_id' => $contact->id,
        'type' => SettlementType::TheyOwe->value,
        'amount' => 70,
        'description' => 'Dívida inicial',
        'date' => '2026-09-01',
    ]);
    Settlement::factory()->create([
        'contact_id' => $contact->id,
        'type' => SettlementType::TheyPaid->value,
        'amount' => 80,
        'description' => 'Pagamento excedente',
        'date' => '2026-09-02',
    ]);
    Settlement::factory()->create([
        'contact_id' => $contact->id,
        'type' => SettlementType::TheyOwe->value,
        'amount' => 20,
        'description' => 'Nova dívida',
        'date' => '2026-09-03',
    ]);

    $this->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewHas('settlementSummary', fn (array $summary): bool => $summary['toReceive'] === 20.0
            && $summary['toPay'] === 0.0
            && $summary['netBalance'] === 20.0
            && $summary['pendingCount'] === 1)
        ->assertViewHas('settlements', fn ($settlements): bool => $settlements->first()->net_balance === 20.0);
});

it('includes overdue unpaid credit card invoices in upcomingFinancial', function () {
    $account = FinancialAccount::factory()->create(['type' => FinancialAccountType::Checking]);
    $card = FinancialCreditCard::factory()->create(['financial_account_id' => $account->id, 'name' => 'Cartão Teste']);
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'due_date' => now()->subDays(3)->toDateString(),
        'paid_at' => null,
        'amount_paid' => 0,
    ]);
    FinancialTransaction::factory()->create([
        'financial_credit_card_invoice_id' => $invoice->id,
        'type' => 'expense',
        'amount' => 250,
        'status' => TransactionStatus::Pending,
    ]);

    $this->get(route('dashboard'))
        ->assertSuccessful()
        ->assertViewHas('upcomingFinancial', fn ($items): bool => $items->count() === 1
            && $items->first()['overdue'] === true
            && $items->first()['amount'] === 250.0);
});

it('requires authentication', function () {
    auth()->logout();

    $this->get(route('dashboard'))->assertRedirect('/login');
});
