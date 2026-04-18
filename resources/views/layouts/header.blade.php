<header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">

    {{-- TITRE PAGE --}}
    <div class="flex items-center gap-3">
        <div class="w-1 h-8 bg-yellow-500 rounded-full"></div>
        <h1 class="text-lg font-bold text-slate-800">@yield('page-title', 'Tableau de bord')</h1>
    </div>

    {{-- DROITE --}}
    <div class="flex items-center gap-4">

        {{-- Date --}}
        <span class="hidden md:block text-xs text-slate-400 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
            📅 {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
        </span>

        {{-- Notifications --}}
        <div class="relative">
            <button class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 transition text-slate-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </button>
            @php
                $alertCount = \App\Models\Product::whereRaw('quantity <= alert_threshold')->count();
            @endphp
            @if($alertCount > 0)
                <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
                    {{ $alertCount }}
                </span>
            @endif
        </div>

        {{-- Profil --}}
        <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5">
            <div class="w-7 h-7 rounded-lg bg-yellow-500 flex items-center justify-center text-white font-bold text-xs">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="hidden md:block">
                <p class="text-xs font-semibold text-slate-700 leading-none">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-400 leading-none mt-0.5">{{ ucfirst(Auth::user()->role) }}</p>
            </div>
        </div>

        {{-- Déconnexion --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-50 border border-red-200 hover:bg-red-100 transition text-red-500"
                title="Déconnexion">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>

    </div>
</header>