@extends('layouts.app')

@section('title', 'Detail Order #' . $order->id)

@push('styles')
<style>
    /* ===== ORDER DETAIL STYLES ===== */
    .order-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .order-detail-header .page-title {
        margin-bottom: 0;
    }
    .order-id-tag {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .3rem .8rem;
        background: rgba(245,197,24,.1);
        border: 1px solid rgba(245,197,24,.2);
        border-radius: 20px;
        font-size: .8rem;
        font-weight: 600;
        color: var(--gold);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 0;
    }
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: .3rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid rgba(245,197,24,.06);
        border-right: 1px solid rgba(245,197,24,.06);
        transition: background .2s;
    }
    .detail-item:hover {
        background: rgba(245,197,24,.03);
    }
    .detail-label {
        font-size: .75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-muted);
    }
    .detail-value {
        font-size: 1rem;
        font-weight: 500;
        color: var(--text);
    }
    .detail-value.highlight {
        font-size: 1.15rem;
        font-weight: 700;
        background: linear-gradient(135deg, #f5c518, #ff6b35);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .detail-note {
        padding: 1rem 1.25rem;
        background: rgba(245,197,24,.04);
        border-top: 1px solid rgba(245,197,24,.08);
        border-radius: 0 0 12px 12px;
    }
    .detail-note .detail-label {
        margin-bottom: .4rem;
    }
    .detail-note p {
        color: var(--text);
        font-size: .9rem;
        line-height: 1.6;
    }

    /* Status timeline dots */
    .status-timeline {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1rem 1.25rem;
        background: rgba(245,197,24,.03);
        border-top: 1px solid rgba(245,197,24,.06);
    }
    .timeline-step {
        display: flex;
        align-items: center;
        gap: .4rem;
        font-size: .8rem;
        color: var(--text-muted);
    }
    .timeline-step.active {
        color: var(--gold);
    }
    .timeline-step.completed {
        color: var(--success);
    }
    .timeline-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--bg3);
        border: 2px solid var(--text-muted);
    }
    .timeline-step.active .timeline-dot {
        border-color: var(--gold);
        background: var(--gold);
        box-shadow: 0 0 8px rgba(245,197,24,.4);
    }
    .timeline-step.completed .timeline-dot {
        border-color: var(--success);
        background: var(--success);
    }
    .timeline-line {
        flex: 1;
        height: 2px;
        background: var(--border);
        max-width: 60px;
    }

    /* Admin Actions Card */
    .admin-actions-grid {
        padding: 1.25rem;
        display: flex;
        align-items: flex-end;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .action-form {
        display: inline-flex;
        align-items: flex-end;
        gap: .6rem;
    }
    .action-form .form-group {
        margin-bottom: 0;
    }
    .action-form .form-label {
        font-size: .78rem;
        margin-bottom: .3rem;
    }

    /* Payment Card */
    .payment-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 0;
    }
    .proof-section {
        padding: 1.25rem;
        border-top: 1px solid rgba(245,197,24,.06);
    }
    .proof-section img {
        max-width: 100%;
        max-height: 400px;
        object-fit: contain;
        border-radius: 12px;
        border: 1px solid rgba(245,197,24,.1);
        margin-top: .75rem;
        transition: transform .3s;
    }
    .proof-section img:hover {
        transform: scale(1.02);
    }

    /* Review Card */
    .review-stars {
        font-size: 1.5rem;
        letter-spacing: .1rem;
        margin-bottom: .5rem;
    }
    .review-comment {
        color: var(--text);
        font-size: .95rem;
        line-height: 1.6;
        font-style: italic;
        padding: .75rem 1rem;
        background: rgba(245,197,24,.03);
        border-left: 3px solid var(--gold);
        border-radius: 0 8px 8px 0;
    }

    /* Section icon header */
    .section-header {
        display: flex;
        align-items: center;
        gap: .6rem;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: .75rem;
        border-bottom: 1px solid var(--border);
    }
    .section-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 1rem;
    }
    .section-icon.blue   { background: rgba(59,130,246,.15); }
    .section-icon.green  { background: rgba(34,197,94,.15); }
    .section-icon.gold   { background: rgba(245,197,24,.15); }
    .section-icon.red    { background: rgba(239,68,68,.15); }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        margin-top: 1.5rem;
        color: var(--text-muted);
        text-decoration: none;
        font-size: .9rem;
        font-weight: 500;
        padding: .5rem 1rem;
        border: 1px solid var(--border);
        border-radius: 10px;
        transition: all .2s;
    }
    .back-link:hover {
        border-color: var(--gold);
        color: var(--gold);
    }

    @media(max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
        .detail-item { border-right: none; }
        .payment-grid { grid-template-columns: 1fr; }
        .admin-actions-grid { flex-direction: column; align-items: stretch; }
        .action-form { flex-direction: column; align-items: stretch; }
    }
</style>
@endpush

@section('content')
    {{-- HEADER --}}
    <div class="order-detail-header">
        <div>
            <div class="page-title">Detail Order</div>
            <div class="page-subtitle" style="margin-bottom:0;">Kelola dan pantau detail order</div>
        </div>
        <span class="order-id-tag">🆔 ORDER-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
    </div>

    {{-- STATUS TIMELINE --}}
    @php
        $steps = ['pending', 'in_progress', 'completed'];
        $currentIndex = array_search($order->status, $steps);
        if ($currentIndex === false && $order->status === 'cancelled') $currentIndex = -1;
    @endphp
    <div class="card" style="padding: 0; overflow: hidden;">
        <div class="status-timeline">
            @foreach($steps as $i => $step)
                @php
                    $cls = '';
                    if ($order->status === 'cancelled') {
                        $cls = '';
                    } elseif ($i < $currentIndex) {
                        $cls = 'completed';
                    } elseif ($i === $currentIndex) {
                        $cls = 'active';
                    }
                @endphp
                <div class="timeline-step {{ $cls }}">
                    <span class="timeline-dot"></span>
                    <span>{{ ucfirst(str_replace('_', ' ', $step)) }}</span>
                </div>
                @if(!$loop->last)
                    <div class="timeline-line"></div>
                @endif
            @endforeach
            @if($order->status === 'cancelled')
                <div class="timeline-line"></div>
                <div class="timeline-step active" style="color: var(--danger);">
                    <span class="timeline-dot" style="border-color: var(--danger); background: var(--danger);"></span>
                    <span>Cancelled</span>
                </div>
            @endif
        </div>
    </div>

    {{-- ORDER INFO --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem .75rem;">
            <div class="section-header" style="margin-bottom: 0; padding-bottom: .75rem;">
                <span class="section-icon blue">📦</span>
                Informasi Order
            </div>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Customer</span>
                <span class="detail-value">{{ $order->customer->name ?? '—' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Joki Ditugaskan</span>
                <span class="detail-value">{{ $order->joki->name ?? '⏳ Belum ditugaskan' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                    <span class="badge badge-{{ $order->status }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">From Rank</span>
                <span class="detail-value">{{ $order->fromRank->name ?? '—' }} ({{ $order->from_star }}★)</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">To Rank</span>
                <span class="detail-value">{{ $order->toRank->name ?? '—' }} ({{ $order->to_star }}★)</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Total Bintang</span>
                <span class="detail-value">{{ $order->calculateTotalStars() }}★</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Total Harga</span>
                <span class="detail-value highlight">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tanggal Order</span>
                <span class="detail-value">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            @if($order->started_at)
            <div class="detail-item">
                <span class="detail-label">Mulai Dikerjakan</span>
                <span class="detail-value">{{ $order->started_at->format('d M Y, H:i') }}</span>
            </div>
            @endif
            @if($order->completed_at)
            <div class="detail-item">
                <span class="detail-label">Selesai</span>
                <span class="detail-value">{{ $order->completed_at->format('d M Y, H:i') }}</span>
            </div>
            @endif
        </div>

        @if($order->note)
        <div class="detail-note">
            <span class="detail-label">📝 Catatan Customer</span>
            <p>{{ $order->note }}</p>
        </div>
        @endif
    </div>

    {{-- ADMIN ACTIONS --}}
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem .75rem;">
            <div class="section-header" style="margin-bottom: 0; padding-bottom: .75rem;">
                <span class="section-icon gold">⚡</span>
                Aksi Admin
            </div>
        </div>
        <div class="admin-actions-grid">
            @if($order->status === 'pending')
                <form action="{{ route('admin.orders.assign', $order) }}" method="POST" class="action-form">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Tugaskan Joki</label>
                        <select name="joki_id" required class="form-control">
                            <option value="" disabled selected>-- Pilih Joki --</option>
                            @foreach($jokis as $joki)
                                <option value="{{ $joki->id }}">{{ $joki->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-gold">⚔️ Assign Joki</button>
                </form>
                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" class="action-form">
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin membatalkan order ini?')">❌ Batalkan Order</button>
                </form>
            @endif
            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="action-form">
                @csrf
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus order ini?')">🗑️ Hapus Order</button>
            </form>
        </div>
    </div>

    {{-- PAYMENT DETAILS --}}
    @if($order->payment)
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem .75rem;">
            <div class="section-header" style="margin-bottom: 0; padding-bottom: .75rem;">
                <span class="section-icon green">💳</span>
                Detail Pembayaran
            </div>
        </div>
        <div class="payment-grid">
            <div class="detail-item">
                <span class="detail-label">Metode</span>
                <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $order->payment->method)) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Jumlah</span>
                <span class="detail-value highlight">Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status Pembayaran</span>
                <span class="detail-value">
                    <span class="badge badge-{{ $order->payment->status }}">{{ ucfirst($order->payment->status) }}</span>
                </span>
            </div>
        </div>
        @if($order->payment->proof_image)
        <div class="proof-section">
            <span class="detail-label">📎 Bukti Pembayaran</span>
            <br>
            <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran" />
        </div>
        @endif
    </div>
    @endif

    {{-- REVIEW --}}
    @if($order->review)
    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="padding: 1.25rem 1.25rem .75rem;">
            <div class="section-header" style="margin-bottom: 0; padding-bottom: .75rem;">
                <span class="section-icon gold">⭐</span>
                Review Customer
            </div>
        </div>
        <div style="padding: 1.25rem;">
            <div class="review-stars">{{ str_repeat('⭐', $order->review->rating) }}{{ str_repeat('☆', 5 - $order->review->rating) }}</div>
            @if($order->review->comment)
            <div class="review-comment">
                "{{ $order->review->comment }}"
            </div>
            @else
            <p style="color: var(--text-muted); font-size: .9rem;">Tidak ada komentar.</p>
            @endif
        </div>
    </div>
    @endif

    <a href="{{ route('admin.orders.index') }}" class="back-link">← Kembali ke Daftar Order</a>
@endsection
