<x-layouts.admin>
    <div class="space-y-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500">Overview of your voting platform.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Elections</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_elections'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Active Elections</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['active_elections'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-accent-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Voters</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_voters'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Votes</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_votes'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Votes Over Time</h3>
                <canvas id="votesChart" height="200"></canvas>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Party Distribution</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Vote share by political party</p>
                    </div>
                </div>
                <canvas id="partyChart" height="200"></canvas>
                <div class="mt-6 space-y-2">
                    @php
                        $partyColors = ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'];
                        $partyTotal = $partyDistribution->sum('vote_count');
                    @endphp
                    @foreach($partyDistribution as $i => $p)
                        @php
                            $clr = $partyColors[$i % count($partyColors)];
                            $pct = $partyTotal > 0 ? round(($p->vote_count / $partyTotal) * 100, 1) : 0;
                        @endphp
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div class="w-3 h-3 rounded-full flex-shrink-0" style="background: {{ $clr }}"></div>
                                <span class="text-gray-700 font-medium">{{ $p->party }}</span>
                            </div>
                            <div class="flex items-center space-x-3 flex-shrink-0 ml-4">
                                <span class="text-gray-500 tabular-nums">{{ $p->vote_count }} votes</span>
                                <span class="text-gray-400 text-xs tabular-nums w-12 text-right">{{ $pct }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if($partyLeaderboard->isNotEmpty() && $partyLeaderboard->sum(fn($e) => $e->parties->count()) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Party Leaderboard</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Ranked by total votes received</p>
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($partyLeaderboard as $election)
                        <div class="px-6 py-5">
                            <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center">
                                <svg class="w-4 h-4 text-brand-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                {{ $election->election_title }}
                            </h4>
                            @php
                                $maxVotes = $election->parties->first()->vote_count ?: 1;
                                $colors = ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'];
                            @endphp
                            <div class="space-y-4">
                                @foreach($election->parties as $index => $party)
                                    @php
                                        $percentage = $election->total_votes > 0 ? round(($party->vote_count / $election->total_votes) * 100, 1) : 0;
                                        $barWidth = $election->total_votes > 0 ? ($party->vote_count / $maxVotes) * 100 : 0;
                                        $color = $colors[$index % count($colors)];
                                        $rank = $index + 1;
                                    @endphp
                                    <div class="group">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <div class="flex items-center space-x-3 min-w-0">
                                                <div class="flex-shrink-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold {{ $rank === 1 ? 'bg-amber-100 text-amber-700 ring-2 ring-amber-300' : 'bg-gray-100 text-gray-500' }}">
                                                    {{ $rank }}
                                                </div>
                                                <div class="w-3 h-3 rounded-full flex-shrink-0" style="background: {{ $color }};"></div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $party->party }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-4 flex-shrink-0 ml-4">
                                                <span class="text-sm font-bold text-gray-900 tabular-nums">{{ $party->vote_count }}</span>
                                                <span class="text-xs font-medium text-gray-400 w-12 text-right tabular-nums">{{ $percentage }}%</span>
                                            </div>
                                        </div>
                                        <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-700 ease-out group-hover:opacity-80" style="width: {{ $barWidth }}%; background: {{ $color }};"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($election->total_votes > 0)
                                <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-xs text-gray-400">
                                    <span>Total votes in this election</span>
                                    <span class="font-semibold text-gray-600">{{ $election->total_votes }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Votes Yet</h3>
                <p class="text-sm text-gray-400">Votes will appear here once candidates start receiving them.</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Recent Elections</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-sm font-medium text-gray-500">
                            <th class="px-6 py-4">Title</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Candidates</th>
                            <th class="px-6 py-4">Votes</th>
                            <th class="px-6 py-4">End Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentElections as $election)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $election->title }}</td>
                                <td class="px-6 py-4">
                                    @if($election->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent-100 text-accent-700">Active</span>
                                    @elseif($election->is_closed)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Closed</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Draft</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $election->candidates_count }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $election->votes_count }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $election->end_date->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">No elections yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('votesChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($votesOverTime->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))) !!},
                datasets: [{
                    label: 'Votes',
                    data: {!! json_encode($votesOverTime->pluck('count')) !!},
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#4F46E5',
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });

        const partyColors = ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'];

        const partyLabels = {!! json_encode($partyDistribution->pluck('party')) !!};
        const partyData = {!! json_encode($partyDistribution->pluck('vote_count')) !!};

        new Chart(document.getElementById('partyChart'), {
            type: 'doughnut',
            data: {
                labels: partyLabels,
                datasets: [{
                    data: partyData,
                    backgroundColor: partyColors.slice(0, partyData.length),
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 12,
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 14,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 11, family: 'Inter' },
                            color: '#6B7280',
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1F2937',
                        titleFont: { size: 13, family: 'Inter', weight: '600' },
                        bodyFont: { size: 12, family: 'Inter' },
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                return ` ${ctx.label}: ${ctx.parsed} votes (${pct}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    duration: 1000,
                }
            }
        });
    </script>
    @endpush
</x-layouts.admin>
