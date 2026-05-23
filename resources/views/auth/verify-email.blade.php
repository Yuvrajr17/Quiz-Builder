@extends('layouts.app')

@section('content')
    <div class="flex min-h-screen flex-col items-center bg-slate-50 pt-6 sm:justify-center sm:pt-0">
        <div class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg">
            <div class="mb-4 text-sm text-slate-600">
                {{ __('Before proceeding, please check your email for a verification link.') }}
                {{ __('If you did not receive the email, we will gladly send you another.') }}
            </div>

            @if (session('resent'))
                <div class="mb-4 text-sm font-medium text-green-600">
                    {{ __('A fresh verification link has been sent to your email address.') }}
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="inline">
                @csrf

                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-xs font-semibold text-white uppercase tracking-widest hover:bg-slate-800">
                    {{ __('Resend Verification Email') }}
                </button>
            </form>
        </div>
    </div>
@endsection