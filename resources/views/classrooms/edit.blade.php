<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Edit Classroom') }}</h2></x-slot><div class="py-12 bg-gray-100 dark:bg-gray-900">
    <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm dark:shadow-xl sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200 mb-6">{{ __('Update Classroom Details') }}</h3>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-4 text-sm text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-800 p-3 rounded">
                        {{ __('Whoops! Something went wrong.') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('classrooms.update', $classroom) }}">
                    @csrf
                    @method('PUT')

                    <!-- Classroom Name -->
                    <div>
                        <x-input-label for="name" :value="__('Classroom Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $classroom->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4 space-x-3">
                        <a href="{{ route('classrooms.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">{{ __('Cancel') }}</a>
                        <x-primary-button>
                            {{ __('Save Changes') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
