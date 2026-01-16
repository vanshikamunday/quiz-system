<!DOCTYPE html>
<html lang="en">
<head>
    <title> Admin Category Page</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
   <x-navbar name={{$name}}></x-navbar>
   <div class="bg-gray-100 flex items-center justify-center p-20">
       <div class="bg-white p-8 shadow-lg max-w-sm w-full rounded-xl">
           <h2 class="text-2xl text-center text-gray-800 mb-6 font-bold">
               Add Category
        </h2> 
        <form action="{{ route('addcategory') }}" method="POST" class="space-y-4">
            @csrf
             @error('user')
                <span class="text-red-500 block text-center">{{ $message }}</span>
            @enderror

            <!-- Admin Name -->
            <div>
                <label class="block text-gray-600 mb-1">Category Name</label>
                <input type="text" name="category" value="{{ old('name') }}" placeholder="Enter your category name"
                    class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-400">
                @error('category')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <!-- Button -->
            <button type="submit"
                class="w-full bg-blue-500 text-white font-bold rounded-xl py-2 hover:bg-blue-600 transition">
                Add 
            </button>
        </form>
    </div>
</div>
</body>
</html>