@extends('admin.layouts.base')
@section('title', 'Edit Stat')
@section('page_title', 'Edit Stat')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke px-6 py-4 dark:border-strokedark"><h3 class="font-medium text-black dark:text-white">Edit Stat</h3></div>
    <form action="{{ route('admin.stats.update', $stat['id']) }}" method="POST" class="p-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Label <span class="text-red-500">*</span></label>
                <input type="text" name="label" value="{{ old('label', $stat['label']) }}" required class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Value <span class="text-red-500">*</span></label>
                <input type="text" name="value" value="{{ old('value', $stat['value']) }}" required class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Group</label>
                <input type="text" name="group" value="{{ old('group', $stat['group'] ?? '') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $stat['sort_order'] ?? '') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-500 px-6 py-2 text-sm font-medium text-white hover:bg-brand-600">Update</button>
            <a href="{{ route('admin.stats.index') }}" class="inline-flex items-center justify-center rounded-md border border-stroke px-6 py-2 text-sm font-medium text-black hover:bg-gray-100 dark:border-strokedark dark:text-white dark:hover:bg-meta-4">Cancel</a>
        </div>
    </form>
</div>
@endsection
