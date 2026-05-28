<x-layouts.admin>
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.elections.index') }}" class="text-sm text-gray-500 hover:text-brand-600 transition-colors">&larr; Back to Elections</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Election</h1>
        </div>

        <form method="POST" action="{{ route('admin.elections.update', $election->id) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
            @csrf @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $election->title) }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500">{{ old('description', $election->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="datetime-local" name="start_date" value="{{ old('start_date', $election->start_date->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                    @error('start_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="datetime-local" name="end_date" value="{{ old('end_date', $election->end_date->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                    @error('end_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500">
                        <option value="draft" {{ old('status', $election->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $election->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="closed" {{ old('status', $election->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Public Results</label>
                    <select name="is_public_results" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500">
                        <option value="1" {{ old('is_public_results', $election->is_public_results) == '1' ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('is_public_results', $election->is_public_results) == '0' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end pt-4">
                <a href="{{ route('admin.elections.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">Update Election</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
