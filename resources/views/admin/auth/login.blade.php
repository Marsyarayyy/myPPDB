<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex">

    <!-- LEFT SIDE (Branding) -->
    <div class="hidden md:flex w-1/2 bg-[#72BF78] items-center justify-center text-white">
        <div class="text-center px-10">
            <h1 class="text-4xl font-bold mb-4">PPDB Misbaahussuduur</h1>
            <p class="text-lg opacity-90">
                Sistem Penerimaan Peserta Didik Baru
            </p>
        </div>
    </div>

    <!-- RIGHT SIDE (Login Form) -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-gray-100">
        <form method="POST" action="{{ route('admin.login') }}"
              class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            @csrf

            <h2 class="text-2xl font-bold text-center mb-6 text-green-700">
                Login Admin
            </h2>

            @error('email')
                <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
                    {{ $message }}
                </div>
            @enderror

            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email"
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:ring-green-300"
                       value="{{ old('email') }}" required>
            </div>

            <div class="mb-6">
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:ring-green-300"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-[#72BF78] text-white py-2 rounded hover:bg-[#5fa566] transition">
                Login
            </button>
        </form>
    </div>

</body>
</html>
