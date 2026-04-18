@extends('layouts.app')

@section('title', 'Changer mon mot de passe')
@section('page-title', 'Sécurité — Mon mot de passe')

@section('content')

    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-xl shadow-sm p-6">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-lg border border-green-200">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center text-2xl">🔒</div>
                <div>
                    <h2 class="text-base font-semibold text-gray-800">Changer mon mot de passe</h2>
                    <p class="text-xs text-gray-500">Connecté en tant que : {{ Auth::user()->name }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Mot de passe actuel <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="current_password"
                        placeholder="Votre mot de passe actuel"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('current_password') border-red-400 @enderror">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nouveau mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password"
                        placeholder="Min. 8 caractères"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 @error('password') border-red-400 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Confirmer le nouveau mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation"
                        placeholder="Répétez le nouveau mot de passe"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>

                <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2.5 rounded-lg transition">
                    🔒 Changer le mot de passe
                </button>
            </form>
        </div>
    </div>

@endsection