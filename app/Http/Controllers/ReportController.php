<?php

namespace App\Http\Controllers;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Report::query();

        // Filtering by type
        if($request->has('type')) {
            $query->where('type', $request->type);
        }
 
        // Search
        if( $request->has('search')) {
            $query->where('title', 'like', '%' .$request->search . '%')
                    ->orWhere('summary', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->orderBy('publish_date', 'desc')->get());
    }

    public function reports() {

        $reports = Report::all();
       
        return view('reports.reports', compact('reports'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'type' => 'required|in:Annual Report,Research Paper,Case Study,Policy Brief,Advocacy Material,Training Module',
            'publish_date' => 'required|date',
            'file_url' => 'required|string',
            'author' => 'required|string|max:255'
        ]);

        $report = Report::create($request->all());
        return response()->json($report, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $report = Report::findOrFail($id);
        if($report) {
            return response()->json($report);  
        } {
            return response()->json(['message' => 'report not found'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);
        $report->update($request->all());
        return response()->json($report, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Report::findOrFail($id)->delete();
        return response()->json(['message' => 'Report Deleted Succesfully'], 200);
    }
}
