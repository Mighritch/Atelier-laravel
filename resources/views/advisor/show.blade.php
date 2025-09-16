@extends('layout')

@section('title', 'Conseils Personnalisés')
@section('content')
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Navigation latérale -->
        <div class="w-full md:w-64">
            <div class="bg-gray-100 rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Navigation</h3>
                <nav class="space-y-2">
                    <a href="{{ route('advisor.show', ['age' => $age, 'interet' => $interet ?? '']) }}" 
                       class="block px-3 py-2 bg-blue-100 text-blue-800 rounded-lg font-medium">
                        Conseils Personnalisés
                    </a>
                    <a href="{{ route('home') }}" 
                       class="block px-3 py-2 text-gray-700 hover:bg-gray-200 rounded-lg transition-colors">
                        Retour à l'accueil
                    </a>
                </nav>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">🤖 Votre Conseiller Personnel</h2>
            <p class="text-gray-600 mb-6">
                Âge: {{ $age }} ans | Intérêt: {{ $interet ?? 'Non spécifié' }}
            </p>

            <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-lg shadow-sm mb-6">
                <h3 class="text-lg font-semibold text-green-800 mb-3">🎯 Notre conseil pour vous :</h3>
                <p class="text-green-700 leading-relaxed">{{ $conseil }}</p>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                <p class="text-blue-700 text-sm">
                    <strong>💡 Conseil personnalisé</strong> basé sur votre âge et vos intérêts.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection