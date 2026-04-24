<aside class="w-60 bg-slate-900 text-white flex flex-col">

    {{-- LOGO --}}
    <div class="flex items-center gap-3 px-5 h-16 border-b border-slate-700/50">
        <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center text-slate-900 font-bold text-sm">M</div>
        <div>
            <p class="text-sm font-bold text-white leading-none">MetalCore</p>
            <p class="text-xs text-slate-400 leading-none mt-0.5">Gestion quincaillerie</p>
        </div>
    </div>

    {{-- NAV --}}
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

        {{-- ==================== ADMIN ==================== --}}
        @if(Auth::user()->isAdmin())

        <a href="{{ route('dashboard') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('dashboard') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Tableau de bord</span>
        </a>

        

       
<div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Ventes</p>
        </div>

        <a href="{{ route('sales.create') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('sales.create') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Point de Vente</span>
        </a>
         <a href="{{ route('sales.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('sales.index') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Historique Ventes</span>
        </a>

  <a href="{{ route('clients.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('clients.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Clients</span>
        </a>

        <a href="{{ route('caisse.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('caisse.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Caisse</span>
        </a>

        <a href="{{ route('admin.sale_returns.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.sale_returns.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
            </svg>
            <span>Retours</span>
               </a>
              
                <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Créances clients</span>
         <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
            </svg>
            <span>Avoirs</span>
            <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span>Factures fournisseurs</span>
            <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>Trésorerie</span>
            <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <span>Déclaration TVA</span>
            <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>
        </a>

                
      <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">stock</p>
        </div>


        <a href="{{ route('admin.products.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.products.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span>Produits</span>
        </a>

        <a href="{{ route('admin.stock_movements.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.stock_movements.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
            <span>Mouvements Stock</span>
        </a>

         <a href="{{ route('admin.inventories.index') }}"
   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
   {{ request()->routeIs('admin.inventories.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
    </svg>
    <span>Inventaire</span>
</a>

        <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Fournisseurs</p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.orders.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span>Commandes</span>
        </a>

        <a href="{{ route('admin.suppliers.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.suppliers.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Fournisseurs</span>
        </a>

        
        </a>  <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Supervision</p>
        </div>

        <a href="{{ route('admin.reports.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.reports.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Rapports</span>
        </a>

        <a href="{{ route('admin.activity_logs.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.activity_logs.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Journal activité</span>
        </a>
          <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Administration</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.users.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span>Utilisateurs</span>
        </a>

        <a href="{{ route('admin.settings.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.settings.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Paramètres</span>
        </a>

        <a href="{{ route('admin.password.edit') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.password.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
            <span>Mon mot de passe</span>
        </a>


        {{-- ==================== CAISSIER ==================== --}}
        @elseif(Auth::user()->isCaissier())

        <a href="{{ route('dashboard') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('dashboard') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Tableau de bord</span>
        </a>

        <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Ventes</p>
        </div>

        <a href="{{ route('sales.create') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('sales.create') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Point de Vente</span>
        </a>

        <a href="{{ route('sales.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('sales.index') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Historique Ventes</span>
        </a>

        <a href="{{ route('clients.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('clients.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Clients</span>
        </a>

        <a href="{{ route('caisse.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('caisse.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Caisse</span>
        </a>

        <a href="{{ route('admin.sale_returns.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.sale_returns.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
            </svg>
            <span>Retours</span>
        </a>

        <a href="{{ route('admin.password.edit') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.password.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
            <span>Mon mot de passe</span>
        </a>

        {{-- ==================== MAGASINIER ==================== --}}
        @elseif(Auth::user()->isMagasinier())

        <a href="{{ route('dashboard') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('dashboard') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Tableau de bord</span>
        </a>

        <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Stock</p>
        </div>

        <a href="{{ route('admin.products.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.products.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span>Produits</span>
        </a>

        <a href="{{ route('admin.stock_movements.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.stock_movements.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
            <span>Mouvements Stock</span>
        </a>
        <a href="{{ route('admin.inventories.index') }}"
   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
   {{ request()->routeIs('admin.inventories.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
    </svg>
    <span>Inventaire</span>
</a>

        <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Fournisseurs</p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.orders.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span>Commandes</span>
        </a>

        <a href="{{ route('admin.suppliers.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.suppliers.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Fournisseurs</span>
        </a>

        <a href="{{ route('admin.password.edit') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.password.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
            <span>Mon mot de passe</span>
        </a>

        {{-- ==================== COMPTABLE ==================== --}}
        @elseif(Auth::user()->isComptable())

        <a href="{{ route('dashboard') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('dashboard') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Tableau de bord</span>
        </a>

        <div class="pt-3 pb-1">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-3">Comptabilité</p>
        </div>

        <a href="{{ route('sales.index') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('sales.index') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span>Ventes (lecture)</span>
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Créances clients</span>
           <!-- <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>-->
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
            </svg>
            <span>Avoirs</span>
           <!-- <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>-->
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            <span>Factures fournisseurs</span>
           <!-- <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>-->
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
            <span>Trésorerie</span>
          <!--  <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>-->
        </a>

        <a href="#"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <span>Déclaration TVA</span>
           <!-- <span class="ml-auto text-xs bg-slate-700 text-slate-400 px-1.5 py-0.5 rounded">Bientôt</span>-->
        </a>

        <a href="{{ route('admin.password.edit') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
           {{ request()->routeIs('admin.password.*') ? 'bg-yellow-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
            <span>Mon mot de passe</span>
        </a>

        @endif

    </nav>

    {{-- USER --}}
    <div class="border-t border-slate-700/50 p-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg
                {{ Auth::user()->isAdmin() ? 'bg-yellow-500' : (Auth::user()->isCaissier() ? 'bg-blue-500' : (Auth::user()->isMagasinier() ? 'bg-green-500' : 'bg-purple-500')) }}
                flex items-center justify-center text-white font-bold text-xs">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ Auth::user()->role_label }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Déconnexion"
                    class="text-slate-400 hover:text-red-400 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

</aside>