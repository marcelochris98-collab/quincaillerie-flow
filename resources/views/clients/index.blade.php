@extends('layouts.app')

@section('title', 'Clients')
@section('page-title', 'Gestion des Clients')

@section('content')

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
            <h2 class="text-base font-semibold text-gray-800 mb-4">Ajouter un client</h2>
            <form method="POST" action="{{ route('clients.store') }}">
                @csrf
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="EX: chris"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            placeholder="Ex: 699 00 00 00"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                        <select name="type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="fidele" {{ old('type') == 'fidele' ? 'selected' : '' }}>⭐ Client fidèle</option>
                            <option value="passager" {{ old('type') == 'passager' ? 'selected' : '' }}>👤 Client passager</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition">
                        + Ajouter
                    </button>
                </div>
            </form>
        </div>

        {{-- LISTE --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">
                Liste des clients
                <span class="ml-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">
                    {{ $clients->count() }}
                </span>
                <span class="ml-1 text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                    ⭐ {{ $clients->where('type', 'fidele')->count() }} fidèles
                </span>
            </h2>

            @if($clients->isEmpty())
                <div class="text-center text-gray-400 py-8">
                    <p class="text-sm">Aucun client enregistré.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-left">
                                <th class="px-4 py-2">Nom</th>
                                <th class="px-4 py-2">Téléphone</th>
                                <th class="px-4 py-2">Type</th>
                                <th class="px-4 py-2">Inscrit le</th>
                                <th class="px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($clients as $client)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $client->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $client->phone ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if($client->isFidele())
                                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">⭐ Fidèle</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">👤 Passager</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs">{{ $client->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <button onclick="openEdit({{ $client->id }}, '{{ addslashes($client->name) }}', '{{ $client->phone }}', '{{ $client->type }}')"
                                            class="text-xs bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-lg transition">
                                            Modifier
                                        </button>
                                        <form method="POST" action="{{ route('clients.destroy', $client) }}"
                                            onsubmit="return confirm('Supprimer ce client ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-lg transition">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL MODIFIER --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Modifier le client</h3>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" name="name" id="editName"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="text" name="phone" id="editPhone"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" id="editType"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="fidele">⭐ Client fidèle</option>
                            <option value="passager">👤 Client passager</option>
                        </select>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 rounded-lg transition">
                            Enregistrer
                        </button>
                        <button type="button" onclick="closeEdit()"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition">
                            Annuler
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEdit(id, name, phone, type) {
            document.getElementById('editName').value = name;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editType').value = type;
            document.getElementById('editForm').action = '/clients/' + id;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEdit() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>

@endsection