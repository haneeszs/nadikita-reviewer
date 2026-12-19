<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DetectionRule;
use App\Models\WelfareAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReviewerPortalController extends Controller
{
    public function overview()
{
    $stats = [
        'high' => WelfareAlert::where('risk_level', 'high')->count(),
        'moderate' => WelfareAlert::where('risk_level', 'moderate')->count(),
        'low' => WelfareAlert::where('risk_level', 'low')->count(),
        'unreviewed' => WelfareAlert::where('review_status', 'unreviewed')->count(),
        'active_rules' => DetectionRule::where('is_active', true)->count(),
        'audit_count' => AuditLog::count(),
    ];

    $recentLogs = AuditLog::latest('logged_at')->take(4)->get();

    return view('reviewer.overview', compact('stats', 'recentLogs'));
}
    // PAGE 1: Alert Monitor
    public function index(Request $request)
    {
        $riskFilter = $request->query('risk');

        $alerts = WelfareAlert::with('rule')
            ->when($riskFilter, fn($q) => $q->where('risk_level', $riskFilter))
            ->latest('incident_occurred_at')
            ->get();

        $rules = DetectionRule::where('is_active', true)->get();

        $stats = [
            'high' => WelfareAlert::where('risk_level', 'high')->count(),
            'moderate' => WelfareAlert::where('risk_level', 'moderate')->count(),
            'low' => WelfareAlert::where('risk_level', 'low')->count(),
            'unreviewed' => WelfareAlert::where('review_status', 'unreviewed')->count(),
            'false_positives' => WelfareAlert::where('is_false_positive', true)->count(),
        ];

        return view('reviewer.dashboard', compact('alerts', 'rules', 'stats', 'riskFilter'));
    }

    public function storeAlert(Request $request)
    {
        $validated = $request->validate([
            'child_id' => 'required|string|max:20',
            'staff_id' => 'required|string|max:20',
            'detection_rule_id' => 'required|exists:detection_rules,id',
            'risk_level' => 'required|in:low,moderate,high',
            'supporting_data' => 'required|string',
            'recording_file'    => 'required|file|mimetypes:video/mp4,audio/mpeg,video/3gpp,audio/3gpp|max:51200',
        ]);

        // Save the uploaded MP4/MP3 file into storage/app/public/recordings
        $storedPath = $request->file('recording_file')->store('recordings', 'public');

        $alert = WelfareAlert::create([
            'alert_code' => 'ALT-' . strtoupper(uniqid()),
            'child_id' => $validated['child_id'],
            'staff_id' => $validated['staff_id'],
            'detection_rule_id' => $validated['detection_rule_id'],
            'risk_level' => $validated['risk_level'],
            'supporting_data' => $validated['supporting_data'],
            'recording_ref' => $storedPath,
            'incident_occurred_at' => now(),
        ]);

        AuditLog::create([
            'actor_id' => 'REV-01',
            'actor_role' => 'Third-Party Reviewer',
            'action' => 'CREATED_ALERT',
            'target_record' => $alert->alert_code,
            'details' => "Logged {$alert->risk_level} risk alert for {$alert->child_id}.",
        ]);

        return back()->with('success', 'Timestamped alert published to shared database.');
    }

    public function closeAlert(WelfareAlert $alert)
    {
        $alert->update(['review_status' => 'closed']);

        AuditLog::create([
            'actor_id' => 'REV-01',
            'actor_role' => 'Third-Party Reviewer',
            'action' => 'CLOSED_RECORD',
            'target_record' => $alert->alert_code,
            'details' => "Closed alert record for {$alert->child_id}. Original recording retained.",
        ]);

        return back()->with('success', 'Alert record closed and logged.');
    }

    // PAGE 2: Rule Configurations
    public function rules()
    {
        $rules = DetectionRule::orderBy('id')->get();
        return view('reviewer.rules', compact('rules'));
    }

   public function storeRule(Request $request)
{
    $validated = $request->validate([
        'rule_name' => 'required|string|max:100',
        'threshold_value' => 'required|integer|min:1',
        'threshold_unit' => 'required|string|max:40',
        'default_risk_level' => 'required|in:low,moderate,high',
    ]);

    $slug = Str::upper(Str::slug(Str::words($validated['rule_name'], 2, ''), '_'));
    $baseCode = "RULE_{$slug}_{$validated['threshold_value']}";
    $ruleCode = DetectionRule::where('rule_code', $baseCode)->exists()
        ? $baseCode . '_' . rand(10, 99)
        : $baseCode;

    $validated['rule_code'] = $ruleCode;
    $rule = DetectionRule::create($validated);

    AuditLog::create([
        'actor_id' => 'REV-01',
        'actor_role' => 'Third-Party Reviewer',
        'action' => 'CREATED_RULE',
        'target_record' => $rule->rule_code,
        'details' => "Created rule '{$rule->rule_name}' ({$rule->threshold_value} {$rule->threshold_unit}).",
    ]);

    return back()->with('success', 'New rule added and recorded in activity history.');
}

    public function updateRule(Request $request, DetectionRule $rule)
    {
        $validated = $request->validate([
            'threshold_value' => 'required|integer|min:1',
            'default_risk_level' => 'required|in:low,moderate,high',
        ]);

        $rule->update([
            'threshold_value' => $validated['threshold_value'],
            'default_risk_level' => $validated['default_risk_level'],
            'is_active' => $request->has('is_active'),
        ]);

        AuditLog::create([
            'actor_id' => 'REV-01',
            'actor_role' => 'Third-Party Reviewer',
            'action' => 'UPDATED_RULE',
            'target_record' => $rule->rule_code,
            'details' => "Updated threshold to {$rule->threshold_value} {$rule->threshold_unit} ({$rule->default_risk_level} risk).",
        ]);

        return back()->with('success', 'Rule threshold updated and logged.');
    }

    // PAGE 3: Unchangeable Audit Log (activity history)
    public function auditLogs(Request $request)
    {
        $actionFilter = $request->query('action');

        $auditLogs = AuditLog::when($actionFilter, fn($q) => $q->where('action', $actionFilter))
            ->latest('logged_at')
            ->paginate(12)
            ->withQueryString();

        return view('reviewer.audit', compact('auditLogs', 'actionFilter'));
    }
}