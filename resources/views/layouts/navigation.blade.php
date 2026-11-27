<nav x-data="{ open: false }" class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">

        <!-- Left -->
        <div class="flex items-center gap-8">
            <a href="{{ route('dashboard') }}">
                <x-application-logo class="h-9 w-auto text-gray-800" />
            </a>

            <div class="hidden sm:flex gap-6">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-nav-link>

                <x-nav-link :href="route('calendar')" :active="request()->routeIs('calendar')">
                    Calendar
                </x-nav-link>

                <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                    Categories
                </x-nav-link>
            </div>
        </div>

        <!-- Right (Desktop) -->
        <div class="hidden sm:flex items-center">
            @auth
                <x-dropdown align="right">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 text-sm font-medium text-gray-700">
                            {{ Auth::user()->name }}
                            ▼
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}" class="text-sm text-gray-700">Login</a>
                <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700">Register</a>
            @endauth
        </div>

        <!-- Mobile Button -->
        <button @click="open = !open" class="sm:hidden text-xl">
            ☰
        </button>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">
        <x-responsive-nav-link :href="route('dashboard')">Dashboard</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('calendar')">Calendar</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('categories.index')">Categories</x-responsive-nav-link>

        @auth
            <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Logout
                </x-responsive-nav-link>
            </form>
        @else
            <a href="{{ route('login') }}" class="block text-sm">Login</a>
            <a href="{{ route('register') }}" class="block text-sm">Register</a>
        @endauth
    </div>
</nav>
