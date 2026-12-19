@extends('layouts.app')

@section('title', 'Alert Monitor')
@section('header_title', 'Alert Monitor')
@section('header_subtitle', 'Create and view recent alerts, check rules,CNN audio and anomaly score.')

@section('content')
    <!-- 1. KPI Summary Cards -->
  <!--  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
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
    </section> -->

    <!-- 2. Create Alert (FYP 1 Simulated Signal Input + Real File Upload) -->
    <section class="bg-nk-white p-6 rounded-3xl border border-nk-peach/40 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <div class="flex items-center gap-2.5">
                    <h3 class="text-xl font-serif font-bold text-nk-olive">Create Alert</h3>
                </div>
                <p class="text-[13px] text-nk-olive/70 mt-1">
                   To create and save new Alert.
                </p>
            </div>

            <!-- Toggle Button for How Risk Is Checked -->
            <button type="button" onclick="document.getElementById('riskGuidePanel').classList.toggle('hidden')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-nk-cream hover:bg-nk-soft-peach/60 border border-[#EAE2D7] text-xs font-semibold text-nk-olive transition">
                <span class="w-4 h-4 rounded-full bg-nk-olive text-nk-cream text-[10px] font-bold flex items-center justify-center">?</span>
                <span>How Risk Is Checked</span>
            </button>
        </div>

        <!-- Collapsible 3-Step Guide -->
        <div id="riskGuidePanel" class="hidden mb-6 p-4 rounded-2xl bg-nk-cream/80 border border-[#EAE2D7]">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-[#E2ECE1] text-nk-olive text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                    <div>
                        <p class="font-bold text-nk-olive">Rule Trigger (Simulated · FYP 2) </p>
                        <p class="text-[11.5px] text-nk-olive/70 mt-0.5">Flags long crying times or repeated alerts for the same child.</p>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-nk-soft-peach text-nk-olive text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                    <div>
                        <p class="font-bold text-nk-olive">Audio Voice (CNN · FYP 2)</p>
                        <p class="text-[11.5px] text-nk-olive/70 mt-0.5">Will automatically classify normal, hungry, or distress crying from uploaded audio.</p>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-nk-soft-peach text-nk-olive text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                    <div>
                        <p class="font-bold text-nk-olive">Anomaly Score (Isolation Forest · FYP 2)</p>
                        <p class="text-[11.5px] text-nk-olive/70 mt-0.5">Will automatically spot unusual staffing, room crowding, or attendance.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clean 3-Column Form -->
        <form id="alertForm" action="{{ route('reviewer.alerts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">Child ID</label>
                    <input type="text" name="child_id" placeholder="CHD-012" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive placeholder:text-xs focus:outline-none focus:border-nk-olive">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">Staff ID</label>
                    <input type="text" name="staff_id" placeholder="STF-003" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive placeholder:text-xs focus:outline-none focus:border-nk-olive">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">Original Recording</label>
                    <input type="file" name="recording_file" accept=".mp4,.mp3,.3gp,video/mp4,audio/mpeg,video/3gpp,audio/3gpp" required
                           class="w-full px-3 py-2 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-nk-olive file:text-nk-white hover:file:bg-nk-olive/90 cursor-pointer">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">1. Simulated Rule Trigger</label>
                    <select id="ruleSelect" name="detection_rule_id" onchange="calculateWelfareRisk()" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive focus:outline-none focus:border-nk-olive">
                        @foreach($rules as $rule)
                            <option value="{{ $rule->id }}" data-risk="{{ $rule->default_risk_level }}">
                                {{ $rule->rule_name }} ({{ $rule->threshold_value }} {{ $rule->threshold_unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">
                        2. Simulated CNN Audio
                    </label>
                    <select id="audioSignal" onchange="calculateWelfareRisk()"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive focus:outline-none focus:border-nk-olive">
                        <option value="Normal Crying (0.14)" data-score="0">Normal Crying Detected</option>
                        <option value="Hungry Crying (0.68)" data-score="1">Hungry Crying Detected</option>
                        <option value="Distress Crying (0.92)" data-score="2">Distress Crying Detected</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">
                        3. Simulated Anomaly Score
                    </label>
                    <select id="anomalySignal" onchange="calculateWelfareRisk()"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive focus:outline-none focus:border-nk-olive">
                        <option value="Normal: Normal Operating Conditions (+0.18)" data-score="0">Normal — Normal Operating Conditions</option>
                        <option value="Staffing: Unexpected Staff Reduction (-0.18)" data-score="1">Staffing — Unexpected Staff Shortage</option>
                        <option value="Ratio: Low Staff-to-Person Ratio (-0.24)" data-score="1">Ratio — Low Staff-to-Person Ratio</option>
                        <option value="Crowding: Unexpected Occupancy Spike (-0.22)" data-score="1">Crowding — Unexpected High Occupancy </option>
                        <option value="Attendance: Irregular Attendance Pattern (-0.15)" data-score="1">Attendance — Irregular Attendance </option>
                        <option value="Combined: Staff Shortage & High Crowding (-0.64)" data-score="2">Combined — Staff Shortage &amp; High Crowding</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-end">
                <div class="sm:col-span-6">
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">Reviewer Notes &amp; Evidence</label>
                    <input type="text" id="supportingDataInput" name="supporting_data"
                           placeholder="e.g., Crying lasted over 30 mins during low-staff shift."
                           required class="w-full px-3.5 py-2.5 rounded-xl bg-nk-cream border border-nk-sage/50 text-xs text-nk-olive placeholder:text-xs focus:outline-none focus:border-nk-olive">
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-[13px] font-semibold text-nk-olive/85 mb-1.5">Risk Result</label>
                    <div class="px-3.5 py-2 rounded-xl bg-nk-cream border border-[#EAE2D7] flex items-center justify-between">
                        <span id="computedBadge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-nk-sage text-nk-white">
                            Low Risk
                        </span>
                        <select id="riskLevelSelect" name="risk_level" onchange="syncBadgeFromSelect()" required
                                class="bg-transparent text-xs font-medium text-nk-olive/80 focus:outline-none cursor-pointer">
                            <option value="low">Low</option>
                            <option value="moderate">Moderate</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <button type="submit"
                            class="w-full py-2.5 rounded-full bg-nk-olive text-nk-white text-[13px] font-semibold hover:bg-nk-olive/90 transition">
                        Publish Alert
                    </button>
                </div>
            </div>
        </form>
    </section>

    <!-- 3. Recent Alerts Table -->
    <section class="bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h3 class="text-xl font-serif font-bold text-nk-olive">Recent Alerts</h3>
                <p class="text-xs text-nk-olive/65 mt-0.5">All recorded welfare alerts and follow-up statuses.</p>
            </div>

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
                        <th class="py-3.5 px-3 w-[15%]">Alert / Time</th>
                        <th class="py-3.5 px-3 text-center w-[10%]">IDs</th>
                        <th class="py-3.5 px-4 w-[40%]">Trigger &amp; Evidence</th>
                        <th class="py-3.5 px-3 w-[11%]">Risk Level</th>
                        <th class="py-3.5 px-3 w-[17%]">Status &amp; Follow-Up</th>
                        <th class="py-3.5 px-3 text-right w-[7%]">Action</th>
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
                                <span class="inline-block px-2.5 py-1 rounded-md border border-[#EAE2D7] bg-nk-cream/70 text-[13px] font-semibold text-nk-olive whitespace-nowrap">
                                    {{ $alert->child_id }}
                                </span>
                                <div class="text-[13px] text-nk-olive/60 mt-2 whitespace-nowrap">
                                    {{ $alert->staff_id }}
                                </div>
                            </td>

                           <!-- Wider Trigger & Evidence Column -->
                        <td class="py-5 px-4 align-top min-w-[360px]">
                            @php
                                $rawEvidence = $alert->supporting_data ?? '';
                                $signalLine = null;
                                $notesText = $rawEvidence;

                                if (\Illuminate\Support\Str::contains($rawEvidence, '[Audio CNN:')) {
                                    $parts = explode('[Audio CNN:', $rawEvidence, 2);
                                    $notesText = trim($parts[0]);
                                    $signalLine = '[Audio CNN:' . trim($parts[1]);
                                }
                            @endphp

                            <p class="font-semibold text-[15px] text-nk-olive">{{ $alert->rule->rule_name }}</p>
                            <p class="text-[13.5px] text-nk-olive/75 leading-relaxed mt-1.5">{{ $notesText }}</p>

                            @if($signalLine)
                                <p class="text-xs font-medium text-nk-olive/65 mt-2 leading-relaxed">
                                    {{ $signalLine }}
                                </p>
                            @endif

                          @if($alert->recording_ref && strtolower(trim($alert->recording_ref)) !== 'none')
                        <div class="mt-2">
                            @if(\Illuminate\Support\Str::startsWith($alert->recording_ref, 'recordings/'))
                                <a href="{{ asset('storage/' . $alert->recording_ref) }}" target="_blank"
                                title="{{ basename($alert->recording_ref) }}"
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-nk-cream/60 hover:bg-nk-soft-peach/60 text-nk-olive/80 border border-[#EAE2D7] text-[10px] font-medium transition">
                                    <span class="text-[9px]">🔒</span>
                                    <span>{{ \Illuminate\Support\Str::limit(basename($alert->recording_ref), 18) }}</span>
                                    <span class="text-nk-olive/50">(play)</span>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-nk-cream/40 text-nk-olive/60 border border-[#EFE8DF] text-[10px] font-normal">
                                    <span class="text-[9px]">🔒</span>
                                    <span>{{ $alert->recording_ref }}</span>
                                    <span class="text-nk-olive/40">(sample)</span>
                                </span>
                            @endif
                        </div>
                    @else
                        <p class="mt-2 text-[10.5px] italic text-nk-olive/40">
                            No media file attached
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

                            <td class="py-5 px-3 align-top min-w-[170px]">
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
    </section>

    <script>
        function syncBadgeFromSelect() {
            const val = document.getElementById('riskLevelSelect').value;
            const badge = document.getElementById('computedBadge');
            if (val === 'high') {
                badge.textContent = 'High Risk';
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-nk-coral text-nk-white';
            } else if (val === 'moderate') {
                badge.textContent = 'Moderate Risk';
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-nk-peach text-nk-olive';
            } else {
                badge.textContent = 'Low Risk';
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-nk-sage text-nk-white';
            }
        }

        function calculateWelfareRisk() {
            const ruleSelect = document.getElementById('ruleSelect');
            const audioSelect = document.getElementById('audioSignal');
            const anomalySelect = document.getElementById('anomalySignal');
            const riskSelect = document.getElementById('riskLevelSelect');

            const ruleRisk = ruleSelect.options[ruleSelect.selectedIndex]?.dataset?.risk || 'low';
            const audioScore = parseInt(audioSelect.options[audioSelect.selectedIndex]?.dataset?.score || '0', 10);
            const anomalyScore = parseInt(anomalySelect.options[anomalySelect.selectedIndex]?.dataset?.score || '0', 10);

            let score = 0;
            if (ruleRisk === 'high') score += 2;
            else if (ruleRisk === 'moderate') score += 1;

            score += audioScore;
            score += anomalyScore;

            if (score >= 4) {
                riskSelect.value = 'high';
            } else if (score >= 2) {
                riskSelect.value = 'moderate';
            } else {
                riskSelect.value = 'low';
            }

            syncBadgeFromSelect();
        }

        document.getElementById('alertForm').addEventListener('submit', function () {
        const textarea = document.getElementById('supportingDataInput');
        const audioVal = document.getElementById('audioSignal').value;
        const anomalyVal = document.getElementById('anomalySignal').value;
        const currentText = textarea.value.trim();

        if (currentText && !currentText.includes('[Audio CNN:')) {
            textarea.value = `${currentText}\n[Audio CNN: ${audioVal} | Isolation Forest: ${anomalyVal}]`;
        }
    });

        document.addEventListener('DOMContentLoaded', calculateWelfareRisk);
    </script>
@endsection