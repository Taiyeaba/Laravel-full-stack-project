@extends('layouts.app')

@section('title', 'My Recipes')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">My Recipes</h1>

    @if($recipes->isEmpty())
        <p class="text-gray-600">You haven't added any recipes yet.</p>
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

                            <!-- Favorite -->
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

                        <div class="flex items-center justify-between mt-4">
                           <a href="{{ route('recipes.edit', $recipe->id) }}" 
   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-semibold rounded-lg shadow-md hover:from-blue-600 hover:to-cyan-600 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300">
    <i class="fas fa-edit mr-2"></i>
    Edit
</a>

                            <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                               <button class="relative px-4 py-2 bg-gradient-to-r from-red-500 to-pink-500 text-white font-semibold rounded-lg shadow-lg hover:from-red-600 hover:to-pink-600 transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 active:shadow-inner">
    <i class="fas fa-trash mr-2"></i>
    Delete
</button>
                            </form>
                        </div>

                    </div>

                </div>

            @endforeach
        </div>
    @endif
</div>

@endsection
