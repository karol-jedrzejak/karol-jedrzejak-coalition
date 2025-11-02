
@extends('components.page')

@section('content')

<form class="" action="{{ route('tasks.destroy', ['task' => $task->id ]) }}" method="post" enctype="multipart/form-data">
    <input name="_method" type="hidden" value="DELETE">
    @csrf
    <div class="text-gray-900 dark:text-gray-100
        m-2 p-4 sm:p-6 rounded-2xl
        shadow-md dark:shadow-gray-950 
        bg-white dark:bg-gray-800 h-auto">
        <div class="text-red-500 font-bold p-2 text-center">
            Are you sure you want to remove this Task ?
        </div>
        <div class="p-2">
            <div class="pb-4"><b>Project Name:</b> {{ $project->name }}</div>
            <div><b>Task Name:</b> {{ $task->name }}</div>
            <div><b>Task Priority:</b> {{ $task->priority }}</div>
            <div><b>Task Date:</b> {{ $task->updated_at }}</div>
        </div>
        <div class="py-4 text-center">
            <input type="submit" value="YES"  class="bg-green-300 rounded-md p-2 cursor-pointer"/>
            <a class="bg-red-300 rounded-md p-2 cursor-pointer" href={{ route('projects.tasks.index',['project'=>$project->id]) }}>NO</a>
        </div>
    </div>
</form>
@endsection

