<x-layouts.admin>
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.elections.candidates.index', $election->id) }}" class="text-sm text-gray-500 hover:text-brand-600 transition-colors">&larr; Back to Candidates</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Candidate</h1>
            <p class="text-sm text-gray-500 mt-1">For: {{ $election->title }}</p>
        </div>

        <form method="POST" action="{{ route('admin.elections.candidates.update', [$election->id, $candidate->id]) }}" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
            @csrf @method('PATCH')
            <input type="hidden" name="election_id" value="{{ $election->id }}">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                <select name="position" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                    <option value="">Select a position</option>
                    @foreach($positionsList as $pos)
                        <option value="{{ $pos }}" {{ old('position', $candidate->position) === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                    @endforeach
                </select>
                @error('position') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $candidate->name) }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Party Affiliation</label>
                <input type="text" name="party" value="{{ old('party', $candidate->party) }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500">
                @error('party') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                <textarea name="bio" rows="3" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500">{{ old('bio', $candidate->bio) }}</textarea>
                @error('bio') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            @if($candidate->photo_path)
                <div>
                    <p class="text-sm font-medium text-gray-700 mb-1">Current Photo</p>
                    <img src="{{ Storage::url($candidate->photo_path) }}" class="h-32 w-32 object-cover rounded-xl">
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Photo (optional)</label>
                <input type="file" name="photo" accept="image/*" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500">
                @error('photo') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end pt-4">
                <a href="{{ route('admin.elections.candidates.index', $election->id) }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">Update Candidate</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
