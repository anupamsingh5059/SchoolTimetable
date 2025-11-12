<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolTimetables;
class SchoolTimetableController extends Controller
{
    //


      /**
     * Display a listing of the timetables.
     */
    public function index()
    {
        $timetables = SchoolTimetables::orderBy('id', 'asc')->get();
        return view('timetable', compact('timetables'));
    }

    /**
     * Store or Update a timetable record.
     */
    public function save(Request $request)
    {
        $request->validate([
                 'day' => 'required|string|max:50',
                    'period_1' => 'required|string|max:50',
                'period_2' => 'required|string|max:50',
                'period_3' => 'required|string|max:50',
                'period_4' => 'required|string|max:50',
                'period_5' => 'required|string|max:50',
                'period_6' => 'required|string|max:50',
                'period_7' => 'required|string|max:50',
        ]);

        $timetable = SchoolTimetables::updateOrCreate(
            ['id' => $request->id],
            [
                'day' => $request->day,
                'period_1' => $request->period_1,
                'period_2' => $request->period_2,
                'period_3' => $request->period_3,
                'period_4' => $request->period_4,
                'period_5' => $request->period_5,
                'period_6' => $request->period_6,
                'period_7' => $request->period_7,
            ]
        );

        return response()->json([
            'message' => $request->id ? 'Timetable updated successfully!' : 'Timetable added successfully!',
            'data' => $timetable
        ]);
    }

    /**
     * Fetch a single timetable record for editing.
     */
    public function get($id)
    {
        $timetable = SchoolTimetables::findOrFail($id);
        return response()->json($timetable);
    }

    /**
     * Delete a timetable record.
     */
    public function delete($id)
    {
        $timetable = SchoolTimetables::findOrFail($id);
        $timetable->delete();

        return response()->json(['message' => 'Timetable deleted successfully!']);
    }
}
