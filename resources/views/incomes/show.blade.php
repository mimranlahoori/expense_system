<x-app-layout><x-slot name="header"><div class="flex justify-between items-center"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Income Details') }}</h2><a href="{{ route('incomes.edit', $income) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-400 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">{{ __('Edit Record') }}</a></div></x-slot><div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 sm:p-8">

                <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6 border-b border-gray-200 dark:border-gray-700 pb-2">
                    {{ $income->category->name }} Income (ID: {{ $income->id }})
                </h3>

                <div class="space-y-6">
                    <!-- Amount and Date -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-b dark:border-gray-700 pb-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Amount') }}</p>
                            <p class="mt-1 text-2xl font-extrabold text-green-600 dark:text-green-400">
                                {{ number_format($income->amount, 2) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Date Collected') }}</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($income->date)->format('F d, Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Category and Collector -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-b dark:border-gray-700 pb-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Income Category') }}</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ $income->category->name }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Collected By') }}</p>
                            <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                                {{ $income->collector->name ?? 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <!-- Reference -->
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Reference') }}</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-gray-100">
                            {{ $income->reference ?? 'None' }}
                        </p>
                    </div>

                    <!-- Notes -->
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Notes') }}</p>
                        <div class="mt-1 p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                            <p class="text-base text-gray-700 dark:text-gray-300 whitespace-pre-wrap">
                                {{ $income->notes ?? 'No additional notes provided.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="pt-4 text-sm text-gray-500 dark:text-gray-400 border-t dark:border-gray-700">
                        <p>{{ __('Record Created:') }} {{ $income->created_at->format('M d, Y h:i A') }}</p>
                        <p>{{ __('Last Updated:') }} {{ $income->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-start mt-6">
            <a href="{{ route('incomes.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-800 dark:text-gray-200 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; {{ __('Back to List') }}
            </a>
        </div>
    </div>
</div>
</x-app-layout>
