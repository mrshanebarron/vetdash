<x-layout title="Campaigns">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Campaign Performance</h1>
        <p class="text-sm text-gray-500 mt-1">Meta Ads and Google Ads campaign metrics</p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label' => 'Total Spent', 'value' => 'kr ' . number_format($totalSpent)],
            ['label' => 'Impressions', 'value' => number_format($totalImpressions)],
            ['label' => 'Avg CTR', 'value' => number_format($avgCtr, 1) . '%'],
            ['label' => 'Conversions', 'value' => $totalConversions],
        ] as $stat)
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">{{ $stat['label'] }}</p>
            <p class="text-xl font-bold text-white">{{ $stat['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Campaign Table --}}
    <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-dark-border">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Campaign</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Platform</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Budget</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Spent</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Impressions</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Clicks</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">CTR</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">CPC</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Conv.</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Cost/Conv</th>
                </tr></thead>
                <tbody>
                    @foreach($campaigns as $c)
                    <tr class="border-b border-dark-border hover:bg-dark-hover transition-colors">
                        <td class="px-6 py-4 text-gray-300 font-medium">{{ $c->name }}</td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-medium px-2 py-0.5 rounded {{ $c->platform === 'meta' ? 'bg-blue-900/40 text-blue-300' : 'bg-red-900/40 text-red-300' }}">{{ ucfirst($c->platform) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusStyles = ['active' => 'bg-emerald-900/30 text-emerald-400', 'paused' => 'bg-amber-900/30 text-amber-400', 'completed' => 'bg-gray-800 text-gray-400'];
                            @endphp
                            <span class="text-xs font-medium px-2 py-0.5 rounded {{ $statusStyles[$c->status] ?? '' }}">{{ ucfirst($c->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-right text-gray-500">kr {{ number_format($c->budget) }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-gray-300">kr {{ number_format($c->spent) }}</span>
                            <div class="w-16 h-1 bg-dark rounded-full mt-1 ml-auto">
                                <div class="h-full bg-brand rounded-full" style="width: {{ min(100, ($c->spent / max(1, $c->budget)) * 100) }}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right text-gray-400">{{ number_format($c->impressions) }}</td>
                        <td class="px-6 py-4 text-right text-gray-400">{{ number_format($c->clicks) }}</td>
                        <td class="px-6 py-4 text-right text-gray-400">{{ number_format($c->ctr, 1) }}%</td>
                        <td class="px-6 py-4 text-right text-gray-400">kr {{ number_format($c->cpc, 2) }}</td>
                        <td class="px-6 py-4 text-right text-white font-medium">{{ $c->conversions }}</td>
                        <td class="px-6 py-4 text-right text-gray-400">kr {{ number_format($c->cost_per_conversion, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-layout>
