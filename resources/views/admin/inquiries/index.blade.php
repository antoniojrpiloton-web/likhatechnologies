@extends('layouts.admin')

@section('title', 'Client Inquiries — Likha Hub')
@section('header', 'Website Client Inquiries & Demo Requests')

@section('content')
{{-- Filter Pills --}}
<div class="flex flex-wrap items-center gap-2 text-xs">
    <a href="{{ route('admin.inquiries.index') }}"
       class="rounded-full px-4 py-1.5 font-semibold transition {{ !request('status') ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:text-slate-900' }}">
        All ({{ $counts['all'] }})
    </a>
    <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}"
       class="rounded-full px-4 py-1.5 font-semibold transition {{ request('status') === 'new' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:text-slate-900' }}">
        New ({{ $counts['new'] }})
    </a>
    <a href="{{ route('admin.inquiries.index', ['status' => 'contacted']) }}"
       class="rounded-full px-4 py-1.5 font-semibold transition {{ request('status') === 'contacted' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:text-slate-900' }}">
        Contacted ({{ $counts['contacted'] }})
    </a>
    <a href="{{ route('admin.inquiries.index', ['status' => 'closed']) }}"
       class="rounded-full px-4 py-1.5 font-semibold transition {{ request('status') === 'closed' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:text-slate-900' }}">
        Closed ({{ $counts['closed'] }})
    </a>
</div>

<section class="rounded-3xl border border-slate-200/80 bg-white overflow-hidden shadow-[0_2px_12px_rgba(15,23,42,0.03)]">
    <div class="divide-y divide-slate-100">
        @forelse($inquiries as $inq)
            <div class="p-5 sm:p-6 flex flex-col md:flex-row md:items-start justify-between gap-4 hover:bg-slate-50/60 transition">
                <div class="space-y-2 min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-semibold uppercase
                            {{ $inq->status === 'new' ? 'bg-blue-50 text-blue-700 border-blue-200' : ($inq->status === 'contacted' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200') }}">
                            {{ $inq->status }}
                        </span>
                        <span class="font-display text-sm font-bold text-slate-900">{{ $inq->name }}</span>
                        @if($inq->company)
                            <span class="text-xs font-medium text-slate-500">&middot; {{ $inq->company }}</span>
                        @endif
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ $inq->interest }}</span>
                    </div>

                    <div class="text-xs font-mono font-medium text-blue-700">
                        Contact: {{ $inq->contact }}
                    </div>

                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 border border-slate-100 rounded-xl p-3.5">{{ $inq->message }}</p>

                    <div class="text-[11px] text-slate-400">
                        Submitted {{ $inq->created_at->format('M d, Y h:i A') }} ({{ $inq->created_at->diffForHumans() }})
                        @if($inq->ip_address)
                            &middot; IP {{ $inq->ip_address }}
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if($inq->status !== 'contacted')
                        <form method="POST" action="{{ route('admin.inquiries.update', $inq) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="contacted">
                            <button type="submit" class="rounded-full bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 text-[11px] font-semibold text-amber-800 transition">
                                Mark Contacted
                            </button>
                        </form>
                    @endif
                    @if($inq->status !== 'closed')
                        <form method="POST" action="{{ route('admin.inquiries.update', $inq) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="closed">
                            <button type="submit" class="rounded-full bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 text-[11px] font-semibold text-emerald-700 transition">
                                Close
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.inquiries.destroy', $inq) }}" onsubmit="return confirm('Delete this inquiry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 text-[11px] font-semibold text-rose-700 transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-slate-500">
                No client inquiries yet. Submissions from the website's <strong>Request a Free Demo</strong> form will appear here immediately.
            </div>
        @endforelse
    </div>
</section>
@endsection
