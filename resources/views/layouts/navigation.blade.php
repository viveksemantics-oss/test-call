<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
/* Modern Navigation Styles */
nav[x-data] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border-bottom: none !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    position: sticky;
    top: 0;
    z-index: 1000;
    backdrop-filter: blur(10px);
}

/* Primary Navigation Menu */
nav .max-w-7xl {
    position: relative;
}

/* Logo Section */
nav .shrink-0.flex.items-center a {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

nav .shrink-0.flex.items-center a svg {
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    height: 36px;
    width: auto;
}

/* Add Text Logo */
nav .shrink-0.flex.items-center a::after {
    content: "Call Tracker";
    font-size: 20px;
    font-weight: 700;
    color: white;
    letter-spacing: 0.5px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Navigation Links */
nav .hidden.space-x-8 a {
    color: rgba(255, 255, 255, 0.8) !important;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
    text-decoration: none;
}

nav .hidden.space-x-8 a:hover {
    color: white !important;
    background: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
}

nav .hidden.space-x-8 a[aria-current="page"] {
    color: white !important;
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Active Link Indicator */
nav .hidden.space-x-8 a[aria-current="page"]::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 20px;
    height: 3px;
    background: white;
    border-radius: 2px;
}

/* User Dropdown */
nav .hidden.sm\\:flex.sm\\:items-center button {
    background: rgba(255, 255, 255, 0.15) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 12px !important;
    padding: 8px 16px !important;
    color: white !important;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

nav .hidden.sm\\:flex.sm\\:items-center button:hover {
    background: rgba(255, 255, 255, 0.25) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

nav .hidden.sm\\:flex.sm\\:items-center button div:first-child {
    font-weight: 600;
    font-size: 14px;
}

nav .hidden.sm\\:flex.sm\\:items-center button svg {
    filter: brightness(0) invert(1);
}

/* User Avatar */
nav .hidden.sm\\:flex.sm\\:items-center button div:first-child::before {
    content: '👤 ';
    font-size: 16px;
}

/* Dropdown Menu */
[x-data] .dropdown-content {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(20px);
    border-radius: 12px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    padding: 8px !important;
    min-width: 200px;
    animation: slideDown 0.3s ease;
}

[x-data] .dropdown-content a {
    color: #2d3748 !important;
    padding: 10px 16px !important;
    border-radius: 8px !important;
    transition: all 0.2s ease;
    font-weight: 500;
}

[x-data] .dropdown-content a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    transform: translateX(5px);
}

[x-data] .dropdown-content form a {
    color: #e53e3e !important;
}

[x-data] .dropdown-content form a:hover {
    background: linear-gradient(135deg, #fc5c7d 0%, #6a82fb 100%) !important;
    color: white !important;
}

/* Dropdown Divider */
[x-data] .dropdown-content .border-t {
    border-color: rgba(0,0,0,0.08) !important;
    margin: 4px 0;
}

/* Hamburger Menu */
nav .-me-2 button {
    background: rgba(255, 255, 255, 0.15) !important;
    border-radius: 8px !important;
    padding: 8px !important;
    transition: all 0.3s ease;
}

nav .-me-2 button:hover {
    background: rgba(255, 255, 255, 0.25) !important;
}

nav .-me-2 button svg {
    color: white !important;
}

/* Mobile Menu */
nav .hidden.sm\\:hidden {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: 0 0 20px 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    padding: 20px;
    margin: 0 10px;
}

/* Mobile Menu Links */
nav .hidden.sm\\:hidden a {
    color: #2d3748 !important;
    padding: 12px 16px !important;
    border-radius: 10px !important;
    transition: all 0.3s ease;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}

nav .hidden.sm\\:hidden a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    transform: translateX(5px);
}

/* Mobile Menu Active Link */
nav .hidden.sm\\:hidden a[aria-current="page"] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
}

/* Mobile User Info */
nav .hidden.sm\\:hidden .px-4 {
    padding: 12px 16px !important;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 10px;
    margin-bottom: 10px;
}

nav .hidden.sm\\:hidden .px-4 .font-medium.text-base {
    color: #2d3748 !important;
    font-weight: 600;
}

nav .hidden.sm\\:hidden .px-4 .font-medium.text-sm {
    color: #718096 !important;
}

/* Mobile Logout Button */
nav .hidden.sm\\:hidden form a {
    color: #e53e3e !important;
}

nav .hidden.sm\\:hidden form a:hover {
    background: linear-gradient(135deg, #fc5c7d 0%, #6a82fb 100%) !important;
    color: white !important;
}

/* Animations */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Notification Badge (Optional) */
nav .hidden.space-x-8 a .badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #fc5c7d;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 10px;
    font-weight: 700;
    box-shadow: 0 2px 5px rgba(252, 92, 125, 0.4);
}

/* Add Icons to Navigation Links */
nav .hidden.space-x-8 a:nth-child(1)::before {
    content: '📊 ';
}
nav .hidden.space-x-8 a:nth-child(2)::before {
    content: '📞 ';
}
nav .hidden.space-x-8 a:nth-child(3)::before {
    content: '👥 ';
}

/* Responsive Adjustments */
@media (max-width: 640px) {
    nav .shrink-0.flex.items-center a::after {
        font-size: 16px;
    }
    
    nav .hidden.sm\\:flex.sm\\:items-center button {
        padding: 6px 12px !important;
        font-size: 13px;
    }
    
    nav .hidden.sm\\:hidden {
        margin: 0 5px;
        padding: 15px;
    }
}

/* Glass Effect for Modern Browsers */
@supports (backdrop-filter: blur(10px)) {
    nav[x-data] {
        backdrop-filter: blur(10px);
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%) !important;
    }
}

/* Loading Skeleton for User Avatar */
nav .hidden.sm\\:flex.sm\\:items-center button .avatar-loading {
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { opacity: 0.6; }
    50% { opacity: 1; }
    100% { opacity: 0.6; }
}

/* Smooth Hover Transition for All Interactive Elements */
nav * {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Dropdown Arrow Animation */
nav .hidden.sm\\:flex.sm\\:items-center button svg {
    transition: transform 0.3s ease;
}

nav .hidden.sm\\:flex.sm\\:items-center button:hover svg {
    transform: rotate(180deg);
}

/* Scrollbar Styling for Mobile Menu */
nav .hidden.sm\\:hidden::-webkit-scrollbar {
    width: 4px;
}

nav .hidden.sm\\:hidden::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
    border-radius: 2px;
}

nav .hidden.sm\\:hidden::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

/* Custom Tooltip for Navigation Items */
nav .hidden.space-x-8 a {
    position: relative;
}

nav .hidden.space-x-8 a .tooltip {
    position: absolute;
    bottom: -30px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    opacity: 0;
    pointer-events: none;
    transition: all 0.3s ease;
    white-space: nowrap;
}

nav .hidden.space-x-8 a:hover .tooltip {
    opacity: 1;
    bottom: -35px;
}

/* Logo Icon Enhancement */
nav .shrink-0.flex.items-center a svg {
    transition: transform 0.3s ease;
}

nav .shrink-0.flex.items-center a:hover svg {
    transform: scale(1.05) rotate(-5deg);
}
</style>