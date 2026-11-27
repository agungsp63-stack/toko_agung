<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Toko Agung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Toko Agung</h1>
            <p class="text-gray-500 mt-1">Masuk untuk mengelola data barang</p>
        </div>

        {{-- Pesan sukses (mis. setelah logout) --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label for="email" class="text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="w-full border border-gray-300 p-2 mt-1 mb-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="nama@email.com" required autofocus autocomplete="email">

            <label for="password" class="text-sm font-medium text-gray-700">Password</label>
            <div class="relative mt-1 mb-4">
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 p-2 pr-20 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan password" required autocomplete="current-password">
                <button type="button" onclick="togglePassword()" id="toggleBtn"
                    class="absolute inset-y-0 right-0 px-3 text-sm text-blue-600 hover:text-blue-800">
                    Lihat
                </button>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600 mb-6">
                <input type="checkbox" name="remember" class="rounded border-gray-300">
                Ingat saya
            </label>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium">
                Masuk
            </button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.getElementById('toggleBtn');
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.textContent = hidden ? 'Sembunyikan' : 'Lihat';
        }
    </script>
</body>
</html>
