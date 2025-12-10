@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6">

    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <!-- Recipes -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <h4 class="text-lg text-gray-600">Total Recipes</h4>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalRecipes }}</p>
        </div>

        <!-- Favorites -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-500">
            <h4 class="text-lg text-gray-600">Total Favorites</h4>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalFavorites }}</p>
        </div>

        <!-- Reviews -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <h4 class="text-lg text-gray-600">Total Reviews</h4>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalReviews }}</p>
        </div>

    </div>

    <!-- Latest Recipes -->
    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Latest Recipes</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($latestRecipes as $recipe)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 border">

                <h4 class="text-lg font-semibold text-gray-900 mb-2">
                    {{ $recipe->title }}
                </h4>

                <p class="text-gray-600 text-sm mb-3">
                    {{ Str::limit($recipe->description, 70) }}
                </p>

                <a href="{{ route('recipes.show', $recipe->id) }}"
                   class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                    View Recipe →
                </a>

            </div>
        @empty
            <p class="text-gray-600">You have not added any recipes yet.</p>
        @endforelse
    </div>

</div>
@endsection
