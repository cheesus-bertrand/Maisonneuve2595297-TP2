<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ session('locale') == 'en' ? 'Add New Document' : 'Ajouter un nouveau document' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            {{ session('locale') == 'en' ? 'Title (English)' : 'Titre (Anglais)' }}
                        </label>
                        <input type="text" name="title_en" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            {{ session('locale') == 'en' ? 'Title (French)' : 'Titre (Français)' }}
                        </label>
                        <input type="text" name="title_fr" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            {{ session('locale') == 'en' ? 'File (.pdf, .zip, .doc)' : 'Fichier (.pdf, .zip, .doc)' }}
                        </label>
                        <input type="file" name="file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            {{ session('locale') == 'en' ? 'Upload' : 'Téléverser' }}
                        </button>
                        <a href="{{ route('documents.index') }}" class="text-gray-600 hover:text-gray-900">
                            {{ session('locale') == 'en' ? 'Cancel' : 'Annuler' }}
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>