
@extends('components.page')

@section('content')

<form class="" action="{{ route('projects.tasks.store',['project'=>$project->id]) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="text-gray-900 dark:text-gray-100
        m-2 p-4 sm:p-6 rounded-2xl
        shadow-md dark:shadow-gray-950 
        bg-white dark:bg-gray-800 h-auto text-center">
        <div class="flex flex-row items-center justify-between pb-2">
            <div class="text-center p-1 font-bold">
                Add new Task to Project:
            </div>
            <div class="bg-red-500 p-1 ms-4 cursor-pointer rounded-md">
                <a href={{ route('projects.tasks.index',['project'=>$project->id]) }}>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="p-2">
            <div class="pb-4"><b>Project Name:</b> {{ $project->name }}</div>
        </div>

        {{-- Project ID --}}
        <input
                type="hidden"
                id="projects_id"
                name="projects_id"
                value="{{ $project->id }}"/>

        {{-- Name --}}
        <div class="p-2">
            <label for="name font-bold">Name :</label>

            <input
                class="border border-black rounded-md"
                type="text"
                id="name"
                name="name"
                required
                value="{{ $task->name }}"/>
        @error("name")
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        </div>

        {{-- Priority --}}
        <div class="p-2">
            <label for="name font-bold">Priority :</label>

            <input
                class="border border-black rounded-md"
                type="number"
                id="priority"
                name="priority"
                value="{{ $task->priority }}"
                min="1"
                max="10"
                required/>
        @error("priority")
            <div class="text-red-500">{{ $message }}</div>
        @enderror

        </div>
        <div class="text-center">
            <input type="submit" value="ADD" class="bg-green-300 rounded-md p-2 cursor-pointer"/>
        </div>
    </div>
</form>
@endsection

