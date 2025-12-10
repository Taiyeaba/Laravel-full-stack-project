@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-6">

    <nav class="flex items-center text-sm text-gray-600 mb-4">
        <a href="/" class="hover:text-orange-500">Home</a>
        <i class="fas fa-chevron-right mx-2 text-xs"></i>
        <a href="{{ route('recipes.index') }}" class="hover:text-orange-500">Recipes</a>
        <i class="fas fa-chevron-right mx-2 text-xs"></i>

        @if($recipe->category)
            <a href="{{ route('recipes.category', $recipe->category->slug) }}"
               class="hover:text-orange-500">
               {{ $recipe->category->name }}
            </a>
        @else
            <span class="text-gray-500">Uncategorized</span>
        @endif

        <i class="fas fa-chevron-right mx-2 text-xs"></i>
        <span class="text-gray-800 font-medium">{{ $recipe->title }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Left Image --}}
        <div class="lg:w-1/2">
            <div class="rounded-2xl overflow-hidden shadow-lg bg-gray-50">
                @if($recipe->image)
                    <img src="{{ asset('storage/' . $recipe->image) }}"
                         class="w-full h-96 object-cover">
                @else
                    <img src="https://via.placeholder.com/600x400?text=No+Image"
                         class="w-full h-96 object-cover">
                @endif
            </div>
        </div>

        {{-- Right Content --}}
        <div class="lg:w-1/2 space-y-4">

            <h1 class="text-3xl font-bold text-gray-900">{{ $recipe->title }}</h1>

            <p class="text-gray-700">{{ $recipe->description }}</p>

            {{-- Recipe Info --}}
            <div class="grid grid-cols-2 gap-3 text-sm text-gray-600">
                <div><i class="fa-solid fa-clock"></i> Prep: {{ $recipe->prep_time }} mins</div>
                <div><i class="fa-solid fa-fire"></i> Cook: {{ $recipe->cook_time }} mins</div>
                <div><i class="fa-solid fa-user"></i> Servings: {{ $recipe->servings }}</div>
                <div><i class="fa-solid fa-signal"></i> Difficulty: {{ ucfirst($recipe->difficulty) }}</div>
            </div>

            {{-- Favorite Button --}}
            @auth
                <button class="favorite-btn mt-3"
                        data-recipe-id="{{ $recipe->id }}"
                        title="{{ auth()->user()->favoriteRecipes->contains($recipe->id) ? 'Remove from favorites' : 'Add to favorites' }}">
                    
                    <i class="{{ auth()->user()->favoriteRecipes->contains($recipe->id) ? 'fas text-red-500' : 'far text-gray-400' }} fa-heart text-2xl"></i>
                </button>
            @else
                <a href="{{ route('login') }}" class="text-blue-500 underline">
                    Login to add favorite ❤️
                </a>
            @endauth

        </div>

    </div>


    {{-- Ingredients --}}
    <div class="mt-8 bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-3">Ingredients</h2>
        <p class="text-gray-700 whitespace-pre-line">{{ $recipe->ingredients }}</p>
    </div>

    {{-- Instructions --}}
    <div class="mt-6 bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-3">Instructions</h2>
        <p class="text-gray-700 whitespace-pre-line">{{ $recipe->instructions }}</p>
    </div>

</div>

@endsection


{{-- ⭐ Scripts will be pushed into @stack('scripts') --}}
@push('scripts')
<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.favorite-btn');
    if (!btn) return;

    e.preventDefault();

    const icon = btn.querySelector('i');
    const recipeId = btn.dataset.recipeId;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    fetch(`/recipes/${recipeId}/favorite`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.is_favorite) {
            icon.classList.remove('far', 'text-gray-400');
            icon.classList.add('fas', 'text-red-500');
        } else {
            icon.classList.remove('fas', 'text-red-500');
            icon.classList.add('far', 'text-gray-400');
        }
    });
});
</script>
@endpush
