<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class RecipeController extends Controller
{
    // ------------------------------------------------------
    // PUBLIC RECIPE LIST (with pagination)
    // ------------------------------------------------------
    public function index()
    {
        try {
            if (!Schema::hasTable('recipes')) {

                $recipes = $this->fakePaginate($this->dummyRecipes(), 9);

                return view('recipes.index', [
                    'recipes' => $recipes,
                    'categories' => $this->getDummyCategories(),
                    'allRecipesCount' => 2,
                    'dummy' => true
                ]);
            }

            $recipes = Recipe::with(['user:id,name', 'category'])
                ->withCount('reviews')
                ->latest()
                ->paginate(9);

            $categories = Category::withCount('recipes')->get();
            $allRecipesCount = Recipe::count();

            return view('recipes.index', compact('recipes', 'categories', 'allRecipesCount'));

        } catch (\Exception $e) {

            $recipes = $this->fakePaginate($this->dummyRecipes(), 9);

            return view('recipes.index', [
                'recipes' => $recipes,
                'categories' => $this->getDummyCategories(),
                'allRecipesCount' => 2,
                'dummy' => true
            ]);
        }
    }

    // ------------------------------------------------------
    // FAKE PAGINATION
    // ------------------------------------------------------
    private function fakePaginate(Collection $items, $perPage = 9)
    {
        $page = request()->get('page', 1);
        $offset = ($page - 1) * $perPage;

        return new LengthAwarePaginator(
            $items->slice($offset, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => request()->url()]
        );
    }

    // ------------------------------------------------------
    // SHOW RECIPE
    // ------------------------------------------------------
    public function show(string $id)
    {
        $recipe = Recipe::with(['user', 'category', 'reviews.user'])->findOrFail($id);

        // FIX: favoritedByUsers() → favoritedBy()
        $isFavorited = Auth::check()
            ? $recipe->favoritedBy()->where('user_id', Auth::id())->exists()
            : false;

        $averageRating = (float) $recipe->reviews()->avg('rating');

        $similarRecipes = Recipe::where('category_id', $recipe->category_id)
            ->where('id', '!=', $recipe->id)
            ->limit(3)->get();

        return view('recipes.show', compact('recipe', 'averageRating', 'isFavorited', 'similarRecipes'));
    }

    // ------------------------------------------------------
    // CATEGORY RECIPES
    // ------------------------------------------------------
    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $recipes = Recipe::where('category_id', $category->id)
            ->with(['user:id,name', 'category'])
            ->withCount('reviews')
            ->latest()
            ->paginate(9);

        return view('recipes.category', compact('recipes', 'category'));
    }

    // ------------------------------------------------------
    // CREATE
    // ------------------------------------------------------
    public function create()
    {
        $categories = Category::all(['id', 'name']);
        return view('recipes.create', compact('categories'));
    }

    // ------------------------------------------------------
    // STORE
    // ------------------------------------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|max:255',
            'description'  => 'required',
            'ingredients'  => 'required',
            'instructions' => 'required',
            'prep_time'    => 'nullable|integer',
            'cook_time'    => 'nullable|integer',
            'servings'     => 'nullable|integer',
            'difficulty'   => 'nullable|in:easy,medium,hard',
            'category_id'  => 'nullable|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('recipes', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['difficulty'] = $request->difficulty ?? 'medium';

        Recipe::create($validated);

        return redirect()->route('recipes.my')->with('success', 'Recipe created!');
    }

    // ------------------------------------------------------
    // MY RECIPES
    // ------------------------------------------------------
    public function myRecipes()
    {
        $recipes = Recipe::where('user_id', Auth::id())
            ->latest()
            ->paginate(9);

        return view('recipes.my', compact('recipes'));
    }

    // ------------------------------------------------------
    // FAVORITES
    // ------------------------------------------------------
    public function favorites()
    {
        $recipes = Auth::user()
            ->favoriteRecipes()
            ->with(['user', 'category'])
            ->latest()
            ->paginate(9);

        return view('recipes.favorites', compact('recipes'));
    }

    // ------------------------------------------------------
    // EDIT
    // ------------------------------------------------------
    public function edit(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        if ($recipe->user_id !== Auth::id()) abort(403);

        $categories = Category::all(['id', 'name']);
        return view('recipes.edit', compact('recipe', 'categories'));
    }

    // ------------------------------------------------------
    // UPDATE
    // ------------------------------------------------------
    public function update(Request $request, string $id)
    {
        $recipe = Recipe::findOrFail($id);
        if ($recipe->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'title'        => 'required|max:255',
            'description'  => 'required',
            'ingredients'  => 'required',
            'instructions' => 'required',
            'image'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($recipe->image) \Storage::disk('public')->delete($recipe->image);
            $validated['image'] = $request->file('image')->store('recipes', 'public');
        }

        $recipe->update($validated);

        return redirect()->route('recipes.show', $id)->with('success', 'Recipe updated!');
    }

    // ------------------------------------------------------
    // DELETE
    // ------------------------------------------------------
    public function destroy(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        if ($recipe->user_id !== Auth::id()) abort(403);

        if ($recipe->image) \Storage::disk('public')->delete($recipe->image);

        $recipe->delete();

        return redirect()->route('recipes.my')->with('success', 'Deleted successfully!');
    }

    // ------------------------------------------------------
    // TOGGLE FAVORITE
    // ------------------------------------------------------
    public function toggleFavorite(string $id)
    {
        $user = Auth::id();

        $fav = Favorite::where('user_id', $user)
            ->where('recipe_id', $id)
            ->first();

        if ($fav) {
            $fav->delete();
            return response()->json(['is_favorite' => false]);
        }

        Favorite::create(['user_id' => $user, 'recipe_id' => $id]);
        return response()->json(['is_favorite' => true]);
    }

    // ------------------------------------------------------
    // ADD REVIEW
    // ------------------------------------------------------
    public function addReview(Request $request, string $id)
    {
        $request->validate([
            'rating' => 'required|min:1|max:5',
            'comment' => 'nullable|max:2000'
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'recipe_id' => $id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Review added!');
    }

    // ------------------------------------------------------
    // DUMMY DATA
    // ------------------------------------------------------
    private function dummyRecipes()
    {
        return collect([
            (object)[
                'id' => 1,
                'title' => 'Spaghetti Carbonara',
                'description' => 'Classic Italian pasta...',
                'image' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8',
                'reviews_count' => 12
            ],
            (object)[
                'id' => 2,
                'title' => 'Chicken Tikka Masala',
                'description' => 'Indian creamy curry...',
                'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641',
                'reviews_count' => 10
            ],
        ]);
    }

    private function getDummyCategories()
    {
        return collect([
            (object)['name' => 'Italian', 'slug' => 'italian'],
            (object)['name' => 'Indian', 'slug' => 'indian'],
        ]);
    }
}
