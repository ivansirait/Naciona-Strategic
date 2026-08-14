<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Login - {{ config('app.name', 'Admin') }}</title>
    <link rel="icon" href="{{ asset('assets/admin/favicon.ico') }}">
    <link href="{{ asset('assets/admin/style.css') }}" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
    <div class="relative p-6 bg-white z-1 dark:bg-gray-900 sm:p-0">
        <div class="relative flex flex-col justify-center w-full h-screen dark:bg-gray-900 sm:p-0 lg:flex-row">
            <div class="flex flex-col flex-1 w-full lg:w-1/2">
                <div class="w-full max-w-md pt-10 mx-auto">
                    <a href="/" class="inline-flex items-center text-sm text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <svg class="stroke-current" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M12.7083 5L7.5 10.2083L12.7083 15.4167" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Back to Home
                    </a>
                </div>
                <div class="flex flex-col justify-center flex-1 w-full max-w-md mx-auto">
                    <div>
                        <div class="mb-5 sm:mb-8">
                            <h1 class="mb-2 font-semibold text-gray-800 text-title-sm dark:text-white/90 sm:text-title-md">Sign In</h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Enter your email and password to sign in!</p>
                        </div>

                        @if($errors->any())
                            <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-400">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('admin.login') }}" method="POST">
                            @csrf
                            <div class="space-y-5">
                                <div>
                                    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                        class="w-full rounded-lg border border-gray-300 bg-transparent py-3 px-5 text-sm text-gray-800 outline-none ring-0 transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:text-white/90 dark:focus:border-brand-500 {{ $errors->has('email') ? 'border-red-500' : '' }}" />
                                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password</label>
                                    <input type="password" id="password" name="password" required
                                        class="w-full rounded-lg border border-gray-300 bg-transparent py-3 px-5 text-sm text-gray-800 outline-none ring-0 transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:text-white/90 dark:focus:border-brand-500 {{ $errors->has('password') ? 'border-red-500' : '' }}" />
                                    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                                </div>

                                <div class="flex items-center justify-between">
                                    <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-400">
                                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-700" />
                                        Remember me
                                    </label>
                                </div>

                                <div>
                                    <button type="submit" class="flex w-full cursor-pointer items-center justify-center rounded-lg bg-brand-500 p-3 font-medium text-white transition hover:bg-brand-600">
                                        Sign In
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="hidden w-full p-6 lg:flex lg:w-1/2 lg:items-center lg:justify-center bg-brand-500 dark:bg-brand-600">
                <div class="max-w-md text-center">
                    <h2 class="mb-3 text-3xl font-bold text-white">Admin Panel</h2>
                    <p class="text-white/80 text-lg">{{ config('app.name', 'Web Smartnation Corp') }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
