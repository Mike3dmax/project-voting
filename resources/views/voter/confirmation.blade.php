<x-layouts.voter>
    <div class="max-w-lg mx-auto text-center">
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-12">
            <div class="w-20 h-20 bg-accent-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Vote Cast Successfully!</h1>
            <p class="text-gray-500 mb-8">Your vote has been securely recorded. Thank you for participating.</p>

            <div class="bg-gray-50 rounded-2xl p-6 space-y-4 text-left">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Election</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $vote->election->title }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Voted For</span>
                    <span class="text-sm font-semibold text-brand-600">{{ $vote->candidate->name }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Date & Time</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $vote->created_at->format('M d, Y H:i:s') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Transaction ID</span>
                    <span class="text-xs font-mono bg-gray-200 px-2 py-1 rounded-lg text-gray-700">#VOTE-{{ str_pad($vote->id, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <a href="{{ route('voter.dashboard') }}" class="mt-8 inline-flex items-center px-8 py-3 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">
                Return to Dashboard
            </a>
        </div>
    </div>
</x-layouts.voter>
