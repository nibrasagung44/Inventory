@extends('layouts.app')

@section('content')
    <h1>Pembayaran DOKU</h1>
    <div class="grid">
        <section class="card">
            <h2>Buat Pembayaran</h2>
            <form method="post" action="{{ route('payments.store') }}">
                @csrf
                <div class="grid">
                    <label>Nominal IDR <input type="number" name="amount" min="1000" step="1000" value="{{ old('amount', 10000) }}" required></label>
                    <label>Nama pelanggan <input name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}"></label>
                    <label>Email pelanggan <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}"></label>
                    <label>Deskripsi <input name="description" value="{{ old('description', 'Pembayaran Inventory') }}"></label>
                </div>
                <p><button>Buat Link DOKU</button></p>
            </form>
        </section>
    </div>

    <h2 style="margin-top:24px">Riwayat Pembayaran</h2>
    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Pelanggan</th>
                <th>Nominal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>
                        <strong>{{ $payment->invoice_number }}</strong><br>
                        <span class="muted">{{ $payment->created_at->format('d M Y H:i') }}</span>
                    </td>
                    <td>
                        {{ $payment->customer_name ?: '-' }}<br>
                        <span class="muted">{{ $payment->customer_email ?: '-' }}</span>
                    </td>
                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td><span class="badge">{{ $payment->status }}</span></td>
                    <td class="actions">
                        <a class="button secondary" href="{{ route('payments.show', $payment) }}">Detail</a>
                        @if ($payment->doku_payment_url && $payment->status !== 'SUCCESS')
                            <a class="button" href="{{ $payment->doku_payment_url }}">Bayar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p>{{ $payments->links() }}</p>
@endsection
