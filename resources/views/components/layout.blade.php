<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,
       maximum-scale=1.0 , minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PIXEL-POSITIONS</title>
    @vite(['resources/js/app.js','resources/css/app.css'])
</head>
<body class="bg-black text-white pb-6">

<div class="px-10">
    <nav class="flex justify-between items-center py-4 border-b border-white/12 ">

                <img style="width:90px;height:90px" class="rounded-lg"
                     src="{{Illuminate\Support\Facades\Vite::asset('resources/images/cc.jpg')}}">
        <div class="space-x-6  font-bold">
            <a href="#">Jobs</a>
            <a href="">Careers</a>
            <a href="">Salaries</a>
            <a href="">Companies</a>
        </div>

        @auth
            <div class="flex space-x-5 font-bold">
                <a href="/create-job" class="text-lg">Post a Job</a>

                <form method="POST" action="/logout">
                    @csrf
                    @method('DELETE')
                    <button class="text-lg">Log Out</button>
                </form>
            </div>
        @endauth
        @guest
            <div class="space-x-6  font-bold">
                <a href="/register">Sign In</a>
                <a href="/login">Log In</a>
            </div>

        @endguest



    </nav>

    <main class="mt-10 max-w-[986px]"> {{$slot}} </main>
</div>

</body>
</html>
