<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            View Article
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">
                <h1 class="text-2xl font-bold mb-4">{{ $article->title }}</h1>

                <p class="text-sm text-gray-600 mb-4">
                    Author: {{ $article->user->name ?? 'Unknown' }}
                </p>

                <div class="text-gray-800 whitespace-pre-line">
                    {{ $article->content }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>