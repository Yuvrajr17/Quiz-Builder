@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-semibold text-slate-900">Add Question to {{ $quiz->title }}</h1>
        <p class="mt-2 text-sm text-slate-600">Create a multiple-choice question with up to 4 choices.</p>
    </div>

    <form method="POST" action="{{ route('quizzes.questions.store', $quiz) }}" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Question Text</label>
            <textarea name="question_text" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900">{{ old('question_text') }}</textarea>
            @error('question_text')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Points</label>
            <input type="number" name="points" value="{{ old('points', 1) }}" min="1" max="100" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
            @error('points')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Choices</label>
            <div id="choices-container" class="space-y-3">
                @for($i = 0; $i < 4; $i++)
                    <div class="flex items-center gap-3">
                        <input type="text" name="choices[{{ $i }}][text]" value="{{ old('choices.' . $i . '.text') }}" placeholder="Choice {{ $i + 1 }}" {{ $i < 2 ? 'required' : '' }} class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900" />
                        <label class="flex items-center gap-2">
                            <input type="radio" name="correct_choice" value="{{ $i }}" @checked(old('correct_choice') == $i) class="h-4 w-4 text-slate-900" />
                            Correct
                        </label>
                    </div>
                @endfor
            </div>
            @error('choices')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            @error('correct_choice')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('quizzes.show', $quiz) }}" class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Back to quiz</a>
            <button type="submit" class="inline-flex items-center rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Add Question</button>
        </div>
    </form>
@endsection