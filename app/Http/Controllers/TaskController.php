<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Projects;
use App\Models\Tasks;

use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        return view('tasks.index', [
            'project' => Projects::find($id),
            'projects' => Projects::withCount('tasks')->get(),
            'tasks' => Tasks::where('projects_id',$id)->orderBy('priority','asc')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        return view('tasks.add',[
            'project' => Projects::find($id),
            'task' => new Tasks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTaskRequest $request)
    {
        $request->validated();
        $data = $request->post();

        Tasks::create($data);

        return redirect()->route('projects.tasks.index',['project' => $data['projects_id']]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Tasks::find($id);
        return view('tasks.show', [
            'task' => $task,
            'project' => Projects::find($task->projects_id),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Tasks::find($id);
        return view('tasks.edit', [
            'task' => $task,
            'project' => Projects::find($task->projects_id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, string $id)
    {
        $request->validated();
        $data = $request->post();
        $item = Tasks::find($id);
        $item->update($data);
        
        return redirect()->route('projects.tasks.index',['project' => $item->projects_id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Tasks::find($id);
        $projects_id = $item->projects_id;
        $item->delete();

        return redirect()->route('projects.tasks.index',['project' => $projects_id]);
    }

    /**
     * Show the form for Remove the specified resource from storage.
     */
    public function del_confirmation(string $id)
    {
        $task = Tasks::find($id);
        return view('tasks.destroy', [
            'task' => $task,
            'project' => Projects::find($task->projects_id),
        ]);
    }

    /**
     * Show the form for Remove the specified resource from storage.
     */
    public function reorder(Request $request)
    {
        $new_order = $request->post();

        $item = Tasks::find($new_order['id']);
        $data = [];
        $data['priority'] = $new_order['priority'];
        $item->update($data);
        
        return $new_order;
    }
}
