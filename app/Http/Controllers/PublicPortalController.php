<?php

namespace App\Http\Controllers;

use App\Models\ClientInquiry;
use App\Models\DownloadLog;
use App\Models\ManagedSystem;
use App\Models\SoftwareRelease;
use App\Models\SystemIncident;
use App\Services\AlertDispatcherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPortalController extends Controller
{
    public function index()
    {
        $systems = ManagedSystem::where('is_public', true)
            ->with([
                'healthChecks' => fn ($q) => $q->limit(24),
                'releases' => fn ($q) => $q->where('is_public', true)->where('is_latest', true),
                'openIncidents',
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $overallStatus = 'operational';
        if ($systems->contains(fn ($s) => $s->status === 'down')) {
            $overallStatus = 'outage';
        } elseif ($systems->contains(fn ($s) => in_array($s->status, ['degraded', 'maintenance'], true))) {
            $overallStatus = 'degraded';
        }

        $latestReleases = SoftwareRelease::with('system')
            ->where('is_public', true)
            ->where('is_latest', true)
            ->whereHas('system', fn ($q) => $q->where('is_public', true))
            ->orderByDesc('published_at')
            ->get();

        $recentIncidents = SystemIncident::with('system')
            ->whereHas('system', fn ($q) => $q->where('is_public', true))
            ->latest()
            ->limit(6)
            ->get();

        $stats = [
            'systems_count' => $systems->count(),
            'avg_uptime' => $systems->count() > 0 ? round((float) $systems->avg('uptime_30d'), 2) : 100.00,
            'total_downloads' => (int) SoftwareRelease::where('is_public', true)->sum('download_count'),
        ];

        return view('public.home', compact('systems', 'overallStatus', 'latestReleases', 'recentIncidents', 'stats'));
    }

    public function downloads(Request $request)
    {
        $systems = ManagedSystem::where('is_public', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $query = SoftwareRelease::with('system')
            ->where('is_public', true)
            ->whereHas('system', fn ($q) => $q->where('is_public', true));

        if ($request->filled('system')) {
            $slug = $request->string('system')->toString();
            $query->whereHas('system', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('platform')) {
            $query->where('platform', $request->string('platform')->toString());
        }

        $releases = $query->orderByDesc('is_latest')
            ->orderByDesc('published_at')
            ->get();

        $latestReleases = $releases->where('is_latest', true);
        $archiveReleases = $releases->where('is_latest', false);

        return view('public.downloads', compact('systems', 'latestReleases', 'archiveReleases'));
    }

    public function downloadFile(Request $request, SoftwareRelease $release): StreamedResponse|RedirectResponse
    {
        if (!$release->is_public && !$request->user()) {
            abort(404);
        }

        $disk = Storage::disk('public');
        $hasLocalFile = !empty($release->file_path) && $disk->exists($release->file_path);

        if (!$hasLocalFile && empty($release->external_url)) {
            abort(404, 'Release binary or download link is not currently available.');
        }

        $release->increment('download_count');
        DownloadLog::create([
            'software_release_id' => $release->id,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 490),
            'downloaded_at' => now(),
        ]);

        if ($hasLocalFile) {
            return $disk->download($release->file_path, $release->file_name);
        }

        return redirect()->away($release->resolvedExternalUrl() ?: $release->external_url);
    }

    public function systemDetail(string $slug)
    {
        $system = ManagedSystem::where('slug', $slug)
            ->where('is_public', true)
            ->with([
                'healthChecks' => fn ($q) => $q->limit(48),
                'releases' => fn ($q) => $q->where('is_public', true),
                'incidents' => fn ($q) => $q->limit(15),
            ])
            ->firstOrFail();

        return view('public.system', compact('system'));
    }

    public function submitInquiry(Request $request, AlertDispatcherService $alerts): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:150'],
            'contact' => ['required', 'string', 'max:150'],
            'interest' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $inquiry = ClientInquiry::create([
            'name' => $data['name'],
            'company' => $data['company'] ?? null,
            'contact' => $data['contact'],
            'interest' => $data['interest'],
            'message' => $data['message'],
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $body = "Name: {$data['name']}\n"
            . "Business/Org: " . ($data['company'] ?: 'N/A') . "\n"
            . "Contact: {$data['contact']}\n"
            . "Interest: {$data['interest']}\n\n"
            . $data['message'];

        // Send email notification to company inbox if SMTP is configured
        try {
            $notifyEmail = config('mail.from.address');
            if ($notifyEmail && config('mail.default') !== 'log') {
                \Illuminate\Support\Facades\Mail::raw($body, function ($mail) use ($notifyEmail, $data) {
                    $mail->to($notifyEmail)->subject("[Likha Inquiry] {$data['interest']} — {$data['name']}");
                });
            }
        } catch (\Throwable) {
            // Never fail user inquiry submission if SMTP is temporarily unreachable
        }

        $alerts->dispatch(
            'info',
            "New Website Inquiry: {$data['interest']} ({$data['name']})",
            $body,
            null,
            ['source' => 'website_inquiry', 'inquiry_id' => $inquiry->id, 'ip' => $request->ip()]
        );

        $msg = 'Thank you! Your inquiry has been received. Our team will reach out to you shortly.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg]);
        }

        return back()->with('inquiry_sent', $msg);
    }

    public function submitAccountDeletion(Request $request, AlertDispatcherService $alerts): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'store_or_org' => ['nullable', 'string', 'max:150'],
            'deletion_scope' => ['required', 'in:full_account,partial_data'],
            'reason' => ['nullable', 'string', 'max:1500'],
        ]);

        $scopeLabel = $data['deletion_scope'] === 'full_account'
            ? 'Full Account & Personal Data Deletion'
            : 'Partial Data Deletion (Keep Account)';

        $message = "App: {$data['app_name']}\n"
            . "Scope: {$scopeLabel}\n"
            . "Store/Org: " . ($data['store_or_org'] ?: 'N/A') . "\n"
            . "Reason/Notes: " . ($data['reason'] ?: 'None provided');

        $inquiry = ClientInquiry::create([
            'name' => $data['email'],
            'company' => $data['store_or_org'] ?: $data['app_name'],
            'contact' => $data['email'],
            'interest' => 'Account Deletion Request (' . $data['app_name'] . ')',
            'message' => $message,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        try {
            $notifyEmail = config('mail.from.address');
            if ($notifyEmail && config('mail.default') !== 'log') {
                \Illuminate\Support\Facades\Mail::raw($message, function ($mail) use ($notifyEmail, $data) {
                    $mail->to($notifyEmail)->subject("[Account Deletion Request] {$data['app_name']} — {$data['email']}");
                });
            }
        } catch (\Throwable) {
        }

        $alerts->dispatch(
            'warning',
            "Account Deletion Request: {$data['app_name']} ({$data['email']})",
            $message,
            null,
            ['source' => 'account_deletion', 'inquiry_id' => $inquiry->id]
        );

        $msg = 'Your account deletion request has been logged (Ref #' . $inquiry->id . '). We will verify ownership via email and process it within 7 business days.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg]);
        }

        return back()->with('deletion_sent', $msg);
    }
}
