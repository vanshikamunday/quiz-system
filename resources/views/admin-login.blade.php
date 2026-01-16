<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>

<body class="bg-gray-200 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 shadow-lg max-w-sm w-full rounded-xl">
        <h2 class="text-2xl text-center text-gray-800 mb-6 font-bold">
            Admin Login
        </h2>

        <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
            @csrf
             @error('user')
                <span class="text-red-500 block text-center">{{ $message }}</span>
            @enderror

            <!-- Admin Name -->
            <div>
                <label class="block text-gray-600 mb-1">Admin Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name"
                    class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-400">
                @error('name')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-600 mb-1">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="Enter your password"
                        class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-400">
                    <i class="fa fa-eye absolute right-4 top-3 text-gray-500 cursor-pointer"
                        onclick="togglePassword()"></i>
                </div>
                @error('password')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full bg-blue-500 text-white font-bold rounded-xl py-2 hover:bg-blue-600 transition">
                Login
            </button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>

</body>

</html>
