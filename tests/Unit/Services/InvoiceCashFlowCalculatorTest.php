<?php

use App\Models\FinancialCreditCardInvoice;
use App\Services\InvoiceCashFlowCalculator;
use Illuminate\Support\Carbon;

function makeInvoiceWithTotal(
    float $totalAmount,
    ?string $dueDate = null,
    ?string $paidAt = null,
    float $amountPaid = 0.0,
): FinancialCreditCardInvoice {
    $invoice = new FinancialCreditCardInvoice;
    $invoice->due_date = $dueDate !== null ? Carbon::parse($dueDate) : null;
    $invoice->paid_at = $paidAt !== null ? Carbon::parse($paidAt) : null;
    $invoice->amount_paid = $amountPaid;
    $invoice->setAttribute('total_amount', $totalAmount);

    return $invoice;
}

it('calculates initial balance from paid, unpaid, and partially paid invoices settled before start date', function () {
    $calculator = new InvoiceCashFlowCalculator;
    $startDate = Carbon::parse('2026-08-01');

    $invoices = [
        // Fully paid before startDate -> -500
        makeInvoiceWithTotal(500.0, dueDate: '2026-08-10', paidAt: '2026-07-25', amountPaid: 500.0),
        // Fully paid on startDate -> excluded (not strictly before)
        makeInvoiceWithTotal(300.0, dueDate: '2026-08-10', paidAt: '2026-08-01', amountPaid: 300.0),
        // Unpaid with due_date before startDate -> -200
        makeInvoiceWithTotal(200.0, dueDate: '2026-07-31', paidAt: null, amountPaid: 0.0),
        // Partially paid with due_date before startDate -> -(400 - 150) = -250
        makeInvoiceWithTotal(400.0, dueDate: '2026-07-20', paidAt: null, amountPaid: 150.0),
        // Unpaid with due_date on/after startDate -> excluded
        makeInvoiceWithTotal(600.0, dueDate: '2026-08-01', paidAt: null, amountPaid: 0.0),
        // Zero or credit invoice -> excluded
        makeInvoiceWithTotal(0.0, dueDate: '2026-07-10', paidAt: '2026-07-10'),
        makeInvoiceWithTotal(-50.0, dueDate: '2026-07-10', paidAt: '2026-07-10'),
        // Unpaid already covered by amount_paid -> excluded
        makeInvoiceWithTotal(100.0, dueDate: '2026-07-15', paidAt: null, amountPaid: 100.0),
    ];

    expect($calculator->calculateInitialBalance($invoices, $startDate))->toEqual(-950.0);
});

it('calculates period cash flows aggregating invoices by settlement date within the inclusive range', function () {
    $calculator = new InvoiceCashFlowCalculator;
    $startDate = Carbon::parse('2026-08-01');
    $endDate = Carbon::parse('2026-08-31');

    $invoices = [
        // Paid on start boundary -> 2026-08-01: +300
        makeInvoiceWithTotal(300.0, dueDate: '2026-08-15', paidAt: '2026-08-01', amountPaid: 300.0),
        // Unpaid on same day as paid invoice -> 2026-08-01: +150 (total 450)
        makeInvoiceWithTotal(150.0, dueDate: '2026-08-01', paidAt: null, amountPaid: 0.0),
        // Partially paid on end boundary -> 2026-08-31: +(500 - 125) = +375
        makeInvoiceWithTotal(500.0, dueDate: '2026-08-31', paidAt: null, amountPaid: 125.0),
        // Paid before period -> excluded
        makeInvoiceWithTotal(200.0, dueDate: '2026-08-05', paidAt: '2026-07-31', amountPaid: 200.0),
        // Unpaid after period -> excluded
        makeInvoiceWithTotal(400.0, dueDate: '2026-09-01', paidAt: null, amountPaid: 0.0),
        // Negative/zero total -> excluded
        makeInvoiceWithTotal(-80.0, dueDate: '2026-08-10', paidAt: null, amountPaid: 0.0),
        // Fully covered partial without paid_at -> excluded
        makeInvoiceWithTotal(120.0, dueDate: '2026-08-12', paidAt: null, amountPaid: 120.0),
    ];

    expect($calculator->calculatePeriodFlows($invoices, $startDate, $endDate))->toEqual([
        '2026-08-01' => 450.0,
        '2026-08-31' => 375.0,
    ]);
});
