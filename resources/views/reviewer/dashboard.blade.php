@extends('layouts.app')

@section('title', 'Risk & Alert Monitor')
@section('header_title', 'Welfare Risk Index & Alert Oversight')
@section('header_subtitle', 'Rule-based monitoring, follow-up verification & evidence tracking')

@section('content')
    <!-- KPI Summary Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-coral shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">High Risk</p>
            <p class="text-3xl font-bold text-nk-coral mt-1">{{ $stats['high'] }}</p>
        </div>
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-peach shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Moderate Risk</p>
            <p class="text-3xl font-bold text-nk-peach mt-1">{{ $stats['moderate'] }}</p>
        </div>
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-sage shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Low Risk</p>
            <p class="text-3xl font-bold text-nk-sage mt-1">{{ $stats['low'] }}</p>
        </div>
        <div class="bg-nk-soft-peach p-5 rounded-2xl border border-nk-peach/50 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Unreviewed Alerts</p>
            <p class="text-3xl font-bold text-nk-olive mt-1">{{ $stats['unreviewed'] }}</p>
        </div>
        <div class="bg-nk-white p-5 rounded-2xl border border-nk-sage/40 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">False Positives</p>
            <p class="text-3xl font-bold text-nk-olive mt-1">{{ $stats['false_positives'] }}</p>
        </div>
    </section>

    <!-- Log New Rule-Based Event Form + Alerts Table -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Create Alert Card -->
        <div class="bg-nk-white p-6 rounded-2xl border border-nk-peach/40 shadow-sm">
            <h3 class="text-lg font-bold mb-1">Rule-Based Alert</h3>
            <p class="text-xs text-nk-olive/70 mb-4">Saves timestamped to shared DB for management review.</p>

            <form action="{{ route('reviewer.alerts.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Child ID (Anonymized)</label>
                        <input type="text" name="child_id" placeholder="CHD-012" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 focus:outline-none focus:border-nk-olive">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Staff ID</label>
                        <input type="text" name="staff_id" placeholder="STF-003" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 focus:outline-none focus:border-nk-olive">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Triggering Rule</label>
                    <select name="detection_rule_id" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                        @foreach($rules as $rule)
                            <option value="{{ $rule->id }}">{{ $rule->rule_name }} ({{ $rule->threshold_value }} {{ $rule->threshold_unit }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Welfare Risk Category</label>
                    <select name="risk_level" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                        <option value="low">Low Risk</option>
                        <option value="moderate">Moderate Risk</option>
                        <option value="high">High Risk</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Supporting Data Summary</label>
                    <textarea name="supporting_data" rows="2" placeholder="e.g., Crying exceeded 30-minute threshold (36 mins)." required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Original Recording</label>
                    <input type="text" name="recording_ref" placeholder="REC-20261203-CAM02.mp4" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-nk-olive text-nk-white font-semibold hover:bg-nk-olive/90 transition">
                    Publish Alert
                </button>
            </form>
        </div>

        <!-- Alerts Queue Table -->
        <div class="lg:col-span-2 bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm">
            <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                <h3 class="text-lg font-bold">Timestamped Welfare Alerts</h3>
                <div class="flex gap-1.5 text-xs">
                    <a href="{{ route('reviewer.dashboard') }}" class="px-3 py-1 rounded-full {{ !$riskFilter ? 'bg-nk-olive text-nk-white' : 'bg-nk-cream text-nk-olive' }}">All</a>
                    <a href="{{ route('reviewer.dashboard', ['risk' => 'high']) }}" class="px-3 py-1 rounded-full {{ $riskFilter === 'high' ? 'bg-nk-coral text-nk-white' : 'bg-nk-cream text-nk-olive' }}">High Risk</a>
                    <a href="{{ route('reviewer.dashboard', ['risk' => 'moderate']) }}" class="px-3 py-1 rounded-full {{ $riskFilter === 'moderate' ? 'bg-nk-peach text-nk-olive' : 'bg-nk-cream text-nk-olive' }}">Moderate</a>
                    <a href="{{ route('reviewer.dashboard', ['risk' => 'low']) }}" class="px-3 py-1 rounded-full {{ $riskFilter === 'low' ? 'bg-nk-sage text-nk-white' : 'bg-nk-cream text-nk-olive' }}">Low</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-nk-peach/40 text-xs uppercase text-nk-olive/70">
                            <th class="py-3 px-2">Alert / Time</th>
                            <th class="py-3 px-2">IDs</th>
                            <th class="py-3 px-2">Trigger & Evidence</th>
                            <th class="py-3 px-2">Risk Level</th>
                            <th class="py-3 px-2">Status & Follow-Up</th>
                            <th class="py-3 px-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-nk-cream">
                        @forelse($alerts as $alert)
                            <tr class="hover:bg-nk-soft-peach/30">
                                <!-- Line 1: Alert ID & Tarikh -->
                                <td class="py-4 px-3 align-top whitespace-nowrap">
                                    <div class="font-bold text-nk-olive">{{ $alert->alert_code }}</div>
                                    <div class="text-xs text-nk-olive/70 mt-1">
                                        {{ $alert->created_at->format('d M Y, H:i') }}
                                    </div>
                                </td>

                                <!-- Line 2: Child ID & Staff ID -->
                                <td class="py-4 px-3 align-top whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-md border border-nk-sage/50 bg-nk-white font-mono text-xs font-semibold text-nk-olive whitespace-nowrap">
                                        {{ $alert->child_id }}
                                    </span>
                                    <div class="font-mono text-xs text-nk-olive/70 mt-1.5 whitespace-nowrap">
                                        {{ $alert->staff_id }}
                                    </div>
                                </td>
                                <td class="py-3 px-2 max-w-xs">
                                    <p class="font-semibold text-xs">{{ $alert->rule->rule_name }}</p>
                                    <p class="text-xs text-nk-olive/80">{{ $alert->supporting_data }}</p>
                                    <span class="inline-block mt-1 text-[11px] px-2 py-0.5 rounded bg-nk-cream text-nk-olive/70 border border-nk-olive/20">
                                        🔒 {{ $alert->recording_ref }} (Immutable)
                                    </span>
                                </td>
                                <td class="py-4 px-3 align-top whitespace-nowrap">
                                    @if($alert->risk_level === 'high')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-nk-coral text-nk-white whitespace-nowrap">
                                            High Risk
                                        </span>
                                    @elseif($alert->risk_level === 'moderate')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-nk-peach text-nk-olive whitespace-nowrap">
                                            Moderate Risk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-nk-sage text-nk-white whitespace-nowrap">
                                            Low Risk
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-xs">
                                    <span class="font-semibold capitalize">{{ str_replace('_', ' ', $alert->review_status) }}</span>
                                    <p class="text-nk-olive/70">{{ $alert->management_follow_up ?? 'Awaiting management action.' }}</p>
                                </td>
                                <td class="py-3 px-2">
                                    @if($alert->review_status !== 'closed')
                                        <form action="{{ route('reviewer.alerts.close', $alert) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="px-3 py-1 rounded-lg bg-nk-soft-peach hover:bg-nk-peach text-nk-olive text-xs font-semibold transition">
                                                Close
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-nk-sage font-semibold">Closed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-sm text-nk-olive/60">No alerts found for this filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection