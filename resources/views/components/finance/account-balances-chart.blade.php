@props(['chartData' => []])

@php
    $palette = ['#4F46E5', '#10B981', '#F59E0B', '#EC4899', '#8B5CF6', '#06B6D4', '#F43F5E'];
    $nonZeroAccounts = collect($chartData)
        ->filter(fn ($item) => (float) ($item['value'] ?? 0) !== 0.0)
        ->sortByDesc('value')
        ->values();
    $topAccounts = $nonZeroAccounts->take(5);
    $totalBalance = $nonZeroAccounts->sum('value');
    $accountsCount = $nonZeroAccounts->count();
@endphp

@if($accountsCount > 0)
    <div class="w-full flex-1 flex flex-col sm:flex-row items-center gap-4">
        <div
            class="w-44 h-44 shrink-0 relative"
            x-data="{
                chart: null,
                resizeHandler: null,
                async initChart() {
                    if (!this.$refs.chartContainer.offsetParent) {
                        return;
                    }

                    const echarts = await window.loadEcharts();
                    this.chart = echarts.init(this.$refs.chartContainer);
                    const data = {{ json_encode($nonZeroAccounts->all()) }};

                    const option = {
                        color: {{ json_encode($palette) }},
                        tooltip: {
                            trigger: 'item',
                            formatter: function (params) {
                                const val = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(params.value);
                                return `${params.name}<br/><strong>${val}</strong> (${params.percent}%)`;
                            },
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            borderColor: '#e5e7eb',
                            textStyle: { color: '#374151' },
                            extraCssText: 'box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border-radius: 8px;'
                        },
                        graphic: {
                            type: 'text',
                            left: 'center',
                            top: 'center',
                            style: {
                                text: '{{ $accountsCount }}\n{{ $accountsCount === 1 ? 'conta' : 'contas' }}',
                                textAlign: 'center',
                                fill: '#4b5563',
                                fontSize: 13,
                                fontWeight: 'bold',
                                lineHeight: 17
                            }
                        },
                        series: [
                            {
                                name: 'Saldo',
                                type: 'pie',
                                radius: ['64%', '84%'],
                                minAngle: 15,
                                itemStyle: {
                                    borderRadius: 6,
                                    borderColor: '#ffffff',
                                    borderWidth: 2
                                },
                                label: { show: false },
                                data: data
                            }
                        ]
                    };

                    this.chart.setOption(option);
                    this.resizeHandler = () => this.chart?.resize();
                    window.addEventListener('resize', this.resizeHandler);
                },
                destroy() {
                    window.removeEventListener('resize', this.resizeHandler);
                    this.chart?.dispose();
                }
            }"
            x-init="initChart"
        >
            <div x-ref="chartContainer" class="w-full h-full absolute inset-0"></div>
        </div>

        <div class="flex-1 min-w-0 w-full space-y-2.5">
            <div class="flex items-center justify-between pb-2 border-b border-neutral-100 text-xs">
                <span class="font-medium text-neutral-500">Total em contas</span>
                <span class="font-bold tabular-nums text-neutral-900">{{ formatCurrency($totalBalance) }}</span>
            </div>

            @foreach($topAccounts as $index => $account)
                @php
                    $dotColor = $palette[$index % count($palette)];
                    $val = (float) ($account['value'] ?? 0);
                @endphp
                <div class="flex items-center justify-between gap-2 text-sm min-w-0">
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $dotColor }};"></span>
                        <span class="truncate text-neutral-600">{{ $account['name'] }}</span>
                    </span>
                    <span class="font-semibold tabular-nums shrink-0 {{ $val < 0 ? 'text-red-600' : 'text-neutral-900' }}">
                        {{ formatCurrency($val) }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="w-full flex-1 min-h-64 flex flex-col items-center justify-center text-neutral-500">
        <x-heroicon-o-building-library class="w-12 h-12 mb-2 text-neutral-300" />
        <p class="text-sm">Nenhuma conta com saldo positivo.</p>
    </div>
@endif
