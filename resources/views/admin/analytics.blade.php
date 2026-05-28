<x-layouts.admin>
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Analytics Dashboard</h1>
                <p class="mt-1 text-sm text-gray-500">Deep insights into your voting platform performance.</p>
            </div>
            <a href="{{ route('admin.analytics.export') }}" class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border-2 border-gray-200 rounded-xl hover:border-brand-200 hover:text-brand-600 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Voters</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalVoters) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Votes</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalVotes) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Overall Turnout</p>
                <p class="text-2xl font-bold {{ $turnout >= 50 ? 'text-accent-600' : 'text-amber-600' }} mt-1">{{ $turnout }}%</p>
                <div class="mt-2 w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full {{ $turnout >= 50 ? 'bg-accent-500' : 'bg-amber-500' }}" style="width: {{ min($turnout, 100) }}%"></div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Turnout</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $averageTurnout }}%</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Elections</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $electionStats->count() }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-1">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Candidate Vote Share</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Overall distribution across all elections</p>
                </div>
                <canvas id="candidatePieChart" height="240"></canvas>
                <div class="mt-4 space-y-1.5">
                    @php $pieColors = ['#4F46E5','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6','#F97316','#6366F1','#84CC16']; @endphp
                    @foreach($globalCandidateShare as $i => $c)
                        @php $clr = $pieColors[$i % count($pieColors)]; @endphp
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2 min-w-0">
                                <div class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{$clr}}"></div>
                                <span class="text-gray-600 truncate">{{ $c->name }}@if($c->party) <span class="text-gray-400">({{ $c->party }})</span>@endif</span>
                            </div>
                            <span class="text-gray-500 tabular-nums ml-3">{{ $c->vote_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-1">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Voter Turnout</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Voted vs Not Voted</p>
                </div>
                <canvas id="turnoutPieChart" height="240"></canvas>
                <div class="mt-4 flex items-center justify-center space-x-6 text-xs">
                    <div class="flex items-center space-x-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-accent-500"></div>
                        <span class="text-gray-600">Voted <strong class="text-gray-900">{{ $totalVotes }}</strong></span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-gray-200"></div>
                        <span class="text-gray-600">Not Voted <strong class="text-gray-900">{{ number_format($notVoted) }}</strong></span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-1">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Election Status</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Breakdown by status</p>
                </div>
                <canvas id="statusPieChart" height="240"></canvas>
                <div class="mt-4 flex items-center justify-center space-x-4 text-xs">
                    @foreach($electionStatusDist as $status => $count)
                        <div class="flex items-center space-x-2">
                            <div class="w-2.5 h-2.5 rounded-full" style="background: {{ $status === 'active' ? '#10B981' : ($status === 'closed' ? '#6B7280' : '#F59E0B') }}"></div>
                            <span class="text-gray-600">{{ ucfirst($status) }} <strong class="text-gray-900">{{ $count }}</strong></span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Votes Per Election</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Total vote count across all elections</p>
                    </div>
                </div>
                <canvas id="votesPerElectionChart" height="220"></canvas>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Votes Per Candidate</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Individual candidate vote totals</p>
                    </div>
                </div>
                <canvas id="votesPerCandidateChart" height="220"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Voter Turnout</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Participation rate per election</p>
                    </div>
                </div>
                <canvas id="turnoutChart" height="220"></canvas>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Daily Voting Trend</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Votes cast per day (last 30 days)</p>
                    </div>
                </div>
                <canvas id="dailyTrendChart" height="220"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Voting Time Distribution</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Votes cast by hour of day</p>
                    </div>
                </div>
                <canvas id="hourlyChart" height="200"></canvas>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Turnout Comparison</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Voted vs Not Voted per election</p>
                    </div>
                </div>
                <canvas id="turnoutComparisonChart" height="200"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">
            @foreach($electionStats as $election)
                @php
                    $candidatesByPosition = $election->candidates->groupBy(function ($c) {
                        return $c->position ?: 'Unassigned';
                    });
                    $positionOrder = DB::table('positions')->orderBy('sort_order')->pluck('name')->toArray();
                    $sortedPositions = array_values(array_intersect($positionOrder, $candidatesByPosition->keys()->toArray()));
                    $remaining = array_values(array_diff($candidatesByPosition->keys()->toArray(), $sortedPositions));
                    $sortedPositions = array_merge($sortedPositions, $remaining);
                @endphp
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $election->title }}</h3>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $election->candidates_count }} candidates &middot; {{ $election->votes_count }} votes cast</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($election->is_active) bg-accent-100 text-accent-700
                            @elseif($election->is_closed) bg-gray-100 text-gray-600
                            @else bg-amber-100 text-amber-700 @endif">
                            {{ ucfirst($election->status) }}
                        </span>
                    </div>
                    <div class="p-6 space-y-8">
                        @foreach($sortedPositions as $position)
                            @php $positionCandidates = $candidatesByPosition[$position]; @endphp
                            <div>
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="flex-1 border-t border-gray-200"></div>
                                    <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex-shrink-0 px-2">{{ $position }}</h4>
                                    <div class="flex-1 border-t border-gray-200"></div>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b border-gray-100">
                                                <th class="pb-2 pr-4">Candidate</th>
                                                <th class="pb-2 pr-4">Party</th>
                                                <th class="pb-2 pr-4 text-right">Votes</th>
                                                <th class="pb-2 pr-4 text-right">Share</th>
                                                <th class="pb-2"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $posTotal = $positionCandidates->sum('vote_count') ?: 1;
                                                $barColors = ['#4F46E5','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6','#F97316'];
                                            @endphp
                                            @foreach($positionCandidates as $i => $candidate)
                                                @php
                                                    $pct = round(($candidate->vote_count / $posTotal) * 100, 1);
                                                    $clr = $barColors[$i % count($barColors)];
                                                @endphp
                                                <tr class="border-b border-gray-50 last:border-0">
                                                    <td class="py-2.5 pr-4">
                                                        <p class="font-medium text-gray-900">{{ $candidate->name }}</p>
                                                    </td>
                                                    <td class="py-2.5 pr-4 text-gray-500">{{ $candidate->party ?? '—' }}</td>
                                                    <td class="py-2.5 pr-4 text-right font-semibold text-gray-900 tabular-nums">{{ $candidate->vote_count }}</td>
                                                    <td class="py-2.5 pr-4 text-right text-gray-600 tabular-nums">{{ $pct }}%</td>
                                                    <td class="py-2.5 w-32">
                                                        <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                                            <div class="h-full rounded-full transition-all duration-500" style="width:{{$pct}}%;background:{{$clr}}"></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                        @if($election->candidates->isEmpty())
                            <p class="text-sm text-gray-400 text-center py-4">No candidates for this election.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const brand = '#4F46E5', accent = '#10B981';
        const palette = ['#4F46E5','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6','#F97316','#6366F1','#84CC16'];
        const gridColor = '#f3f4f6';

        new Chart(document.getElementById('candidatePieChart'), {
            type: 'pie',
            data: {
                labels: {!! json_encode($globalCandidateShare->pluck('name')) !!},
                datasets: [{
                    data: {!! json_encode($globalCandidateShare->pluck('vote_count')) !!},
                    backgroundColor: palette.slice(0, {{ $globalCandidateShare->count() }}),
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1F2937', cornerRadius: 10, padding: 12,
                        callbacks: {
                            label: ctx => { const t = ctx.dataset.data.reduce((a,b)=>a+b,0); return ` ${ctx.parsed} votes (${t>0?((ctx.parsed/t)*100).toFixed(1):0}%)`; }
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('turnoutPieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Voted', 'Not Voted'],
                datasets: [{
                    data: [{{ $totalVotes }}, {{ max(0, $notVoted) }}],
                    backgroundColor: ['#10B981', '#E5E7EB'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true, cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1F2937', cornerRadius: 10, padding: 12,
                        callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed} (${ctx.parsed > 0 ? ((ctx.parsed/{{$totalVoters}})*100).toFixed(1) : 0}%)` }
                    }
                }
            }
        });

        new Chart(document.getElementById('statusPieChart'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($electionStatusDist->keys()->map(fn($s)=>ucfirst($s))) !!},
                datasets: [{
                    data: {!! json_encode($electionStatusDist->values()) !!},
                    backgroundColor: ['#F59E0B', '#10B981', '#6B7280'].slice(0, {{ $electionStatusDist->count() }}),
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true, cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1F2937', cornerRadius: 10, padding: 12 }
                }
            }
        });

        new Chart(document.getElementById('votesPerElectionChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($votesPerElection->keys()) !!},
                datasets: [{
                    label: 'Votes', data: {!! json_encode($votesPerElection->values()) !!},
                    backgroundColor: palette.slice(0, {{ $votesPerElection->count() }}),
                    borderRadius: 6, borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } }
            }
        });

        new Chart(document.getElementById('votesPerCandidateChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($votesPerCandidate->pluck('name')) !!},
                datasets: [{
                    label: 'Votes', data: {!! json_encode($votesPerCandidate->pluck('vote_count')) !!},
                    backgroundColor: palette.slice(0, {{ $votesPerCandidate->count() }}),
                    borderRadius: 6, borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } }
            }
        });

        new Chart(document.getElementById('turnoutChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($voterParticipation->pluck('election')) !!},
                datasets: [{
                    label: 'Turnout %', data: {!! json_encode($voterParticipation->pluck('turnout')) !!},
                    backgroundColor: {!! json_encode($voterParticipation->pluck('turnout')->map(fn($t)=>$t>=50?'#10B981':'#F59E0B')) !!},
                    borderRadius: 6, borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y}% turnout` } }
                },
                scales: { y: { beginAtZero: true, max: 100, grid: { color: gridColor }, ticks: { callback: v => v + '%' } }, x: { grid: { display: false } } }
            }
        });

        new Chart(document.getElementById('dailyTrendChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($dailyTrend->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))) !!},
                datasets: [{
                    label: 'Votes', data: {!! json_encode($dailyTrend->pluck('count')) !!},
                    borderColor: brand, backgroundColor: 'rgba(79,70,229,0.08)',
                    fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: brand, pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } },
                interaction: { intersect: false, mode: 'index' }
            }
        });

        new Chart(document.getElementById('hourlyChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($hourlyDistribution->keys()->map(fn($h)=>sprintf('%02d:00',$h))) !!},
                datasets: [{
                    label: 'Votes', data: {!! json_encode($hourlyDistribution->values()) !!},
                    backgroundColor: 'rgba(79,70,229,0.7)', borderRadius: 4, borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } }
            }
        });

        new Chart(document.getElementById('turnoutComparisonChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($voterParticipation->pluck('election')) !!},
                datasets: [
                    {
                        label: 'Voted',
                        data: {!! json_encode($voterParticipation->pluck('voted')) !!},
                        backgroundColor: '#10B981', borderRadius: 6,
                    },
                    {
                        label: 'Not Voted',
                        data: {!! json_encode($voterParticipation->pluck('total_voters')->map(fn($t,$i)=>$t-$voterParticipation[$i]['voted'])) !!},
                        backgroundColor: '#E5E7EB', borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle' } } },
                scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } }
            }
        });
    </script>
    @endpush
</x-layouts.admin>
