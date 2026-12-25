<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\FinancialCreditCardInvoice;
use App\Services\FinanceDashboardService;
use App\Services\SettlementBalanceCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private FinanceDashboardService $financeDashboardService,
        private SettlementBalanceCalculator $settlementBalanceCalculator,
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $today = Carbon::today();
        $financialSummary = $this->financeDashboardService->getKpiNumbers();
        $settlements = $this->getSettlementSummary();
        $upcomingFinancial = $this->getUpcomingFinancial($today);

        return view('dashboard', [
            'today' => $today,
            'financialSummary' => $financialSummary,
            'settlementSummary' => $settlements['summary'],
            'settlements' => $settlements['items'],
            'upcomingFinancial' => $upcomingFinancial,
            'contactCount' => Contact::count(),
            'unreadNotificationCount' => $user->unreadNotificationsCount(),
            'recentNotifications' => $user->unreadNotifications()->latest()->limit(3)->get(),
        ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function getUpcomingFinancial(Carbon $today): Collection
    {
        $overdueInvoices = FinancialCreditCardInvoice::withTotalAmount()
            ->unpaid()
            ->withoutInvestments()
            ->with('creditCard:id,name')
            ->where('due_date', '<', $today)
            ->orderBy('due_date')
            ->get()
            ->map(function (FinancialCreditCardInvoice $invoice): ?array {
                $remaining = round(max(0, $invoice->total() - (float) $invoice->amount_paid), 2);
                if ($remaining <= 0) {
                    return null;
                }

                return [
                    'title' => 'Fatura '.($invoice->creditCard?->name ?? 'Cartão'),
                    'subtitle' => 'Venceu em '.formatShort($invoice->due_date),
                    'amount' => $remaining,
                    'type' => 'expense',
                    'overdue' => true,
                    'url' => route('financial.cards.invoices.show', [$invoice->financial_credit_card_id, $invoice->id]),
                ];
            })
            ->filter();

        $nextWeekEnd = $today->copy()->addDays(7);
        $upcomingItems = $this->financeDashboardService->getJamesRadar($today)
            ->filter(fn ($item): bool => $item->date->lte($nextWeekEnd))
            ->map(function ($item): array {
                $url = route('financial.dashboard');
                if (! empty($item->is_invoice) && $item->invoice) {
                    $url = route('financial.cards.invoices.show', [$item->invoice->financial_credit_card_id, $item->invoice->id]);
                } elseif (! empty($item->is_recurrence) && ! empty($item->recurrence_id)) {
                    $url = route('financial.recurrences.show', $item->recurrence_id);
                } elseif ($item->id) {
                    $url = route('financial.transactions.show', $item->id);
                }

                return [
                    'title' => $item->description,
                    'subtitle' => formatShortWithWeekday($item->date),
                    'amount' => (float) $item->amount,
                    'type' => $item->type,
                    'overdue' => false,
                    'url' => $url,
                ];
            });

        return $overdueInvoices->concat($upcomingItems)->take(5)->values();
    }

    /**
     * @return array{summary: array<string, float|int>, items: Collection}
     */
    private function getSettlementSummary(): array
    {
        $contacts = Contact::query()
            ->select(['id', 'name'])
            ->with([
                'media',
                'settlements' => fn ($query) => $query
                    ->select(['id', 'contact_id', 'type', 'amount', 'date'])
                    ->orderBy('date')
                    ->orderBy('id'),
            ])
            ->notSettlementArchived()
            ->whereHas('settlements')
            ->get()
            ->map(function (Contact $contact): Contact {
                $balance = $this->settlementBalanceCalculator->calculate($contact->settlements);

                $contact->to_receive = $balance['toReceive'];
                $contact->to_pay = $balance['toPay'];
                $contact->net_balance = $balance['netBalance'];

                return $contact;
            });

        $pendingContacts = $contacts
            ->filter(fn (Contact $contact): bool => $contact->net_balance !== 0.0)
            ->sortByDesc(fn (Contact $contact): float => abs($contact->net_balance));
        $toReceive = round((float) $contacts->sum(fn (Contact $contact): float => max(0, $contact->net_balance)), 2);
        $toPay = round((float) $contacts->sum(fn (Contact $contact): float => max(0, -$contact->net_balance)), 2);

        return [
            'summary' => [
                'toReceive' => $toReceive,
                'toPay' => $toPay,
                'netBalance' => round($toReceive - $toPay, 2),
                'pendingCount' => $pendingContacts->count(),
            ],
            'items' => $pendingContacts->take(4)->values(),
        ];
    }
}
