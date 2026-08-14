@extends('admin.layouts.base')
@section('title', 'Edit Testimonial')
@section('page_title', 'Edit Testimonial')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke px-6 py-4 dark:border-strokedark"><h3 class="font-medium text-black dark:text-white">Edit Testimonial</h3></div>
    <form action="{{ route('admin.testimonials.update', $testimonial['id']) }}" method="POST" class="p-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Client Name <span class="text-red-500">*</span></label>
                <input type="text" name="client_name" value="{{ old('client_name', $testimonial['client_name']) }}" required class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Client Title</label>
                <input type="text" name="client_title" value="{{ old('client_title', $testimonial['client_title'] ?? '') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Company</label>
                <input type="text" name="client_company" value="{{ old('client_company', $testimonial['client_company'] ?? '') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Avatar Initials</label>
                <input type="text" name="avatar_initials" value="{{ old('avatar_initials', $testimonial['avatar_initials'] ?? '') }}" maxlength="10" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Rating (1-5)</label>
                <input type="number" name="rating" value="{{ old('rating', $testimonial['rating'] ?? '') }}" min="1" max="5" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial['sort_order'] ?? '') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Quote <span class="text-red-500">*</span></label>
                <textarea name="quote" rows="4" required class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500">{{ old('quote', $testimonial['quote']) }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-500 px-6 py-2 text-sm font-medium text-white hover:bg-brand-600">Update</button>
            <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center rounded-md border border-stroke px-6 py-2 text-sm font-medium text-black hover:bg-gray-100 dark:border-strokedark dark:text-white dark:hover:bg-meta-4">Cancel</a>
        </div>
    </form>
</div>
@endsection
