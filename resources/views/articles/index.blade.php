<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ session('locale') == 'en' ? 'Forum' : 'Forum' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 text-right">
                <a href="{{ route('articles.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    + {{ session('locale') == 'en' ? 'New Article' : 'Nouvel Article' }}
                </a>
            </div>

            <div class="space-y-6">
                @foreach($articles as $article)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">
                                    {{ $article->{'title_' . (session('locale') ?? 'fr')} }}
                                </h3>
                                <p class="text-sm text-gray-500 mb-4">
                                    {{ session('locale') == 'en' ? 'By' : 'Par' }} {{ $article->user->name }} | {{ $article->created_at->format('Y-m-d') }}
                                </p>
                            </div>
                            
                            @if(Auth::id() === $article->user_id)
                                <div class="flex space-x-3">
                                    <a href="{{ route('articles.edit', $article) }}" class="text-blue-600 hover:underline">
                                        {{ session('locale') == 'en' ? 'Edit' : 'Modifier' }}
                                    </a>
                                    <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('{{ session('locale') == 'en' ? 'Delete this post?' : 'Supprimer cet article?' }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">
                                            {{ session('locale') == 'en' ? 'Delete' : 'Supprimer' }}
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                        
                        <div class="text-gray-700 leading-relaxed">
                            {{ $article->{'content_' . (session('locale') ?? 'fr')} }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>