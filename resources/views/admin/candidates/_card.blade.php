<div class="candidate-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group" data-candidate-id="{{ $candidate->id }}">
    <div class="h-40 bg-gradient-to-br from-brand-100 to-brand-50 flex items-center justify-center overflow-hidden">
        @if($candidate->photo_path)
            <img src="{{ Storage::url($candidate->photo_path) }}" alt="{{ $candidate->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-16 h-16 bg-brand-200 rounded-full flex items-center justify-center">
                <span class="text-2xl font-bold text-brand-600">{{ substr($candidate->name, 0, 2) }}</span>
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-base font-semibold text-gray-900 truncate">{{ $candidate->name }}</h3>
        @if($candidate->party)
            <p class="text-sm text-brand-600 font-medium mt-0.5 truncate">{{ $candidate->party }}</p>
        @endif
        @if($candidate->bio)
            <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $candidate->bio }}</p>
        @endif
        <div class="mt-3 flex items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('edit-candidate',{detail:{id:{{ $candidate->id }}}}))" class="px-3 py-1.5 text-xs font-medium text-brand-600 bg-brand-50 rounded-lg hover:bg-brand-100 transition-colors">Edit</button>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('delete-candidate',{detail:{id:{{ $candidate->id }}}}))" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">Delete</button>
        </div>
    </div>
</div>