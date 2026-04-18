@extends('layouts.app')

@section('title', 'Catégories')
@section('page-title', 'Gestion des Catégories')

@section('content')

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded-lg border border-red-200">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- FORMULAIRE AJOUT --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Ajouter une catégorie</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la catégorie</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="Ex: Plomberie"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition">
                    + Ajouter
                </button>
            </form>
        </div>

        {{-- LISTE DES CATÉGORIES --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">
                Liste des catégories
                <span class="ml-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">
                    {{ $categories->count() }}
                </span>
            </h2>

            @if($categories->isEmpty())
                <div class="text-center text-gray-400 py-8">
                    <p class="text-sm">Aucune catégorie créée pour l'instant.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($categories as $category)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">

                        {{-- NOM --}}
                        <span class="text-sm font-medium text-gray-800">{{ $category->name }}</span>

                        {{-- ACTIONS --}}
                        <div class="flex items-center gap-2">

                            {{-- MODIFIER --}}
                            <button onclick="openEdit({{ $category->id }}, '{{ $category->name }}')"
                                class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-lg transition">
                                Modifier
                            </button>

                            {{-- SUPPRIMER --}}
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-lg transition">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL MODIFIER --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Modifier la catégorie</h3>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau nom</label>
                    <input type="text" name="name" id="editName"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 rounded-lg transition">
                        Enregistrer
                    </button>
                    <button type="button" onclick="closeEdit()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEdit(id, name) {
            document.getElementById('editName').value = name;
            document.getElementById('editForm').action = '/admin/categories/' + id;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEdit() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>

@endsection