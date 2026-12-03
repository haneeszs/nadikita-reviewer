

@extends('layouts.app')

@section('title', 'Permanent Audit Log')
@section('header_title', 'System Accountability & Permanent Audit Log')
@section('header_subtitle', 'trace of who created, edited, or closed each record, and when')

@section('content')
    <div class="bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm">
        <!-- Filter Pills -->
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h3 class="text-lg font-bold">Audit Trail Records</h3>
                <p class="text-xs text-nk-olive/70">Entries cannot be edited or deleted by management.</p>
            </div>

            <div class="flex flex-wrap gap-1.5 text-xs">
                <a href="{{ route('reviewer.audit') }}"
                   class="px-3 py-1.5 rounded-full {{ !$actionFilter ? 'bg-nk-olive text-nk-white font-semibold' : 'bg-nk-cream text-nk-olive' }}">
                    All Actions
                </a>
                <a href="{{ route('reviewer.audit', ['action' => 'CREATED_ALERT']) }}"
                   class="px-3 py-1.5 rounded-full {{ $actionFilter === 'CREATED_ALERT' ? 'bg-nk-olive text-nk-white font-semibold' : 'bg-nk-cream text-nk-olive' }}">
                    Created Alerts
                </a>
                <a href="{{ route('reviewer.audit', ['action' => 'UPDATED_RULE']) }}"
                   class="px-3 py-1.5 rounded-full {{ $actionFilter === 'UPDATED_RULE' ? 'bg-nk-olive text-nk-white font-semibold' : 'bg-nk-cream text-nk-olive' }}">
                    Rule Edits
                </a>
                <a href="{{ route('reviewer.audit', ['action' => 'CLOSED_RECORD']) }}"
                   class="px-3 py-1.5 rounded-full {{ $actionFilter === 'CLOSED_RECORD' ? 'bg-nk-olive text-nk-white font-semibold' : 'bg-nk-cream text-nk-olive' }}">
                    Closed Records
                </a>
            </div>
        </div>

        <!-- Audit Log Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-nk-peach/40 text-xs uppercase text-nk-olive/70">
                        <th class="py-3 px-3">Timestamp</th>
                        <th class="py-3 px-3">User ID</th>
                        <th class="py-3 px-3">Role</th>
                        <th class="py-3 px-3">Action</th>
                        <th class="py-3 px-3">Target Record</th>
                        <th class="py-3 px-3">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-nk-cream">
                    @forelse($auditLogs as $log)
                        <tr class="hover:bg-nk-soft-peach/30">
                            <td class="py-3 px-3 text-xs font-mono text-nk-olive/80 whitespace-nowrap">
                                {{ $log->logged_at }}
                            </td>
                            <td class="py-3 px-3 font-bold text-xs font-mono">
                                {{ $log->actor_id }}
                            </td>
                            <td class="py-3 px-3 text-xs">
                                {{ $log->actor_role }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-md bg-nk-soft-peach text-nk-olive font-mono text-xs font-semibold">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-3 font-mono text-xs font-semibold">
                                {{ $log->target_record }}
                            </td>
                            <td class="py-3 px-3 text-xs text-nk-olive/85">
                                {{ $log->details }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-nk-olive/60">
                                No audit log entries recorded yet. Try creating an alert or updating a rule threshold.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $auditLogs->links() }}
        </div>
    </div>
@endsection