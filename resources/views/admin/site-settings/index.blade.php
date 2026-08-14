@extends('admin.layouts.base')
@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke px-6 py-4 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">Site Settings</h3>
    </div>
    @if(session('success'))
        <div class="mx-6 mt-4 rounded-lg bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-400">{{ session('success') }}</div>
    @endif
    <form action="{{ route('admin.site-settings.update') }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @forelse($settings as $key => $value)
            <div>
                <label class="mb-2 block text-sm font-medium capitalize text-black dark:text-white">{{ str_replace('_', ' ', $key) }}</label>
                <input type="text" name="settings[{{ $key }}]" value="{{ old('settings.' . $key, $value) }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            @empty
            <div class="md:col-span-2 py-8 text-center text-gray-500">No settings found.</div>
            @endforelse
        </div>
        @if(count($settings) > 0)
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-500 px-6 py-2 text-sm font-medium text-white hover:bg-brand-600">Save All Settings</button>
        </div>
        @endif
    </form>
</div>
@endsection
