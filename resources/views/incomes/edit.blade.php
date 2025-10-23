<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Edit Income Record') . ': ' . $income->id }}</h2></x-slot><div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

            @if (session('status') === 'income-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400 mb-4"
                >{{ __('Saved.') }}</p>
            @endif

            <form method="POST" action="{{ route('incomes.update', $income) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category ID -->
                    <div>
                        <x-input-label for="income_category_id" :value="__('Income Category')" />
                        <select id="income_category_id" name="income_category_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('income_category_id', $income->income_category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('income_category_id')" />
                    </div>

                    <!-- Amount -->
                    <div>
                        <x-input-label for="amount" :value="__('Amount (₹)')" />
                        <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" name="amount" :value="old('amount', $income->amount)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                    </div>

                    <!-- Date -->
                    <div>
                        <x-input-label for="date" :value="__('Collection Date')" />
                        <x-text-input id="date" class="block mt-1 w-full" type="date" name="date" :value="old('date', $income->date)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('date')" />
                    </div>

                    <!-- Collected By User ID -->
                    <div>
                        <x-input-label for="collected_by_user_id" :value="__('Collected By (Staff)')" />
                        <select id="collected_by_user_id" name="collected_by_user_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                            <option value="">{{ __('Select Staff Member') }}</option>
                            @foreach ($collectors as $collector)
                                <option
                                    value="{{ $collector->id }}"
                                    {{ old('collected_by_user_id', $income->collected_by_user_id) == $collector->id ? 'selected' : '' }}>
                                    {{ $collector->name }} ({{ $collector->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('collected_by_user_id')" />
                    </div>
                </div>

                <!-- Reference -->
                <div class="mt-6">
                    <x-input-label for="reference" :value="__('Reference (e.g., Student ID, Bill No.)')" />
                    <x-text-input id="reference" class="block mt-1 w-full" type="text" name="reference" :value="old('reference', $income->reference)" />
                    <x-input-error class="mt-2" :messages="$errors->get('reference')" />
                </div>

                <!-- Notes -->
                <div class="mt-6">
                    <x-input-label for="notes" :value="__('Notes')" />
                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('notes', $income->notes) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                </div>

                <div class="flex items-center justify-end mt-6">
                    <a href="{{ route('incomes.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 mr-4 transition duration-150 ease-in-out">
                        {{ __('Cancel') }}
                    </a>
                    <x-primary-button>
                        {{ __('Update Income') }}
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>
</div>
</x-app-layout>
