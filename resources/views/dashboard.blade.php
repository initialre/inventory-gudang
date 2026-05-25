@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold">Selamat Datang di Inventaris Barang!</h1>
                <p class="mt-4">Silahkan <a href="{{ route('register') }}" class="text-blue-500 hover:underline">daftar</a> atau <a href="{{ route('login') }}" class="text-blue-500 hover:underline">login</a>.</p>
            </div>
        </div>
    </div>
</div>
@endsection
