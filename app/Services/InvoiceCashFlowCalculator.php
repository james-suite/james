<?php

namespace App\Services;

use App\Models\FinancialCreditCardInvoice;
use Illuminate\Support\Carbon;

class InvoiceCashFlowCalculator
{
    /**
     * Returns the net invoice cash flow (as negative, i.e. expense) that settled before $startDate.
     *
     * @param  iterable<int, FinancialCreditCardInvoice>  $invoices
     */
    public function calculateInitialBalance(iterable $invoices, Carbon $startDate): float
    {
        $total = 0.0;

        foreach ($invoices as $invoice) {
            $cashFlow = $this->resolveCashFlow($invoice);

            if ($cashFlow !== null && $cashFlow['date']->lt($startDate)) {
                $total -= $cashFlow['amount'];
            }
        }

        return $total;
    }

    /**
     * Returns invoice cash flows (date => expense amount) for invoices settling within [$startDate, $endDate].
     *
     * @param  iterable<int, FinancialCreditCardInvoice>  $invoices
     * @return array<string, float>
     */
    public function calculatePeriodFlows(iterable $invoices, Carbon $startDate, Carbon $endDate): array
    {
        $flows = [];

        foreach ($invoices as $invoice) {
            $cashFlow = $this->resolveCashFlow($invoice);

            if ($cashFlow !== null && $cashFlow['date']->between($startDate, $endDate)) {
                $dateStr = $cashFlow['date']->format('Y-m-d');
                $flows[$dateStr] = ($flows[$dateStr] ?? 0.0) + $cashFlow['amount'];
            }
        }

        return $flows;
    }

    /**
     * Resolves the cash-basis settlement date and outflow amount for an invoice.
     *
     * Fully paid invoices settle their full total on paid_at.
     * Unpaid or partially paid invoices settle their remaining balance on due_date
     * (partial payments are already captured as separate account transactions).
     *
     * @return array{date: Carbon, amount: float}|null
     */
    private function resolveCashFlow(FinancialCreditCardInvoice $invoice): ?array
    {
        $invoiceTotal = (float) $invoice->total();

        if ($invoiceTotal <= 0) {
            return null;
        }

        if ($invoice->paid_at !== null) {
            return [
                'date' => $invoice->paid_at,
                'amount' => $invoiceTotal,
            ];
        }

        $remaining = $invoiceTotal - (float) $invoice->amount_paid;

        if ($remaining <= 0 || $invoice->due_date === null) {
            return null;
        }

        return [
            'date' => $invoice->due_date,
            'amount' => $remaining,
        ];
    }
}
