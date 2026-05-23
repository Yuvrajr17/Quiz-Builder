<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $quizzes = Quiz::visible()
            ->filter($request->only(['topic', 'difficulty', 'search']))
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        $topics = Quiz::select('topic')->distinct()->pluck('topic');
        $difficulties = ['easy', 'medium', 'hard'];

        return view('quizzes.index', compact('quizzes', 'topics', 'difficulties'));
    }

    public function create()
    {
        $topics = ['General', 'Science', 'Technology', 'Math', 'History'];
        $difficulties = ['easy', 'medium', 'hard'];

        return view('quizzes.create', compact('topics', 'difficulties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'topic' => 'required|string|max:100',
            'difficulty' => 'required|string|in:easy,medium,hard',
            'time_limit' => 'nullable|integer|min:0',
            'is_public' => 'sometimes|boolean',
        ]);

        $quiz = Quiz::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'topic' => $validated['topic'],
            'difficulty' => $validated['difficulty'],
            'time_limit' => $validated['time_limit'] ?? 0,
            'is_public' => $validated['is_public'] ?? true,
        ]);

        return Redirect::route('quizzes.show', $quiz)->with('success', 'Quiz has been created successfully.');
    }

    public function show(Quiz $quiz)
    {
        return view('quizzes.show', compact('quiz'));
    }

    public function take(Quiz $quiz)
    {
        $quiz->load(['questions.choices']);

        return view('quizzes.take', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $answers = $request->input('answers', []);
        $quiz->load('questions.choices');

        $correctCount = 0;
        $score = 0;
        $timeUsed = max(0, (int) $request->input('time_used', 0));

        foreach ($quiz->questions as $question) {
            $selectedId = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;
            $choice = $question->choices->firstWhere('id', $selectedId);

            if ($choice && $choice->is_correct) {
                $correctCount++;
                $score += $question->points;
            }
        }

        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
            'correct_count' => $correctCount,
            'time_used' => $timeUsed,
            'completed_at' => now(),
        ]);

        return redirect()->route('quizzes.show', $quiz)->with('success', 'Quiz completed! Your score: ' . $score);
    }

    public function createQuestion(Quiz $quiz)
    {
        return view('quizzes.questions.create', compact('quiz'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:1000',
            'points' => 'required|integer|min:1|max:100',
            'choices' => 'required|array|min:2|max:4',
            'choices.*.text' => 'nullable|string|max:255',
            'correct_choice' => 'required|integer|min:0|max:3',
        ]);

        // Filter out empty choices
        $choices = array_filter($validated['choices'], function ($choice) {
            return !empty(trim($choice['text']));
        });

        if (count($choices) < 2) {
            return back()->withErrors(['choices' => 'At least 2 choices are required.']);
        }

        if (!isset($choices[$validated['correct_choice']])) {
            return back()->withErrors(['correct_choice' => 'The correct choice must be one of the provided choices.']);
        }

        $question = $quiz->questions()->create([
            'question_text' => $validated['question_text'],
            'points' => $validated['points'],
        ]);

        foreach ($choices as $index => $choiceData) {
            $question->choices()->create([
                'choice_text' => $choiceData['text'],
                'is_correct' => $index === $validated['correct_choice'],
            ]);
        }

        return Redirect::route('quizzes.show', $quiz)->with('success', 'Question added successfully.');
    }
}
