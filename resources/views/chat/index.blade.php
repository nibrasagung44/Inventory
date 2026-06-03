@extends('layouts.app')

@section('content')
    <h1>Notifikasi & Chat</h1>
    <div class="grid">
        <section class="card">
            <h2>Notifikasi</h2>
            @forelse ($notifications as $notification)
                <div class="card" style="margin-bottom:10px">
                    <strong>{{ $notification->title }}</strong>
                    <p>{{ $notification->body }}</p>
                    <span class="badge {{ $notification->read_at ? '' : 'warn' }}">{{ $notification->read_at ? 'dibaca' : 'baru' }}</span>
                    @unless ($notification->read_at)
                        <form method="post" action="{{ route('chat.read', $notification) }}" style="margin-top:8px">
                            @csrf
                            <button class="secondary">Tandai Dibaca</button>
                        </form>
                    @endunless
                </div>
            @empty
                <p class="muted">Belum ada notifikasi.</p>
            @endforelse
        </section>
        <section class="card">
            <h2>Chat Gudang</h2>
            <form method="post" action="{{ route('chat.store') }}">
                @csrf
                <label>Nama <input name="sender" required></label>
                <label>Channel <input name="channel" value="gudang"></label>
                <label>Pesan <textarea name="message" required></textarea></label>
                <p><button>Kirim</button></p>
            </form>
            @forelse ($messages as $message)
                <div style="border-top:1px solid #e7eaee; padding:10px 0">
                    <strong>{{ $message->sender }}</strong>
                    <span class="muted">#{{ $message->channel }} / {{ $message->created_at->format('d/m/Y H:i') }}</span>
                    <p>{{ $message->message }}</p>
                </div>
            @empty
                <p class="muted">Belum ada pesan.</p>
            @endforelse
        </section>
    </div>
@endsection
