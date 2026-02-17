<x-layout title="Customer Flow">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Customer Flow</h1>
        <p class="text-sm text-gray-500 mt-1">Understand how customers discover and return to your clinic</p>
    </div>

    {{-- Acquisition Funnel --}}
    <div class="bg-dark-card rounded-xl border border-dark-border p-6 mb-8">
        <h3 class="text-sm font-semibold text-white mb-6">Acquisition Funnel</h3>
        <div class="flex items-center gap-2 overflow-x-auto pb-2">
            @php
                $funnel = [
                    ['label' => 'Impressions', 'value' => $impressions, 'color' => 'bg-gray-500'],
                    ['label' => 'Clicks', 'value' => $clicks, 'color' => 'bg-blue-500'],
                    ['label' => 'Conversions', 'value' => $conversions, 'color' => 'bg-purple-500'],
                    ['label' => 'Clients', 'value' => $clients, 'color' => 'bg-brand'],
                    ['label' => 'Returning', 'value' => $returning, 'color' => 'bg-emerald-500'],
                ];
                $maxFunnel = max(1, $impressions);
            @endphp
            @foreach($funnel as $i => $step)
            <div class="flex-1 min-w-[140px]">
                <div class="relative">
                    <div class="h-24 {{ $step['color'] }} rounded-lg flex items-center justify-center" style="opacity: {{ 0.3 + ($step['value'] / $maxFunnel) * 0.7 }}; min-height: {{ max(40, ($step['value'] / $maxFunnel) * 96) }}px">
                        <span class="text-white font-bold text-lg">{{ number_format($step['value']) }}</span>
                    </div>
                    <p class="text-xs text-gray-400 text-center mt-2">{{ $step['label'] }}</p>
                    @if($i > 0)
                    <p class="text-[10px] text-gray-600 text-center">{{ number_format(($step['value'] / max(1, $funnel[$i-1]['value'])) * 100, 1) }}% of prev</p>
                    @endif
                </div>
            </div>
            @if($i < count($funnel) - 1)
            <div class="flex-shrink-0 text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
            @endif
            @endforeach
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mb-8">

        {{-- Source Attribution --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Revenue by Acquisition Source</h3>
            <div class="space-y-4">
                @php
                    $maxLtv = $sourceAttribution->max('total_ltv') ?: 1;
                    $srcColors = ['meta_ad' => 'bg-blue-500', 'google_ad' => 'bg-red-500', 'referral' => 'bg-emerald-500', 'walk_in' => 'bg-amber-500', 'website' => 'bg-purple-500'];
                    $sourceLabels = ['meta_ad' => 'Meta Ads', 'google_ad' => 'Google Ads', 'referral' => 'Referral', 'walk_in' => 'Walk-in', 'website' => 'Website'];
                @endphp
                @foreach($sourceAttribution as $src)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <div class="flex items-center gap-2">
                            <div class="w-2.5 h-2.5 rounded {{ $srcColors[$src->source] ?? 'bg-gray-500' }}"></div>
                            <span class="text-sm text-gray-300">{{ $sourceLabels[$src->source] ?? $src->source }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-sm text-white font-medium">kr {{ number_format($src->total_ltv) }}</span>
                            <span class="text-xs text-gray-600 ml-2">({{ $src->clients }} clients)</span>
                        </div>
                    </div>
                    <div class="h-2 bg-dark rounded-full overflow-hidden">
                        <div class="{{ $srcColors[$src->source] ?? 'bg-gray-500' }} h-full rounded-full" style="width: {{ ($src->total_ltv / $maxLtv) * 100 }}%"></div>
                    </div>
                    <p class="text-[10px] text-gray-600 mt-1">Avg LTV: kr {{ number_format($src->avg_ltv) }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Campaign Attribution --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h3 class="text-sm font-semibold text-white mb-4">Revenue by Campaign</h3>
            <div class="space-y-4">
                @php $maxCampLtv = $campaignAttribution->max('total_ltv') ?: 1; @endphp
                @foreach($campaignAttribution as $camp)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm text-gray-300">{{ $camp->campaign_name }}</span>
                        <div class="text-right">
                            <span class="text-sm text-white font-medium">kr {{ number_format($camp->total_ltv) }}</span>
                            <span class="text-xs text-gray-600 ml-2">({{ $camp->clients }})</span>
                        </div>
                    </div>
                    <div class="h-2 bg-dark rounded-full overflow-hidden">
                        <div class="bg-brand h-full rounded-full" style="width: {{ ($camp->total_ltv / $maxCampLtv) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- New vs Returning --}}
    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
        <h3 class="text-sm font-semibold text-white mb-4">Client Retention</h3>
        <div class="grid sm:grid-cols-2 gap-6">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full border-4 border-blue-500 flex items-center justify-center">
                    <span class="text-xl font-bold text-white">{{ $newVsReturning['new'] }}</span>
                </div>
                <div>
                    <p class="text-sm text-white font-medium">First-Time Visitors</p>
                    <p class="text-xs text-gray-500">{{ round(($newVsReturning['new'] / max(1, $newVsReturning['new'] + $newVsReturning['returning'])) * 100) }}% of total clients</p>
                    <p class="text-xs text-gray-600 mt-1">Single visit so far</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full border-4 border-emerald-500 flex items-center justify-center">
                    <span class="text-xl font-bold text-white">{{ $newVsReturning['returning'] }}</span>
                </div>
                <div>
                    <p class="text-sm text-white font-medium">Returning Clients</p>
                    <p class="text-xs text-gray-500">{{ round(($newVsReturning['returning'] / max(1, $newVsReturning['new'] + $newVsReturning['returning'])) * 100) }}% of total clients</p>
                    <p class="text-xs text-gray-600 mt-1">Multiple visits — loyal base</p>
                </div>
            </div>
        </div>
    </div>

</x-layout>
