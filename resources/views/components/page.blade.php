<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="min-h-screen bg-gray-100 flex flex-col justify-between">
    <div class="p-4 flex flex-col items-center">
      @yield('content')
    </div>
    <div class="bg-white italic text-gray-600 p-2 text-center border-t border-gray-500">
      This is a project created for Coalition Software Recruitment Process. Created by Karol Jędrzejak 2025.
    </div>
  </body>
</html>