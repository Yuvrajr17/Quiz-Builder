<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $quizId = $request->query('quiz');
        $attempts = QuizAttempt::with(['quiz.user'])
            ->when($quizId, fn ($query, $id) => $query->where('quiz_id', $id))
            ->orderByDesc('score')
            ->orderBy('time_used')
            ->limit(25)
            ->get();

        $quizzes = Quiz::visible()->orderBy('title')->get();

        return view('leaderboard.index', compact('attempts', 'quizzes', 'quizId'));
    }
}
