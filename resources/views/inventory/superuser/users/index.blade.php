@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Kelola Users</h1>
                    <a href="{{ route('inventory.superuser.users.create') }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Tambah User</a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border p-3 text-left">Nama</th>
                                <th class="border p-3 text-left">Email</th>
                                <th class="border p-3 text-left">Role / Label</th>
                                @foreach(\App\Models\User::$allPermissions as $key => $label)
                                    <th class="border p-3 text-center text-xs leading-tight" style="min-width:80px">
                                        {{ $label }}
                                    </th>
                                @endforeach
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-3 font-medium">{{ $user->name }}</td>
                                    <td class="border p-3 text-gray-600">{{ $user->email }}</td>
                                    <td class="border p-3">
                                        <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">
                                            {{ $user->roleLabel() }}
                                        </span>
                                    </td>
                                    @foreach(\App\Models\User::$allPermissions as $key => $label)
                                        <td class="border p-3 text-center">
                                            @if($user->can($key))
                                                <span class="text-green-600 text-lg" title="Punya akses">✓</span>
                                            @else
                                                <span class="text-gray-300 text-lg" title="Tidak punya akses">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="border p-3 text-center space-x-1">
                                        <a href="{{ route('inventory.superuser.users.edit', $user) }}"
                                           class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600">Edit</a>
                                        @if(auth()->id() !== $user->id)
                                            <form method="POST" action="{{ route('inventory.superuser.users.destroy', $user) }}" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600"
                                                        onclick="return confirm('Hapus user {{ $user->name }}?')">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 4 + count(\App\Models\User::$allPermissions) }}" class="border p-3 text-center text-gray-500">
                                        Belum ada user
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
