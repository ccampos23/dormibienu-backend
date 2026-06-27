<?php

namespace App\Http\Controllers;

use App\Models\StreakData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StreakController extends Controller
{
    /**
     * Get the streak data of the authenticated user.
     */
    public function show(Request $request)
    {
        $streak = $request->user()->streakData;

        if (!$streak) {
            return response()->json([
                'user_id' => $request->user()->id,
                'current_streak' => 0,
                'max_streak' => 0,
                'last_updated_date' => date('Y-m-d'),
            ]);
        }

        return response()->json($streak);
    }

    /**
     * Store or update streak data.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_streak' => 'required|integer',
            'max_streak' => 'required|integer',
            'last_updated_date' => 'required|string', // YYYY-MM-DD
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $streak = $request->user()->streakData()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'current_streak' => $request->current_streak,
                'max_streak' => $request->max_streak,
                'last_updated_date' => $request->last_updated_date,
            ]
        );

        return response()->json($streak, 201);
    }
}
