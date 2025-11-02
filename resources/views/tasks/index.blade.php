
@extends('components.page')

@section('content')

    <div class="text-gray-900 dark:text-gray-100
        m-2 p-4 sm:p-6 rounded-2xl
        shadow-md dark:shadow-gray-950 
        bg-white dark:bg-gray-800 h-auto text-center flex flex-row items-center">
        <div>
            <div  class="font-bold text-lg">PROJECT INFO</div>
            <div>
                <span class="pe-1">Name:</span>
                <select name="select" id="project_select" class="border border-black rounded-md">
                    @foreach ($projects as $s_project)
                        <option 
                        @if($s_project->id == $project->id)
                            selected
                        @endif
                        value={{ $s_project->id }}>{{ $s_project->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="bg-red-500 p-1 ms-4 cursor-pointer rounded-md">
            <a href={{ route('projects.index') }}>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
            </a>
        </div>
    </div>

    <div>
        <div class="text-gray-900 dark:text-gray-100
        m-2 p-4 sm:p-6 rounded-2xl
        shadow-md dark:shadow-gray-950 
        bg-white dark:bg-gray-800 h-auto">
            <div class="text-center flex flex-row items-center justify-center">
                <div class="font-bold text-lg p-4 text-center">TASKS</div>
                <div  class="bg-green-300 rounded-md p-1 ms-4 cursor-pointer">
                    <a href={{ route('projects.tasks.create', ['project' => $project->id]) }}>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </a>
                </div>
            </div>
        @if(count($tasks) >0)
            <table id="tasks">
                <thead>
                    <tr>
                        <th>Priority</th>
                        <th>Name</th>
                        <th>Updated At</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($tasks as $task)
                    <tr class="py-1 border-t border-black" data-id="{{ $task->id }}" data-priority="{{ $task->priority }}">
                        <td>{{ $task->priority }}</td>
                        <td>{{ $task->name }}</td>
                        <td>{{ $task->updated_at }}</td>
                        <td class="flex flex-row m-1">
                            <a class="bg-green-300 rounded-md p-1 me-1 cursor-pointer" href={{ route('tasks.show',["task" => $task->id ]) }}>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </a>
                            <a class="bg-yellow-300 rounded-md p-1 me-1 cursor-pointer" href={{ route('tasks.edit',["task" => $task->id ]) }}>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 0 1-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 1 1-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 0 1 6.336-4.486l-3.276 3.276a3.004 3.004 0 0 0 2.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </a>
                            <a class="bg-red-300 rounded-md p-1 cursor-pointer" href={{ route('projects.tasks.del_confirmation',["task" => $task->id ]) }}>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center">No tasks found</div>
        @endif
        </div>
    </div>

    <script>
        document.getElementById('project_select').addEventListener('change', function() {
            const selectedValue = this.value;
            const currentUrl = window.location.pathname.split('/');
            currentUrl[2] = this.value;
            window.location.href = window.location.origin+currentUrl.join('/');
        });

        var reorder_url = {!! json_encode(route('projects.tasks.reorder'))!!};
        var csrf_token = {!! json_encode(csrf_token())!!};
    </script>
        @vite(['resources/js/reorder.js'])

@endsection

