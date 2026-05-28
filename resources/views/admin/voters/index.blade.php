<x-layouts.admin>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Voters</h1>
                <p class="mt-1 text-sm text-gray-500">Manage registered voters.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.voters.create') }}" class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Voter
                </a>
            </div>
        </div>

        <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, email, or voter ID..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 bg-gray-50 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors">
            </div>
            <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all">Search</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.voters.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors text-center">Clear</a>
            @endif
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-sm font-medium text-gray-500 bg-gray-50">
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Voter ID</th>
                            <th class="px-6 py-4">Joined</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($voters as $voter)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $voter->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $voter->email }}</td>
                                <td class="px-6 py-4"><code class="text-xs bg-gray-100 px-2 py-1 rounded-lg font-mono text-gray-600">{{ $voter->voter_id }}</code></td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $voter->created_at ? \Carbon\Carbon::parse($voter->created_at)->format('M d, Y') : 'N/A' }}</td>
                                <td class="text-center align-middle">
                                    <div style="display: flex; align-items: center; justify-content: center; gap: 14px;">
                                        <a href="{{ route('admin.voters.edit', $voter->id) }}" class="text-gray-400 hover:text-brand-600 transition-colors" title="Edit" style="display: flex; align-items: center; justify-content: center;">
                                            <svg style="width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.voters.reset-password', $voter->id) }}" style="margin: 0; display: flex; align-items: center; justify-content: center;">
                                            @csrf
                                            <button type="submit" class="text-gray-400 hover:text-amber-600 transition-colors" title="Reset Password" onclick="return confirm('Reset password for {{ $voter->name }}?')" style="display: flex; align-items: center; justify-content: center; cursor: pointer; border: none; background: none; padding: 0;">
                                                <svg style="width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.voters.destroy', $voter->id) }}" onsubmit="return confirm('Remove this voter?')" style="margin: 0; display: flex; align-items: center; justify-content: center;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors" title="Remove" style="display: flex; align-items: center; justify-content: center; cursor: pointer; border: none; background: none; padding: 0;">
                                                <svg style="width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-400">No voters registered.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($voters->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $voters->links() }}
                </div>
            @endif
        </div>

        @if(session('errors') && count(session('errors')))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <h4 class="text-sm font-medium text-red-700 mb-2">Import Errors:</h4>
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach(session('errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-layouts.admin>
