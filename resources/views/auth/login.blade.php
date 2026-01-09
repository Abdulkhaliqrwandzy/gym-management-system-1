<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ar', 'ku']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.login') }} - {{ __('messages.app_name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', 'Noto Sans Arabic', sans-serif; }
        [dir="rtl"] .ml-2 { margin-left: 0; margin-right: 0.5rem; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-purple-900 to-indigo-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Language Switcher -->
        <div class="flex justify-center mb-4 space-x-2">
            <a href="{{ route('language.switch', 'en') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'en' ? 'bg-white text-indigo-600' : 'bg-indigo-700 text-white' }} text-sm">{{ __('messages.languages.en') }}</a>
            <a href="{{ route('language.switch', 'ar') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'ar' ? 'bg-white text-indigo-600' : 'bg-indigo-700 text-white' }} text-sm">{{ __('messages.languages.ar') }}</a>
            <a href="{{ route('language.switch', 'ku') }}" class="px-3 py-1 rounded {{ app()->getLocale() == 'ku' ? 'bg-white text-indigo-600' : 'bg-indigo-700 text-white' }} text-sm">{{ __('messages.languages.ku') }}</a>
        </div>

        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full mb-4">
                @php
                    $logoCandidates = [
                        'images/logo.png',
                        'images/logo.webp',
                        'images/logo.jpg',
                        'images/logo.jpeg',
                        'images/logo.svg',
                        'images/logo.ico',
                        'images/favicon.ico',
                        'favicon.ico',
                    ];

                    $logoRelPath = null;
                    foreach ($logoCandidates as $candidate) {
                        if (file_exists(public_path($candidate))) {
                            $logoRelPath = $candidate;
                            break;
                        }
                    }
                @endphp

                @if($logoRelPath)
                    <img
                        src="{{ asset($logoRelPath) }}?v={{ @filemtime(public_path($logoRelPath)) ?: time() }}"
                        alt="{{ __('messages.app_name') }}"
                        class="w-12 h-12 object-contain"
                    />
                @else
                    <img
                        src="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) ?: time() }}"
                        alt="{{ __('messages.app_name') }}"
                        class="w-12 h-12 object-contain"
                    />
                @endif
            </div>
            <h1 class="text-3xl font-bold text-white">{{ __('messages.welcome') }}!</h1>
            <p class="text-indigo-200 mt-2">{{ __('messages.login') }}</p>
        </div>

        <!-- Login Form -->
        <div class="bg-gray-900/80 border border-white/10 rounded-2xl shadow-2xl p-8">
            @if(session('status'))
                <div class="mb-4 p-4 bg-green-900/30 border border-green-900/40 text-green-200 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-900/30 border border-red-900/40 text-red-200 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-200 mb-2">{{ __('messages.user.email') }}</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-4 py-3 border border-gray-700 rounded-lg bg-gray-800 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                        placeholder="{{ __('messages.user.email') }}"
                    >
                </div>

                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-gray-200 mb-2">{{ __('messages.user.password') }}</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 border border-gray-700 rounded-lg bg-gray-800 text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 border-gray-700 rounded focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-300">{{ __('messages.auth.remember_me') }}</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-300 hover:text-indigo-200">
                        {{ __('messages.auth.forgot_password') }}
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full bg-indigo-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition transform hover:scale-[1.02]"
                >
                    {{ __('messages.login') }}
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-300">
                    {{ __('messages.auth.dont_have_account') }}
                    <a href="{{ route('register') }}" class="font-semibold text-indigo-300 hover:text-indigo-200">
                        {{ __('messages.register') }}
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-indigo-200 mt-8 text-sm">
            &copy; {{ date('Y') }} {{ __('messages.app_name') }}.
        </p>
    </div>
</body>
</html>
