

@extends('layouts.app')

@section('title', 'Rule Configurations')
@section('header_title', 'Rule Detection Configurations')
@section('header_subtitle', 'Manage thresholds, risk levels, and active rule triggers')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add New Rule Form -->
        <div class="bg-nk-white p-6 rounded-2xl border border-nk-peach/40 shadow-sm h-fit">
            <h3 class="text-lg font-bold mb-1">Add New Detection Rule</h3>
            <p class="text-xs text-nk-olive/70 mb-4">Define a new configurable rule threshold for monitoring.</p>

            <form action="{{ route('reviewer.rules.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">Rule Code</label>
                    <input type="text" name="rule_code" placeholder="RULE_UNATTENDED_15" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 uppercase">
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Rule Name</label>
                    <input type="text" name="rule_name" placeholder="Child Unattended Duration" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Threshold Value</label>
                        <input type="number" name="threshold_value" min="1" placeholder="15" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Unit</label>
                        <input type="text" name="threshold_unit" placeholder="minutes" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Default Risk Category</label>
                    <select name="default_risk_level" required class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50">
                        <option value="low">Low Risk</option>
                        <option value="moderate">Moderate Risk</option>
                        <option value="high">High Risk</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-nk-olive text-nk-white font-semibold hover:bg-nk-olive/90 transition">
                    Create Rule
                </button>
            </form>
        </div>

        <!-- Existing Rules List -->
        <div class="lg:col-span-2 bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm">
            <h3 class="text-lg font-bold mb-1">Active & Configurable Thresholds</h3>
            <p class="text-xs text-nk-olive/70 mb-4">Every modification is automatically recorded in the Permanent Audit Log.</p>

            <div class="space-y-3">
                @foreach($rules as $rule)
                    <form action="{{ route('reviewer.rules.update', $rule) }}" method="POST"
                          class="flex flex-wrap items-center justify-between gap-4 p-4 rounded-xl bg-nk-cream border border-nk-sage/30 text-sm">
                        @csrf @method('PATCH')

                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-nk-olive">{{ $rule->rule_name }}</span>
                                <span class="px-2 py-0.5 rounded bg-nk-white border border-nk-sage/40 font-mono text-[11px]">{{ $rule->rule_code }}</span>
                            </div>
                            <p class="text-xs text-nk-olive/70">Unit: {{ $rule->threshold_unit }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <div>
                                <label class="block text-[10px] uppercase text-nk-olive/60 font-semibold">Threshold</label>
                                <input type="number" name="threshold_value" value="{{ $rule->threshold_value }}"
                                       class="w-20 px-2.5 py-1.5 rounded-lg bg-nk-white border border-nk-sage text-center font-bold">
                            </div>

                            <div>
                                <label class="block text-[10px] uppercase text-nk-olive/60 font-semibold">Risk Label</label>
                                <select name="default_risk_level" class="px-2.5 py-1.5 rounded-lg bg-nk-white border border-nk-sage text-xs font-semibold">
                                    <option value="low" @selected($rule->default_risk_level === 'low')>Low Risk</option>
                                    <option value="moderate" @selected($rule->default_risk_level === 'moderate')>Moderate Risk</option>
                                    <option value="high" @selected($rule->default_risk_level === 'high')>High Risk</option>
                                </select>
                            </div>

                            <label class="flex items-center gap-1.5 text-xs font-medium cursor-pointer pt-4">
                                <input type="checkbox" name="is_active" value="1" @checked($rule->is_active) class="accent-nk-olive w-4 h-4">
                                Active
                            </label>

                            <div class="pt-4">
                                <button class="px-4 py-1.5 rounded-lg bg-nk-sage text-nk-white text-xs font-semibold hover:bg-nk-olive transition">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endsection