@extends('layouts.app')

@section('title', 'Gestion des Caissiers')
@section('page-title', 'Gestion des Caissiers')

@section('content')

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($errors->has('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg border border-red-200">
            ❌ {{ $errors->first('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- COLONNE GAUCHE : Formulaire ajout --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-800 mb-4">➕ Nouveau Caissier</h2>

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nom complet <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Ex: Chris Kamga"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('name') border-red-400 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="caissier@metalcore.com"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('email') border-red-400 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password"
                            placeholder="Min. 8 caractères"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('password') border-red-400 @enderror">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Confirmer le mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_confirmation"
                            placeholder="Répétez le mot de passe"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>

                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg transition text-sm">
                        ✅ Créer le caissier
                    </button>
                </form>
            </div>

            {{-- Compteur --}}
            <div class="mt-4 bg-white rounded-xl shadow-sm p-4 text-center">
                <p class="text-3xl font-bold text-yellow-600">{{ $caissiers->count() }}</p>
                <p class="text-sm text-gray-500 mt-1">Caissier(s) actif(s)</p>
            </div>
        </div>

        {{-- COLONNE DROITE : Liste caissiers --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-800 mb-4">👤 Liste des Caissiers</h2>

                @if($caissiers->isEmpty())
                    <div class="text-center text-gray-400 py-10">
                        <p class="text-3xl mb-2">👤</p>
                        <p class="text-sm">Aucun caissier créé pour le moment.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($caissiers as $caissier)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($caissier->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $caissier->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $caissier->email }}</p>
                                    <p class="text-xs text-gray-400">Créé le {{ $caissier->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                {{-- Bouton modifier --}}
                                <button onclick="openEdit({{ $caissier->id }}, '{{ $caissier->name }}', '{{ $caissier->email }}')"
                                    class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1.5 rounded-lg transition">
                                    ✏️ Modifier
                                </button>
                                {{-- Bouton supprimer --}}
                                <form method="POST" action="{{ route('admin.users.destroy', $caissier) }}"
                                    onsubmit="return confirm('Supprimer {{ $caissier->name }} ? Ses ventes seront conservées.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg transition">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL MODIFIER --}}
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
            <h3 class="text-base font-semibold text-gray-800 mb-4">✏️ Modifier le caissier</h3>

            <form method="POST" id="editForm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                    <input type="text" name="name" id="editName"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="editEmail"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nouveau mot de passe
                        <span class="text-gray-400 text-xs">(laisser vide pour ne pas changer)</span>
                    </label>
                    <input type="password" name="password" placeholder="Min. 8 caractères"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" placeholder="Répétez le mot de passe"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeEdit()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition text-sm">
                        Annuler
                    </button>
                    <button type="submit"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg transition text-sm">
                        💾 Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    </div>

<script>
    function openEdit(id, name, email) {
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editForm').action = '/admin/users/' + id;
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEdit() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>

@endsection