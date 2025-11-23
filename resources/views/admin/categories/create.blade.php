@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Add Category</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
            <input type="text" name="name" id="name" class="w-full p-2 border border-gray-300 rounded" required>
        </div>
        <div class="mb-4">
            <label for="parent_id" class="block text-gray-700 font-bold mb-2">Parent Category</label>
            <select name="parent_id" id="parent_id" class="w-full p-2 border border-gray-300 rounded">
                <option value="">None</option>
                @foreach($parents as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Add Category</button>
    </form>
@endsection