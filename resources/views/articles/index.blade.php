<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Articles
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @can('create', App\Models\Article::class)
                <div class="mb-4">
                    <a href="{{ route('articles.create') }}"
                       class="inline-block px-4 py-2 bg-blue-600 text-white rounded">
                        Create Article
                    </a>
                </div>
            @endcan

            <div class="bg-white shadow rounded p-6">
                @if($articles->count())
                    <table class="w-full border-collapse">
                        <thead>
                        <tr class="border-b">
                            <th class="text-left p-2">Title</th>
                            <th class="text-left p-2">Author</th>
                            <th class="text-left p-2">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($articles as $article)
                            <tr class="border-b">
                                <td class="p-2">{{ $article->title }}</td>
                                <td class="p-2">{{ $article->user->name ?? 'Unknown' }}</td>
                                <td class="p-2 space-x-2">
                                    <a href="{{ route('articles.show', $article) }}" class="text-blue-600">View</a>

                                    @can('update', $article)
                                        <a href="{{ route('articles.edit', $article) }}" class="text-yellow-600">Edit</a>
                                    @endcan

                                    @can('delete', $article)
                                        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600"
                                                    onclick="return confirm('Delete this article?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No articles found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
