<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            📊 Financial Dashboard
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Period: {{ $startOfMonth->format('M d, Y') }} - {{ $endOfMonth->format('M d, Y') }}
        </p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Total Income --}}
                <div class="bg-green-100 dark:bg-green-900 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold text-green-800 dark:text-green-200">Total Income</h3>
                    <p class="mt-2 text-2xl font-bold text-green-700 dark:text-green-300">
                        ₱{{ number_format($totalIncome, 2) }}
                    </p>
                </div>

                {{-- Total Expense --}}
                <div class="bg-red-100 dark:bg-red-900 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold text-red-800 dark:text-red-200">Total Expenses</h3>
                    <p class="mt-2 text-2xl font-bold text-red-700 dark:text-red-300">
                        ₱{{ number_format($totalExpense, 2) }}
                    </p>
                </div>

                {{-- Net Profit --}}
                <div class="bg-blue-100 dark:bg-blue-900 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-200">Net Profit</h3>
                    <p class="mt-2 text-2xl font-bold text-blue-700 dark:text-blue-300">
                        ₱{{ number_format($netProfit, 2) }}
                    </p>
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Recent Incomes --}}
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            💰 Recent Incomes
                        </h3>
                    </div>
                    <div class="p-6">
                        @if($recentIncomes->isEmpty())
                            <p class="text-gray-500 text-sm">No income records found.</p>
                        @else
                            <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <th class="py-2">Date</th>
                                        <th class="py-2">Category</th>
                                        <th class="py-2">Collector</th>
                                        <th class="py-2 text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentIncomes as $income)
                                        <tr class="border-b border-gray-100 dark:border-gray-700">
                                            <td class="py-2">{{ \Carbon\Carbon::parse($income->date)->format('M d, Y') }}</td>
                                            <td class="py-2">{{ $income->category->name ?? '—' }}</td>
                                            <td class="py-2">{{ $income->collector->name ?? '—' }}</td>
                                            <td class="py-2 text-right font-medium text-green-600 dark:text-green-400">
                                                ₱{{ number_format($income->amount, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

                {{-- Recent Expenses --}}
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            🧾 Recent Expenses
                        </h3>
                    </div>
                    <div class="p-6">
                        @if($recentExpenses->isEmpty())
                            <p class="text-gray-500 text-sm">No expense records found.</p>
                        @else
                            <table class="w-full text-sm text-left text-gray-700 dark:text-gray-300">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <th class="py-2">Date</th>
                                        <th class="py-2">Category</th>
                                        <th class="py-2">Recipient</th>
                                        <th class="py-2 text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentExpenses as $expense)
                                        <tr class="border-b border-gray-100 dark:border-gray-700">
                                            <td class="py-2">{{ \Carbon\Carbon::parse($expense->date)->format('M d, Y') }}</td>
                                            <td class="py-2">{{ $expense->category->name ?? '—' }}</td>
                                            <td class="py-2">{{ $expense->recipient->name ?? '—' }}</td>
                                            <td class="py-2 text-right font-medium text-red-600 dark:text-red-400">
                                                ₱{{ number_format($expense->amount, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
