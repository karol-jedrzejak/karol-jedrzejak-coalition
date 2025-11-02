
@extends('components.page')

@section('content')

<form class="" action="{{ route('projects.update',['project' => $project->id]) }}" method="post" enctype="multipart/form-data">
    <input name="_method" type="hidden" value="PUT">
    @csrf
    <div class="text-gray-900 dark:text-gray-100
        m-2 p-4 sm:p-6 rounded-2xl
        shadow-md dark:shadow-gray-950 
        bg-white dark:bg-gray-800 h-auto text-center">
        <div class="flex flex-row items-center justify-between pb-2">
            <div class="text-center p-1 font-bold">
                Edit project:
            </div>
            <div class="bg-red-500 p-1 ms-4 cursor-pointer rounded-md">
                <a href={{ route('projects.index') }}>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="p-2">
            <label for="name font-bold">Name :</label>

            <input
                class="border border-black rounded-md"
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $project->name) }}"
                required/>
        @error("name")
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        </div>
        <div class="text-center">
            <input type="submit" value="UPDATE" class="bg-yellow-300 rounded-md p-2 cursor-pointer"/>
        </div>
    </div>
</form>
@endsection

