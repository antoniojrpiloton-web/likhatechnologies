@extends('layouts.admin')

@section('title', 'Telemetry API Guide — Likha Command Center')
@section('header', 'Connect Your Systems to Likha Command Center')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        <div>
            <h2 class="font-extrabold text-slate-900 text-base">1. Push Live Business &amp; Server Telemetry (Heartbeat)</h2>
            <p class="text-sm text-slate-600 mt-1">
                Configure any AnMari Technologies Laravel/Node system to POST metrics every 5–15 minutes using its unique <code class="font-mono text-blue-700">X-Likha-Key</code> header.
            </p>
        </div>

        <pre class="bg-slate-900 text-slate-100 rounded-xl p-4 text-xs overflow-x-auto font-mono">curl -X POST "{{ url('/api/v1/telemetry/heartbeat') }}" \
  -H "Content-Type: application/json" \
  -H "X-Likha-Key: {{ $systems->first()->telemetry_api_key ?? 'YOUR_SYSTEM_API_KEY' }}" \
  -d '{
    "active_tenants": 42,
    "total_users": 185,
    "online_terminals": 37,
    "daily_transactions": 1240,
    "daily_revenue": 185450.75,
    "active_subscriptions": 39,
    "expiring_soon_count": 3,
    "queue_pending": 0,
    "failed_jobs": 0,
    "disk_used_pct": 48.2,
    "memory_used_pct": 61.5,
    "php_version": "8.3.0",
    "laravel_version": "12.0"
  }'</pre>

        <div class="pt-3 border-t border-slate-200">
            <h2 class="font-extrabold text-slate-900 text-base">2. Push Critical Errors / Alerts</h2>
            <pre class="mt-2 bg-slate-900 text-slate-100 rounded-xl p-4 text-xs overflow-x-auto font-mono">curl -X POST "{{ url('/api/v1/telemetry/incident') }}" \
  -H "Content-Type: application/json" \
  -H "X-Likha-Key: {{ $systems->first()->telemetry_api_key ?? 'YOUR_SYSTEM_API_KEY' }}" \
  -d '{
    "severity": "critical",
    "source": "error_log",
    "title": "Payment webhook timeout",
    "message": "Upstream gateway timed out after 30s"
  }'</pre>
        </div>

        <div class="pt-3 border-t border-slate-200">
            <h2 class="font-extrabold text-slate-900 text-base">3. Public Auto-Update Endpoint for .exe &amp; .apk</h2>
            <p class="text-sm text-slate-600 mt-1">
                Desktop and mobile apps can query <code class="font-mono text-blue-700">GET {{ url('/api/v1/releases/likhapos/latest') }}</code> to check the latest version, SHA-256 checksum, and direct download link.
            </p>
        </div>
    </div>
@endsection
