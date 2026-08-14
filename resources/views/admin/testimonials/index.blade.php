@extends('admin.layouts.base')
@section('title', 'Testimonials')
@section('page_title', 'Testimonials')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="flex items-center justify-between border-b border-stroke px-6 py-4 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">Testimonial List</h3>
        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Add New</a>
    </div>
    @if(session('success'))
        <div class="mx-6 mt-4 rounded-lg bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-400">{{ session('success') }}</div>
    @endif
    <div class="max-w-full overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-2 text-left dark:bg-meta-4">
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Client</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Company</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Rating</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Quote</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $t)
                <tr class="border-b border-stroke dark:border-strokedark">
                    <td class="px-4 py-4 text-black dark:text-white">{{ $t['client_name'] }}</td>
                    <td class="px-4 py-4 text-gray-500">{{ $t['client_company'] ?? '-' }}</td>
                    <td class="px-4 py-4 text-black dark:text-white">{{ $t['rating'] ?? '-' }}/5</td>
                    <td class="px-4 py-4 text-gray-500">{{ Str::limit($t['quote'] ?? '', 60) }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.testimonials.edit', $t['id']) }}" class="inline-flex items-center justify-center rounded-md bg-primary px-3 py-1 text-xs font-medium text-white hover:bg-primary/90">Edit</a>
                            <form action="{{ route('admin.testimonials.destroy', $t['id']) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-xs font-medium text-white hover:bg-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No testimonials found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
