@extends('admin.layouts.base')
@section('title', 'Add Blog')
@section('page_title', 'Add Blog')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke px-6 py-4 dark:border-strokedark"><h3 class="font-medium text-black dark:text-white">New Blog</h3></div>
    <form action="{{ route('admin.blogs.store') }}" method="POST" class="p-6">
        @csrf
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Slug <span class="text-red-500">*</span></label>
                <input type="text" name="slug" value="{{ old('slug') }}" required class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Tag</label>
                <input type="text" name="tag" value="{{ old('tag') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Image</label>
                <input type="file" accept="image/*" class="upload-trigger w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500 file:mr-4 file:rounded-md file:border-0 file:bg-brand-500 file:px-4 file:py-1 file:text-sm file:font-medium file:text-white hover:file:bg-brand-600" />
                <div class="upload-preview mt-2 hidden">
                    <img src="" alt="Preview" class="h-24 rounded border border-stroke object-cover" />
                    <p class="upload-filename mt-1 text-xs text-gray-500"></p>
                </div>
                <div class="upload-loading mt-2 hidden text-sm text-brand-500">Uploading...</div>
                <input type="hidden" name="image" value="{{ old('image') }}" class="upload-hidden" />
                @error('image')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Published At</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order') }}" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500" />
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Excerpt</label>
                <textarea name="excerpt" rows="3" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500">{{ old('excerpt') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-black dark:text-white">Content</label>
                <textarea name="content" rows="8" class="w-full rounded-lg border border-stroke bg-transparent px-4 py-2 text-black outline-none transition focus:border-brand-500 dark:border-strokedark dark:text-white dark:focus:border-brand-500">{{ old('content') }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-500 px-6 py-2 text-sm font-medium text-white hover:bg-brand-600">Save</button>
            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center justify-center rounded-md border border-stroke px-6 py-2 text-sm font-medium text-black hover:bg-gray-100 dark:border-strokedark dark:text-white dark:hover:bg-meta-4">Cancel</a>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.upload-trigger').forEach(input => {
    input.addEventListener('change', async function() {
        const file = this.files[0];
        if (!file) return;

        const parent = this.closest('div');
        const preview = parent.querySelector('.upload-preview');
        const loading = parent.querySelector('.upload-loading');
        const hidden = parent.querySelector('.upload-hidden');
        const filename = parent.querySelector('.upload-filename');
        const img = preview.querySelector('img');

        loading.classList.remove('hidden');
        preview.classList.add('hidden');

        const formData = new FormData();
        formData.append('file', file);

        try {
            const res = await fetch('/api/upload', {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();

            hidden.value = data.filename;
            img.src = data.url;
            filename.textContent = data.filename;
            preview.classList.remove('hidden');
        } catch (err) {
            alert('Upload failed: ' + err.message);
        } finally {
            loading.classList.add('hidden');
        }
    });
});
</script>
@endsection
