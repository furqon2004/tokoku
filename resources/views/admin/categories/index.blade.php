@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Category List</h1>
    <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-4 flex gap-2">
        <input type="text"name="q"value="{{ request('q') }}"placeholder="Cari kategori..." class="p-2 border rounded w-full"/>
        <button class="px-4 py-2 bg-purple-600 text-white rounded">Cari</button>
        @if(request('q'))
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-purple-500 text-white rounded">Add Category</a>

    <table class="w-full mt-4 bg-white shadow rounded">
        <thead>
            <tr class="border-b">
                <th class="p-2">Name</th>
                <th class="p-2">Parent</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $c)
                <tr class="border-b">
                    <td class="p-2">{{ $c->name }}</td>
                    <td class="p-2">{{ $c->parent?->name ?? '-' }}</td>
                    <td class="p-2 flex gap-2">
                        <a class="text-purple-500" href="{{ route('admin.categories.edit', $c->id) }}">Edit | </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c->id) }}">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete?')"> Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
@endsection