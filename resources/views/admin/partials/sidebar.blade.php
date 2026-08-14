<aside
    :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
    class="sidebar fixed top-0 left-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-auto border-r border-gray-200 bg-white px-5 transition-all duration-300 lg:static lg:translate-x-0 dark:border-gray-800 dark:bg-black"
    @click.outside="sidebarToggle = false"
>
    <div :class="sidebarToggle ? 'justify-center' : 'justify-between'" class="sidebar-header flex items-center gap-2 pt-8 pb-7">
        <a href="{{ route('admin.dashboard') }}">
            <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
                <img class="dark:hidden" src="{{ asset('assets/admin/src/images/logo/logo.svg') }}" alt="Logo" />
                <img class="hidden dark:block" src="{{ asset('assets/admin/src/images/logo/logo-dark.svg') }}" alt="Logo" />
            </span>
            <img class="logo-icon" :class="sidebarToggle ? 'lg:block' : 'hidden'" src="{{ asset('assets/admin/src/images/logo/logo-icon.svg') }}" alt="Logo" />
        </a>
    </div>

    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear">
        <nav x-data="{selected: $persist('Dashboard')}">
            <div>
                <h3 class="mb-4 text-xs leading-[20px] text-gray-400 uppercase">
                    <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">MENU</span>
                    <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'" class="menu-group-icon mx-auto fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill=""/>
                    </svg>
                </h3>

                <ul class="mb-6 flex flex-col gap-1">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="menu-item group {{ request()->routeIs('admin.dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}"
                           @click="selected = (selected === 'Dashboard' ? '':'Dashboard')">
                            <svg :class="(selected === 'Dashboard') ? 'menu-item-icon-active' : 'menu-item-icon-inactive'" class="{{ request()->routeIs('admin.dashboard') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3 3H10V10H3V3ZM5 5V8H8V5H5ZM3 14H10V21H3V14ZM5 16V19H8V16H5ZM14 3H21V10H14V3ZM16 5V8H19V5H16ZM14 14H21V21H14V14ZM16 16V19H19V16H16Z" fill=""/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.services.index') }}" class="menu-item group {{ request()->routeIs('admin.services.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Services</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.portfolios.index') }}" class="menu-item group {{ request()->routeIs('admin.portfolios.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="2" y="3" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M8 21H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 17V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Portfolios</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.testimonials.index') }}" class="menu-item group {{ request()->routeIs('admin.testimonials.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M21 15C21 16.1046 19.8807 17 18.5 17C17.1193 17 16 16.1046 16 15C16 13.8954 17.1193 13 18.5 13C19.8807 13 21 13.8954 21 15Z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M8 12V6C8 3.79086 9.79086 2 12 2V2C14.2091 2 16 3.79086 16 6V12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M13 22H5C3.89543 22 3 21.1046 3 20V19C3 17.3431 4.34315 16 6 16H12C13.6569 16 15 17.3431 15 19V20C15 21.1046 14.1046 22 13 22Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Testimonials</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.blogs.index') }}" class="menu-item group {{ request()->routeIs('admin.blogs.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M4 19.5V4.5C4 3.11929 5.11929 2 6.5 2H20V22H6.5C5.11929 22 4 20.8807 4 19.5ZM4 19.5C4 18.1193 5.11929 17 6.5 17H20" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Blogs</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.stats.index') }}" class="menu-item group {{ request()->routeIs('admin.stats.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M18 20V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 20V4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6 20V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Stats</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.site-settings.index') }}" class="menu-item group {{ request()->routeIs('admin.site-settings.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M12 2V4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 20V22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M2 12H4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M20 12H22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Site Settings</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.contacts.index') }}" class="menu-item group {{ request()->routeIs('admin.contacts.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M4 4H20C21.1046 4 22 4.89543 22 6V18C22 19.1046 21.1046 20 20 20H4C2.89543 20 2 19.1046 2 18V6C2 4.89543 2.89543 4 4 4Z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M2 6L12 13L22 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Contacts</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.users.index') }}" class="menu-item group {{ request()->routeIs('admin.users.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                            <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M17 21V19C17 16.7909 15.2091 15 13 15H11C8.79086 15 7 16.7909 7 19V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Users</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mt-auto border-t border-gray-200 pt-4 dark:border-gray-800">
                <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="menu-item group menu-item-inactive w-full text-left cursor-pointer">
                        <svg class="menu-item-icon-inactive" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M9 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16 17L21 12L16 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M21 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>
</aside>
