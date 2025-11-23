@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Category</h1>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"class="w-full p-2 border rounded"
                style="border-color: {{ $errors->has('name') ? '#f56565' : '#D1D5DB' }};"required>
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="parent_id" class="block text-gray-700 font-bold mb-2">Parent Category</label>
            <select 
                name="parent_id" 
                id="parent_id"
                class="w-full p-2 border border-gray-300 rounded"
            >
                <option value="">None</option>
                @foreach($parents as $parent)
                    @if($parent->id !== $category->id)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Update Category</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded">Cancel</a>
        </div>
    </form>
@endsection