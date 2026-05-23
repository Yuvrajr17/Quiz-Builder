@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-semibold text-slate-900">Log in</h1>
            <p class="mt-2 text-sm text-slate-600">Sign in to your account to create and take quizzes.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-slate-900" />
                    <label class="text-sm text-slate-700">Remember me</label>
                </div>

                <div>
                    <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">Log in</button>
                </div>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account? <a href="{{ route('register') }}" class="font-medium text-slate-900 hover:underline">Register</a>
            </p>
        </div>
    </div>
@endsection