@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h2 class="text-2xl font-bold mb-4">Edit Recipe</h2>

    <form action="{{ route('recipes.update', $recipe->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-4">
            <label class="block font-semibold">Title</label>
            <input type="text" name="title" class="w-full border p-2 rounded"
                value="{{ old('title', $recipe->title) }}" required>
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="block font-semibold">Description</label>
            <textarea name="description" class="w-full border p-2 rounded" rows="4">{{ old('description', $recipe->description) }}</textarea>
        </div>

        {{-- Ingredients --}}
        <div class="mb-4">
            <label class="block font-semibold">Ingredients</label>
            <textarea name="ingredients" class="w-full border p-2 rounded" rows="4">{{ old('ingredients', $recipe->ingredients) }}</textarea>
        </div>

        {{-- Instructions --}}
        <div class="mb-4">
            <label class="block font-semibold">Instructions</label>
            <textarea name="instructions" class="w-full border p-2 rounded" rows="4">{{ old('instructions', $recipe->instructions) }}</textarea>
        </div>

        {{-- Category --}}
        <div class="mb-4">
            <label class="block font-semibold">Category</label>
            <select name="category_id" class="w-full border p-2 rounded">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" 
                        {{ $recipe->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Image --}}
        <div class="mb-4">
            <label class="block font-semibold">Image (Optional)</label>
            <input type="file" name="image">

            @if($recipe->image)
                <img src="{{ asset('uploads/recipes/' . $recipe->image) }}" 
                     class="w-32 mt-2 rounded shadow">
            @endif
        </div>

        <button class="bg-blue-600 text-white px-6 py-2 rounded">Update Recipe</button>

    </form>

</div>
@endsection
