<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ session('locale') == 'en' ? 'Edit Article' : 'Modifier l\'article' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('articles.update', $article) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h3 class="font-bold border-b pb-2 text-indigo-600">
                                {{ session('locale') == 'en' ? 'English Version' : 'Version Anglaise' }}
                            </h3>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Title (EN)' : 'Titre (EN)' }}
                                </label>
                                <input type="text" name="title_en" value="{{ $article->title_en }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Content (EN)' : 'Contenu (EN)' }}
                                </label>
                                <textarea name="content_en" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ $article->content_en }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="font-bold border-b pb-2 text-indigo-600">
                                {{ session('locale') == 'en' ? 'French Version' : 'Version Française' }}
                            </h3>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Title (FR)' : 'Titre (FR)' }}
                                </label>
                                <input type="text" name="title_fr" value="{{ $article->title_fr }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ session('locale') == 'en' ? 'Content (FR)' : 'Contenu (FR)' }}
                                </label>
                                <textarea name="content_fr" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ $article->content_fr }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end space-x-4">
                        <a href="{{ route('articles.index') }}" class="text-gray-600 hover:text-gray-900">
                            {{ session('locale') == 'en' ? 'Cancel' : 'Annuler' }}
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow">
                            {{ session('locale') == 'en' ? 'Update Article' : 'Mettre à jour l\'article' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>