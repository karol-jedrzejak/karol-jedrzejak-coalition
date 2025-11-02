<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use App\Models\Tasks;
use App\Http\Requests\CreateProjectRequest;
use App\Http\Requests\UpdateProjectRequest;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('projects.index', [
            'projects' => Projects::withCount('tasks')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.add',['project' => new Projects]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProjectRequest $request)
    {
        $request->validated();
        $data = $request->post();

        Projects::create($data);

        return redirect()->route('projects.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('projects.tasks.index',['project' => $id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('projects.edit',[
            'project' => Projects::find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, string $id)
    {
        $request->validated();
        $data = $request->post();
        $item = Projects::find($id);
        $item->update($data);

        return redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Projects::with('tasks')->find($id);

        foreach ($project->tasks as  $task) {
            $item = Tasks::find($task->id);
            $item->delete();
        }

        $project->delete();

        return redirect()->route('projects.index');
    }

    /**
     * Show the form for Remove the specified resource from storage.
     */
    public function del_confirmation(string $id)
    {
        return view('projects.destroy', [
            'project' => Projects::find($id),
        ]);
    }
}
