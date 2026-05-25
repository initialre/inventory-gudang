@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-1">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold mb-1">Profile</h1>
                        <p class="text-sm text-gray-500 mb-6">Informasi akun pengguna.</p>

                        <div class="space-y-3">
                            <div>
                                <div class="text-xs uppercase text-gray-500">Nama</div>
                                <div class="font-semibold text-gray-900">{{ $user->name }}</div>
                            </div>
                            <div>
                                <div class="text-xs uppercase text-gray-500">Email</div>
                                <div class="font-semibold text-gray-900">{{ $user->email }}</div>
                            </div>
                            <div>
                                <div class="text-xs uppercase text-gray-500">Role</div>
                                <div class="font-semibold text-gray-900">{{ $user->roleLabel() }}</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
