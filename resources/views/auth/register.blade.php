<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrace – Školní Technika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 font-sans antialiased min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <div class="bg-blue-600 p-6 text-white text-center">
            <h1 class="text-2xl font-bold tracking-tight">Školní Technika</h1>
            <p class="text-sm text-blue-100 mt-1">Registrace nového žáka / pedagoga</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="p-6 space-y-4">
            @csrf

            @if ($errors->any())
                <div class="p-3 bg-red-50 border border-red-300 text-red-700 rounded-lg text-sm">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Jméno a příjmení</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       placeholder="Jan Novák"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Školní e-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       placeholder="jan.novak@skola.cz"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Heslo (min. 6 znaků)</label>
                <input type="password" name="password" id="password" required
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Potvrzení hesla</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
                Vytvořit účet
            </button>

            <p class="text-center text-sm text-gray-600 pt-2">
                Už máte účet?
                <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Přihlásit se</a>
            </p>
        </form>
    </div>

</body>
</html>