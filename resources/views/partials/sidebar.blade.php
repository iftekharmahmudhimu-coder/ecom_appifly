<aside class="fixed top-0 left-0 h-full w-64 bg-white shadow-md hidden md:block">
    <div class="p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Menu</h2>
        <ul class="space-y-2">
            <li>
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.menus.index') }}" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">
                    Menus
                </a>
            </li>
            <li>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">
                    Orders
                </a>
            </li>
            <li>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-100 text-gray-700">
                    Products
                </a>
            </li>
        </ul>
    </div>
</aside>
