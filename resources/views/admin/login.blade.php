@extends('layouts.app')

@section('title', 'Login Admin - Kedai Billiard')

@section('content')
<div class="flex-1 flex items-center justify-center px-6 py-16">
    <div style="max-width: 440px; padding: 36px 32px;" class="w-full mx-auto bg-billiard-card border border-zinc-800 rounded-2xl shadow-2xl">
        <div class="text-center" style="margin-bottom: 28px;">
            <span class="text-xs text-billiard-yellow uppercase tracking-widest font-medium">Area Pengelola</span>
            <h1 class="font-display text-3xl font-bold uppercase mt-1">LOGIN ADMIN</h1>
            <p class="text-zinc-400 text-xs mt-1.5">Masuk untuk memvalidasi pesanan dan mengelola status meja.</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs rounded-lg p-3 mb-5 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div style="margin-bottom: 18px;">
                <label class="block text-xs text-zinc-400 mb-2">Username</label>
                <input type="text" name="username" required placeholder="Masukkan username"
                       class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-billiard-yellow">
            </div>

            <div style="margin-bottom: 24px;">
                <label class="block text-xs text-zinc-400 mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-billiard-yellow">
            </div>

            <button type="submit"
                    class="w-full bg-billiard-yellow hover:bg-yellow-300 text-black font-semibold py-3 rounded-lg text-sm transition cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</div>
@endsection