@extends('layouts.app')

@section('title', 'Activity History')
@section('header_title', 'Activity History')
@section('header_subtitle', 'A record of who created, edited or closed each alert, and when')

@section('content')
    <section class="bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h3 class="text-xl font-serif font-bold">All Activities</h3>
                <p class="text-xs text-nk-olive/70 mt-0.5">Entries cannot be edited or deleted by management.</p>
            </div>

            <div class="flex flex-wrap gap-1.5 text-xs">
                <a href="{{ route('reviewer.audit') }}"
                   class="px-3.5 py-1.5 rounded-full font-medium transition {{ !$actionFilter ? 'bg-nk-olive text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">
                    All Actions
                </a>
                <a href="{{ route('reviewer.audit', ['action' => 'CREATED_ALERT']) }}"
                   class="px-3.5 py-1.5 rounded-full font-medium transition {{ $actionFilter === 'CREATED_ALERT' ? 'bg-nk-olive text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">
                    Created Alerts
                </a>
                <a href="{{ route('reviewer.audit', ['action' => 'UPDATED_RULE']) }}"
                   class="px-3.5 py-1.5 rounded-full font-medium transition {{ $actionFilter === 'UPDATED_RULE' ? 'bg-nk-olive text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">
                    Rule Edits
                </a>
                <a href="{{ route('reviewer.audit', ['action' => 'CLOSED_RECORD']) }}"
                   class="px-3.5 py-1.5 rounded-full font-medium transition {{ $actionFilter === 'CLOSED_RECORD' ? 'bg-nk-olive text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">
                    Closed Records
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-[#E6DDD3] text-xs font-bold uppercase tracking-wider text-nk-olive/60">
                        <th class="py-3.5 px-3">Timestamp</th>
                        <th class="py-3.5 px-3">User ID</th>
                        <th class="py-3.5 px-3">Role</th>
                        <th class="py-3.5 px-3">Action</th>
                        <th class="py-3.5 px-3">Target Record</th>
                        <th class="py-3.5 px-3">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE8DF]">
                    @forelse($auditLogs as $log)
                        <tr class="hover:bg-nk-cream/60 transition">
                            <td class="py-4 px-3 text-[13px] text-nk-olive/70 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($log->logged_at)->format('d M Y, H:i:s') }}
                            </td>
                            <td class="py-4 px-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded-md border border-[#EAE2D7] bg-nk-cream/70 text-[13px] font-semibold text-nk-olive">
                                    {{ $log->actor_id }}
                                </span>
                            </td>
                            <td class="py-4 px-3 text-[13.5px] text-nk-olive/80 whitespace-nowrap">
                                {{ $log->actor_role }}
                            </td>
                            <td class="py-4 px-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-md bg-nk-soft-peach/80 border border-[#F3D5C5] text-nk-olive text-xs font-semibold">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-4 px-3 text-[13.5px] font-semibold text-nk-olive whitespace-nowrap">
                                {{ $log->target_record }}
                            </td>
                            <td class="py-4 px-3 text-[13.5px] text-nk-olive/75 leading-relaxed">
                                {{ $log->details }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-nk-olive/60">No audit entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $auditLogs->links() }}
        </div>
    </section>
@endsection