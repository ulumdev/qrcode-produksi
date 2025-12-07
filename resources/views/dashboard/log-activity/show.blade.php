<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="Log Activity Details"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Log Activity', 'url' => route('log-activity.index')],
                ['label' => 'Details', 'url' => '#']
            ]"
        />

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-4">
            <!-- Basic Information -->
            <div class="card bg-white p-5 border rounded-md lg:col-span-1">
                <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">User</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $log->user->name ?? 'System' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Method</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($log->method == 'GET') bg-green-100 text-green-800
                            @elseif($log->method == 'POST') bg-blue-100 text-blue-800
                            @elseif($log->method == 'PUT' || $log->method == 'PATCH') bg-yellow-100 text-yellow-800
                            @elseif($log->method == 'DELETE') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $log->method }}
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">IP Address</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $log->ip }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">User Agent</label>
                        <p class="mt-1 text-sm text-gray-900 text-xs">{{ $log->agent }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date & Time</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $log->created_at->format('d M Y H:i:s') }}</p>
                    </div>
                </div>
            </div>

            <!-- Activity Details -->
            <div class="card bg-white p-5 border rounded-md lg:col-span-2">
                <h3 class="text-lg font-semibold mb-4">Activity Details</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Subject</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $log->subject }}</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">URL</label>
                    <p class="mt-1 text-sm text-gray-900 break-all">{{ $log->url }}</p>
                </div>

                @if($log->table_name)
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Table & Record</label>
                    <p class="mt-1 text-sm text-gray-900">
                        Table: <span class="font-medium">{{ $log->table_name }}</span>
                        @if($log->record_id)
                        | Record ID: <span class="font-medium">{{ $log->record_id }}</span>
                        @endif
                    </p>
                </div>
                @endif

                <!-- Changes -->
                @if($log->old_values || $log->new_values)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    @if($log->old_values)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Old Values</label>
                        <div class="bg-red-50 border border-red-200 rounded-md p-3">
                            <pre class="text-xs text-red-800 whitespace-pre-wrap">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif

                    @if($log->new_values)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">New Values</label>
                        <div class="bg-green-50 border border-green-200 rounded-md p-3">
                            <pre class="text-xs text-green-800 whitespace-pre-wrap">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <div class="text-center text-gray-500 py-8">
                    No data changes recorded for this activity.
                </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('log-activity.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">
                Back to Logs
            </a>
        </div>
    </div>
</x-app-layout>
