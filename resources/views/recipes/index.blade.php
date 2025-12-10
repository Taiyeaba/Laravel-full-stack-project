@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Search and Filter Bar --}}
    <div class="mb-8 p-4 bg-gray-50 rounded-lg">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full">
                <input type="text" 
                       placeholder="Search recipes..."
                       class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <select class="border rounded-lg px-4 py-2">
                <option>All Categories</option>
                <option>Breakfast</option>
                <option>Lunch</option>
                <option>Dinner</option>
            </select>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </div>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">All Recipes</h1>

        @auth
        <button onclick="openCreateModal()" 
            class="px-5 py-2.5 bg-blue-500/10 backdrop-blur-sm text-blue-700 font-semibold rounded-xl border border-blue-300 hover:bg-blue-500/20 hover:border-blue-400 hover:text-blue-800 transition-all duration-300 shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i>
            Add Recipe
        </button>
        @endauth
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-4 rounded-lg shadow-sm border">
            <div class="text-2xl font-bold text-blue-600">{{ $recipes->total() }}</div>
            <div class="text-sm text-gray-500">Total Recipes</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm border">
            <div class="text-2xl font-bold text-green-600">4.8</div>
            <div class="text-sm text-gray-500">Avg Rating</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm border">
            <div class="text-2xl font-bold text-purple-600">25</div>
            <div class="text-sm text-gray-500">Avg Time (min)</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm border">
            <div class="text-2xl font-bold text-orange-600">
                @auth
                    {{ auth()->user()->favoriteRecipes->count() }}
                @else
                    0
                @endauth
            </div>
            <div class="text-sm text-gray-500">Your Favorites</div>
        </div>
    </div>

    {{-- Recipes Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($recipes as $recipe)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow">

            {{-- Image --}}
            <div class="relative">
                @if($recipe->image)
                <img src="{{ asset('storage/' . $recipe->image) }}" 
                     class="h-48 w-full object-cover">
                @else
                <div class="h-48 w-full bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-500">No Image</span>
                </div>
                @endif
                
                {{-- Cooking Time Badge --}}
                <div class="absolute top-3 right-3">
                    <span class="bg-black bg-opacity-70 text-white px-2 py-1 rounded text-xs">
                        <i class="fas fa-clock mr-1"></i>30 min
                    </span>
                </div>
            </div>

            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">
                    <a href="{{ route('recipes.show', $recipe->id) }}" class="hover:text-blue-600">
                        {{ $recipe->title }}
                    </a>
                </h2>

                <p class="text-gray-600 text-sm mb-3">
                    {{ Str::limit($recipe->description, 90) }}
                </p>

                <div class="flex justify-between items-center">

                    {{-- Rating Stars --}}
                    <div class="flex items-center gap-1 text-yellow-500">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <span class="ml-1 text-gray-500 text-sm">(12)</span>
                    </div>

                    {{-- Favorite Button --}}
                    @auth
                    @php
                        $isFavorite = auth()->user()->favoriteRecipes->contains($recipe->id);
                    @endphp

                    <button 
                        class="favorite-btn"
                        data-recipe-id="{{ $recipe->id }}"
                        title="{{ $isFavorite ? 'Remove from favorites' : 'Add to favorites' }}"
                    >
                        @if($isFavorite)
                            <i class="fas fa-heart text-red-500 text-xl"></i>
                        @else
                            <i class="far fa-heart text-gray-400 text-xl hover:text-red-500"></i>
                        @endif
                    </button>
                    @endauth

                </div>
                
                {{-- Author Info --}}
                @if($recipe->user)
                <div class="mt-4 pt-3 border-t flex items-center gap-2">
                    <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-500 text-xs"></i>
                    </div>
                    <span class="text-sm text-gray-600">{{ $recipe->user->name }}</span>
                    <span class="text-xs text-gray-400 ml-auto">{{ $recipe->created_at->diffForHumans() }}</span>
                </div>
                @endif
            </div>

        </div>
        @endforeach
    </div>

    {{-- Featured Recipes --}}
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-6">Popular Recipes</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl border border-blue-200">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-crown text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">Spicy Chicken Tacos</h3>
                        <p class="text-sm text-gray-600">Most loved recipe</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span><i class="fas fa-heart text-red-500"></i> 245</span>
                    <span><i class="fas fa-clock"></i> 25 min</span>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl border border-green-200">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-bolt text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">Quick Pancakes</h3>
                        <p class="text-sm text-gray-600">Ready in 15 mins</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span><i class="fas fa-heart text-red-500"></i> 189</span>
                    <span><i class="fas fa-clock"></i> 15 min</span>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl border border-purple-200">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-leaf text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">Vegan Salad</h3>
                        <p class="text-sm text-gray-600">Healthy choice</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span><i class="fas fa-heart text-red-500"></i> 167</span>
                    <span><i class="fas fa-clock"></i> 20 min</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $recipes->links() }}
    </div>
</div>

@auth
{{-- Create Recipe Modal -- ORIGINAL FORM --}}
<div id="createModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-lg rounded-lg p-6">

        <h2 class="text-2xl font-semibold mb-4">Add New Recipe</h2>

        <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="text" name="title" placeholder="Title"
                class="w-full border p-2 rounded mb-3" required>

            <textarea name="description" placeholder="Description"
                class="w-full border p-2 rounded mb-3" required></textarea>

            <textarea name="ingredients" placeholder="Ingredients"
                class="w-full border p-2 rounded mb-3" required></textarea>

            <textarea name="instructions" placeholder="Instructions"
                class="w-full border p-2 rounded mb-3" required></textarea>

            <input type="file" name="image" class="mb-3">

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeCreateModal()"
                    class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</button>

                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Save Recipe
                </button>
            </div>
        </form>
    </div>
</div>
@endauth

@endsection



@section('scripts')
<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

// Favorite Toggle AJAX
document.addEventListener('click', function(e){
    if(e.target.closest('.favorite-btn')){
        e.preventDefault();

        const btn = e.target.closest('.favorite-btn');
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
    }
});
</script>

<style>
/* Custom styles */
.hover\:shadow-lg:hover {
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
}

.transition-shadow {
    transition: box-shadow 0.3s ease;
}

/* Responsive grid adjustments */
@media (max-width: 640px) {
    .grid-cols-2 {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection