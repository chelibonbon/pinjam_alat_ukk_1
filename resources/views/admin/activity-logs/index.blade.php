@extends('layouts.app')

@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')
@section('page-description', 'Monitor aktivitas pengguna dalam sistem')

@section('content')
<!-- Filters -->

<!-- Activity Logs Table -->
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Activity Logs</h3>
            <div class="text-white text-sm">
                Showing {{ $activityLogs->firstItem() }}-{{ $activityLogs->lastItem() }} of {{ $activityLogs->total() }} results
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Module</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($activityLogs as $log)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                          
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-xs text-gray-500">{{ $log->user?->role ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                @if($log->action == 'create') bg-green-100 text-green-800
                                @elseif($log->action == 'update') bg-blue-100 text-blue-800
                                @elseif($log->action == 'delete') bg-red-100 text-red-800
                                @elseif($log->action == 'login') bg-purple-100 text-purple-800
                                @elseif($log->action == 'logout') bg-gray-100 text-gray-800
                                @elseif($log->action == 'approve') bg-teal-100 text-teal-800
                                @elseif($log->action == 'reject') bg-orange-100 text-orange-800
                                @elseif($log->action == 'return') bg-indigo-100 text-indigo-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($log->action) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-900">{{ ucfirst($log->module) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $log->description }}">
                                {{ $log->description }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $log->ip_address }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $log->created_at->format('d M Y H:i') }}</div>
                            <div class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="fas fa-history text-4xl mb-3"></i>
                                <p class="text-lg font-medium">No activity logs found</p>
                                <p class="text-sm">Try adjusting your filters or check back later</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($activityLogs->hasPages())
        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
                    {{ $activityLogs->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
