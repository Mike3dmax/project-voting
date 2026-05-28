<x-layouts.voter>
    <div class="space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Voter Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500">Welcome back, {{ Auth::user()->name }}!</p>
        </div>

        @if($elections->count() > 0)
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Active Elections</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($elections as $election)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent-100 text-accent-700">Active</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $election->title }}</h3>
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $election->description }}</p>
                            <div class="mt-4 space-y-2 text-xs text-gray-400">
                                <p>Ends: {{ $election->end_date->format('M d, Y H:i') }}</p>
                                <p>{{ $election->candidates->count() }} candidates</p>
                            </div>
                            <a href="{{ route('voter.vote.show', $election->id) }}" class="mt-4 inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all">
                                Cast Your Vote
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Active Elections</h3>
                <p class="text-sm text-gray-400">There are no active elections available for voting right now. Check back later.</p>
            </div>
        @endif

        @if($pastVotes->count() > 0)
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Your Voting History</h2>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-sm font-medium text-gray-500 bg-gray-50">
                                <th class="px-6 py-4">Election</th>
                                <th class="px-6 py-4">Voted For</th>
                                <th class="px-6 py-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($pastVotes as $vote)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $vote->election_title }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $vote->candidate_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $vote->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layouts.voter>
