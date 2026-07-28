@extends('layouts.app')

@section('content')
    <h1>Detail Pembayaran</h1>
    <section class="card">
        <h2>{{ $payment->invoice_number }}</h2>
        <table>
            <tbody>
                <tr><th>Status</th><td><span class="badge">{{ $payment->status }}</span></td></tr>
                <tr><th>Nominal</th><td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td></tr>
                <tr><th>Pelanggan</th><td>{{ $payment->customer_name ?: '-' }} / {{ $payment->customer_email ?: '-' }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $payment->description ?: '-' }}</td></tr>
                <tr><th>Request ID</th><td>{{ $payment->doku_request_id ?: '-' }}</td></tr>
                <tr><th>Token</th><td>{{ $payment->doku_token_id ?: '-' }}</td></tr>
                <tr><th>Dibayar</th><td>{{ $payment->paid_at?->format('d M Y H:i') ?: '-' }}</td></tr>
            </tbody>
        </table>
        <div class="actions">
            @if ($payment->doku_payment_url && $payment->status !== 'SUCCESS')
                <a class="button" href="{{ $payment->doku_payment_url }}">Buka Halaman DOKU</a>
            @endif
            <form method="post" action="{{ route('payments.refresh-status', $payment) }}">
                @csrf
                <button class="secondary">Cek Status</button>
            </form>
            <a class="button secondary" href="{{ route('payments.index') }}">Kembali</a>
        </div>
    </section>
@endsection
