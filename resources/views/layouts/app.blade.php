<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Builder</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="bg-white border-b border-slate-200 shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="text-xl font-semibold text-slate-900">Quiz Builder</a>
            <nav class="flex items-center gap-3 text-sm text-slate-700">
                <a href="{{ route('home') }}" class="hover:text-slate-900">Home</a>
                @auth
                    <a href="{{ route('quizzes.create') }}" class="hover:text-slate-900">Create Quiz</a>
                    <a href="{{ route('leaderboard.index') }}" class="hover:text-slate-900">Leaderboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-slate-900">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-slate-900">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-slate-900">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
