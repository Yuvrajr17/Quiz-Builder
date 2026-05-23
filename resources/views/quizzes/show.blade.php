@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">{{ $quiz->title }}</h1>
            <p class="mt-2 text-sm text-slate-600">{{ $quiz->description ?? 'No description provided yet.' }}</p>
        </div>
        <a href="{{ route('quizzes.take', $quiz) }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Take this quiz</a>
        <a href="{{ route('quizzes.questions.create', $quiz) }}" class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Add Question</a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Quiz details</h2>
            <dl class="mt-4 space-y-3 text-sm text-slate-600">
                <div><dt class="font-semibold text-slate-800">Topic</dt><dd>{{ $quiz->topic }}</dd></div>
                <div><dt class="font-semibold text-slate-800">Difficulty</dt><dd>{{ ucfirst($quiz->difficulty) }}</dd></div>
                <div><dt class="font-semibold text-slate-800">Timer</dt><dd>{{ $quiz->time_limit > 0 ? $quiz->time_limit . ' seconds' : 'No timer' }}</dd></div>
                <div><dt class="font-semibold text-slate-800">Public</dt><dd>{{ $quiz->is_public ? 'Yes' : 'No' }}</dd></div>
            </dl>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Quiz actions</h2>
            <p class="mt-4 text-sm text-slate-600">Share the quiz by sending this page URL to other learners. Any public quiz can be filtered and found by topic and difficulty.</p>
        </div>
    </div>
@endsection
