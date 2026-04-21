<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">{{ $customer->name }}</h3>
                        <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 hover:text-gray-800 underline">
                            &larr; Back to List
                        </a>
                    </div>

                    <div class="space-y-4">
                        <div class="border-b pb-3">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Name</p>
                            <p class="text-sm text-gray-800">{{ $customer->name }}</p>
                        </div>
                        <div class="border-b pb-3">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Gender</p>
                            <p class="text-sm text-gray-800">{{ $customer->gender }}</p>
                        </div>
                        <div class="border-b pb-3">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Date of Birth</p>
                            <p class="text-sm text-gray-800">{{ $customer->date_of_birth }}</p>
                        </div>
                        <div class="border-b pb-3">
                            <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Address</p>
                            <p class="text-sm text-gray-800">{{ $customer->address }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 mt-6">
                        <a href="{{ route('customers.edit', $customer) }}"
                           class="px-5 py-2 bg-gray-800 text-white text-sm font-semibold rounded hover:bg-gray-700 uppercase tracking-widest">
                            Edit
                        </a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                              onsubmit="return confirm('Delete this customer?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-5 py-2 bg-red-600 text-white text-sm font-semibold rounded hover:bg-red-700 uppercase tracking-widest">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>