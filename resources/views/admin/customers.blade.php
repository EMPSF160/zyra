@extends('layouts.admin')

@section('title', 'Clients & WhatsApp Consent | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Directory</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Clients &amp; WhatsApp Subscriptions</h1>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email &amp; Phone</th>
                    <th>Orders</th>
                    <th>WhatsApp Consent</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $client)
                    <tr>
                        <td><strong>{{ $client->name }}</strong></td>
                        <td>{{ $client->email }}<br><span class="text-grey" style="font-size:0.76rem;">{{ $client->phone_country_code }}{{ $client->phone }}</span></td>
                        <td>{{ $client->orders_count }}</td>
                        <td>
                            <span style="padding:0.2rem 0.6rem;background:{{ $client->whatsapp_consent ? 'var(--beige)' : 'var(--ivory)' }};border:1px solid {{ $client->whatsapp_consent ? 'var(--gold)' : 'var(--border)' }};font-size:0.7rem;text-transform:uppercase;">
                                {{ $client->whatsapp_consent ? 'Subscribed' : 'Opted Out' }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.customers.consent', $client) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-outline" style="padding:0.35rem 0.75rem;font-size:0.68rem;">Toggle Consent</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
