<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Book Loan Management</h1>
            <p class="mt-2 text-sm text-gray-400">Manage book borrowing and returns</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button wire:click="openBorrowForm" 
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Borrow Book
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="rounded-md bg-green-800 border border-green-700 p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-green-200" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-200">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="rounded-md bg-red-800 border border-red-700 p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-red-200" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-200">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-gray-800 shadow-lg rounded-lg p-6 border border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-300">Search</label>
                <input wire:model.live="search" 
                       type="text" 
                       id="search" 
                       placeholder="Search by user name, email, or book title..."
                       class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white placeholder-gray-400 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-gray-300">Status</label>
                <select wire:model.live="status" 
                        id="status"
                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">All Status</option>
                    <option value="borrowed">Borrowed</option>
                    <option value="returned">Returned</option>
                    <option value="overdue">Overdue</option>
                </select>
            </div>
            <div>
                <label for="userId" class="block text-sm font-medium text-gray-300">User</label>
                <select wire:model.live="userId" 
                        id="userId"
                        class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Loans Table -->
    <div class="bg-gray-800 shadow-lg overflow-hidden sm:rounded-lg border border-gray-700">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Book</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Dates</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-gray-800 divide-y divide-gray-700">
                @forelse($loans as $loan)
                    <tr class="{{ $loan->isOverdue() ? 'bg-red-900' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-white">{{ $loan->user->name }}</div>
                                <div class="text-sm text-gray-400">{{ $loan->user->email }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-white">{{ $loan->book->title }}</div>
                                <div class="text-sm text-gray-400">by {{ $loan->book->author }}</div>
                                <div class="text-xs text-gray-500">ISBN: {{ $loan->book->isbn }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                            <div>
                                <div><strong>Borrowed:</strong> {{ $loan->loan_date->format('M j, Y') }}</div>
                                <div><strong>Due:</strong> {{ $loan->due_date->format('M j, Y') }}</div>
                                @if($loan->return_date)
                                    <div><strong>Returned:</strong> {{ $loan->return_date->format('M j, Y') }}</div>
                                @endif
                                @if($loan->isOverdue())
                                    <div class="text-red-400 font-medium">{{ $loan->daysOverdue() }} days overdue</div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($loan->status === 'borrowed')
                                @if($loan->isOverdue())
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-800 text-red-200">Overdue</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-800 text-yellow-200">Borrowed</span>
                                @endif
                            @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-800 text-green-200">Returned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                @if($loan->status === 'borrowed')
                                    <button wire:click="returnBook({{ $loan->id }})" 
                                            class="text-green-400 hover:text-green-300">Return</button>
                                    <button wire:click="extendLoan({{ $loan->id }}, 7)" 
                                            class="text-blue-400 hover:text-blue-300">Extend</button>
                                @endif
                                @if($loan->status === 'returned')
                                    <button wire:click="deleteLoan({{ $loan->id }})" 
                                            onclick="return confirm('Are you sure you want to delete this loan record?')"
                                            class="text-red-400 hover:text-red-300">Delete</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-400">
                            No loan records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($loans->hasPages())
            <div class="px-6 py-3 border-t border-gray-700 bg-gray-800">
                {{ $loans->links() }}
            </div>
        @endif
    </div>

    <!-- Borrow Form Modal -->
    @if($showBorrowForm)
        <div class="fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border border-gray-600 w-full max-w-lg shadow-lg rounded-md bg-gray-800">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-white">Borrow Book</h3>
                        <button wire:click="closeBorrowForm" class="text-gray-400 hover:text-gray-300">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="borrowBook" class="space-y-4">
                        <div>
                            <label for="selectedUserId" class="block text-sm font-medium text-gray-300">User</label>
                            <select wire:model="selectedUserId" 
                                    id="selectedUserId"
                                    class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Select a user</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            @error('selectedUserId') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="selectedBookId" class="block text-sm font-medium text-gray-300">Book</label>
                            <select wire:model="selectedBookId" 
                                    id="selectedBookId"
                                    class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Select a book</option>
                                @foreach($availableBooks as $book)
                                    <option value="{{ $book->id }}">
                                        {{ $book->title }} by {{ $book->author }} 
                                        ({{ $book->available_copies }} available)
                                    </option>
                                @endforeach
                            </select>
                            @error('selectedBookId') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="loanDays" class="block text-sm font-medium text-gray-300">Loan Period (days)</label>
                            <input wire:model="loanDays" 
                                   type="number" 
                                   id="loanDays" 
                                   min="1" 
                                   max="30"
                                   class="mt-1 block w-full rounded-md border-gray-600 bg-gray-700 text-white placeholder-gray-400 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            @error('loanDays') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" 
                                    wire:click="closeBorrowForm"
                                    class="px-4 py-2 border border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-300 bg-gray-700 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancel
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Borrow Book
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
