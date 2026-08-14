@extends('admin.layouts.base')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7">
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['services'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Services</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </div>
    </div>
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['portfolios'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Portfolios</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><rect x="2" y="3" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/></svg>
            </div>
        </div>
    </div>
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['testimonials'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Testimonials</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M21 15C21 16.1046 19.8807 17 18.5 17C17.1193 17 16 16.1046 16 15" stroke="currentColor" stroke-width="1.5"/></svg>
            </div>
        </div>
    </div>
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['blogs'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Blogs</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 19.5V4.5C4 3.11929 5.11929 2 6.5 2H20V22H6.5" stroke="currentColor" stroke-width="1.5"/></svg>
            </div>
        </div>
    </div>
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['stats'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Stats</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M18 20V10M12 20V4M6 20V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </div>
        </div>
    </div>
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['contacts'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Contacts</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 4H20C21.1046 4 22 4.89543 22 6V18" stroke="currentColor" stroke-width="1.5"/></svg>
            </div>
        </div>
    </div>
    <div class="rounded-sm border border-stroke bg-white px-6 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-title-md font-bold text-black dark:text-white">{{ $counts['users'] ?? 0 }}</h4>
                <span class="text-sm font-medium text-gray-500">Users</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                <svg class="fill-primary" width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M17 21V19C17 16.7909 15.2091 15 13 15H11" stroke="currentColor" stroke-width="1.5"/></svg>
            </div>
        </div>
    </div>
</div>
@endsection
