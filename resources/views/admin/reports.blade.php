<x-layouts.admin>
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Election Reports</h1>
                <p class="mt-1 text-sm text-gray-500">Detailed turnout and participation reports per election.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Elections</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary->total_elections }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Votes Cast</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($summary->total_votes) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Abstained</p>
                <p class="text-2xl font-bold text-red-500 mt-1">{{ number_format($summary->total_abstain) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Voter Turnout</p>
                <p class="text-2xl font-bold {{ $summary->average_turnout >= 50 ? 'text-accent-600' : 'text-amber-600' }} mt-1">{{ number_format($summary->average_turnout, 1) }}%</p>
            </div>
        </div>

        <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search reports by title..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 bg-gray-50 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors">
            </div>
            <select name="status" class="rounded-xl border-gray-200 bg-gray-50 text-sm focus:border-brand-500 focus:ring-brand-500 py-2.5 transition-colors">
                <option value="">All Statuses</option>
                <option value="draft" {{ ($status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="closed" {{ ($status ?? '') === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all">Filter</button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.reports') }}" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors text-center">Clear</a>
            @endif
        </form>

        @forelse($reports as $report)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">{{ $report->title }}</h2>
                            <p class="text-xs text-gray-400 mt-1">{{ $report->start_date->format('M d, Y H:i') }} &mdash; {{ $report->end_date->format('M d, Y H:i') }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            @if($report->status === 'active') bg-accent-100 text-accent-700
                            @elseif($report->status === 'closed') bg-gray-100 text-gray-600
                            @else bg-amber-100 text-amber-700 @endif">
                            {{ ucfirst($report->status) }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="bg-gray-50 rounded-xl p-5 text-center">
                            <p class="text-sm font-medium text-gray-500">Total Votes</p>
                            <p class="text-3xl font-bold text-brand-600 mt-1">{{ number_format($report->total_votes) }}</p>
                            <p class="text-xs text-gray-400 mt-1">of {{ number_format($totalVoters) }} registered voters</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-5 text-center">
                            <p class="text-sm font-medium text-gray-500">Abstained</p>
                            <p class="text-3xl font-bold text-red-500 mt-1">{{ number_format($report->abstain) }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $totalVoters > 0 ? round(($report->abstain / $totalVoters) * 100, 1) : 0 }}% of voters</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-5 text-center">
                            <p class="text-sm font-medium text-gray-500">Voter Turnout</p>
                            <p class="text-3xl font-bold {{ $report->turnout >= 50 ? 'text-accent-600' : 'text-amber-600' }} mt-1">{{ $report->turnout }}%</p>
                            <div class="mt-2 w-full h-2 bg-gray-200 rounded-full overflow-hidden max-w-xs mx-auto">
                                <div class="h-full rounded-full {{ $report->turnout >= 50 ? 'bg-accent-500' : 'bg-amber-500' }}" style="width: {{ min($report->turnout, 100) }}%"></div>
                            </div>
                        </div>
                    </div>

                    @php $sectionColors = ['#4F46E5','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6','#F97316']; @endphp

                    @forelse($report->candidatesByPosition as $position => $candidates)
                        @php
                            $posTotalVotes = $candidates->sum('vote_count');
                        @endphp

                        <div class="mt-12 first:mt-0">
                            <div class="flex items-center mb-6">
                                <div class="flex-1 border-t border-gray-200"></div>
                                <h3 class="mx-5 text-lg font-bold text-gray-900 whitespace-nowrap">{{ $position }}</h3>
                                <div class="flex-1 border-t border-gray-200"></div>
                            </div>

                            <div class="bg-gray-50 rounded-xl px-5 py-3 mb-5 flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-500">Total Votes for {{ $position }}</span>
                                <span class="text-xl font-bold text-brand-600">{{ $posTotalVotes }}</span>
                            </div>

                            @if($posTotalVotes > 0)
                                <div class="w-full h-5 bg-gray-100 rounded-full overflow-hidden flex mb-4">
                                    @foreach($candidates as $i => $c)
                                        @php $pct = ($c->vote_count / $posTotalVotes) * 100; @endphp
                                        <div class="h-full first:rounded-l-full last:rounded-r-full transition-all" style="width: {{ $pct }}%; background: {{ $sectionColors[$i % count($sectionColors)] }}" title="{{ $c->name }}: {{ $c->vote_count }} votes ({{ round($pct, 1) }}%)"></div>
                                    @endforeach
                                </div>
                                <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 mb-4 text-xs">
                                    @foreach($candidates as $i => $c)
                                        @php $pct = ($c->vote_count / $posTotalVotes) * 100; @endphp
                                        <div class="flex items-center space-x-1.5">
                                            <div class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{ $sectionColors[$i % count($sectionColors)] }}"></div>
                                            <span class="text-gray-500">{{ $c->name }} ({{ round($pct, 1) }}%)</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="w-full h-5 bg-gray-100 rounded-full overflow-hidden flex mb-4">
                                    <div class="h-full w-full rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-400">No votes cast</div>
                                </div>
                            @endif

                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-100">
                                            <th class="pb-3 pr-4">Candidate</th>
                                            <th class="pb-3 pr-4">Party</th>
                                            <th class="pb-3 pr-4 text-right">Votes</th>
                                            <th class="pb-3 pr-4 text-right">Share</th>
                                            <th class="pb-3 text-right">Bar</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($candidates as $i => $c)
                                            @php $pct = $posTotalVotes > 0 ? round(($c->vote_count / $posTotalVotes) * 100, 1) : 0; @endphp
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="py-3 pr-4 font-medium text-gray-900">{{ $c->name }}</td>
                                                <td class="py-3 pr-4 text-gray-500">{{ $c->party ?? '&mdash;' }}</td>
                                                <td class="py-3 pr-4 text-right font-semibold text-gray-900 tabular-nums">{{ $c->vote_count }}</td>
                                                <td class="py-3 pr-4 text-right text-gray-500 tabular-nums">{{ $pct }}%</td>
                                                <td class="py-3 text-right">
                                                    <div class="w-20 h-1.5 bg-gray-100 rounded-full overflow-hidden ml-auto">
                                                        <div class="h-full rounded-full" style="width:{{ $pct }}%;background:{{ $sectionColors[$i % count($sectionColors)] }}"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-t border-gray-200">
                                            <td class="pt-3 pr-4 font-semibold text-gray-700">Total</td>
                                            <td class="pt-3 pr-4 text-gray-400">{{ $candidates->count() }} candidate{{ $candidates->count() !== 1 ? 's' : '' }}</td>
                                            <td class="pt-3 pr-4 text-right font-semibold text-gray-900 tabular-nums">{{ $posTotalVotes }}</td>
                                            <td class="pt-3 pr-4 text-right text-gray-500 tabular-nums">100%</td>
                                            <td class="pt-3"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-sm text-gray-400">No candidates found for this election.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Reports Available</h3>
                <p class="text-sm text-gray-400">Create an election and start voting to see reports here.</p>
            </div>
        @endforelse
    </div>
</x-layouts.admin>
