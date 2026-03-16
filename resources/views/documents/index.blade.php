<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ session('locale') == 'en' ? 'Documents' : 'Documents' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <a href="{{ route('documents.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + {{ session('locale') == 'en' ? 'Add Document' : 'Ajouter un document' }}
                    </a>
                </div>

                <table class="min-w-full divide-y divide-gray-200 border">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                                {{ session('locale') == 'en' ? 'Title' : 'Titre' }}
                            </th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                                {{ session('locale') == 'en' ? 'User' : 'Utilisateur' }}
                            </th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                                {{ session('locale') == 'en' ? 'Actions' : 'Actions' }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($documents as $doc)
                        <tr>
                            <td class="px-6 py-4">
                                {{ $doc->{'title_' . (session('locale') ?? 'fr')} }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $doc->user->name }}
                            </td>
                            <td class="px-6 py-4 flex space-x-2">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" class="text-blue-600 hover:text-blue-900" target="_blank">
                                    {{ session('locale') == 'en' ? 'Download' : 'Télécharger' }}
                                </a>
                                
                                @if(Auth::id() === $doc->user_id)
                                    <a href="{{ route('documents.edit', $doc) }}" class="text-indigo-600 hover:text-indigo-900 ml-4">
                                        {{ session('locale') == 'en' ? 'Edit' : 'Modifier' }}
                                    </a>
                                    <form action="{{ route('documents.destroy', $doc) }}" method="POST" onsubmit="return confirm('{{ session('locale') == 'en' ? 'Are you sure?' : 'Êtes-vous sûr?' }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 ml-4">
                                            {{ session('locale') == 'en' ? 'Delete' : 'Supprimer' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $documents->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>