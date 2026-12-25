<?php

use App\Models\FinancialCreditCard;
use App\Models\FinancialCreditCardInvoice;
use App\Models\FinancialTag;
use App\Models\FinancialTransaction;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('can view invoice details', function () {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
    ]);

    $response = $this->get(route('financial.cards.invoices.show', [$card, $invoice]))
        ->assertSuccessful()
        ->assertViewIs('finance.cards.invoices.show');

    expect($response->viewData('previousInvoice'))->toBeNull()
        ->and($response->viewData('nextInvoice'))->toBeNull();
});

it('provides adjacent invoices from the same card for navigation', function () {
    $card = FinancialCreditCard::factory()->create();
    $otherCard = FinancialCreditCard::factory()->create();

    $previousInvoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'reference_month' => '2026-07-01',
    ]);
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'reference_month' => '2026-09-01',
    ]);
    $nextInvoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'reference_month' => '2026-11-01',
    ]);

    FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $otherCard->id,
        'reference_month' => '2026-10-01',
    ]);

    $response = $this->get(route('financial.cards.invoices.show', [$card, $invoice]))
        ->assertSuccessful();

    expect($response->viewData('previousInvoice')->is($previousInvoice))->toBeTrue()
        ->and($response->viewData('nextInvoice')->is($nextInvoice))->toBeTrue();
});

it('can update invoice notes and status', function () {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'closing_date' => '2026-08-10',
        'due_date' => '2026-08-20',
    ]);

    $data = [
        'closing_date' => '2026-08-12',
        'due_date' => '2026-08-22',
        'notes' => 'Fatura paga parcialmente',
    ];

    $this->put(route('financial.cards.invoices.update', [$card, $invoice]), $data)
        ->assertRedirect(route('financial.cards.invoices.show', [$card, $invoice]));

    $invoice->refresh();

    expect($invoice->closing_date->toDateString())->toBe('2026-08-12')
        ->and($invoice->due_date->toDateString())->toBe('2026-08-22')
        ->and($invoice->notes)->toBe('Fatura paga parcialmente');
});

it('allows updating invoice when due_date equals closing_date', function () {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'closing_date' => '2026-08-10',
        'due_date' => '2026-08-20',
    ]);

    $this->put(route('financial.cards.invoices.update', [$card, $invoice]), [
        'closing_date' => '2026-08-15',
        'due_date' => '2026-08-15',
        'notes' => null,
    ])
        ->assertRedirect(route('financial.cards.invoices.show', [$card, $invoice]))
        ->assertSessionHasNoErrors();

    $invoice->refresh();

    expect($invoice->closing_date->toDateString())->toBe('2026-08-15')
        ->and($invoice->due_date->toDateString())->toBe('2026-08-15');
});

it('rejects updating invoice when due_date is before closing_date', function () {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'closing_date' => '2026-08-10',
        'due_date' => '2026-08-20',
        'notes' => 'Original',
    ]);

    $this->put(route('financial.cards.invoices.update', [$card, $invoice]), [
        'closing_date' => '2026-08-20',
        'due_date' => '2026-08-19',
        'notes' => 'Inválido',
    ])
        ->assertSessionHasErrors([
            'due_date' => 'A data de vencimento deve ser igual ou posterior à data de fechamento.',
        ]);

    $invoice->refresh();

    expect($invoice->closing_date->toDateString())->toBe('2026-08-10')
        ->and($invoice->due_date->toDateString())->toBe('2026-08-20')
        ->and($invoice->notes)->toBe('Original');
});

it('validates required and valid date fields when updating an invoice', function (array $payload, string $errorField) {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'closing_date' => '2026-08-10',
        'due_date' => '2026-08-20',
    ]);

    $this->put(route('financial.cards.invoices.update', [$card, $invoice]), $payload)
        ->assertSessionHasErrors([$errorField]);
})->with([
    'missing closing_date' => [['due_date' => '2026-08-20'], 'closing_date'],
    'missing due_date' => [['closing_date' => '2026-08-10'], 'due_date'],
    'invalid closing_date' => [['closing_date' => 'not-a-date', 'due_date' => '2026-08-20'], 'closing_date'],
    'invalid due_date' => [['closing_date' => '2026-08-10', 'due_date' => 'not-a-date'], 'due_date'],
]);

it('returns 404 when updating an invoice from another card', function () {
    $card = FinancialCreditCard::factory()->create();
    $otherCard = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $otherCard->id,
        'closing_date' => '2026-08-10',
        'due_date' => '2026-08-20',
    ]);

    $this->put(route('financial.cards.invoices.update', [$card, $invoice]), [
        'closing_date' => '2026-08-12',
        'due_date' => '2026-08-22',
        'notes' => 'Outro cartão',
    ])->assertNotFound();
});

it('can pay invoice', function () {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
    ]);

    FinancialTag::factory()->create(['id' => FinancialTag::PAGAMENTO_PARCIAL_ID]);

    FinancialTransaction::factory()->create([
        'financial_credit_card_invoice_id' => $invoice->id,
        'type' => 'expense',
        'amount' => 1000,
        'status' => 'pending',
    ]);

    $data = [
        'amount' => 500,
        'paid_at' => now()->format('Y-m-d'),
    ];

    $this->post(route('financial.cards.invoices.pay', [$card, $invoice]), $data)
        ->assertRedirect(route('financial.cards.invoices.show', [$card, $invoice]));

    $this->assertDatabaseHas('financial_credit_card_invoices', [
        'id' => $invoice->id,
        'amount_paid' => 500,
    ]);
});

it('can unpay invoice', function () {
    $card = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'amount_paid' => 500,
        'paid_at' => now()->format('Y-m-d'),
    ]);

    $this->post(route('financial.cards.invoices.unpay', [$card, $invoice]))
        ->assertRedirect(route('financial.cards.invoices.show', [$card, $invoice]));

    $this->assertDatabaseHas('financial_credit_card_invoices', [
        'id' => $invoice->id,
        'amount_paid' => 0,
        'paid_at' => null,
    ]);
});

it('can export an invoice as a formatted pdf', function () {
    $card = FinancialCreditCard::factory()->create([
        'name' => 'Nubank Platinum',
    ]);
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'reference_month' => '2026-11-01',
        'notes' => 'Conferido com extrato do banco.',
    ]);

    $tag = FinancialTag::factory()->create(['name' => 'Mercado']);

    $expense = FinancialTransaction::factory()->create([
        'financial_credit_card_invoice_id' => $invoice->id,
        'type' => 'expense',
        'amount' => 150.50,
        'description' => 'Supermercado Central',
        'status' => 'pending',
        'installment_current' => 2,
        'installment_total' => 3,
    ]);
    $expense->tags()->attach($tag->id, ['is_primary' => true]);

    FinancialTransaction::factory()->create([
        'financial_credit_card_invoice_id' => $invoice->id,
        'type' => 'income',
        'amount' => 20.00,
        'description' => 'Estorno Parcial',
        'status' => 'pending',
    ]);

    FinancialTransaction::factory()->create([
        'financial_credit_card_invoice_id' => $invoice->id,
        'type' => 'expense',
        'amount' => 999.99,
        'description' => 'Rascunho Ignorado',
        'status' => 'draft',
    ]);

    $this->get(route('financial.cards.invoices.show', [$card, $invoice]))
        ->assertSuccessful()
        ->assertSee(route('financial.cards.invoices.export', [$card, $invoice]));

    $response = $this->get(route('financial.cards.invoices.export', [$card, $invoice]));

    $response->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf')
        ->assertDownload('fatura-nubank-platinum-2026-11.pdf');

    expect($response->getContent())->toStartWith('%PDF-');
});

it('can export an empty invoice as pdf', function () {
    $card = FinancialCreditCard::factory()->create(['name' => 'Cartão Teste']);
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $card->id,
        'reference_month' => '2026-10-01',
    ]);

    $response = $this->get(route('financial.cards.invoices.export', [$card, $invoice]));

    $response->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf')
        ->assertDownload('fatura-cartao-teste-2026-10.pdf');

    expect($response->getContent())->toStartWith('%PDF-');
});

it('returns 404 when exporting an invoice from another card', function () {
    $card = FinancialCreditCard::factory()->create();
    $otherCard = FinancialCreditCard::factory()->create();
    $invoice = FinancialCreditCardInvoice::factory()->create([
        'financial_credit_card_id' => $otherCard->id,
    ]);

    $this->get(route('financial.cards.invoices.export', [$card, $invoice]))
        ->assertNotFound();
});
