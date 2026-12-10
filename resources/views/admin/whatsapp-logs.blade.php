@extends('layouts.admin')

@section('title', 'WhatsApp Logs | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Delivery Audit</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">WhatsApp Notification Logs</h1>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Recipient</th>
                    <th>Event</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="white-space: nowrap;">{{ $log->created_at->format('M d, H:i') }}</td>
                        <td>{{ $log->phone }}</td>
                        <td><span class="eyebrow" style="font-size: 0.62rem;">{{ $log->event_type }}</span></td>
                        <td style="max-width: 420px; font-size: 0.8rem;">{{ \Illuminate\Support\Str::limit($log->message_body, 140) }}</td>
                        <td>
                            <span style="padding:0.2rem 0.6rem;background:var(--beige);border:1px solid var(--gold);font-size:0.68rem;text-transform:uppercase;">
                                {{ $log->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-grey py-4">No WhatsApp notifications logged yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
