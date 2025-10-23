<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Teacher Details: ') . $teacher->name }}</h2></x-slot><div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">

            <!-- Header and Action Buttons -->
            <div class="p-6 lg:p-8 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sm:rounded-t-lg">
                <div class="flex justify-between items-center">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        {{ $teacher->name }}
                    </h3>
                    <div class="flex space-x-3">
                        <a href="{{ route('teachers.edit', $teacher) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('Edit') }}
                        </a>
                        <a href="{{ route('teachers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('Back') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Teacher Details Body -->
            <div class="p-6 lg:p-8 space-y-6">

                <!-- Email -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Email') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $teacher->email }}</p>
                </div>

                <!-- Phone -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Phone Number') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ $teacher->phone ?? __('N/A') }}
                    </p>
                </div>

                <!-- Address -->
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Address') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ $teacher->address ?? __('N/A') }}
                    </p>
                </div>

                <!-- Timestamps -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700 text-sm grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="font-medium text-gray-500 dark:text-gray-400">{{ __('Created At') }}</p>
                        <p class="mt-1 text-gray-600 dark:text-gray-300">{{ $teacher->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div>
                        <p class="font-medium text-gray-500 dark:text-gray-400">{{ __('Last Updated') }}</p>
                        <p class="mt-1 text-gray-600 dark:text-gray-300">{{ $teacher->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
</x-app-layout>
