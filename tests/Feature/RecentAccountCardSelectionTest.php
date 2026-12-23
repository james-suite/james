<?php

use App\Enums\TransactionStatus;
use App\Models\FinancialAccount;
use App\Models\FinancialCreditCard;
use App\Models\FinancialCreditCardInvoice;
use App\Models\FinancialTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns the only account id without transactions', function () {
    $account = FinancialAccount::factory()->create();

    expect(FinancialAccount::mostUsedRecentId(collect([$account])))->toBe($account->id);
});

it('returns the most used account within the last 90 days ignoring drafts and old transactions', function () {
    $lessUsed = FinancialAccount::factory()->create();
    $mostUsed = FinancialAccount::factory()->create();

    // Old transactions (>90 days) on lessUsed should be ignored
    FinancialTransaction::factory()->count(5)->create([
        'financial_account_id' => $lessUsed->id,
        'date' => now()->subDays(120),
        'status' => TransactionStatus::Posted,
    ]);

    // Draft transactions on lessUsed should be ignored
    FinancialTransaction::factory()->count(5)->create([
        'financial_account_id' => $lessUsed->id,
        'date' => now()->subDays(2),
        'status' => TransactionStatus::Draft,
    ]);

    FinancialTransaction::factory()->count(2)->create([
        'financial_account_id' => $lessUsed->id,
        'date' => now()->subDays(10),
        'status' => TransactionStatus::Posted,
    ]);

    FinancialTransaction::factory()->count(3)->create([
        'financial_account_id' => $mostUsed->id,
        'date' => now()->subDays(15),
        'status' => TransactionStatus::Posted,
    ]);

    expect(FinancialAccount::mostUsedRecentId(collect([$lessUsed, $mostUsed])))->toBe($mostUsed->id);
});

it('returns null when multiple accounts have no recent usage', function () {
    $a = FinancialAccount::factory()->create();
    $b = FinancialAccount::factory()->create();

    expect(FinancialAccount::mostUsedRecentId(collect([$a, $b])))->toBeNull();
});

it('returns the only credit card id without transactions', function () {
    $card = FinancialCreditCard::factory()->create();

    expect(FinancialCreditCard::mostUsedRecentId(collect([$card])))->toBe($card->id);
});

it('returns the most used credit card within the last 90 days ignoring drafts and old transactions', function () {
    $lessUsed = FinancialCreditCard::factory()->create();
    $mostUsed = FinancialCreditCard::factory()->create();

    $lessInvoice = FinancialCreditCardInvoice::factory()->create(['financial_credit_card_id' => $lessUsed->id]);
    $mostInvoice = FinancialCreditCardInvoice::factory()->create(['financial_credit_card_id' => $mostUsed->id]);

    FinancialTransaction::factory()->count(4)->create([
        'financial_account_id' => null,
        'financial_credit_card_invoice_id' => $lessInvoice->id,
        'date' => now()->subDays(120),
        'status' => TransactionStatus::Pending,
    ]);

    FinancialTransaction::factory()->count(4)->create([
        'financial_account_id' => null,
        'financial_credit_card_invoice_id' => $lessInvoice->id,
        'date' => now()->subDays(2),
        'status' => TransactionStatus::Draft,
    ]);

    FinancialTransaction::factory()->create([
        'financial_account_id' => null,
        'financial_credit_card_invoice_id' => $lessInvoice->id,
        'date' => now()->subDays(5),
        'status' => TransactionStatus::Pending,
    ]);

    FinancialTransaction::factory()->count(2)->create([
        'financial_account_id' => null,
        'financial_credit_card_invoice_id' => $mostInvoice->id,
        'date' => now()->subDays(20),
        'status' => TransactionStatus::Pending,
    ]);

    expect(FinancialCreditCard::mostUsedRecentId(collect([$lessUsed, $mostUsed])))->toBe($mostUsed->id);
});

it('returns null when multiple credit cards have no recent usage', function () {
    $a = FinancialCreditCard::factory()->create();
    $b = FinancialCreditCard::factory()->create();

    expect(FinancialCreditCard::mostUsedRecentId(collect([$a, $b])))->toBeNull();
});
