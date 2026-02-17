<x-layout title="Clients">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Clients</h1>
            <p class="text-sm text-gray-500 mt-1">Pet owners synced from ProvetCloud</p>
        </div>
        <div class="flex gap-3">
            <div class="bg-dark-card border border-dark-border rounded-lg px-4 py-2 text-center">
                <p class="text-lg font-bold text-white">{{ $totalClients }}</p>
                <p class="text-[10px] text-gray-500">Total</p>
            </div>
            <div class="bg-dark-card border border-dark-border rounded-lg px-4 py-2 text-center">
                <p class="text-lg font-bold text-brand">{{ $activeClients }}</p>
                <p class="text-[10px] text-gray-500">Active</p>
            </div>
            <div class="bg-dark-card border border-dark-border rounded-lg px-4 py-2 text-center hidden sm:block">
                <p class="text-lg font-bold text-emerald-400">kr {{ number_format($totalLtv) }}</p>
                <p class="text-[10px] text-gray-500">Total LTV</p>
            </div>
        </div>
    </div>

    {{-- Client Table --}}
    <div x-data="{ search: '', source: 'all' }" class="space-y-4">
        <div class="flex gap-3">
            <input type="text" x-model="search" placeholder="Search clients or pets..." class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:border-brand outline-none flex-1 max-w-xs">
            <select x-model="source" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-brand outline-none">
                <option value="all">All Sources</option>
                <option value="meta_ad">Meta Ads</option>
                <option value="google_ad">Google Ads</option>
                <option value="referral">Referral</option>
                <option value="walk_in">Walk-in</option>
                <option value="website">Website</option>
            </select>
        </div>

        <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b border-dark-border">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Pet</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Source</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Campaign</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Visits</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">LTV</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">Last Visit</th>
                    </tr></thead>
                    <tbody>
                        @php
                            $sourceLabels = ['meta_ad' => 'Meta Ads', 'google_ad' => 'Google Ads', 'referral' => 'Referral', 'walk_in' => 'Walk-in', 'website' => 'Website'];
                            $srcColors = ['meta_ad' => 'text-blue-400', 'google_ad' => 'text-red-400', 'referral' => 'text-emerald-400', 'walk_in' => 'text-amber-400', 'website' => 'text-purple-400'];
                            $statusStyles = ['active' => 'bg-emerald-900/30 text-emerald-400', 'new' => 'bg-blue-900/30 text-blue-400', 'inactive' => 'bg-gray-800 text-gray-500'];
                        @endphp
                        @foreach($clients as $client)
                        <tr
                            x-show="(source === 'all' || source === '{{ $client->source }}') && (search === '' || '{{ strtolower($client->name . ' ' . $client->pet_name) }}'.includes(search.toLowerCase()))"
                            class="border-b border-dark-border hover:bg-dark-hover transition-colors"
                        >
                            <td class="px-6 py-3">
                                <p class="text-gray-300 font-medium">{{ $client->name }}</p>
                                <p class="text-[10px] text-gray-600">{{ $client->email }}</p>
                            </td>
                            <td class="px-6 py-3">
                                <span class="text-gray-400">{{ $client->pet_name }}</span>
                                <span class="text-gray-600 text-xs capitalize"> ({{ $client->pet_type }})</span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="text-xs {{ $srcColors[$client->source] ?? 'text-gray-400' }}">{{ $sourceLabels[$client->source] ?? $client->source }}</span>
                            </td>
                            <td class="px-6 py-3 text-xs text-gray-500">{{ $client->campaign_name ?? '—' }}</td>
                            <td class="px-6 py-3">
                                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$client->status] ?? '' }}">{{ ucfirst($client->status) }}</span>
                            </td>
                            <td class="px-6 py-3 text-right text-gray-400">{{ $client->visits }}</td>
                            <td class="px-6 py-3 text-right text-white font-medium">kr {{ number_format($client->lifetime_value) }}</td>
                            <td class="px-6 py-3 text-right text-gray-500 text-xs">{{ $client->last_visit->format('M j') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layout>
