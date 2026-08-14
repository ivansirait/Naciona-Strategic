<header class="sticky top-0 z-999 flex w-full bg-white drop-shadow-1 dark:bg-boxdark dark:drop-shadow-none">
    <div class="flex flex-grow items-center justify-between px-4 py-4 shadow-2 md:px-6 2xl:px-11">
        <div class="flex items-center gap-2 sm:gap-4">
            <button @click="sidebarToggle = !sidebarToggle" class="z-99999 block rounded-sm border border-stroke bg-white p-1.5 shadow-sm dark:border-strokedark dark:bg-boxdark lg:hidden">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M3 6H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M3 12H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M3 18H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>

            <h1 class="text-xl font-semibold text-black dark:text-white">@yield('page_title', 'Dashboard')</h1>
        </div>

        <div class="flex items-center gap-3 2xsm:gap-7">
            <button @click="darkMode = !darkMode" class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                <svg x-show="!darkMode" class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none">
                    <path d="M21.64 13.0002L20.97 13.6102C19.86 14.6002 18.4 15.1802 16.8 15.1802C13.05 15.1802 10 12.1302 10 8.38018C10 5.59018 11.55 3.16018 13.86 1.94018L14.47 1.60018L12.86 1.76018C6.62 2.39018 2 7.69018 2 13.8802C2 20.3802 7.22 22.0002 12 22.0002C17.22 22.0002 22 18.8802 22 14.0002L21.64 13.0002Z" fill="currentColor"/>
                </svg>
                <svg x-show="darkMode" class="fill-current" width="18" height="18" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 2V4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M12 20V22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M2 12H4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M20 12H22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>

            <div x-data="{open: false}" class="relative">
                <button @click="open = !open" class="flex items-center gap-2">
                    <span class="hidden text-right lg:block">
                        <span class="block text-sm font-medium text-black dark:text-white">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <span class="block text-xs text-gray-500">{{ auth()->user()->email ?? '' }}</span>
                    </span>
                    <div class="h-10 w-10 rounded-full bg-brand-500 flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                    </div>
                </button>
                <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                    <ul class="flex flex-col gap-1 border-b border-stroke px-3 py-3 dark:border-strokedark">
                        <li><a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-sm font-medium hover:text-brand-500">Dashboard</a></li>
                    </ul>
                    <form action="{{ route('admin.logout') }}" method="POST" class="px-3 py-3">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-red-500 hover:text-red-600 w-full">Sign Out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
