<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Expense Transactions') }}</h2></x-slot><div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <!-- Actions -->
                <div class="flex justify-end mb-4">
                    <a href="{{ route('expenses.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        {{ __('Record New Expense') }}
                    </a>
                </div>

                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Expense Table -->
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Category') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Amount') }}</th>
                                <th scope="col" class="px-6 py-3 hidden sm:table-cell">{{ __('Vendor/Recipient') }}</th>
                                <th scope="col" class="px-6 py-3 hidden lg:table-cell">{{ __('Recorded By') }}</th>
                                <th scope="col" class="px-6 py-3"><span class="sr-only">{{ __('Actions') }}</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($expenses as $expense)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4">{{ $expense->category->name }}</td>
                                    <td class="px-6 py-4 font-semibold text-red-600 dark:text-red-400">${{ number_format($expense->amount, 2) }}</td>
                                    <td class="px-6 py-4 hidden sm:table-cell">
                                        {{ $expense->recipient ? $expense->recipient->name : ($expense->vendor_name ?? 'N/A') }}
                                    </td>
                                    <td class="px-6 py-4 hidden lg:table-cell">
                                        {{ $expense->recorder ? $expense->recorder->name : 'System' }}
                                    </td>
                                    <td class="px-6 py-4 text-right flex space-x-2 justify-end">
                                        <a href="{{ route('expenses.show', $expense) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-200">
                                            {{ __('View') }}
                                        </a>
                                        <a href="{{ route('expenses.edit', $expense) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-200">
                                            {{ __('Edit') }}
                                        </a>
                                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this expense record? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-200">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white dark:bg-gray-800">
                                    <td colspan="6" class="px-6 py-4 text-center dark:text-gray-400">
                                        {{ __('No expense records found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div class="mt-4">
                    {{ $expenses->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
</x-app-layout>
