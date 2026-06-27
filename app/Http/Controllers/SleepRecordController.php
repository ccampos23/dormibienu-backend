<?php

namespace App\Http\Controllers;

use App\Models\SleepRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SleepRecordController extends Controller
{
    /**
     * Get all sleep records for the authenticated user.
     */
    public function index(Request $request)
    {
        $records = $request->user()->sleepRecords()->orderBy('date', 'desc')->get();
        return response()->json($records);
    }

    /**
     * Store or update a sleep record.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'sleep_time' => 'required|integer',
            'wake_time' => 'required|integer',
            'duration_minutes' => 'required|integer',
            'quality' => 'required|string',
            'date' => 'required|string', // YYYY-MM-DD
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $record = $request->user()->sleepRecords()->updateOrCreate(
            ['id' => $request->id],
            [
                'sleep_time' => $request->sleep_time,
                'wake_time' => $request->wake_time,
                'duration_minutes' => $request->duration_minutes,
                'quality' => $request->quality,
                'date' => $request->date,
            ]
        );

        return response()->json($record, 201);
    }

    /**
     * Sync multiple sleep records (bulk sync).
     */
    public function sync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'records' => 'required|array',
            'records.*.id' => 'required|string',
            'records.*.sleep_time' => 'required|integer',
            'records.*.wake_time' => 'required|integer',
            'records.*.duration_minutes' => 'required|integer',
            'records.*.quality' => 'required|string',
            'records.*.date' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validación fallida.',
                'errors' => $validator->errors()
            ], 422);
        }

        $syncedIds = [];
        foreach ($request->records as $item) {
            $record = $request->user()->sleepRecords()->updateOrCreate(
                ['id' => $item['id']],
                [
                    'sleep_time' => $item['sleep_time'],
                    'wake_time' => $item['wake_time'],
                    'duration_minutes' => $item['duration_minutes'],
                    'quality' => $item['quality'],
                    'date' => $item['date'],
                ]
            );
            $syncedIds[] = $record->id;
        }

        return response()->json([
            'message' => 'Sincronización exitosa.',
            'synced_ids' => $syncedIds
        ]);
    }
}
