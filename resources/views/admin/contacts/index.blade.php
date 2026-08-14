@extends('admin.layouts.base')
@section('title', 'Contacts')
@section('page_title', 'Contacts')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke px-6 py-4 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">Contact Submissions</h3>
    </div>
    @if(session('success'))
        <div class="mx-6 mt-4 rounded-lg bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-400">{{ session('success') }}</div>
    @endif
    <div class="max-w-full overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-2 text-left dark:bg-meta-4">
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Name</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Email</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Subject</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Date</th>
                    <th class="px-4 py-4 font-medium text-black dark:text-white">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $c)
                <tr class="border-b border-stroke dark:border-strokedark">
                    <td class="px-4 py-4 text-black dark:text-white">{{ $c['name'] }}</td>
                    <td class="px-4 py-4 text-gray-500">{{ $c['email'] }}</td>
                    <td class="px-4 py-4 text-gray-500">{{ $c['subject'] ?? '-' }}</td>
                    <td class="px-4 py-4 text-gray-500">{{ $c['created_at'] ?? '-' }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.contacts.show', $c['id']) }}" class="inline-flex items-center justify-center rounded-md bg-primary px-3 py-1 text-xs font-medium text-white hover:bg-primary/90">View</a>
                            <form action="{{ route('admin.contacts.destroy', $c['id']) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-xs font-medium text-white hover:bg-red-600">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No contacts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
