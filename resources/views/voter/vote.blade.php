<x-layouts.voter>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <a href="{{ route('voter.dashboard') }}" class="inline-flex items-center text-base text-gray-600 hover:text-brand-600 border border-blue-500 rounded-xl px-5 py-2.5 transition-colors font-medium">&larr; Back to Dashboard</a>

        <div class="mt-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $election->title }}</h1>
            <p class="text-gray-500 mt-2">{{ $election->description }}</p>
            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-400">
                <span>Ends: {{ $election->end_date->format('M d, Y H:i') }}</span>
                <span>{{ $candidates->flatten()->count() }} candidates</span>
            </div>
        </div>

        @foreach($positions as $position)
            <section x-data="{ selected: null, selectedName: '', showConfirm: false }" class="mt-20">
                <div class="flex items-center gap-5 mb-8">
                    <div class="flex-1 border-t border-gray-300"></div>
                    <h2 class="text-2xl font-bold text-gray-900 text-center flex-shrink-0 px-3">{{ $position }}</h2>
                    <div class="flex-1 border-t border-gray-300"></div>
                </div>
                <form method="POST" action="{{ route('voter.vote.cast', $election->id) }}">
                    @csrf
                    <input type="hidden" name="position" value="{{ $position }}">
                    <div class="flex justify-center">
                        <div class="flex flex-wrap justify-center gap-6">
                            @foreach($candidates[$position] as $candidate)
                                <label class="relative block cursor-pointer group w-64" @click="selected = {{ $candidate->id }}; selectedName = '{{ addslashes($candidate->name) }}'">
                                    <input type="radio" name="candidate_id" value="{{ $candidate->id }}" class="sr-only" x-model="selected">
                                    <div :class="selected === {{ $candidate->id }} ? 'ring-2 ring-brand-600 border-brand-600 shadow-lg' : 'border-gray-200 hover:border-brand-200'" class="bg-white rounded-2xl border-2 overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-200 flex flex-col h-full">
                                        <div class="h-72 overflow-hidden bg-gray-50 flex items-center justify-center">
                                            @if($candidate->photo_path)
                                                <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-full h-full object-contain p-2">
                                            @else
                                                <div class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center">
                                                    <span class="text-3xl font-bold text-gray-400">{{ substr($candidate->name, 0, 2) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="p-5 text-center flex flex-col flex-1">
                                            <div class="flex-1">
                                                <h3 class="text-lg font-bold text-gray-900">{{ $candidate->name }}</h3>
                                                @if($candidate->party)
                                                    <p class="text-sm text-brand-600 font-medium mt-1">{{ $candidate->party }}</p>
                                                @endif
                                                @if($candidate->bio)
                                                    <p class="text-xs text-gray-500 mt-2 line-clamp-3">{{ $candidate->bio }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div x-show="selected === {{ $candidate->id }}" class="absolute top-3 right-3 w-7 h-7 bg-brand-600 rounded-full flex items-center justify-center shadow-lg" style="display: none;">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @error('candidate_id')
                        <p class="mt-4 text-sm text-red-500 text-center">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-center mt-10 mb-8 w-full">
                        <button type="button" @click="if(selected) showConfirm = true" :disabled="!selected" class="inline-flex items-center px-8 py-3.5 text-base font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200 disabled:opacity-50 disabled:cursor-not-allowed mx-auto" :class="selected ? 'hover:shadow-xl hover:shadow-brand-300 transform hover:-translate-y-0.5' : ''">
                            Cast Vote
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </button>
                    </div>

                    <div x-show="showConfirm" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                        <div class="fixed inset-0 bg-black/50" @click="showConfirm = false"></div>
                        <div class="relative bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center">
                            <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Confirm Your Vote</h3>
                            <p class="text-gray-500">You are about to vote for:</p>
                            <p class="text-xl font-bold text-brand-600 mt-2" x-text="selectedName"></p>
                            <p class="text-xs text-gray-400 mt-2">This action cannot be undone.</p>
                            <div class="mt-6 flex items-center justify-center space-x-3">
                                <button type="button" @click="showConfirm = false" class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">Cancel</button>
                                <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all">Confirm Vote</button>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        @endforeach
    </div>
</x-layouts.voter>
