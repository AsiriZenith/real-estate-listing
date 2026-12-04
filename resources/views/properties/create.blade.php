<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New Listing</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                {{-- enctype is required for file uploads; @csrf adds the CSRF token --}}
                <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                    @csrf

                    @include('properties.partials.form')

                    <div class="flex items-center gap-4 mt-6">
                        <x-primary-button>Publish Listing</x-primary-button>
                        <a href="{{ route('properties.mine') }}" class="text-sm text-gray-600 underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
