<?php

namespace App\Http\Controllers;

use App\Models\WeeklyGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WeeklyGoalController extends Controller
{
    /**
     * Get the current active sleep goal.
     */
    public function current(Request $request)
    {
        $isoWeek = $request->query('iso_week');
        $isoYear = $request->query('iso_year');

        if (!$isoWeek || !$isoYear) {
            $now = new \DateTime();
            $isoWeek = (int)$now->format('W');
            $isoYear = (int)$now->format('o'); // ISO-8601 year number
        }

        $goal = $request->user()->weeklyGoals()
            ->where('iso_week', $isoWeek)
            ->where('iso_year', $isoYear)
            ->first();

        return response()->json($goal);
    }

    /**
     * Save or update a sleep goal.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'iso_week' => 'required|integer',
            'iso_year' => 'required|integer',
            'min_hours' => 'required|numeric',
            'required_days' => 'required|integer',
            'bedtime_limit_millis' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $goal = $request->user()->weeklyGoals()->updateOrCreate(
            [
                'iso_week' => $request->iso_week,
                'iso_year' => $request->iso_year
            ],
            [
                'id' => $request->id,
                'min_hours' => $request->min_hours,
                'required_days' => $request->required_days,
                'bedtime_limit_millis' => $request->bedtime_limit_millis,
            ]
        );

        return response()->json($goal, 201);
    }

    /**
     * Bulk sync sleep goals.
     */
    public function sync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'goals' => 'required|array',
            'goals.*.id' => 'required|string',
            'goals.*.iso_week' => 'required|integer',
            'goals.*.iso_year' => 'required|integer',
            'goals.*.min_hours' => 'required|numeric',
            'goals.*.required_days' => 'required|integer',
            'goals.*.bedtime_limit_millis' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $syncedIds = [];
        foreach ($request->goals as $item) {
            $goal = $request->user()->weeklyGoals()->updateOrCreate(
                [
                    'iso_week' => $item['iso_week'],
                    'iso_year' => $item['iso_year']
                ],
                [
                    'id' => $item['id'],
                    'min_hours' => $item['min_hours'],
                    'required_days' => $item['required_days'],
                    'bedtime_limit_millis' => $item['bedtime_limit_millis'],
                ]
            );
            $syncedIds[] = $goal->id;
        }

        return response()->json([
            'message' => 'Metas sincronizadas.',
            'synced_ids' => $syncedIds
        ]);
    }
}
