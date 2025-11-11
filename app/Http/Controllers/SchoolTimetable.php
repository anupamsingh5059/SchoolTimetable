<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolTimetables;


class SchoolTimetableController extends Controller
{
    //

    public function index()
    {
         $timetables = SchoolTimetables::orderBy('day')->get();
        return view('timetable', compact('timetables'));
        // return view('timetable');
    }

    public function show($id)
    {
        $timetable = SchoolTimetables::findOrFail($id);
        return view('timetable.show', compact('timetable'));
    }
    public function create()
    {
        return view('timetable.create');
    }

   public function store(Request $request)
    {
        $request->validate([
            'day' => 'required|string|max:10',
        ]);

        SchoolTimetables::create($request->all());
        return response()->json(['success' => true, 'message' => 'Timetable added successfully!']);
    }

        public function get($id)
        {
            $timetable = Timetable::find($id);
            return response()->json($timetable);
        }

    public function delete($id)





}
