@extends('layouts.admin')

@section('title', 'Clients | ZYRA')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <span class="eyebrow">Directory</span>
        <h1 class="section-heading" style="margin-top: 0.35rem;">Registered Clients</h1>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Location</th>
                <th>Orders</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $client)
                <tr>
                    <td><strong>{{ $client->name }}</strong></td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->city ? "{$client->city}, {$client->country}" : '—' }}</td>
                    <td>{{ $client->orders_count }}</td>
                    <td>{{ $client->created_at->format('M d, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
