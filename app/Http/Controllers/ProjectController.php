<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Yajra\DataTables\DataTables;

class ProjectController extends Controller
{
    public function list()
    {
        return view('project.list');
    }

    public function data(Request $request)
    {
        return DataTables::of(Project::query())->toJson();
    }

    public function show($id)
    {
        return Project::findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3|unique:projects,name',
            'status' => 'required',
        ]);

        $project = Project::create($validated);

        return response()->json($project);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:3|unique:projects,name,'.$id,
            'status' => 'required',
        ]);

        $project = Project::find($id);
        if($project==null){
            abort(404);
        }

        $project->update($validated);

        return response()->json($project);
    }


    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return response()->json(true);
    }

}
