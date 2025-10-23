<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('View Classroom') }}</h2></x-slot><div class="py-12 bg-gray-100 dark:bg-gray-900">
    <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm dark:shadow-xl sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100 space-y-6">

                <h3 class="text-2xl font-bold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-3">{{ $classroom->name }} Details</h3>

                <!-- Classroom ID -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('ID') }}:</p>
                    <p class="mt-1 text-lg font-semibold">{{ $classroom->id }}</p>
                </div>

                <!-- Classroom Name -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Name') }}:</p>
                    <p class="mt-1 text-lg font-semibold">{{ $classroom->name }}</p>
                </div>

                <!-- Created At -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Created At') }}:</p>
                    <p class="mt-1 text-base">{{ $classroom->created_at->format('M d, Y H:i A') }}</p>
                </div>

                <!-- Updated At -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Last Updated') }}:</p>
                    <p class="mt-1 text-base">{{ $classroom->updated_at->format('M d, Y H:i A') }}</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('classrooms.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        {{ __('Back to List') }}
                    </a>
                    <a href="{{ route('classrooms.edit', $classroom) }}" class="ml-3 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        {{ __('Edit Classroom') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
