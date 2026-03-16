<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ session('locale') == 'en' ? 'Edit Document Details' : 'Modifier les détails du document' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('documents.update', $document) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            {{ session('locale') == 'en' ? 'Title (English)' : 'Titre (Anglais)' }}
                        </label>
                        <input type="text" name="title_en" value="{{ $document->title_en }}" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            {{ session('locale') == 'en' ? 'Title (French)' : 'Titre (Français)' }}
                        </label>
                        <input type="text" name="title_fr" value="{{ $document->title_fr }}" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ session('locale') == 'en' ? 'Update Document' : 'Mettre à jour le document' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>