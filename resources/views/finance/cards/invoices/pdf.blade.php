<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Fatura {{ formatMonthYear($invoice->reference_month) }} — {{ $card->name }}</title>
    <style>
        @page {
            margin: 34px 36px 48px 36px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.45;
            color: #171717;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .footer {
            position: fixed;
            bottom: -26px;
            left: 0;
            right: 0;
            height: 20px;
            border-top: 1px solid #e5e5e5;
            padding-top: 6px;
            font-size: 8.5px;
            color: #737373;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-page:after {
            content: "Página " counter(page);
        }

        /* Top Bar */
        .topbar {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .brand-table {
            border-collapse: collapse;
        }

        .brand-logo-cell {
            vertical-align: middle;
            padding: 0 7px 0 0;
            line-height: 0;
        }

        .brand-logo-cell img {
            width: 20px;
            height: 20px;
            display: block;
            margin-top: 2px;
        }

        .brand-name-cell {
            vertical-align: middle;
            font-size: 18px;
            font-weight: bold;
            color: #171717;
            letter-spacing: -0.3px;
        }

        .generated-cell {
            text-align: right;
            vertical-align: middle;
            font-size: 8.5px;
            color: #737373;
        }

        /* Invoice Info */
        .invoice-heading {
            font-size: 13px;
            font-weight: bold;
            color: #171717;
            margin: 0 0 4px 0;
        }

        .invoice-details {
            font-size: 9.5px;
            color: #404040;
            margin: 0 0 14px 0;
        }

        .invoice-details strong {
            color: #171717;
        }

        .divider {
            border: 0;
            border-top: 1px solid #e5e5e5;
            margin: 0 0 14px 0;
        }

        /* Summary Row (no boxes, no borders) */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .summary-table td {
            width: 25%;
            vertical-align: top;
            padding: 0 12px 0 0;
        }

        .summary-label {
            font-size: 8.5px;
            color: #737373;
            margin-bottom: 3px;
        }

        .summary-value {
            font-size: 12.5px;
            font-weight: bold;
            color: #171717;
        }

        .summary-sub {
            font-size: 8px;
            color: #737373;
            margin-top: 2px;
        }

        /* Notes */
        .notes-block {
            margin: 0 0 14px 0;
            font-size: 9.5px;
            color: #404040;
        }

        .notes-label {
            font-size: 8.5px;
            color: #737373;
            margin-bottom: 2px;
        }

        /* Transactions Table */
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .transactions-table thead {
            display: table-header-group;
        }

        .transactions-table tr {
            page-break-inside: avoid;
        }

        .transactions-table th {
            font-size: 9px;
            font-weight: normal;
            color: #737373;
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid #d4d4d4;
        }

        .transactions-table th.col-date {
            width: 15%;
        }

        .transactions-table th.col-desc {
            width: 65%;
        }

        .transactions-table th.col-amount {
            width: 20%;
            text-align: right;
        }

        .transactions-table td {
            padding: 8px 0;
            border-bottom: 1px solid #eeeeee;
            vertical-align: top;
            font-size: 9.8px;
            color: #171717;
        }

        .tx-date {
            color: #525252;
        }

        .tx-installment {
            color: #737373;
            font-size: 9px;
        }

        .col-right {
            text-align: right;
            white-space: nowrap;
        }

        .text-expense {
            color: #b91c1c;
            font-weight: bold;
        }

        .text-income {
            color: #15803d;
            font-weight: bold;
        }

        .text-muted {
            color: #737373;
        }

        .empty-state {
            padding: 20px 0;
            color: #737373;
            font-size: 9.8px;
            border-bottom: 1px solid #eeeeee;
            margin-bottom: 16px;
        }

        /* Totals */
        .totals-wrapper {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .totals-table {
            width: 44%;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 4px 0;
            font-size: 9.5px;
        }

        .totals-label {
            color: #525252;
        }

        .totals-value {
            text-align: right;
            font-weight: bold;
            color: #171717;
            white-space: nowrap;
        }

        .totals-divider td {
            border-top: 1px solid #e5e5e5;
            padding-top: 6px;
        }

        .totals-grand td {
            font-size: 11px;
            font-weight: bold;
            color: #171717;
        }
    </style>
</head>
<body>
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>{{ config('app.name', 'James') }} — Demonstrativo de Fatura</td>
                <td class="col-right"><span class="footer-page"></span></td>
            </tr>
        </table>
    </div>

    <table class="topbar">
        <tr>
            <td>
                <table class="brand-table">
                    <tr>
                        @if($logoDataUri)
                            <td class="brand-logo-cell">
                                <img src="{{ $logoDataUri }}" alt="{{ config('app.name', 'James') }}">
                            </td>
                        @endif
                        <td class="brand-name-cell">{{ config('app.name', 'James') }}</td>
                    </tr>
                </table>
            </td>
            <td class="generated-cell">
                Gerado em {{ formatDateTime($generatedAt) }}
            </td>
        </tr>
    </table>

    <div class="invoice-heading">Fatura de {{ formatMonthYearFull($invoice->reference_month) }}</div>
    <div class="invoice-details">
        Cartão: <strong>{{ $card->name }}</strong>,
        Fechamento: <strong>{{ formatShort($invoice->closing_date) }}</strong>,
        Vencimento: <strong>{{ formatShort($invoice->due_date) }}</strong>,
        Situação: <strong>{{ $status->label() }}</strong>
    </div>

    <hr class="divider">

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">{{ $isFavorable ? 'Saldo a favor:' : 'Total da fatura:' }}</div>
                <div class="summary-value {{ $isFavorable ? 'text-income' : '' }}">
                    {{ formatCurrency(abs($total)) }}
                </div>
                @if($creditsTotal > 0)
                    <div class="summary-sub">(despesas + estornos)</div>
                @endif
            </td>
            <td>
                <div class="summary-label">Valor pago:</div>
                <div class="summary-value {{ $amountPaid > 0 ? 'text-income' : '' }}">
                    {{ formatCurrency($amountPaid) }}
                </div>
                @if($invoice->paid_at)
                    <div class="summary-sub">em {{ formatShort($invoice->paid_at) }}</div>
                @endif
            </td>
            <td>
                <div class="summary-label">Falta pagar:</div>
                <div class="summary-value {{ $remaining > 0 ? 'text-expense' : 'text-income' }}">
                    {{ formatCurrency($remaining) }}
                </div>
            </td>
            <td>
                <div class="summary-label">Lançamentos:</div>
                <div class="summary-value">{{ $transactions->count() }}</div>
            </td>
        </tr>
    </table>

    @if($invoice->notes)
        <div class="notes-block">
            <div class="notes-label">Observações:</div>
            <div>{{ $invoice->notes }}</div>
        </div>
    @endif

    <hr class="divider">

    @if($transactions->isEmpty())
        <div class="empty-state">
            Nenhum lançamento registrado nesta fatura.
        </div>
    @else
        <table class="transactions-table">
            <thead>
                <tr>
                    <th class="col-date">Data</th>
                    <th class="col-desc">Descrição</th>
                    <th class="col-amount">Valor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td class="tx-date">{{ formatShort($transaction->date) }}</td>
                        <td>
                            {{ $transaction->description }}
                            @if($transaction->installment_total > 1)
                                <span class="tx-installment">({{ $transaction->installment_current }}/{{ $transaction->installment_total }})</span>
                            @endif
                        </td>
                        <td class="col-right">
                            @if($transaction->type === 'income')
                                <span class="text-income">+ {{ formatCurrency($transaction->amount) }}</span>
                            @else
                                <span class="text-expense">- {{ formatCurrency($transaction->amount) }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="totals-wrapper">
        <tr>
            <td style="width: 56%;"></td>
            <td class="totals-table" style="width: 44%;">
                <table style="width: 100%; border-collapse: collapse;">
                    @if($creditsTotal > 0)
                        <tr>
                            <td class="totals-label">Total de despesas</td>
                            <td class="totals-value text-expense">- {{ formatCurrency($expensesTotal) }}</td>
                        </tr>
                        <tr>
                            <td class="totals-label">Créditos / Estornos</td>
                            <td class="totals-value text-income">+ {{ formatCurrency($creditsTotal) }}</td>
                        </tr>
                    @endif
                    <tr class="{{ $creditsTotal > 0 ? 'totals-divider ' : '' }}totals-grand">
                        <td>{{ $isFavorable ? 'Saldo a favor' : 'Total da fatura' }}</td>
                        <td class="totals-value {{ $isFavorable ? 'text-income' : '' }}">
                            {{ formatCurrency(abs($total)) }}
                        </td>
                    </tr>
                    @if($amountPaid > 0)
                        <tr class="totals-divider">
                            <td class="totals-label">Valor pago</td>
                            <td class="totals-value text-income">{{ formatCurrency($amountPaid) }}</td>
                        </tr>
                        <tr>
                            <td class="totals-label">Restante a pagar</td>
                            <td class="totals-value {{ $remaining > 0 ? 'text-expense' : 'text-income' }}">
                                {{ formatCurrency($remaining) }}
                            </td>
                        </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
