<x-layouts.admin>
<style>[x-cloak] { display: none !important; }</style>
<div x-data="candidateManager()">

    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                @if($election)
                    <a href="{{ route('admin.elections.index') }}" class="text-sm text-gray-500 hover:text-brand-600 transition-colors">&larr; Back to Elections</a>
                @endif
                <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $pageTitle }}</h1>
                <p class="text-sm text-gray-500 mt-1">Manage candidates by position.</p>
            </div>
            <button type="button" @click="openAddPosition()" class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Position
            </button>
        </div>

        @foreach($allPositions as $position)
            @php $posCandidates = $positionGroups->get($position, collect()); @endphp
            <div class="position-section" data-position="{{ $position }}">
                <hr class="border-t-2 border-gray-200 mb-6">

                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-gray-900">{{ $position }}</h2>
                    <div class="flex items-center space-x-1">
                        <button type="button" data-position="{{ $position }}" onclick="window.dispatchEvent(new CustomEvent('edit-position',{detail:{name:this.dataset.position}}))" class="p-1.5 text-gray-400 hover:text-brand-600 rounded-lg hover:bg-brand-50 transition-colors" title="Edit Position">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                        <button type="button" data-position="{{ $position }}" onclick="window.dispatchEvent(new CustomEvent('delete-position',{detail:{name:this.dataset.position}}))" class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition-colors" title="Delete Position">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
                <p class="text-sm text-gray-500 mb-6">Below are the list of running candidates</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 candidates-grid" data-position="{{ $position }}">
                    @forelse($posCandidates as $candidate)
                        @include('admin.candidates._card', ['candidate' => $candidate, 'election' => $election])
                    @empty
                        <p class="col-span-full text-sm text-gray-400 py-4 text-center empty-msg">No candidates for this position yet.</p>
                    @endforelse
                </div>

                <button type="button" data-position="{{ $position }}" @click="openAddCandidate($event.currentTarget.dataset.position)" class="mt-4 inline-flex items-center px-4 py-2 text-sm font-medium text-brand-600 bg-brand-50 rounded-xl hover:bg-brand-100 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Candidate
                </button>
            </div>
        @endforeach

        @if(empty($allPositions))
            <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                <p class="text-gray-500">No positions or candidates yet.</p>
                <button type="button" @click="openAddPosition()" class="mt-4 inline-flex items-center px-4 py-2 text-sm font-medium text-brand-600 bg-brand-50 rounded-xl hover:bg-brand-100">+ Add First Position</button>
            </div>
        @endif
    </div>

    {{-- Candidate Modal --}}
    <div x-show="showCandidateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showCandidateModal = false">
        <div class="fixed inset-0 bg-black/50" @click="showCandidateModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900" x-text="candidateForm.id ? 'Edit Candidate' : 'Add Candidate'"></h3>
                <button type="button" @click="showCandidateModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="candidateForm" @submit.prevent="submitCandidate()" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="candidateForm.id ? 'PATCH' : 'POST'">

                @if($election)
                    <input type="hidden" name="election_id" value="{{ $election->id }}">
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Election</label>
                    <select name="election_id" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                        <option value="">Select election</option>
                        @foreach($elections as $el)
                            <option value="{{ $el->id }}">{{ $el->title }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                    <select name="position" x-model="candidateForm.position" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                        <option value="">Select position</option>
                        @foreach($allPositions as $pos)
                            <option value="{{ $pos }}">{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" x-model="candidateForm.name" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Party / Partylist</label>
                    <input type="text" name="party" x-model="candidateForm.party" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" placeholder="e.g. Independent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bio / Description</label>
                    <textarea name="bio" x-model="candidateForm.bio" rows="3" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" placeholder="Brief background..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                    <input type="file" name="photo" accept="image/*" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                    <button type="button" @click="showCandidateModal = false" class="text-sm font-medium text-gray-500 hover:text-gray-700 mr-4">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200" x-text="candidateForm.id ? 'Update Candidate' : 'Add Candidate'"></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Position Modal --}}
    <div x-show="showPositionModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showPositionModal = false">
        <div class="fixed inset-0 bg-black/50" @click="showPositionModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900" x-text="positionForm.originalName ? 'Edit Position' : 'Add Position'"></h3>
                <button type="button" @click="showPositionModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form @submit.prevent="submitPosition()" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Position Name</label>
                    <input type="text" x-model="positionForm.name" class="w-full rounded-xl border-gray-200 focus:border-brand-500 focus:ring-brand-500" placeholder="e.g. Senator" required>
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                    <button type="button" @click="showPositionModal = false" class="text-sm font-medium text-gray-500 hover:text-gray-700 mr-4">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200" x-text="positionForm.originalName ? 'Update Position' : 'Add Position'"></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showDeleteModal = false">
        <div class="fixed inset-0 bg-black/50" @click="showDeleteModal = false"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">Confirm Deletion</h3>
            <p class="text-sm text-gray-500 text-center mb-6" x-text="deleteMessage"></p>
            <div class="flex justify-center space-x-3">
                <button type="button" @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200">Cancel</button>
                <button type="button" @click="executeDelete()" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700">Delete</button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast.show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-2 opacity-0" class="fixed bottom-6 right-6 z-50 px-5 py-3 rounded-xl shadow-lg text-white text-sm font-medium" :class="toast.type === 'success' ? 'bg-accent-600' : 'bg-red-600'">
        <span x-text="toast.message"></span>
    </div>

</div>

@push('scripts')
<script>
    function candidateManager() {
        const self = {
            showCandidateModal: false,
            showPositionModal: false,
            showDeleteModal: false,

            candidateForm: { id: null, election_id: document.querySelector('input[name="election_id"]')?.value || '', position: '', name: '', party: '', bio: '' },
            positionForm: { originalName: null, name: '' },
            deleteData: { type: '', id: null, name: '' },

            toast: { show: false, message: '', type: 'success' },
            toastTimer: null,

            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',

            init() {
                window.candidateManager = this;
                window.addEventListener('edit-candidate', (e) => this.openEditCandidate(e.detail.id));
                window.addEventListener('delete-candidate', (e) => this.confirmDeleteCandidate(e.detail.id));
                window.addEventListener('edit-position', (e) => this.openEditPosition(e.detail.name));
                window.addEventListener('delete-position', (e) => this.confirmDeletePosition(e.detail.name));
            },

            showToast(msg, type = 'success') {
                this.toast.message = msg;
                this.toast.type = type;
                this.toast.show = true;
                if (this.toastTimer) clearTimeout(this.toastTimer);
                this.toastTimer = setTimeout(() => { this.toast.show = false; }, 4000);
            },

            get deleteMessage() {
                if (this.deleteData.type === 'candidate') return 'Remove this candidate? This action cannot be undone.';
                return 'Delete this position and all its candidates? This action cannot be undone.';
            },

            openAddCandidate(position) {
                this.candidateForm = {
                    id: null,
                    election_id: document.querySelector('input[name="election_id"]')?.value || document.querySelector('select[name="election_id"]')?.value || '',
                    position: position,
                    name: '',
                    party: '',
                    bio: ''
                };
                this.showCandidateModal = true;
            },

            async openEditCandidate(id) {
                try {
                    const res = await fetch('/admin/candidate-json/' + id);
                    if (!res.ok) throw new Error('Not found');
                    const data = await res.json();
                    this.candidateForm = { id: data.id, election_id: data.election_id, position: data.position || '', name: data.name, party: data.party || '', bio: data.bio || '' };
                    this.showCandidateModal = true;
                } catch (e) {
                    this.showToast('Failed to load candidate data.', 'error');
                }
            },

            async submitCandidate() {
                const form = document.getElementById('candidateForm');
                const fd = new FormData(form);
                if (!fd.has('_token')) {
                    fd.append('_token', this.csrfToken);
                }
                fd.set('position', this.candidateForm.position);
                fd.set('name', this.candidateForm.name);
                fd.set('party', this.candidateForm.party || '');
                fd.set('bio', this.candidateForm.bio || '');

                const isEdit = !!this.candidateForm.id;
                const url = isEdit ? ('/admin/candidates/' + this.candidateForm.id) : '/admin/candidates';

                if (isEdit) {
                    fd.set('_method', 'PATCH');
                }

                try {
                    const res = await fetch(url, { method: 'POST', body: fd, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Error saving candidate');

                    this.showCandidateModal = false;
                    this.showToast(data.message);
                    setTimeout(() => location.reload(), 600);
                } catch (e) {
                    this.showToast(e.message || 'Failed to save candidate.', 'error');
                }
            },

            confirmDeleteCandidate(id) {
                this.deleteData = { type: 'candidate', id: id, name: null };
                this.showDeleteModal = true;
            },

            async executeDelete() {
                const token = this.csrfToken;
                let url, body;
                if (this.deleteData.type === 'candidate') {
                    url = '/admin/candidates/' + this.deleteData.id;
                    body = '_method=DELETE&_token=' + encodeURIComponent(token);
                } else {
                    url = '/admin/positions/' + encodeURIComponent(this.deleteData.name);
                    body = '_method=DELETE&_token=' + encodeURIComponent(token);
                }
                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: body
                    });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Error deleting');
                    this.showDeleteModal = false;
                    this.showToast(data.message);
                    setTimeout(() => location.reload(), 600);
                } catch (e) {
                    this.showToast(e.message || 'Failed to delete.', 'error');
                }
            },

            openAddPosition() {
                this.positionForm = { originalName: null, name: '' };
                this.showPositionModal = true;
            },

            openEditPosition(name) {
                this.positionForm = { originalName: name, name: name };
                this.showPositionModal = true;
            },

            confirmDeletePosition(name) {
                this.deleteData = { type: 'position', id: null, name: name };
                this.showDeleteModal = true;
            },

            async submitPosition() {
                const isEdit = !!this.positionForm.originalName;
                const url = isEdit ? ('/admin/positions/' + encodeURIComponent(this.positionForm.originalName)) : '/admin/positions';
                const token = this.csrfToken;
                let body = '_token=' + encodeURIComponent(token) + '&name=' + encodeURIComponent(this.positionForm.name);
                if (isEdit) body += '&_method=PATCH';

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: body
                    });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Error saving position');
                    this.showPositionModal = false;
                    this.showToast(data.message);
                    setTimeout(() => location.reload(), 600);
                } catch (e) {
                    this.showToast(e.message || 'Failed to save position.', 'error');
                }
            },
        };
        return self;
    }
</script>
@endpush
</x-layouts.admin>