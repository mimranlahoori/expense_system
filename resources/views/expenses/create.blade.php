<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Record New Expense') }}</h2></x-slot><div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <form method="POST" action="{{ route('expenses.store') }}">
                    @csrf

                    <!-- Category -->
                    <div class="mt-4">
                        <x-input-label for="expense_category_id" :value="__('Expense Category')" />
                        <select id="expense_category_id" name="expense_category_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block w-full mt-1" required>
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach ($categories as $id => $name)
                                <option value="{{ $id }}" {{ old('expense_category_id') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('expense_category_id')" class="mt-2" />
                    </div>

                    <!-- Amount -->
                    <div class="mt-4">
                        <x-input-label for="amount" :value="__('Amount (₹)')" />
                        <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" name="amount" :value="old('amount')" required autofocus />
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <!-- Date -->
                    <div class="mt-4">
                        <x-input-label for="date" :value="__('Date')" />
                        <x-text-input id="date" class="block mt-1 w-full" type="date" name="date" :value="old('date', date('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('date')" class="mt-2" />
                    </div>

                    <!-- Recipient (Paid To User) -->
                    <div class="mt-4">
                        <x-input-label for="paid_to_user_id" :value="__('Paid To Staff Member (Optional)')" />
                        <select id="paid_to_user_id" name="paid_to_user_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block w-full mt-1">
                            <option value="">{{ __('Not Applicable / External Vendor') }}</option>
                            @foreach ($recipients as $id => $name)
                                <option value="{{ $id }}" {{ old('paid_to_user_id') == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('paid_to_user_id')" class="mt-2" />
                    </div>

                    <!-- Vendor Name -->
                    <div class="mt-4">
                        <x-input-label for="vendor_name" :value="__('Vendor/External Party Name (Optional)')" />
                        <x-text-input id="vendor_name" class="block mt-1 w-full" type="text" name="vendor_name" :value="old('vendor_name')" placeholder="e.g., ABC Stationery Store" />
                        <x-input-error :messages="$errors->get('vendor_name')" class="mt-2" />
                    </div>

                    <!-- Notes -->
                    <div class="mt-4">
                        <x-input-label for="notes" :value="__('Notes (Optional)')" />
                        <textarea id="notes" name="notes" rows="3" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block w-full mt-1">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>


                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('expenses.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150 mr-4">
                            {{ __('Cancel') }}
                        </a>

                        <x-primary-button>
                            {{ __('Record Expense') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
</x-app-layout>
