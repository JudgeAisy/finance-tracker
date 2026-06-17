<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Personal Finance Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Total Income</h5>
                    <p class="font-normal text-green-600 text-3xl">${{ number_format($totalIncome, 2) }}</p>
                </div>
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Total Expenses</h5>
                    <p class="font-normal text-red-600 text-3xl">${{ number_format($totalExpense, 2) }}</p>
                </div>
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">Net Balance</h5>
                    <p class="font-normal text-3xl {{ $balance >= 0 ? 'text-blue-600' : 'text-orange-600' }}">${{ number_format($balance, 2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Statistical Analysis</h3>
                    <p>Minimum Transaction: <span class="font-bold">${{ number_format($analysis->min_val ?? 0, 2) }}</span></p>
                    <p>Maximum Transaction: <span class="font-bold">${{ number_format($analysis->max_val ?? 0, 2) }}</span></p>
                    <p>Average Transaction: <span class="font-bold">${{ number_format($analysis->avg_val ?? 0, 2) }}</span></p>
                </div>
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Categorical Summary</h3>
                    @foreach($categoricalSummary as $summary)
                        <p>{{ $summary->category->name }}: <span class="font-bold">${{ number_format($summary->total, 2) }}</span></p>
                    @endforeach
                </div>
            </div>

            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Filter by Period</h3>
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="mt-1 block rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="mt-1 block rounded-md border-gray-300 shadow-sm">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Filter</button>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Clear</a>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Add Category</h3>
                    <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <input type="text" name="name" placeholder="Category Name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">Save Category</button>
                    </form>
                </div>

                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Add Transaction</h3>
                    <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <input type="number" name="amount" step="0.01" placeholder="Amount" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <select name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div>
                            <input type="date" name="transaction_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Save Transaction</button>
                    </form>
                </div>
            </div>

            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow overflow-x-auto">
                <h3 class="text-lg font-semibold mb-4">Transactions History</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($transactions as $transaction)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $transaction->transaction_date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $transaction->category->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $transaction->type == 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-bold">${{ number_format($transaction->amount, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form method="POST" action="{{ route('transactions.destroy', $transaction->id) }}" onsubmit="return confirm('Delete this record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>