<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Score;

class GameController extends Controller
{
    public function index()
    {
        return view('game');
    }

    public function generateQuestion()
    {
        $operations = ['+', '-', '*', '/'];
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $op = $operations[array_rand($operations)];

        // Ensure no division by zero
        if ($op === '/' && $num2 == 0) $num2 = 1;

        $question = "$num1 $op $num2";
        $answer = match ($op) {
            '+' => $num1 + $num2,
            '-' => $num1 - $num2,
            '*' => $num1 * $num2,
            '/' => round($num1 / $num2, 2),
        };

        return response()->json([
            'question' => $question,
            'answer' => $answer
        ]);
    }

    public function saveScore(Request $request)
    {
        $score = new Score();
        $score->player_name = $request->player_name;
        $score->score = $request->score;
        $score->save();

        return response()->json(['message' => 'Score saved successfully!']);
    }
}
