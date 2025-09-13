@php
    $shortUrl = session('shortUrl');
    $qrCode = session('qrCode');
    $qrCodePng = base64_encode(session('qrCodePng') ?? '');
@endphp

    <!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('shortener.title') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 transition-colors duration-300">

<div class="w-full max-w-md p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-soft">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            🔗 {{ __('shortener.title') }}
        </h1>
        <button id="darkToggle" class="p-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 transition">
            🌙
        </button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('shortener') }}" class="flex flex-col gap-4">
        @csrf
        <input
            type="url"
            name="url"
            placeholder="{{ __('shortener.placeholder') }}"
            value="{{ old('url') }}"
            required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-brand dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 outline-none"
        />

        <button
            type="submit"
            class="w-full px-4 py-2 font-semibold text-white rounded-lg
               bg-gradient-to-r from-blue-500 to-indigo-600
               hover:from-blue-600 hover:to-indigo-700
               focus:ring-2 focus:ring-offset-2 focus:ring-blue-400
               transition-all duration-300
               shadow-md hover:shadow-lg
               dark:from-purple-500 dark:to-pink-600
               dark:hover:from-purple-600 dark:hover:to-pink-700
               dark:focus:ring-pink-400"
        >
            🚀 {{ __('shortener.button') }}
        </button>
    </form>

    <!-- Errors -->
    @if ($errors->any())
        <div class="mt-4 p-4 rounded-lg border shadow-sm
                bg-red-100 border-red-300 text-red-800
                dark:bg-red-900 dark:border-red-700 dark:text-red-200
                animate-slideUp">
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>❌ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Result -->
    @if($shortUrl && $qrCode)
        <div class="mt-6 p-5 rounded-xl border shadow-md
                bg-green-50 border-green-200 text-green-800
                dark:bg-green-900 dark:border-green-700 dark:text-green-200
                animate-fadeIn">
            <p class="font-medium text-lg">✅ {{ __('shortener.success') }}</p>

            <!-- Short URL + Copy -->
            <div class="flex items-center gap-2 mt-3">
                <a href="{{ $shortUrl }}" target="_blank"
                   class="text-brand font-semibold hover:underline break-all">
                    {{ $shortUrl }}
                </a>
                <button
                    type="button"
                    onclick="navigator.clipboard.writeText('{{ $shortUrl }}'); alert('✅ Copiado!');"
                    class="px-3 py-1 text-xs font-medium
                       bg-gradient-to-r from-blue-500 to-indigo-600
                       hover:from-blue-600 hover:to-indigo-700
                       dark:from-purple-500 dark:to-pink-600
                       dark:hover:from-purple-600 dark:hover:to-pink-700
                       text-white rounded-lg shadow-sm transition"
                >
                    📋 {{ __('shortener.copy') }}
                </button>
            </div>

            <!-- QR Code -->
            <div class="mt-5 flex justify-center">
                {!! $qrCode !!}
            </div>

            <!-- Download QR -->
            @isset($qrCodePng)
                <div class="mt-3 flex justify-center">
                    <a href="data:image/png;base64,{{ $qrCodePng }}" download="qr.png"
                       class="px-4 py-1.5 text-sm font-medium
                          bg-gray-700 hover:bg-gray-800
                          dark:bg-gray-600 dark:hover:bg-gray-700
                          text-white rounded-lg shadow-sm transition">
                        ⬇️ {{ __('shortener.download_qr') }}
                    </a>
                </div>
            @endisset

            <!-- Share Buttons -->
            <div class="mt-5 flex flex-wrap gap-2 justify-center text-sm">
                <a href="https://wa.me/?text={{ urlencode($shortUrl) }}"
                   target="_blank"
                   class="px-4 py-1.5 font-medium
                      bg-green-500 hover:bg-green-600
                      text-white rounded-lg shadow-sm transition">
                    💬 WhatsApp
                </a>
                <a href="https://t.me/share/url?url={{ urlencode($shortUrl) }}"
                   target="_blank"
                   class="px-4 py-1.5 font-medium
                      bg-blue-500 hover:bg-blue-600
                      text-white rounded-lg shadow-sm transition">
                    📢 Telegram
                </a>
            </div>
        </div>
    @endif

</div>

<script>
    // 🌙 Dark mode toggle
    const toggle = document.getElementById('darkToggle');
    const html = document.documentElement;

    toggle.addEventListener('click', () => {
        if (html.classList.contains('dark')) {
            html.classList.remove('dark');
            toggle.textContent = '🌙';
            localStorage.setItem('theme', 'light');
        } else {
            html.classList.add('dark');
            toggle.textContent = '☀️';
            localStorage.setItem('theme', 'dark');
        }
    });

    // Cargar preferencia guardada
    if (localStorage.getItem('theme') === 'dark') {
        html.classList.add('dark');
        toggle.textContent = '☀️';
    }
</script>
</body>
</html>
