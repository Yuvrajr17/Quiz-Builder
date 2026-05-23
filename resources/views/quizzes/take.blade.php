@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-4xl font-bold text-slate-900 tracking-tight">{{ $quiz->title }}</h1>
                <p class="mt-2 text-base text-slate-600">Complete the quiz before the timer ends.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-block rounded-full bg-slate-200 px-4 py-2 text-base font-semibold text-slate-800 shadow-sm">
                    <svg class="inline-block w-5 h-5 mr-1 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/><path d="M12 6v6l4 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Timer: <span id="timer">{{ $quiz->time_limit > 0 ? $quiz->time_limit : 'No limit' }}</span>
                </span>
            </div>
        </div>
    </div>

    @if($quiz->questions->isEmpty())
        <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 text-slate-700">
            This quiz does not have questions yet. Add questions in the admin area or seed some sample content.
        </div>
    @else
        <form method="POST" action="{{ route('quizzes.submit', $quiz) }}" id="quiz-form" class="space-y-8 rounded-3xl border border-slate-200 bg-white p-8 shadow-lg" data-time-limit="{{ $quiz->time_limit }}">
            @csrf
            <input type="hidden" name="time_used" id="time_used" value="0" />

            @foreach($quiz->questions as $question)
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <h2 class="text-xl font-semibold text-slate-900">Question {{ $loop->iteration }}</h2>
                        <span class="rounded-full bg-indigo-100 px-4 py-1 text-xs font-bold uppercase tracking-wide text-indigo-700">{{ $question->points }} pts</span>
                    </div>
                    <p class="mb-4 text-base text-slate-700">{{ $question->question_text }}</p>
                    <div class="mt-2 grid gap-3 sm:grid-cols-2">
                        @foreach($question->choices as $choice)
                            <label class="flex items-center gap-2 cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 text-base text-slate-800 transition hover:border-indigo-400 hover:bg-indigo-50">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choice->id }}" class="accent-indigo-600 w-5 h-5" />
                                <span>{{ $choice->choice_text }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex items-center justify-between gap-4 mt-8">
                <a href="{{ route('quizzes.show', $quiz) }}" class="inline-flex items-center rounded-lg border border-slate-300 px-5 py-2 text-base font-medium text-slate-700 hover:bg-slate-100 transition">Back to quiz</a>
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-7 py-3 text-base font-bold text-white shadow hover:bg-indigo-700 transition">Submit answers</button>
            </div>
        </form>
    @endif

    <script>
        const timeLimit = parseInt(document.getElementById('quiz-form').dataset.timeLimit) || 0;
        const timerElement = document.getElementById('timer');
        const timeUsedInput = document.getElementById('time_used');
        const quizForm = document.getElementById('quiz-form');

        if (timeLimit > 0 && timerElement && quizForm) {
            let seconds = timeLimit;
            const intervalId = setInterval(() => {
                seconds -= 1;
                timerElement.textContent = seconds;
                timeUsedInput.value = timeLimit - seconds;

                if (seconds <= 0) {
                    clearInterval(intervalId);
                    quizForm.submit();
                }
            }, 1000);
        }
    </script>
@endsection
