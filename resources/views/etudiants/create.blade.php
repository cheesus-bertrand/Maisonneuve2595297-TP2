<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ session('locale') == 'en' ? 'Register New Student' : 'Saisir un Nouvel Étudiant' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-400 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('etudiant.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                {{ session('locale') == 'en' ? 'Name' : 'Nom' }}
                            </label>
                            <input type="text" name="nom" value="{{ old('nom') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                {{ session('locale') == 'en' ? 'Address' : 'Adresse' }}
                            </label>
                            <input type="text" name="adresse" value="{{ old('adresse') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Phone' : 'Téléphone' }}
                                </label>
                                <input type="text" name="telephone" value="{{ old('telephone') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Email' : 'Email' }}
                                </label>
                                <input type="email" 
                                       name="email" 
                                       value="{{ $userEmail }}" 
                                       readonly 
                                       class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm cursor-not-allowed focus:ring-0 focus:border-gray-300">
                                <p class="text-xs text-gray-500 mt-1 italic">
                                    {{ session('locale') == 'en' ? 'This email is linked to your user account.' : 'L\'adresse courriel est liée à votre compte utilisateur.' }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Date of Birth' : 'Date de Naissance' }}
                                </label>
                                <input type="date" name="date_de_naissance" value="{{ old('date_de_naissance') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'City' : 'Ville' }}
                                </label>
                                <select name="ville_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">
                                        {{ session('locale') == 'en' ? 'Select a city' : 'Sélectionner une ville' }}
                                    </option>
                                    @foreach($villes as $ville)
                                        <option value="{{ $ville->id }}" {{ old('ville_id') == $ville->id ? 'selected' : '' }}>
                                            {{ $ville->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('etudiant.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded shadow-sm">
                            {{ session('locale') == 'en' ? 'Cancel' : 'Annuler' }}
                        </a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-8 rounded shadow-sm transition">
                            {{ session('locale') == 'en' ? 'Add Student' : 'Ajouter l\'Étudiant' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>