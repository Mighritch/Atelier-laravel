@extends('layout')

@section('title', 'Accès Refusé')
@section('content')
<div class="flex flex-col items-center justify-center py-12">
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-lg w-full">
        <div class="text-center mb-6">
            <div class="text-5xl mb-4">🚫</div>
            <h1 class="text-2xl font-bold text-gray-800">Accès Refusé</h1>
            <p class="text-gray-600 mt-2">Restrictions d'âge pour le service de conseil</p>
        </div>

        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg shadow-sm mb-6">
            <h3 class="text-lg font-semibold text-red-800 mb-3">Accès non autorisé</h3>
            <p class="text-red-700 leading-relaxed mb-4">
                Désolé, vous devez avoir au moins 18 ans pour accéder à ce service de conseil personnalisé.
            </p>
            <p class="text-red-600 text-sm">
                Revenez nous voir quand vous serez majeur !
            </p>
        </div>

        <div class="flex justify-center mt-6">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                ← Retour à la page d'accueil
            </a>
        </div>
    </div>
</div>
@endsection