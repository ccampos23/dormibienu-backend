<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AchievementController extends Controller
{
    /**
     * Get achievements for the authenticated user.
     */
    public function index(Request $request)
    {
        return response()->json($request->user()->achievements);
    }

    /**
     * Store or update an unlocked achievement.
     */
    public function unlock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'type' => 'required|string',
            'unlocked' => 'required|boolean',
            'unlocked_at' => 'nullable|integer',
            'points' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $achievement = $request->user()->achievements()->updateOrCreate(
            ['type' => $request->type],
            [
                'id' => $request->id,
                'unlocked' => $request->unlocked,
                'unlocked_at' => $request->unlocked_at,
                'points' => $request->points,
            ]
        );

        return response()->json($achievement, 201);
    }

    /**
     * Bulk sync achievements.
     */
    public function sync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'achievements' => 'required|array',
            'achievements.*.id' => 'required|string',
            'achievements.*.type' => 'required|string',
            'achievements.*.unlocked' => 'required|boolean',
            'achievements.*.unlocked_at' => 'nullable|integer',
            'achievements.*.points' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $syncedIds = [];
        foreach ($request->achievements as $item) {
            $achievement = $request->user()->achievements()->updateOrCreate(
                ['type' => $item['type']],
                [
                    'id' => $item['id'],
                    'unlocked' => $item['unlocked'],
                    'unlocked_at' => $item['unlocked_at'] ?? null,
                    'points' => $item['points'],
                ]
            );
            $syncedIds[] = $achievement->id;
        }

        return response()->json([
            'message' => 'Logros sincronizados.',
            'synced_ids' => $syncedIds
        ]);
    }
}
