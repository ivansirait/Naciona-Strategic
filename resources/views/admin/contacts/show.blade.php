@extends('admin.layouts.base')
@section('title', 'Contact Detail')
@section('page_title', 'Contact Detail')

@section('content')
<div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="border-b border-stroke px-6 py-4 dark:border-strokedark">
        <h3 class="font-medium text-black dark:text-white">Contact #{{ $contact['id'] }}</h3>
    </div>
    <div class="p-6">
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</dt>
                <dd class="mt-1 text-black dark:text-white">{{ $contact['name'] }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                <dd class="mt-1 text-black dark:text-white">{{ $contact['email'] }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Subject</dt>
                <dd class="mt-1 text-black dark:text-white">{{ $contact['subject'] ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date</dt>
                <dd class="mt-1 text-black dark:text-white">{{ $contact['created_at'] ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Message</dt>
                <dd class="mt-2 rounded-lg border border-stroke bg-gray-50 p-4 text-black dark:border-strokedark dark:bg-meta-4 dark:text-white">{{ $contact['message'] }}</dd>
            </div>
        </dl>
        <div class="mt-6 flex items-center gap-3">
            <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center justify-center rounded-md border border-stroke px-6 py-2 text-sm font-medium text-black hover:bg-gray-100 dark:border-strokedark dark:text-white dark:hover:bg-meta-4">Back</a>
            <form action="{{ route('admin.contacts.destroy', $contact['id']) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-500 px-6 py-2 text-sm font-medium text-white hover:bg-red-600">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
