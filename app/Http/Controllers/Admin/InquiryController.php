<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientInquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientInquiry::latest();
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $inquiries = $query->limit(100)->get();
        $counts = [
            'all' => ClientInquiry::count(),
            'new' => ClientInquiry::where('status', 'new')->count(),
            'contacted' => ClientInquiry::where('status', 'contacted')->count(),
            'closed' => ClientInquiry::where('status', 'closed')->count(),
        ];

        return view('admin.inquiries.index', compact('inquiries', 'counts'));
    }

    public function updateStatus(Request $request, ClientInquiry $inquiry)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,closed'],
        ]);

        $inquiry->update(['status' => $data['status']]);
        $msg = "Inquiry from {$inquiry->name} marked as {$data['status']}.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    public function destroy(Request $request, ClientInquiry $inquiry)
    {
        $name = $inquiry->name;
        $inquiry->delete();
        $msg = "Deleted inquiry from {$name}.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }
}
