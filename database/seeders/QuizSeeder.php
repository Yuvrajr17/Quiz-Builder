<?php

namespace Database\Seeders;

use App\Models\Choice;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
        ]);

        $quiz = Quiz::firstOrCreate([
            'title' => 'Sample Quiz: General Knowledge',
            'user_id' => $user->id,
        ], [
            'description' => 'Test your knowledge with this sample quiz.',
            'topic' => 'General',
            'difficulty' => 'easy',
            'time_limit' => 300,
            'is_public' => true,
        ]);

        $questions = [
            [
                'text' => 'What is the capital of France?',
                'points' => 1,
                'choices' => [
                    ['text' => 'London', 'correct' => false],
                    ['text' => 'Paris', 'correct' => true],
                    ['text' => 'Berlin', 'correct' => false],
                    ['text' => 'Madrid', 'correct' => false],
                ],
            ],
            [
                'text' => 'Which planet is known as the Red Planet?',
                'points' => 1,
                'choices' => [
                    ['text' => 'Venus', 'correct' => false],
                    ['text' => 'Mars', 'correct' => true],
                    ['text' => 'Jupiter', 'correct' => false],
                    ['text' => 'Saturn', 'correct' => false],
                ],
            ],
            [
                'text' => 'What is 2 + 2?',
                'points' => 1,
                'choices' => [
                    ['text' => '3', 'correct' => false],
                    ['text' => '4', 'correct' => true],
                    ['text' => '5', 'correct' => false],
                    ['text' => '6', 'correct' => false],
                ],
            ],
        ];

        foreach ($questions as $questionData) {
            $question = $quiz->questions()->create([
                'question_text' => $questionData['text'],
                'points' => $questionData['points'],
            ]);

            foreach ($questionData['choices'] as $choiceData) {
                $question->choices()->create([
                    'choice_text' => $choiceData['text'],
                    'is_correct' => $choiceData['correct'],
                ]);
            }
        }
    }
}