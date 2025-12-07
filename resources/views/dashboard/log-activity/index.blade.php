<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="Log Activity"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Log Activity', 'url' => '#']
            ]"
        />

        <!-- Filter Section -->
        <div class="card bg-white p-5 mt-4 border rounded-md w-full">
            <form action="{{ route('log-activity.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search activity..."
                           class="w-full border border-gray-300 rounded-md p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                    <select name="user_id" class="w-full border border-gray-300 rounded-md p-2">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Table</label>
                    <select name="table_name" class="w-full border border-gray-300 rounded-md p-2">
                        <option value="">All Tables</option>
                        @foreach($tables as $table)
                            <option value="{{ $table }}" {{ request('table_name') == $table ? 'selected' : '' }}>
                                {{ $table }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full border border-gray-300 rounded-md p-2">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full border border-gray-300 rounded-md p-2">
                    </div>
                </div>
                <div class="md:col-span-4 flex justify-end gap-2">
                    <a href="{{ route('log-activity.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">
                        Reset
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Logs Table -->
        <div class="card bg-white p-5 mt-4 border rounded-md w-full">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50 border">
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">Activity</th>
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">Table</th>
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">Method</th>
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">IP Address</th>
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-3 text-left border text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 border">
                        @forelse($logs as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 border">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                                {{ substr($log->user->name ?? 'System', 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $log->user->name ?? 'System' }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                {{ $log->user->email ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 border">
                                    <p class="text-sm text-gray-900">{{ $log->subject }}</p>
                                    <p class="text-xs text-gray-500 truncate max-w-xs">{{ $log->url }}</p>
                                </td>
                                <td class="px-4 py-3 border">
                                    @if($log->table_name)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $log->table_name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 border">
                                    @php
                                        $methodColors = [
                                            'GET' => 'bg-green-100 text-green-800',
                                            'POST' => 'bg-blue-100 text-blue-800',
                                            'PUT' => 'bg-yellow-100 text-yellow-800',
                                            'PATCH' => 'bg-yellow-100 text-yellow-800',
                                            'DELETE' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $methodColors[$log->method] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $log->method }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 border text-sm text-gray-900">{{ $log->ip }}</td>
                                <td class="px-4 py-3 border text-sm text-gray-900">
                                    {{ $log->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-3 border">
                                    <a href="{{ route('log-activity.show', $log->id) }}"
                                       class="text-blue-600 hover:text-blue-900 text-sm font-medium border p-2">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    No activity logs found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($logs->hasPages())
                <div class="mt-4">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
