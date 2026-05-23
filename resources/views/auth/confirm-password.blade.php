@extends('layouts.app')

@section('content')
    <div class="flex min-h-screen flex-col items-center bg-slate-50 pt-6 sm:justify-center sm:pt-0">
        <div class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg">
            <div class="mb-4 text-sm text-slate-600">
                {{ __('Please confirm your password before continuing.') }}
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input id="password" type="password" name="password" required autofocus class="mt-1 block w-full rounded-md border-slate-300 shadow-sm" />
                    @error('password')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-xs font-semibold text-white uppercase tracking-widest hover:bg-slate-800">
                        {{ __('Confirm') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection