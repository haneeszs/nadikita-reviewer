@extends('layouts.app')

@section('title', 'Risk & Alert Monitor')
@section('header_title', 'Welfare Risk Index and Alert Management')
@section('header_subtitle', 'Rule-based monitoring, follow-up verification & evidence tracking')

@section('content')
    <!-- KPI Summary Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-coral shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">High Risk</p>
            <p class="text-3xl font-serif font-bold text-nk-coral mt-1">{{ $stats['high'] }}</p>
        </div>
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-peach shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Moderate Risk</p>
            <p class="text-3xl font-serif font-bold text-nk-peach mt-1">{{ $stats['moderate'] }}</p>
        </div>
        <div class="bg-nk-white p-5 rounded-2xl border-l-4 border-nk-sage shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Low Risk</p>
            <p class="text-3xl font-serif font-bold text-nk-sage mt-1">{{ $stats['low'] }}</p>
        </div>
        <div class="bg-nk-soft-peach p-5 rounded-2xl border border-nk-peach/50 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">Unreviewed Alerts</p>
            <p class="text-3xl font-serif font-bold text-nk-olive mt-1">{{ $stats['unreviewed'] }}</p>
        </div>
        <div class="bg-nk-white p-5 rounded-2xl border border-nk-sage/40 shadow-sm">
            <p class="text-xs uppercase tracking-wider text-nk-olive/70 font-semibold">False Positives</p>
            <p class="text-3xl font-serif font-bold text-nk-olive mt-1">{{ $stats['false_positives'] }}</p>
        </div>
    </section>

    <!-- Rule-Based Alert Form (30%) + Timestamped Alerts Table (70%) -->
    <section class="grid grid-cols-1 lg:grid-cols-10 gap-6">
        <div class="lg:col-span-3 bg-nk-white p-5 rounded-2xl border border-nk-peach/40 shadow-sm self-start">
            <h3 class="text-xl font-serif font-bold mb-1">Rule-Based Alert</h3>
            <p class="text-xs text-nk-olive/70 mb-4">Saves timestamped for management review.</p>

            <form action="{{ route('reviewer.alerts.store') }}" method="POST" class="space-y-3.5 text-sm">
                @csrf
                <div class="grid grid-cols-2 gap-2.5">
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

        <div class="lg:col-span-7 bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                <h3 class="text-xl font-serif font-bold">Timestamped Alerts</h3>
                <div class="flex flex-wrap gap-1.5 text-xs">
                    <a href="{{ route('reviewer.dashboard') }}" class="px-3.5 py-1.5 rounded-full font-medium transition {{ !$riskFilter ? 'bg-nk-olive text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">All</a>
                    <a href="{{ route('reviewer.dashboard', ['risk' => 'high']) }}" class="px-3.5 py-1.5 rounded-full font-medium transition {{ $riskFilter === 'high' ? 'bg-nk-coral text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">High Risk</a>
                    <a href="{{ route('reviewer.dashboard', ['risk' => 'moderate']) }}" class="px-3.5 py-1.5 rounded-full font-medium transition {{ $riskFilter === 'moderate' ? 'bg-nk-peach text-nk-olive' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">Moderate</a>
                    <a href="{{ route('reviewer.dashboard', ['risk' => 'low']) }}" class="px-3.5 py-1.5 rounded-full font-medium transition {{ $riskFilter === 'low' ? 'bg-nk-sage text-nk-white' : 'bg-nk-cream text-nk-olive hover:bg-nk-soft-peach' }}">Low</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-[15px] border-collapse">
                    <thead>
                        <tr class="border-b border-[#E6DDD3] text-xs font-bold uppercase tracking-wider text-nk-olive/60">
                            <th class="py-3.5 px-3">Alert / Time</th>
                            <th class="py-3.5 px-3 text-center">IDs</th>
                            <th class="py-3.5 px-3">Trigger &amp; Evidence</th>
                            <th class="py-3.5 px-3">Risk Level</th>
                            <th class="py-3.5 px-3">Status &amp; Follow-Up</th>
                            <th class="py-3.5 px-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFE8DF]">
                        @forelse($alerts as $alert)
                            <tr class="hover:bg-nk-cream/60 transition">
                                <td class="py-5 px-3 align-top whitespace-nowrap">
                                    <div class="font-bold text-[15px] text-nk-olive tracking-tight">{{ $alert->alert_code }}</div>
                                    <div class="text-[13px] text-nk-olive/60 mt-1.5">
                                        {{ $alert->created_at->format('d M Y, H:i') }}
                                    </div>
                                </td>

                                <td class="py-5 px-3 align-top whitespace-nowrap text-center">
                                    <span class="inline-block px-2.5 py-1 rounded-md border border-nk-sage/50 bg-nk-cream font-mono text-[13px] font-semibold text-nk-olive whitespace-nowrap">
                                        {{ $alert->child_id }}
                                    </span>
                                    <div class="font-mono text-[13px] text-nk-olive/60 mt-2 whitespace-nowrap">
                                        {{ $alert->staff_id }}
                                    </div>
                                </td>

                                <td class="py-5 px-3 align-top min-w-[270px] max-w-md">
                                    <p class="font-semibold text-[15px] text-nk-olive">{{ $alert->rule->rule_name }}</p>
                                    <p class="text-[13.5px] text-nk-olive/75 leading-relaxed mt-1">{{ $alert->supporting_data }}</p>

                                    @if($alert->recording_ref && strtolower(trim($alert->recording_ref)) !== 'none')
                                        <div class="mt-2.5">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-nk-cream text-nk-olive/80 border border-[#E2D8CC] font-mono text-xs whitespace-nowrap">
                                                <span>🔒</span>
                                                <span>{{ $alert->recording_ref }}</span>
                                                <span class="text-nk-olive/50">(unchangeable)</span>
                                            </span>
                                        </div>
                                    @else
                                        <p class="mt-2 text-xs italic text-nk-olive/45">
                                            No media vault file attached
                                        </p>
                                    @endif
                                </td>

                                <td class="py-5 px-3 align-top whitespace-nowrap">
                                    @if($alert->risk_level === 'high')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-bold bg-nk-coral text-nk-white whitespace-nowrap">
                                            High Risk
                                        </span>
                                    @elseif($alert->risk_level === 'moderate')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-bold bg-nk-peach text-nk-olive whitespace-nowrap">
                                            Moderate Risk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-bold bg-nk-sage text-nk-white whitespace-nowrap">
                                            Low Risk
                                        </span>
                                    @endif
                                </td>

                                <td class="py-5 px-3 align-top min-w-[180px]">
                                    <span class="font-semibold text-sm text-nk-olive capitalize block">
                                        {{ str_replace('_', ' ', $alert->review_status) }}
                                    </span>
                                    <p class="text-[13px] text-nk-olive/65 leading-relaxed mt-1">
                                        {{ $alert->management_follow_up ?? 'Awaiting management action.' }}
                                    </p>
                                </td>

                                <td class="py-5 px-3 align-top text-right whitespace-nowrap">
                                    @if($alert->review_status !== 'closed')
                                        <form action="{{ route('reviewer.alerts.close', $alert) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="px-3.5 py-1.5 rounded-lg bg-nk-soft-peach hover:bg-nk-peach text-nk-olive text-[13px] font-semibold transition whitespace-nowrap">
                                                Close
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-md bg-nk-sage/15 text-[13px] text-nk-sage font-semibold">
                                            Closed
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-sm text-nk-olive/60">No alerts found for this filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection