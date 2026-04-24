@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')
@section('page-title', 'Gestion des Utilisateurs')

@section('content')

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
        {{ session('success') }}
    </div>
@endif

@if($errors->has('error'))
    <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg border border-red-200">
        ❌ {{ $errors->first('error') }}
    </div>
@endif

{{-- COMPTEURS PAR RÔLE --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    @php
        $roles = [
            'caissier'   => ['label' => 'Caissiers',    'icon' => '🧾', 'color' => 'blue'],
            'magasinier' => ['label' => 'Magasiniers',  'icon' => '📦', 'color' => 'green'],
            'comptable'  => ['label' => 'Comptables',   'icon' => '📊', 'color' => 'purple'],
        ];
    @endphp
    @foreach($roles as $role => $info)
    <div class="bg-white rounded-2xl shadow-sm p-4 border border-slate-100 text-center">
        <p class="text-2xl mb-1">{{ $info['icon'] }}</p>
        <p class="text-2xl font-bold text-slate-800">{{ $users->where('role', $role)->count() }}</p>
        <p class="text-xs text-slate-500">{{ $info['label'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- FORMULAIRE AJOUT --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100">
            <h2 class="text-base font-semibold text-slate-800 mb-4">➕ Nouvel Utilisateur</h2>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="Ex: Chris Kamga"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('name') border-red-400 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="utilisateur@metalcore.com"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Rôle <span class="text-red-500">*</span>
                    </label>
                    <select name="role" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('role') border-red-400 @enderror">
                        <option value="">-- Choisir un rôle --</option>
                        <option value="caissier"   {{ old('role') == 'caissier'   ? 'selected' : '' }}>🧾 Caissier</option>
                        <option value="magasinier" {{ old('role') == 'magasinier' ? 'selected' : '' }}>📦 Magasinier</option>
                        <option value="comptable"  {{ old('role') == 'comptable'  ? 'selected' : '' }}>📊 Comptable</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password"
                        placeholder="Min. 8 caractères"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('password') border-red-400 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Confirmer le mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation"
                        placeholder="Répétez le mot de passe"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2.5 rounded-xl transition text-sm">
                    ✅ Créer l'utilisateur
                </button>
            </form>
        </div>
    </div>

    {{-- LISTE UTILISATEURS --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-base font-semibold text-slate-800">👥 Tous les utilisateurs</h2>
            </div>

            @if($users->isEmpty())
                <div class="text-center text-slate-400 py-10">
                    <p class="text-3xl mb-2">👥</p>
                    <p class="text-sm">Aucun utilisateur créé.</p>
                </div>
            @else
                {{-- Grouper par rôle --}}
                @foreach($roles as $role => $info)
                    @php $group = $users->where('role', $role); @endphp
                    @if($group->isNotEmpty())
                    <div class="px-5 py-2 bg-slate-50 border-b border-slate-100">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                            {{ $info['icon'] }} {{ $info['label'] }}
                        </p>
                    </div>
                    @foreach($group as $user)
                    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-50 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl
                                {{ $role === 'caissier' ? 'bg-blue-500' : ($role === 'magasinier' ? 'bg-green-500' : 'bg-purple-500') }}
                                flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                <p class="text-xs text-slate-300">Créé le {{ $user->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="openEdit({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')"
                                class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1.5 rounded-lg transition">
                                ✏️ Modifier
                            </button>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                onsubmit="return confirm('Supprimer {{ $user->name }} ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg transition">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                    @endif
                @endforeach
            @endif
        </div>
    </div>
</div>

{{-- MODAL MODIFIER --}}
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md mx-4">
        <h3 class="text-base font-semibold text-slate-800 mb-4">✏️ Modifier l'utilisateur</h3>

        <form method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Nom complet</label>
                <input type="text" name="name" id="editName"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div class="mb-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                <input type="email" name="email" id="editEmail"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div class="mb-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Rôle</label>
                <select name="role" id="editRole"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <option value="caissier">🧾 Caissier</option>
                    <option value="magasinier">📦 Magasinier</option>
                    <option value="comptable">📊 Comptable</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">
                    Nouveau mot de passe
                    <span class="text-slate-400 text-xs">(laisser vide pour ne pas changer)</span>
                </label>
                <input type="password" name="password" placeholder="Min. 8 caractères"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-slate-600 mb-1">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeEdit()"
                    class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 rounded-xl transition text-sm">
                    Annuler
                </button>
                <button type="submit"
                    class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-xl transition text-sm">
                    💾 Sauvegarder
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEdit(id, name, email, role) {
        document.getElementById('editName').value  = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value  = role;
        document.getElementById('editForm').action = '/admin/users/' + id;
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEdit() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>

@endsection