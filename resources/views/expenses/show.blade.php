<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Expense Details') }}</h2></x-slot><div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <!-- Detail Card -->
                <div class="space-y-6">
                    <!-- Amount -->
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Amount') }}</p>
                        <p class="text-2xl font-bold text-red-600 dark:text-red-400">
                            ₹{{ number_format($expense->amount, 2) }}
                        </p>
                    </div>

                    <!-- Date -->
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Date') }}</p>
                        <p class="text-lg font-semibold dark:text-gray-200">
                           {{ \Carbon\Carbon::parse($expense->date)->format('F jS, Y') }}
                        </p>
                    </div>

                    <!-- Category -->
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Category') }}</p>
                        <p class="text-lg dark:text-gray-200">
                            {{ $expense->category->name }}
                        </p>
                    </div>

                    <!-- Recipient / Vendor -->
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Paid To') }}</p>
                        <p class="text-lg dark:text-gray-200">
                            @if ($expense->recipient)
                                <span class="font-semibold">{{ $expense->recipient->name }}</span> (Staff Member)
                            @elseif ($expense->vendor_name)
                                {{ $expense->vendor_name }} (Vendor)
                            @else
                                {{ __('N/A') }}
                            @endif
                        </p>
                    </div>

                    <!-- Notes -->
                    @if ($expense->notes)
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Notes') }}</p>
                            <p class="whitespace-pre-wrap dark:text-gray-200">{{ $expense->notes }}</p>
                        </div>
                    @endif

                    <!-- Audit Info -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-6">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Record Details') }}</p>
                        <p class="text-sm dark:text-gray-300">
                            <b>{{ __('Recorded By') }}:</b> {{ $expense->recorder ? $expense->recorder->name : 'System' }}
                        </p>
                        <p class="text-sm dark:text-gray-300">
                            <b>{{ __('Created On') }}:</b> {{ $expense->created_at->format('Y-m-d H:i:s') }}
                        </p>
                        <p class="text-sm dark:text-gray-300">
                            <b>{{ __('Last Updated') }}:</b> {{ $expense->updated_at->format('Y-m-d H:i:s') }}
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex justify-start space-x-4">
                    <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                        {{ __('Back to List') }}
                    </a>
                    <a href="{{ route('expenses.edit', $expense) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Edit Expense') }}
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
</x-app-layout>
