<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — IT Operations Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 px-4 text-slate-100">
<div class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-8 shadow-xl">
    <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">IT</div>
        <h1 class="text-xl font-semibold text-white">IT Operations Portal</h1>
        <p class="mt-1 text-xs text-slate-400">Sign in with your internal IT account</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-rose-800 bg-rose-950/60 px-4 py-3 text-xs text-rose-200">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <div>
            <label for="username" class="block text-xs font-medium text-slate-300">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                   class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white placeholder-slate-400 focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label for="password" class="block text-xs font-medium text-slate-300">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white placeholder-slate-400 focus:border-indigo-500 focus:outline-none">
        </div>
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-xs text-slate-400">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-700 bg-slate-800 text-indigo-600">
                Remember me
            </label>
        </div>
        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none">
            Sign in
        </button>
    </form>
</div>
</body>
</html>
