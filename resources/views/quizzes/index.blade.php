@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Available Quizzes</h1>
            <p class="mt-2 text-sm text-slate-600">Filter by topic or difficulty and start practicing.</p>
        </div>
        <a href="{{ route('quizzes.create') }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Create New Quiz</a>
    </div>

    <form method="GET" action="{{ route('quizzes.index') }}" class="mb-6 grid gap-4 sm:grid-cols-3">
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Topic</label>
            <select name="topic" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                <option value="">Any topic</option>
                @foreach($topics as $topic)
                    <option value="{{ $topic }}" @selected(request('topic') === $topic)>{{ $topic }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Difficulty</label>
            <select name="difficulty" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                <option value="">Any difficulty</option>
                @foreach($difficulties as $level)
                    <option value="{{ $level }}" @selected(request('difficulty') === $level)>{{ ucfirst($level) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Search</label>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search quiz title" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
        </div>
        <div class="sm:col-span-3">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Apply filters</button>
        </div>
    </form>

    @if($quizzes->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-700">No quizzes found. Create one to get started.</div>
    @else
        <div class="space-y-4">
            @foreach($quizzes as $quiz)
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-700">{{ $quiz->topic }}</span>
                            <h2 class="mt-3 text-2xl font-semibold text-slate-900">{{ $quiz->title }}</h2>
                            <p class="mt-2 text-sm text-slate-600">{{ $quiz->description ?? 'No quiz description available.' }}</p>
                        </div>
                        <div class="flex flex-col gap-3 text-right">
                            <span class="text-sm text-slate-500">Difficulty: {{ ucfirst($quiz->difficulty) }}</span>
                            <span class="text-sm text-slate-500">Questions: {{ $quiz->questions_count }}</span>
                            <a href="{{ route('quizzes.show', $quiz) }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">View Quiz</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">{{ $quizzes->withQueryString()->links() }}</div>
    @endif
@endsection
