<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <div class="text-lg font-bold text-gray-800">
            {{ config('app.name', 'Disfo') }}
        </div>

        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="text-sm text-red-600 hover:underline"
                >
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
