@extends('layouts.app')

@section('title', 'My Favorites')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">My Favorite Recipes</h1>

    @if($recipes->isEmpty())
        <p class="text-gray-600">You haven't favorited any recipes yet.</p>
    @else

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @foreach($recipes as $recipe)

                @php
                    $avg = round($recipe->reviews()->avg('rating') ?? 0, 1);
                    $favorited = auth()->check() ? $recipe->favorites()->where('user_id', auth()->id())->exists() : false;
                @endphp

                <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition duration-300">

                    <a href="{{ route('recipes.show', $recipe->id) }}">
                        <img src="{{ $recipe->image ? asset('storage/'.$recipe->image) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c' }}"
                             class="w-full h-40 object-cover">
                    </a>

                    <div class="p-4">

                        <div class="flex justify-between">
                            <span class="text-yellow-500 flex items-center">
                                <i class="fas fa-star"></i>
                                <span class="ml-1 text-sm">{{ $avg }}</span>
                            </span>

                            <button class="favorite-btn" data-recipe-id="{{ $recipe->id }}">
                                @if($favorited)
                                    <i class="fas fa-heart text-red-500"></i>
                                @else
                                    <i class="far fa-heart text-gray-400"></i>
                                @endif
                            </button>
                        </div>

                        <h3 class="font-semibold text-lg mt-2">{{ $recipe->title }}</h3>

                        <p class="text-sm text-gray-600">
                            {{ Str::limit($recipe->description, 80) }}
                        </p>

                        <a href="{{ route('recipes.show', $recipe->id) }}" class="text-blue-500 text-sm mt-3 inline-block">
                            View Recipe
                        </a>

                    </div>
                </div>

            @endforeach

        </div>

    @endif
</div>
@endsection
