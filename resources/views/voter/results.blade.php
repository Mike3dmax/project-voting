<x-layouts.voter>
 <div class="space-y-8" x-data="{ autoRefresh: true }">
 <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h1 class="text-2xl font-bold text-gray-900">Live Election Results</h1>
 <p class="mt-1 text-sm text-gray-500">Real-time vote monitoring — updated live as votes are cast.</p>
 </div>
 <div class="flex items-center gap-3">
 <div class="flex items-center gap-2 px-3 py-1.5 bg-accent-50 rounded-lg">
 <span class="w-2 h-2 bg-accent-500 rounded-full animate-pulse"></span>
 <span class="text-xs font-medium text-accent-700" x-text="autoRefresh ? 'Live' : 'Paused'"></span>
 </div>
 <button @click="autoRefresh = !autoRefresh" class="px-4 py-2 text-sm font-medium rounded-xl transition-all" :class="autoRefresh ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600'">
 <span x-text="autoRefresh ? 'Auto-refresh On' : 'Auto-refresh Off'"></span>
 </button>
 </div>
 </div>

 @forelse($elections as $election)
 @php
 $totalVoted = $election->votes_count;
 $turnout = $totalVoters > 0 ? round(($totalVoted / $totalVoters) * 100, 1) : 0;
 $statusColor = $election->is_active ? 'accent' : ($election->is_closed ? 'gray' : 'amber');
  $candidatesByPosition = $election->candidates->groupBy(function ($c) {
  return $c->position ?: 'Unassigned';
  });
  $sortedPositions = array_values(array_intersect($election->positionOrder ?? [], $candidatesByPosition->keys()->toArray()));
  $remainingPositions = array_values(array_diff($candidatesByPosition->keys()->toArray(), $sortedPositions));
  $sortedPositions = array_merge($sortedPositions, $remainingPositions);
  @endphp

 <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
 <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
 <div>
 <h2 class="text-xl font-bold text-gray-900">{{ $election->title }}</h2>
 <p class="text-sm text-gray-500 mt-0.5">{{ $election->description }}</p>
 </div>
 <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $statusColor }}-100 text-{{ $statusColor }}-700">
 {{ ucfirst($election->status) }}
 </span>
 </div>

 <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
 <div>
 <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Voters</p>
 <p class="text-lg font-bold text-gray-900">{{ number_format($totalVoters) }}</p>
 </div>
 <div>
 <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Votes Cast</p>
 <p class="text-lg font-bold text-brand-600">{{ number_format($totalVoted) }}</p>
 </div>
 <div>
 <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Turnout</p>
 <p class="text-lg font-bold {{ $turnout >= 50 ? 'text-accent-600' : 'text-amber-600' }}">{{ $turnout }}%</p>
 </div>
 <div>
 <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Positions</p>
 <p class="text-lg font-bold text-gray-900">{{ $candidatesByPosition->count() }}</p>
 </div>
 </div>
 </div>

 <div class="p-6 space-y-8">
   @foreach($sortedPositions as $position)
   @php
   $positionCandidates = $candidatesByPosition[$position];
   $posTotalVotes = $positionCandidates->sum('vote_count');
   $leading = $positionCandidates->first();
   @endphp
 <div>
 <div class="flex items-center gap-3 mb-4">
 <div class="w-1 h-6 bg-brand-600 rounded-full"></div>
 <h3 class="text-base font-bold text-gray-900 uppercase tracking-wider">{{ $position }}</h3>
 <span class="text-xs text-gray-400">({{ $positionCandidates->count() }} candidates)</span>
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
 @foreach($positionCandidates as $candidate)
 @php
 $pct = $posTotalVotes > 0 ? round(($candidate->vote_count / $posTotalVotes) * 100, 1) : 0;
 $isLeading = $candidate->id === $leading->id && $candidate->vote_count > 0;
 @endphp
 <div class="relative rounded-xl border-2 p-4 transition-all {{ $isLeading ? 'border-accent-300 bg-accent-50/50 shadow-sm' : 'border-gray-100 hover:border-gray-200 bg-white' }}">
 @if($isLeading)
 <div class="absolute -top-2.5 -right-2.5 w-7 h-7 bg-accent-500 rounded-full flex items-center justify-center shadow-md">
 <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
 </div>
 @endif
 <div class="flex items-center gap-3">
 <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100">
 @if($candidate->photo_path)
 <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-full h-full object-cover">
 @else
 <div class="w-full h-full flex items-center justify-center">
 <span class="text-sm font-bold text-gray-400">{{ substr($candidate->name, 0, 2) }}</span>
 </div>
 @endif
 </div>
 <div class="flex-1 min-w-0">
 <p class="text-sm font-bold text-gray-900 truncate">{{ $candidate->name }}</p>
 @if($candidate->party)
 <p class="text-xs text-brand-600 font-medium">{{ $candidate->party }}</p>
 @endif
 </div>
 </div>
 <div class="mt-3 flex items-end justify-between">
 <div>
 <p class="text-2xl font-bold {{ $isLeading ? 'text-accent-600' : 'text-gray-900' }}">{{ number_format($candidate->vote_count) }}</p>
 <p class="text-xs text-gray-400">votes</p>
 </div>
 <p class="text-sm font-semibold {{ $isLeading ? 'text-accent-600' : 'text-gray-500' }}">{{ $pct }}%</p>
 </div>
 <div class="mt-2 w-full bg-gray-100 rounded-full h-2 overflow-hidden">
 <div class="h-2 rounded-full transition-all duration-700 {{ $isLeading ? 'bg-gradient-to-r from-accent-400 to-accent-500' : 'bg-brand-500' }}" style="width: {{ $pct }}%"></div>
 </div>
 </div>
 @endforeach
 </div>
 </div>
 @endforeach
 </div>
 </div>
 @empty
 <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
 <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
 <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
 </div>
 <h3 class="text-lg font-semibold text-gray-900 mb-2">No Elections Yet</h3>
 <p class="text-sm text-gray-400">There are no active or completed elections to display.</p>
 </div>
 @endforelse
 </div>

 <script>
 if (document.querySelector('[x-data]')) {
 setInterval(() => {
 const alpineEl = document.querySelector('[x-data]');
 if (alpineEl && alpineEl.__x && alpineEl.__x.$data.autoRefresh) {
 location.reload();
 }
 }, 15000);
 }
 </script>
</x-layouts.voter>
