@extends('layouts.app')

@section('title', 'Rule Configurations')
@section('header_title', 'Rule Detection Configurations')
@section('header_subtitle', 'Manage thresholds, risk levels, and active rule triggers')

@section('content')
    <section class="grid grid-cols-1 lg:grid-cols-10 gap-6">
        <!-- Add New Rule Form (30% width) -->
        <div class="lg:col-span-3 bg-nk-white p-6 rounded-2xl border border-nk-peach/40 shadow-sm self-start">
            <h3 class="text-xl font-serif font-bold mb-1">Add New Detection Rule</h3>
            <p class="text-xs text-nk-olive/70 mb-4">Define a new configurable rule threshold for monitoring.</p>

            <form action="{{ route('reviewer.rules.store') }}" method="POST" class="space-y-3.5 text-sm">
                @csrf

                <div>
                    <label class="block text-xs font-semibold mb-1">Rule Name</label>
                    <input type="text" name="rule_name" placeholder="Child Unattended Duration" required
                           class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 focus:outline-none focus:border-nk-olive">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Threshold Value</label>
                        <input type="number" name="threshold_value" min="1" placeholder="15" required
                               class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 focus:outline-none focus:border-nk-olive">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Unit</label>
                        <input type="text" name="threshold_unit" placeholder="minutes" required
                               class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 focus:outline-none focus:border-nk-olive">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Default Risk Category</label>
                    <select name="default_risk_level" required
                            class="w-full px-3 py-2 rounded-lg bg-nk-cream border border-nk-sage/50 focus:outline-none focus:border-nk-olive">
                        <option value="low">Low Risk</option>
                        <option value="moderate">Moderate Risk</option>
                        <option value="high">High Risk</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-nk-olive text-nk-white font-semibold hover:bg-nk-olive/90 transition">
                    Create Rule
                </button>
            </form>
        </div>

        <!-- Configurable Rules List (70% width) -->
        <div class="lg:col-span-7 bg-nk-white p-6 rounded-2xl border border-nk-sage/40 shadow-sm space-y-4">
            <div>
                <h3 class="text-xl font-serif font-bold">Active &amp; Configurable Thresholds</h3>
                <p class="text-xs text-nk-olive/70 mt-0.5">Every modification is automatically recorded in the Permanent Audit Log.</p>
            </div>

            <div class="space-y-3.5">
                @foreach($rules as $rule)
                    <form action="{{ route('reviewer.rules.update', $rule) }}" method="POST"
                          class="p-4 rounded-xl bg-nk-cream/70 border border-[#EAE2D7] flex flex-wrap items-center justify-between gap-4">
                        @csrf @method('PATCH')

                        <div class="min-w-[210px]">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-[15px] text-nk-olive">{{ $rule->rule_name }}</span>
                                <!--<span class="text-xs font-semibold px-2.5 py-0.5 rounded-md bg-nk-white border border-[#EAE2D7] text-nk-olive/80">
                                    {{ $rule->rule_code }}
                                </span> -->
                            </div>
                            <p class="text-[13px] text-nk-olive/65 mt-1">Unit: {{ $rule->threshold_unit }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-sm">
                            <div>
                                <label class="block text-[10px] uppercase font-bold tracking-wider text-nk-olive/60 mb-1">Threshold</label>
                                <input type="number" name="threshold_value" value="{{ $rule->threshold_value }}" min="1" required
                                       class="w-20 px-2.5 py-1.5 rounded-lg bg-nk-white border border-[#EAE2D7] text-center font-semibold text-nk-olive focus:outline-none focus:border-nk-olive">
                            </div>

                            <div>
                                <label class="block text-[10px] uppercase font-bold tracking-wider text-nk-olive/60 mb-1">Risk Label</label>
                                <select name="default_risk_level"
                                        class="px-3 py-1.5 rounded-lg bg-nk-white border border-[#EAE2D7] font-medium text-nk-olive focus:outline-none focus:border-nk-olive">
                                    <option value="low" {{ $rule->default_risk_level === 'low' ? 'selected' : '' }}>Low Risk</option>
                                    <option value="moderate" {{ $rule->default_risk_level === 'moderate' ? 'selected' : '' }}>Moderate Risk</option>
                                    <option value="high" {{ $rule->default_risk_level === 'high' ? 'selected' : '' }}>High Risk</option>
                                </select>
                            </div>

                            <label class="inline-flex items-center gap-1.5 text-[13px] font-medium text-nk-olive cursor-pointer mt-4">
                                <input type="checkbox" name="is_active" {{ $rule->is_active ? 'checked' : '' }}
                                       class="rounded border-nk-sage text-nk-olive focus:ring-nk-olive">
                                <span>Active</span>
                            </label>

                            <button type="submit"
                                    class="mt-4 px-4 py-1.5 rounded-lg bg-nk-sage text-nk-white text-[13px] font-semibold hover:bg-nk-sage/90 transition">
                                Save Changes
                            </button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    </section>
@endsection