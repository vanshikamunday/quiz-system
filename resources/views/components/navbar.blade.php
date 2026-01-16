 <nav class="bg-white shadow-md px-4 py-3">
        <div class="flex justify-between items-center">
            <div class="text-2xl  text-gray-900  hover:text-red-600">Quiz System</div>
        <div class="space-x-6">
            <a class="text-grey-700 hover:text-blue-600 display-none" href="{{ route('admin.dashboard') }}">Dashboard</a>

            <a class="text-grey-700 hover:text-blue-600 display-none" href="{{ route('categories') }}">Categories</a>
            <a class="text-grey-700 hover:text-blue-600 display-none" href="">Quiz</a>
            <a class="text-grey-700 hover:text-blue-600 display-none" href="">Welcome {{$name }}</a>
            <a class="text-grey-700 hover:text-blue-600 display-none" href="{{ route('logout') }}">Logout</a>
        </div>
        </div>
    </nav>