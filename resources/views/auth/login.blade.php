<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Icon -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<div class="min-h-screen bg-cover bg-center flex items-center justify-center relative"
    style="background-image: url('{{ asset('images/bg-alfamart.png') }}')">

    <!-- Overlay hijau transparan -->
    <div class="absolute inset-0 bg-green-200/70"></div>

    <!-- Tombol back -->
    <div class="absolute top-5 left-5 z-20 text-4xl text-black cursor-pointer">
        ←
    </div>

    <!-- Form -->
    <div class="relative z-10 w-[430px]">

        <h1 class="text-5xl font-bold text-center text-green-900 mb-12">
            ALFAMART KASIR
        </h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username -->
            <div class="mb-6">
    <label class="block mb-3 text-black text-lg">
        Username / ID Karyawan
    </label>

    <div class="flex items-center bg-white rounded-2xl border border-black overflow-hidden">

        <!-- Icon -->
        <div class="px-5 text-2xl text-black">
            <i class="fa-regular fa-user"></i>
        </div>

        <!-- Input -->
        <input
            type="text"
            name="employee_id"
            placeholder="Masukkan NIK / ID Karyawan"
            value="{{ old('employee_id') }}"
            required
            autofocus
            class="w-full py-4 pr-5 text-lg outline-none border-none focus:ring-0 focus:outline-none"
        >
    </div>
</div>
            <!-- Password -->
<div class="mb-3">
    <label class="block mb-3 text-black text-lg">
        Password
    </label>

    <div class="flex items-center bg-white rounded-2xl border border-black overflow-hidden">

        <!-- Icon Lock -->
        <div class="px-5 text-2xl text-black">
            <i class="fa-solid fa-lock"></i>
        </div>

        <!-- Input -->
        <input
            id="password"
            type="password"
            name="password"
            placeholder="Password"
            class="w-full py-4 px-2 outline-none text-lg border-none focus:ring-0"
        >

        <!-- Eye Button -->
        <button
            type="button"
            onclick="togglePassword()"
            class="px-5 text-2xl text-black"
        >
            <i id="eyeIcon" class="fa-regular fa-eye-slash"></i>
        </button>

    </div>
</div>

            <!-- Forgot -->
            <div class="text-right mb-10">
                <a href="{{ route('password.request') }}"
                    class="text-blue-700 text-sm">
                    Forgot Password?
                </a>
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-green-400 hover:bg-green-500 py-4 rounded-full text-xl font-bold">
                LOGIN
            </button>

        </form>
    </div>
</div>

<script>
    function togglePassword() {

        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {

            password.type = 'text';

            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');

        } else {

            password.type = 'password';

            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        }
    }
</script>

</body>
</html>