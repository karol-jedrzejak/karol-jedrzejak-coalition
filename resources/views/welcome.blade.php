
@extends('components.page')

@section('content')

    <div class="text-gray-900 dark:text-gray-100
        m-2 p-4 sm:p-6 rounded-2xl
        shadow-md dark:shadow-gray-950 
        bg-white dark:bg-gray-800 h-auto text-center">
        <div class="font-bold p-2">This project was created by Karol Jędrzejak for Coalition Software Recruitment Process.</div>
        <div class="p-2">
            <a class="bg-green-300 rounded-md p-1 me-1 cursor-pointer" href={{ route('projects.index') }}>
                GO TO PROJECTS
            </a>
        </div>
    </div>

@endsection

