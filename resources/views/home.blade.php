<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShortURL SSR</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
<div class="w-full max-w-md p-6 bg-white rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Acortador de URLs (SSR)
    </h1>

    <form method="POST" action="{{ url('/shortener') }}" class="flex flex-col gap-4">
        @csrf
        <input
            type="url"
            name="url"
            placeholder="Pega tu URL aquí..."
            value="{{ old('url') }}"
            required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
        />

        <button
            type="submit"
            class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
        >
            Shorten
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

    @isset($shortUrl)
        <div class="mt-6 p-4 border rounded-lg bg-green-50 border-green-300 text-green-800">
            <p class="font-medium">¡Link acortado!</p>
            <a href="{{ $shortUrl }}" target="_blank" class="text-blue-600 hover:underline break-all">
                {{ $shortUrl }}
            </a>
        </div>
    @endisset
</div>
</body>
</html>
