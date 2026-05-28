<x-layouts.admin>
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.voters.index') }}" class="text-sm text-gray-500 hover:text-brand-600 transition-colors">&larr; Back to Voters</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Voter</h1>
        </div>

        <form method="POST" action="{{ route('admin.voters.update', $voter) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
            @csrf @method('PATCH')

            <div class="flex items-center space-x-4 pb-6 mb-2 border-b border-gray-100">
                <div class="w-14 h-14 bg-brand-100 rounded-2xl flex items-center justify-center">
                    <span class="text-xl font-bold text-brand-600">{{ substr($voter->name, 0, 2) }}</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Voter ID</p>
                    <p class="text-sm font-mono font-semibold text-gray-700 bg-gray-50 px-3 py-1 rounded-lg inline-block">{{ $voter->voter_id }}</p>
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $voter->name) }}"
                    class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors" required>
                @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email', $voter->email) }}"
                    class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors" required>
                @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500">
                To reset the voter's password, use the <strong>Reset Password</strong> button on the voters list.
            </div>

            <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                <a href="{{ route('admin.voters.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">
                    Update Voter
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
