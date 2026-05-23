@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-semibold text-slate-900">Create a new quiz</h1>
        <p class="mt-2 text-sm text-slate-600">Enter quiz details and publish it for other users to take.</p>
    </div>

    <form method="POST" action="{{ route('quizzes.store') }}" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Title</label>
            <input name="title" value="{{ old('title') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Description</label>
            <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900">{{ old('description') }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Topic</label>
                <select name="topic" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                    @foreach($topics as $topic)
                        <option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>
                    @endforeach
                </select>
                @error('topic')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Difficulty</label>
                <select name="difficulty" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                    @foreach($difficulties as $level)
                        <option value="{{ $level }}" @selected(old('difficulty') === $level)>{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
                @error('difficulty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Timer (seconds)</label>
                <input type="number" name="time_limit" value="{{ old('time_limit', 0) }}" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
                @error('time_limit')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-3 pt-6">
                <input type="hidden" name="is_public" value="0" />
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_public" value="1" checked class="h-4 w-4 rounded border-slate-300 text-slate-900" />
                    Public quiz
                </label>
            </div>
        </div>

        <div>
            <button type="submit" class="inline-flex items-center rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Create quiz</button>
        </div>
    </form>
@endsection
