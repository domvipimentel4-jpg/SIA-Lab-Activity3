<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('success'))
                        <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Customer List</h3>
                        <a href="{{ route('customers.create') }}"
                           class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded hover:bg-gray-700 uppercase tracking-widest">
                            Add Customer
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 uppercase text-xs">
                                    <th class="py-3 px-4">Name</th>
                                    <th class="py-3 px-4">Gender</th>
                                    <th class="py-3 px-4">Date of Birth</th>
                                    <th class="py-3 px-4">Address</th>
                                    <th class="py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customers as $customer)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4">{{ $customer->name }}</td>
                                        <td class="py-3 px-4">{{ $customer->gender }}</td>
                                        <td class="py-3 px-4">{{ $customer->date_of_birth }}</td>
                                        <td class="py-3 px-4">{{ $customer->address }}</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('customers.show', $customer) }}"
                                                   class="px-3 py-1 bg-white border border-gray-300 text-gray-700 text-xs font-semibold rounded hover:bg-gray-100 uppercase">
                                                    View
                                                </a>
                                                <a href="{{ route('customers.edit', $customer) }}"
                                                   class="px-3 py-1 bg-gray-800 text-white text-xs font-semibold rounded hover:bg-gray-700 uppercase">
                                                    Edit
                                                </a>
                                                <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                                                      onsubmit="return confirm('Delete this customer?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded hover:bg-red-700 uppercase">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 px-4 text-center text-gray-400">
                                            No customers found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>