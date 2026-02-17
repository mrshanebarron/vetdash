<x-layout title="Overview">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Dashboard Overview</h1>
        <p class="text-sm text-gray-500 mt-1">Performance metrics across ProvetCloud, Meta Ads, and Google Ads</p>
    </div>

    {{-- KPI Cards --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['label' => 'Total Clients', 'value' => $totalClients, 'sub' => $newClientsThisMonth . ' new this month', 'color' => 'brand', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['label' => 'Revenue', 'value' => 'kr ' . number_format($totalRevenue), 'sub' => 'kr ' . number_format($revenueThisMonth) . ' this month', 'color' => 'emerald', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Ad Conversions', 'value' => $totalConversions, 'sub' => 'kr ' . number_format($avgCostPerConversion, 0) . ' per conversion', 'color' => 'blue', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
            ['label' => 'ROAS', 'value' => number_format($roas, 1) . 'x', 'sub' => 'kr ' . number_format($totalAdSpend) . ' total ad spend', 'color' => 'purple', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ] as $kpi)
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-gray-500 uppercase tracking-wider">{{ $kpi['label'] }}</span>
                <svg class="w-5 h-5 text-{{ $kpi['color'] }}-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $kpi['icon'] }}"/></svg>
            </div>
            <p class="text-2xl font-bold text-white">{{ $kpi['value'] }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $kpi['sub'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-8">

        {{-- Client Source Breakdown --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Client Acquisition Source</h3>
            <div class="space-y-3">
                @php
                    $sourceColors = ['meta_ad' => 'bg-blue-500', 'google_ad' => 'bg-red-500', 'referral' => 'bg-emerald-500', 'walk_in' => 'bg-amber-500', 'website' => 'bg-purple-500'];
                    $sourceLabels = ['meta_ad' => 'Meta Ads', 'google_ad' => 'Google Ads', 'referral' => 'Referral', 'walk_in' => 'Walk-in', 'website' => 'Website'];
                    $maxSource = $sourceBreakdown->max('count') ?: 1;
                @endphp
                @foreach($sourceBreakdown as $source)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-400">{{ $sourceLabels[$source->source] ?? $source->source }}</span>
                        <span class="text-xs text-white font-medium">{{ $source->count }}</span>
                    </div>
                    <div class="h-2 bg-dark rounded-full overflow-hidden">
                        <div class="{{ $sourceColors[$source->source] ?? 'bg-gray-500' }} h-full rounded-full" style="width: {{ ($source->count / $maxSource) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pet Type Breakdown --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Patients by Species</h3>
            <div class="space-y-4">
                @php
                    $petIcons = ['dog' => '🐕', 'cat' => '🐈', 'rabbit' => '🐇', 'bird' => '🐦'];
                    $petColors = ['dog' => 'bg-amber-500', 'cat' => 'bg-purple-500', 'rabbit' => 'bg-pink-500', 'bird' => 'bg-sky-500'];
                    $totalPets = $petBreakdown->sum('count') ?: 1;
                @endphp
                @foreach($petBreakdown as $pet)
                <div class="flex items-center gap-3">
                    <span class="text-2xl">{{ $petIcons[$pet->pet_type] ?? '🐾' }}</span>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-300 capitalize">{{ $pet->pet_type }}s</span>
                            <span class="text-xs text-gray-500">{{ round(($pet->count / $totalPets) * 100) }}%</span>
                        </div>
                        <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                            <div class="{{ $petColors[$pet->pet_type] ?? 'bg-gray-500' }} h-full rounded-full" style="width: {{ ($pet->count / $totalPets) * 100 }}%"></div>
                        </div>
                    </div>
                    <span class="text-sm text-white font-medium w-8 text-right">{{ $pet->count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Service Revenue --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Revenue by Service</h3>
            <div class="space-y-3">
                @php $maxRevService = $serviceBreakdown->max('total_revenue') ?: 1; @endphp
                @foreach($serviceBreakdown as $svc)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-400 capitalize">{{ $svc->service }}</span>
                        <span class="text-xs text-white font-medium">kr {{ number_format($svc->total_revenue) }}</span>
                    </div>
                    <div class="h-2 bg-dark rounded-full overflow-hidden">
                        <div class="bg-brand h-full rounded-full" style="width: {{ ($svc->total_revenue / $maxRevService) * 100 }}%; opacity: {{ 0.4 + ($svc->total_revenue / $maxRevService) * 0.6 }}"></div>
                    </div>
                    <p class="text-[10px] text-gray-600 mt-0.5">{{ $svc->count }} appointments</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Campaign Performance --}}
    <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-dark-border flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">Active Campaigns</h3>
            <a href="/campaigns" class="text-xs text-brand hover:text-brand-light transition-colors">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-dark-border">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Campaign</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Platform</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Spent / Budget</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">CTR</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Conversions</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Cost/Conv</th>
                </tr></thead>
                <tbody>
                    @foreach($campaigns->take(5) as $c)
                    <tr class="border-b border-dark-border hover:bg-dark-hover transition-colors">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full {{ $c->status === 'active' ? 'bg-emerald-400' : ($c->status === 'paused' ? 'bg-amber-400' : 'bg-gray-500') }}"></span>
                                <span class="text-gray-300">{{ $c->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3">
                            <span class="text-xs font-medium px-2 py-0.5 rounded {{ $c->platform === 'meta' ? 'bg-blue-900/40 text-blue-300' : 'bg-red-900/40 text-red-300' }}">{{ ucfirst($c->platform) }}</span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <span class="text-gray-300">kr {{ number_format($c->spent) }}</span>
                            <span class="text-gray-600"> / kr {{ number_format($c->budget) }}</span>
                        </td>
                        <td class="px-6 py-3 text-right text-gray-400">{{ number_format($c->ctr, 1) }}%</td>
                        <td class="px-6 py-3 text-right text-white font-medium">{{ $c->conversions }}</td>
                        <td class="px-6 py-3 text-right text-gray-400">kr {{ number_format($c->cost_per_conversion, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Clients --}}
    <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="px-6 py-4 border-b border-dark-border flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">Recent Clients</h3>
            <a href="/clients" class="text-xs text-brand hover:text-brand-light transition-colors">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-dark-border">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Client</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Pet</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Source</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Visits</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">LTV</th>
                </tr></thead>
                <tbody>
                    @foreach($recentClients as $client)
                    <tr class="border-b border-dark-border hover:bg-dark-hover transition-colors">
                        <td class="px-6 py-3 text-gray-300">{{ $client->name }}</td>
                        <td class="px-6 py-3">
                            <span class="text-gray-400">{{ $client->pet_name }}</span>
                            <span class="text-gray-600 text-xs ml-1 capitalize">({{ $client->pet_type }})</span>
                        </td>
                        <td class="px-6 py-3">
                            @php
                                $srcColors = ['meta_ad' => 'text-blue-400', 'google_ad' => 'text-red-400', 'referral' => 'text-emerald-400', 'walk_in' => 'text-amber-400', 'website' => 'text-purple-400'];
                            @endphp
                            <span class="text-xs {{ $srcColors[$client->source] ?? 'text-gray-400' }}">{{ $sourceLabels[$client->source] ?? $client->source }}</span>
                        </td>
                        <td class="px-6 py-3 text-right text-gray-400">{{ $client->visits }}</td>
                        <td class="px-6 py-3 text-right text-white font-medium">kr {{ number_format($client->lifetime_value) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-layout>
