<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayFinancialCreditCardInvoiceRequest;
use App\Models\FinancialCreditCard;
use App\Models\FinancialCreditCardInvoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FinancialCreditCardInvoiceController extends Controller
{
    /**
     * Display the specified invoice.
     */
    public function show(FinancialCreditCard $card, FinancialCreditCardInvoice $invoice): View
    {
        // Ensure invoice belongs to card
        abort_unless($invoice->financial_credit_card_id === $card->id, 404);

        $invoice->setAttribute('total_amount', $invoice->total());
        $invoice->setRelation('creditCard', $card);

        $transactions = $invoice->transactions()
            ->with(['account', 'media', 'tags'])
            ->latest('date')
            ->latest('updated_at')
            ->paginate(100)
            ->withQueryString();

        $transactions->each(fn ($transaction) => $transaction->setRelation('invoice', $invoice));

        $previousInvoice = $card->invoices()
            ->where('reference_month', '<', $invoice->reference_month)
            ->latest('reference_month')
            ->first();

        $nextInvoice = $card->invoices()
            ->where('reference_month', '>', $invoice->reference_month)
            ->oldest('reference_month')
            ->first();

        return view('finance.cards.invoices.show', compact('card', 'invoice', 'transactions', 'previousInvoice', 'nextInvoice'));
    }

    /**
     * Update the invoice dates.
     */
    public function update(Request $request, FinancialCreditCard $card, FinancialCreditCardInvoice $invoice): RedirectResponse
    {
        abort_unless($invoice->financial_credit_card_id === $card->id, 404);

        $validated = $request->validate([
            'closing_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $invoice->update([
            'closing_date' => $validated['closing_date'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'],
        ]);

        return redirect()
            ->route('financial.cards.invoices.show', [$card, $invoice])
            ->with('success', 'Datas da fatura atualizadas com sucesso.');
    }

    /**
     * Pay the invoice.
     */
    public function pay(PayFinancialCreditCardInvoiceRequest $request, FinancialCreditCard $card, FinancialCreditCardInvoice $invoice): RedirectResponse
    {
        abort_unless($invoice->financial_credit_card_id === $card->id, 404);

        $validated = $request->validated();

        $invoice->registerPayment(
            (float) $validated['amount'],
            Carbon::parse($validated['paid_at']),
            isset($validated['interest_amount']) ? (float) $validated['interest_amount'] : null
        );

        return redirect()
            ->route('financial.cards.invoices.show', [$card, $invoice])
            ->with('success', 'Pagamento registrado com sucesso.');
    }

    /**
     * Unpay (re-open) the invoice.
     */
    public function unpay(FinancialCreditCard $card, FinancialCreditCardInvoice $invoice): RedirectResponse
    {
        abort_unless($invoice->financial_credit_card_id === $card->id, 404);

        $invoice->undoPayment();

        return redirect()
            ->route('financial.cards.invoices.show', [$card, $invoice])
            ->with('success', 'Fatura reaberta com sucesso.');
    }

    /**
     * Export the invoice statement as a formatted PDF.
     */
    public function export(FinancialCreditCard $card, FinancialCreditCardInvoice $invoice): Response
    {
        abort_unless($invoice->financial_credit_card_id === $card->id, 404);

        $transactions = $invoice->transactions()
            ->withoutDrafts()
            ->oldest('date')
            ->oldest('id')
            ->get();

        $expensesTotal = (float) $transactions
            ->where('type', 'expense')
            ->sum('amount');

        $creditsTotal = (float) $transactions
            ->where('type', 'income')
            ->sum('amount');

        $total = $expensesTotal - $creditsTotal;
        $amountPaid = (float) $invoice->amount_paid;
        $remaining = max(0, $total - $amountPaid);
        $isFavorable = $total < 0;
        $status = $invoice->status();
        $generatedAt = now();

        $logoPath = public_path('favicon.svg');
        $logoDataUri = is_file($logoPath)
            ? 'data:image/svg+xml;base64,'.base64_encode((string) file_get_contents($logoPath))
            : null;

        $cardSlug = Str::slug($card->name) ?: 'cartao';
        $filename = sprintf(
            'fatura-%s-%s.pdf',
            $cardSlug,
            $invoice->reference_month->format('Y-m')
        );

        return Pdf::loadView('finance.cards.invoices.pdf', [
            'card' => $card,
            'invoice' => $invoice,
            'transactions' => $transactions,
            'status' => $status,
            'expensesTotal' => $expensesTotal,
            'creditsTotal' => $creditsTotal,
            'total' => $total,
            'amountPaid' => $amountPaid,
            'remaining' => $remaining,
            'isFavorable' => $isFavorable,
            'generatedAt' => $generatedAt,
            'logoDataUri' => $logoDataUri,
        ])
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }
}
