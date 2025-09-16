<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-white">Library Dashboard</h1>
        <p class="mt-2 text-sm text-gray-300">Overview of your library management system</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Books -->
        <div class="bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate">Total Books</dt>
                            <dd class="text-lg font-medium text-white">{{ number_format($stats['total_books']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Books -->
        <div class="bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate">Available Books</dt>
                            <dd class="text-lg font-medium text-white">{{ number_format($stats['available_books']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate">Total Users</dt>
                            <dd class="text-lg font-medium text-white">{{ number_format($stats['total_users']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Loans -->
        <div class="bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate">Active Loans</dt>
                            <dd class="text-lg font-medium text-white">{{ number_format($stats['active_loans']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overdue Loans -->
        <div class="bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate">Overdue Loans</dt>
                            <dd class="text-lg font-medium text-red-400">{{ number_format($stats['overdue_loans']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Loans -->
        <div class="bg-gray-800 overflow-hidden shadow-lg rounded-lg border border-gray-700">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate">Total Loans</dt>
                            <dd class="text-lg font-medium text-white">{{ number_format($stats['total_loans']) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Loans -->
        <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-white mb-4">Recent Loans</h3>
                @if($recentLoans->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentLoans as $loan)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-white">{{ $loan->book->title }}</p>
                                    <p class="text-sm text-gray-400">{{ $loan->user->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-white">{{ $loan->loan_date->format('M j, Y') }}</p>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $loan->status === 'borrowed' ? 'bg-yellow-800 text-yellow-200' : 'bg-green-800 text-green-200' }}">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('loans.index') }}" class="text-sm font-medium text-blue-400 hover:text-blue-300" wire:navigate>
                            View all loans →
                        </a>
                    </div>
                @else
                    <p class="text-sm text-gray-400">No loans yet.</p>
                @endif
            </div>
        </div>

        <!-- Overdue Loans -->
        <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-white mb-4">Overdue Loans</h3>
                @if($overdueLoans->count() > 0)
                    <div class="space-y-3">
                        @foreach($overdueLoans as $loan)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-white">{{ $loan->book->title }}</p>
                                    <p class="text-sm text-gray-400">{{ $loan->user->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-red-400">Due: {{ $loan->due_date->format('M j, Y') }}</p>
                                    <p class="text-xs text-red-300">{{ $loan->daysOverdue() }} days overdue</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('loans.index') }}?status=overdue" class="text-sm font-medium text-red-400 hover:text-red-300" wire:navigate>
                            View all overdue →
                        </a>
                    </div>
                @else
                    <p class="text-sm text-gray-400">No overdue loans! 🎉</p>
                @endif
            </div>
        </div>

        <!-- Popular Books -->
        <div class="bg-gray-800 shadow-lg rounded-lg border border-gray-700 lg:col-span-2">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-white mb-4">Most Popular Books</h3>
                @if($popularBooks->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($popularBooks as $book)
                            <div class="border border-gray-600 bg-gray-700 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-white">{{ $book->title }}</h4>
                                <p class="text-sm text-gray-400">by {{ $book->author }}</p>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $book->status === 'available' ? 'bg-green-800 text-green-200' : 'bg-red-800 text-red-200' }}">
                                        {{ ucfirst($book->status) }}
                                    </span>
                                    <span class="text-xs text-gray-400">
                                        {{ $book->book_loans_count }} loan{{ $book->book_loans_count !== 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('books.index') }}" class="text-sm font-medium text-blue-400 hover:text-blue-300" wire:navigate>
                            View all books →
                        </a>
                    </div>
                @else
                    <p class="text-sm text-gray-400">No books available.</p>
                @endif
            </div>
        </div>
    </div>
</div>
