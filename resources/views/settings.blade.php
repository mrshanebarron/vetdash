<x-layout title="Settings">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage integrations and account configuration</p>
    </div>

    <div class="max-w-3xl space-y-6">

        {{-- ProvetCloud Integration --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-white">ProvetCloud CRM</h2>
                <span class="flex items-center gap-1.5 text-xs text-emerald-400 font-medium">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> Connected
                </span>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">API Endpoint</label>
                    <input type="text" value="https://api.provetcloud.com/v1" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono focus:border-brand outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">API Key</label>
                    <input type="password" value="pvc_sk_live_demo_12345" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono focus:border-brand outline-none">
                </div>
                <div class="flex items-center gap-2 text-xs text-gray-500">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Last synced 15 minutes ago — 30 clients, 87 appointments
                </div>
            </div>
        </div>

        {{-- Meta Ads --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-white">Meta Ads</h2>
                <span class="flex items-center gap-1.5 text-xs text-emerald-400 font-medium">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> Connected
                </span>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Ad Account ID</label>
                    <input type="text" value="act_123456789012345" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono focus:border-brand outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Access Token</label>
                    <input type="password" value="EAABsbCS1234...5678" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono focus:border-brand outline-none">
                </div>
                <p class="text-xs text-gray-600">Fetches campaign metrics, impressions, clicks, and conversion events via Marketing API</p>
            </div>
        </div>

        {{-- Google Ads --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-white">Google Ads</h2>
                <span class="flex items-center gap-1.5 text-xs text-emerald-400 font-medium">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> Connected
                </span>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Customer ID</label>
                    <input type="text" value="123-456-7890" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono focus:border-brand outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">OAuth Refresh Token</label>
                    <input type="password" value="1//0gB7demo..." class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white font-mono focus:border-brand outline-none">
                </div>
                <p class="text-xs text-gray-600">Syncs Search and Local Services campaign data via Google Ads API</p>
            </div>
        </div>

        {{-- Sync Settings --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-6">
            <h2 class="font-semibold text-white mb-4">Sync Settings</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-300">Auto-sync interval</p>
                        <p class="text-xs text-gray-600">How often to pull data from connected platforms</p>
                    </div>
                    <select class="bg-dark border border-dark-border rounded-lg px-3 py-2 text-sm text-gray-300 focus:border-brand outline-none">
                        <option>Every 15 minutes</option>
                        <option>Every 30 minutes</option>
                        <option>Every hour</option>
                        <option>Every 6 hours</option>
                    </select>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-300">Attribution window</p>
                        <p class="text-xs text-gray-600">Days to attribute a client to a campaign click</p>
                    </div>
                    <select class="bg-dark border border-dark-border rounded-lg px-3 py-2 text-sm text-gray-300 focus:border-brand outline-none">
                        <option>7 days</option>
                        <option selected>14 days</option>
                        <option>30 days</option>
                    </select>
                </div>
            </div>
        </div>

        <button class="bg-brand text-white font-medium text-sm px-6 py-3 rounded-lg hover:bg-brand-light transition-colors">Save All Settings</button>
    </div>

</x-layout>
