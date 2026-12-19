@extends('layouts.app')

@section('title', 'Dashboard Overview')
@section('header_title', 'Welcome, ' . (Auth::user()->name ?? 'Reviewer REV-01'))
@section('header_subtitle', 'Child Welfare Monitoring & Review Summary')

@section('content')
    <!-- Quick Status Summary -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-coral shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">High Risk Alerts</p>
            <p class="text-3xl font-serif font-bold text-nk-coral mt-1">{{ $stats['high'] }}</p>
            <p class="text-xs text-nk-olive/60 mt-1">Needs urgent check</p>
        </div>

        <div class="bg-nk-soft-peach p-5 rounded-2xl border border-nk-peach/50 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Unreviewed Alerts</p>
            <p class="text-3xl font-serif font-bold text-nk-olive mt-1">{{ $stats['unreviewed'] }}</p>
            <p class="text-xs text-nk-olive/60 mt-1">Waiting for management action</p>
        </div>

        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-sage shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Active Rules</p>
            <p class="text-3xl font-serif font-bold text-nk-sage mt-1">{{ $stats['active_rules'] }}</p>
            <p class="text-xs text-nk-olive/60 mt-1">Alert rules turned on</p>
        </div>

        <div class="bg-nk-white p-5 rounded-2xl border border-[#EAE2D7] shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Activities Records</p>
            <p class="text-3xl font-serif font-bold text-nk-olive mt-1">{{ $stats['audit_count'] }}</p>
            <p class="text-xs text-nk-olive/60 mt-1">Saved activity history</p>
        </div>
    </section>

    <!-- Website Pages (Choose Where to Go) -->
    <section class="space-y-3">
        <div>
            <h3 class="text-xl font-serif font-bold text-nk-olive">Quick Menu</h3>
            <p class="text-xs text-nk-olive/70 mt-0.5">Pick a section below or use the sidebar on the left.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Module 1: Alert Monitor -->
            <a href="{{ route('reviewer.dashboard') }}"
               class="group bg-nk-white p-6 rounded-2xl border border-nk-peach/40 hover:border-nk-coral/60 shadow-sm hover:shadow transition flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-nk-soft-peach text-nk-coral flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                    </div>
                    <h4 class="text-lg font-serif font-bold text-nk-olive group-hover:text-nk-coral transition">
                        Alert Monitor
                    </h4>
                    <p class="text-sm text-nk-olive/70 leading-relaxed mt-2">
                        Create and review alerts, test simulated rule triggers, CNN audio, and anomaly scores from center records.
                    </p> 
                </div>
                <div class="mt-6 pt-4 border-t border-[#EFE8DF] flex items-center justify-between text-xs font-semibold text-nk-olive">
                    <span>Open</span>
                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </div>
            </a>

            <!-- Module 2: Detection Rule -->
            <a href="{{ route('reviewer.rules') }}"
               class="group bg-nk-white p-6 rounded-2xl border border-nk-sage/40 hover:border-nk-sage shadow-sm hover:shadow transition flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-[#E2ECE1] text-nk-olive flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                        </svg>
                    </div>
                    <h4 class="text-lg font-serif font-bold text-nk-olive group-hover:text-nk-sage transition">
                        Detection Rules
                    </h4>
                    <p class="text-sm text-nk-olive/70 leading-relaxed mt-2">
                        Change crying time limits, set alert rules, update risk levels, and turn rules on or off.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-[#EFE8DF] flex items-center justify-between text-xs font-semibold text-nk-olive">
                    <span>Edit Rules</span>
                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </div>
            </a>

            <!-- Module 3: Activity History-->
            <a href="{{ route('reviewer.audit') }}"
               class="group bg-nk-white p-6 rounded-2xl border border-[#E6DDD3] hover:border-nk-olive/50 shadow-sm hover:shadow transition flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-nk-cream border border-[#EAE2D7] text-nk-olive flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h4 class="text-lg font-serif font-bold text-nk-olive">
                        Activity History
                    </h4>
                    <p class="text-sm text-nk-olive/70 leading-relaxed mt-2">
                        See a permanent record of who logged in, created alerts, changed rules, closed cases, and when it happened.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-[#EFE8DF] flex items-center justify-between text-xs font-semibold text-nk-olive">
                    <span>View History</span>
                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </div>
            </a>
        </div>
    </section>

    <!-- How Risk Scoring Works & Recent Activity Split -->
    <section class="grid grid-cols-1 lg:grid-cols-10 gap-6">
        <!-- How Welfare Risk Is Calculated -->
        <div class="lg:col-span-5 bg-nk-white p-6 rounded-2xl border border-[#E6DDD3] shadow-sm space-y-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-nk-olive">How Welfare Risk Is Checked</h3>
                <p class="text-xs text-nk-olive/65 mt-0.5">These three signals are combined to score risk as Low, Moderate, or High.</p>
            </div>

            <div class="space-y-3 text-xs">
                <div class="p-3.5 rounded-xl bg-nk-cream/70 border border-[#EAE2D7]">
                    <p class="font-bold text-nk-olive">1. Rule Trigger · simulated </p>
                    <p class="text-nk-olive/70 mt-1 leading-relaxed">Flags long crying times or repeated incidents for each Child ID.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-nk-cream/70 border border-[#EAE2D7]">
                    <p class="font-bold text-nk-olive">2.CNN Audio Voice Analysis · Simulated </p>
                    <p class="text-nk-olive/70 mt-1 leading-relaxed">Checks sound features to tell normal, hungry, and distress crying apart.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-nk-cream/70 border border-[#EAE2D7]">
                    <p class="font-bold text-nk-olive">3. Isolation Forest Anomaly Score · Simulated</p>
                    <p class="text-nk-olive/70 mt-1 leading-relaxed">Spots unusual patterns in staffing, room crowding, attendance from center records.</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity (50%) -->
        <div class="lg:col-span-5 bg-nk-white p-6 rounded-2xl border border-[#E6DDD3] shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-serif font-bold text-nk-olive">Recent Activity</h3>
                        <p class="text-xs text-nk-olive/65 mt-0.5">Latest actions saved in the Activity History.</p>
                    </div>
                    <a href="{{ route('reviewer.audit') }}" class="text-xs font-semibold text-nk-coral hover:underline">
                        View All
                    </a>
                </div>

                <div class="divide-y divide-[#EFE8DF]">
                    @forelse($recentLogs as $log)
                        <div class="py-3 flex items-start justify-between gap-3 text-xs">
                            <div>
                                <span class="inline-block px-2 py-0.5 rounded bg-nk-soft-peach/80 border border-[#F3D5C5] text-[11px] font-semibold text-nk-olive">
                                    {{ $log->action }}
                                </span>
                                <p class="text-nk-olive/80 mt-1">{{ $log->details }}</p>
                            </div>
                            <span class="text-[11px] text-nk-olive/55 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($log->logged_at)->format('d M, H:i') }}
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-xs text-nk-olive/60">No recent activity yet.</p>
                    @endforelse
                </div>
            </div>

            <!--<div class="mt-4 pt-3 border-t border-[#EFE8DF] flex items-center gap-2 text-xs text-nk-olive/70">
                <span class="w-2 h-2 rounded-full bg-nk-sage inline-block"></span>
                <span>Privacy Guard On — Child names are hidden; only Child IDs are shown.</span>
            </div> -->
        </div>
    </section>
@endsection