@extends('layouts.app')

@section('content')
    <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-3xl font-semibold text-slate-900">Quiz Results</h1>
        <p class="mt-3 text-sm text-slate-600">You completed <strong>{{ $quiz->title }}</strong>.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-wide text-slate-500">Score</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $attempt->score }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-wide text-slate-500">Correct Answers</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $attempt->correct_count }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-wide text-slate-500">Time Used</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $attempt->time_used }}s</p>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('quizzes.index') }}" class="rounded-lg border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">Back to quizzes</a>
            <a href="{{ route('leaderboard.index') }}" class="rounded-lg bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">View leaderboard</a>
        </div>
    </div>
@endsection
