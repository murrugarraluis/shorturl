@php
    $shortUrl = session('shortUrl');
    $qrCode = session('qrCode');
    $qrCodePng = base64_encode(session('qrCodePng') ?? '');
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('shortener.title') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
<div class="w-full max-w-md p-6 bg-white rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
        {{ __('shortener.title') }}
    </h1>

    <form method="POST" action="{{ route('shortener') }}" class="flex flex-col gap-4">
        @csrf
        <input
            type="url"
            name="url"
            placeholder="{{ __('shortener.placeholder') }}"
            value="{{ old('url') }}"
            required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
        />

        <button
            type="submit"
            class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
        >
            {{ __('shortener.button') }}
        </button>
    </form>

    @if ($errors->any())
        <div class="mt-4 p-3 rounded bg-red-50 border border-red-300 text-red-700">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($shortUrl && $qrCode)
        <div class="mt-6 p-4 border rounded-lg bg-green-50 border-green-300 text-green-800">
            <p class="font-medium">{{ __('shortener.success') }}</p>

            <!-- Link + botón copiar -->
            <div class="flex items-center gap-2 mt-2">
                <a href="{{ $shortUrl }}" target="_blank"
                   class="text-blue-600 hover:underline break-all">
                    {{ $shortUrl }}
                </a>
                <button
                    type="button"
                    onclick="navigator.clipboard.writeText('{{ $shortUrl }}'); alert('✅ Copiado!');"
                    class="px-2 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                >
                    📋 {{ __('shortener.copy') ?? 'Copiar' }}
                </button>
            </div>

            <!-- QR -->
            <div class="mt-4 flex justify-center">
                {!! $qrCode !!}
            </div>

            <!-- Descargar QR -->
            @isset($qrCodePng)
                <div class="mt-2 flex justify-center">
                    <a href="data:image/png;base64,{{ $qrCodePng }}" download="qr.png"
                       class="px-3 py-1 text-sm bg-gray-700 text-white rounded hover:bg-gray-800 transition">
                        ⬇️ {{ __('shortener.download_qr') ?? 'Descargar QR' }}
                    </a>
                </div>
            @endisset

            <!-- Compartir -->
            <div class="mt-4 flex flex-wrap gap-2 justify-center text-sm">
                <a href="https://wa.me/?text={{ urlencode($shortUrl) }}"
                   target="_blank"
                   class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600">
                    WhatsApp
                </a>
                <a href="https://t.me/share/url?url={{ urlencode($shortUrl) }}"
                   target="_blank"
                   class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Telegram
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode($shortUrl) }}&text={{ urlencode(__('shortener.success')) }}"
                   target="_blank"
                   class="px-3 py-1 bg-sky-500 text-white rounded hover:bg-sky-600">
                    X / Twitter
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shortUrl) }}"
                   target="_blank"
                   class="px-3 py-1 bg-blue-700 text-white rounded hover:bg-blue-800">
                    Facebook
                </a>
            </div>
        </div>
    @endif

</div>
</body>
</html>
