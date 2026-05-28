<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VotePro') }} - Voter</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <header class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-brand-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span class="text-lg font-bold text-gray-900">{{ config('app.name', 'VotePro') }}</span>
                </div>
                <nav class="flex items-center gap-5">
                    <a href="{{ route('voter.dashboard') }}" class="text-sm font-medium {{ request()->routeIs('voter.dashboard') ? 'text-brand-600' : 'text-gray-500 hover:text-gray-700' }} transition-colors">Dashboard</a>
                    <div class="w-px h-5 bg-gray-300"></div>
                    <a href="{{ route('voter.results') }}" class="text-sm font-medium {{ request()->routeIs('voter.results') ? 'text-brand-600' : 'text-gray-500 hover:text-gray-700' }} transition-colors">Live Results</a>
                    <div class="w-px h-5 bg-gray-300"></div>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
                    <button type="button" onclick="document.getElementById('logout-form').submit()" class="text-sm font-medium text-gray-500 hover:text-red-600 transition-colors bg-transparent border-0 p-0 cursor-pointer inline-flex items-center">Logout</button>
                </nav>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 bg-accent-50 border border-accent-200 rounded-xl text-accent-700 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">{{ session('error') }}</div>
        @endif
        {{ $slot }}
    </main>
    <div x-data="toast()" x-show="visible" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-2 opacity-0" class="fixed bottom-6 right-6 z-50 px-5 py-3 rounded-xl shadow-lg text-white text-sm font-medium" :class="bgClass()">
        <span x-text="message"></span>
    </div>
    @stack('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('toast', () => ({
                visible: false,
                message: '',
                type: 'success',
                init() {
                    window.toast = (msg, type = 'success') => {
                        this.message = msg;
                        this.type = type;
                        this.visible = true;
                        setTimeout(() => { this.visible = false; }, 4000);
                    };
                },
                bgClass() {
                    return this.type === 'success' ? 'bg-accent-600' : 'bg-red-600';
                }
            }));

            Alpine.data('electionPoller', () => ({
                statuses: {},
                serverTime: '',
                intervalId: null,
                init() {
                    this.fetchStatuses();
                    this.intervalId = setInterval(() => this.fetchStatuses(), 15000);
                },
                destroy() {
                    if (this.intervalId) clearInterval(this.intervalId);
                },
                fetchStatuses() {
                    fetch('/api/elections/statuses')
                        .then(r => r.json())
                        .then(data => {
                            this.serverTime = data.server_time;
                            this.statuses = data.elections;
                        }).catch(() => {});
                },
                status(id) { return this.statuses[id] || null; },
                isActive(id) { return this.status(id) === 'active'; },
                isClosed(id) { return this.status(id) === 'closed'; },
                statusClass(id) {
                    const s = this.status(id);
                    if (s === 'active') return 'bg-accent-100 text-accent-700';
                    if (s === 'closed') return 'bg-gray-100 text-gray-600';
                    if (s === 'draft') return 'bg-amber-100 text-amber-700';
                    return 'bg-gray-100 text-gray-400';
                },
                statusLabel(id) {
                    const s = this.status(id);
                    return s ? s.charAt(0).toUpperCase() + s.slice(1) : '...';
                },
                statusDot(id) {
                    const s = this.status(id);
                    if (s === 'active') return 'bg-accent-500';
                    if (s === 'closed') return 'bg-gray-400';
                    if (s === 'draft') return 'bg-amber-400';
                    return 'bg-gray-300';
                },
                activeCount() {
                    return Object.values(this.statuses).filter(s => s === 'active').length;
                },
                electionsWithStatus(status) {
                    return Object.entries(this.statuses).filter(([id, s]) => s === status).map(([id]) => parseInt(id));
                }
            }));
        });
    </script>
</body>
</html>
