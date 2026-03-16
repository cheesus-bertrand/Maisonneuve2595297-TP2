<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ session('locale') == 'en' ? 'Student Details' : 'Détails de l\'Étudiant' }}
            </h2>
            <a href="{{ route('etudiant.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white text-sm py-2 px-4 rounded transition">
                {{ session('locale') == 'en' ? 'Back' : 'Retour' }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <div class="space-y-4">
                        <div class="border-b pb-2">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">
                                {{ session('locale') == 'en' ? 'Name' : 'Nom' }}
                            </span>
                            <p class="text-lg">{{ $etudiant->nom }}</p>
                        </div>

                        <div class="border-b pb-2">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">
                                {{ session('locale') == 'en' ? 'Email' : 'Email' }}
                            </span>
                            <p class="text-lg">{{ $etudiant->email }}</p>
                        </div>

                        <div class="border-b pb-2">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">
                                {{ session('locale') == 'en' ? 'Phone' : 'Téléphone' }}
                            </span>
                            <p class="text-lg">{{ $etudiant->telephone }}</p>
                        </div>

                        <div class="border-b pb-2">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">
                                {{ session('locale') == 'en' ? 'Address' : 'Adresse' }}
                            </span>
                            <p class="text-lg">{{ $etudiant->adresse }}</p>
                        </div>

                        <div class="border-b pb-2">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">
                                {{ session('locale') == 'en' ? 'Date of Birth' : 'Date de Naissance' }}
                            </span>
                            <p class="text-lg">{{ $etudiant->date_de_naissance }}</p>
                        </div>

                        <div class="border-b pb-2">
                            <span class="text-sm text-gray-500 font-bold uppercase tracking-wider">
                                {{ session('locale') == 'en' ? 'City' : 'Ville' }}
                            </span>
                            <p class="text-lg">{{ $etudiant->etudiantHasVille->nom }}</p>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t flex justify-between items-center" x-data="{ confirmingDeletion: false }">
                        <a href="{{ route('etudiant.edit', $etudiant->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded transition">
                            {{ session('locale') == 'en' ? 'Modify' : 'Modifier' }}
                        </a>

                        <div class="flex items-center">
                            <button x-show="!confirmingDeletion" @click="confirmingDeletion = true" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded transition">
                                {{ session('locale') == 'en' ? 'Delete' : 'Supprimer' }}
                            </button>

                            <div x-show="confirmingDeletion" x-cloak class="flex items-center space-x-3">
                                <span class="text-sm text-red-600 font-semibold">
                                    {{ session('locale') == 'en' ? 'Are you sure?' : 'Êtes-vous sûr ?' }}
                                </span>
                                <form action="{{ route('etudiant.destroy', $etudiant->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 underline font-bold">
                                        {{ session('locale') == 'en' ? 'Confirm' : 'Confirmer' }}
                                    </button>
                                </form>
                                <button @click="confirmingDeletion = false" class="text-gray-500 underline">
                                    {{ session('locale') == 'en' ? 'Cancel' : 'Annuler' }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>