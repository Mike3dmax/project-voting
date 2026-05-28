<x-layouts.admin>
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.voters.index') }}" class="text-sm text-gray-500 hover:text-brand-600 transition-colors">&larr; Back to Voters</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Add Voter</h1>
        </div>

        <form method="POST" action="{{ route('admin.voters.store') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-700">
                A unique Voter ID and temporary password will be generated automatically.
                Make sure to copy and share them with the voter.
            </div>

            <div class="flex items-center justify-end pt-4">
                <a href="{{ route('admin.voters.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">Create Voter</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
