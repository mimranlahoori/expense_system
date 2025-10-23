<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Create New Student') }}</h2></x-slot><div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6 lg:p-8">

            <div class="flex justify-end mb-4">
                <a href="{{ route('students.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('Back to List') }}
                </a>
            </div>

            <form method="POST" action="{{ route('students.store') }}" class="space-y-6">
                @csrf

                <!-- Name Field -->
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('name')"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <!-- Email Field -->
                <div>
                    <x-input-label for="email" :value="__('Email Address')" />
                    <x-text-input
                        id="email"
                        name="email"
                        type="email"
                        class="mt-1 block w-full"
                        :value="old('email')"
                        required
                        autocomplete="email"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <!-- Phone Field -->
                <div>
                    <x-input-label for="phone" :value="__('Phone Number (Optional)')" />
                    <x-text-input
                        id="phone"
                        name="phone"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('phone')"
                        autocomplete="phone"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>

                <!-- Address Field -->
                <div>
                    <x-input-label for="address" :value="__('Address (Optional)')" />
                    <x-text-input
                        id="address"
                        name="address"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('address')"
                        autocomplete="address"
                    />
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-start">
                    <x-primary-button>
                        {{ __('Create Student') }}
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>
</div>
</x-app-layout>
