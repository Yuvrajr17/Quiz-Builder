@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Leaderboard</h1>
            <p class="mt-2 text-sm text-slate-600">Top quiz results by score and completion time.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('leaderboard.index') }}" class="mb-6 grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Filter by quiz</label>
            <select name="quiz" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                <option value="">All quizzes</option>
                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}" @selected($quizId == $quiz->id)>{{ $quiz->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Refresh</button>
        </div>
    </form>

    @if($attempts->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-700">No attempts found yet.</div>
    @else
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-800">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Rank</th>
                        <th class="px-6 py-4 font-semibold">Quiz</th>
                        <th class="px-6 py-4 font-semibold">Score</th>
                        <th class="px-6 py-4 font-semibold">Time Used</th>
                        <th class="px-6 py-4 font-semibold">Taken</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @foreach($attempts as $index => $attempt)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">{{ $attempt->quiz->title }}</td>
                            <td class="px-6 py-4">{{ $attempt->score }}</td>
                            <td class="px-6 py-4">{{ $attempt->time_used }}s</td>
                            <td class="px-6 py-4">{{ $attempt->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
