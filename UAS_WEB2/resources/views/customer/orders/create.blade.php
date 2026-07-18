@extends('layouts.app')

@section('title', 'Buat Order Baru')

@section('content')
    <div class="page-title">Buat Order Baru</div>
    <div class="card">
        <form method="POST" action="{{ route('customer.orders.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label" for="from_rank_id">Rank Awal</label>
                <select id="from_rank_id" name="from_rank_id" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Rank Awal --</option>
                    @foreach($ranks as $rank)
                        <option value="{{ $rank->id }}" data-order-index="{{ $rank->order_index }}">{{ $rank->name }} ({{ $rank->order_index }})</option>
                    @endforeach
                </select>
                @error('from_rank_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="to_rank_id">Rank Tujuan</label>
                <select id="to_rank_id" name="to_rank_id" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Rank Tujuan --</option>
                    @foreach($ranks as $rank)
                        <option value="{{ $rank->id }}" data-order-index="{{ $rank->order_index }}">{{ $rank->name }} ({{ $rank->order_index }})</option>
                    @endforeach
                </select>
                @error('to_rank_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="from_star">Bintang Awal</label>
                    <input id="from_star" type="number" name="from_star" min="1" max="1000" class="form-control" required>
                    <div id="from_star_hint" class="form-hint" style="font-size:0.9rem; color:var(--text-muted);">Isi sesuai batas rank awal.</div>
                    @error('from_star')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="to_star">Bintang Tujuan</label>
                    <input id="to_star" type="number" name="to_star" min="1" max="1000" class="form-control" required>
                    <div id="to_star_hint" class="form-hint" style="font-size:0.9rem; color:var(--text-muted);">Isi sesuai batas rank tujuan. Jika rank tujuan sama dengan rank awal, bintang tujuan harus lebih besar dari bintang awal.</div>
                    @error('to_star')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="game_username">Nama Pengguna Game</label>
                <input id="game_username" type="text" name="game_username" class="form-control" required>
                @error('game_username')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="game_password">Password Game</label>
                <input id="game_password" type="text" name="game_password" class="form-control" required>
                @error('game_password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="game_server">Server (opsional)</label>
                <input id="game_server" type="text" name="game_server" class="form-control">
                @error('game_server')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="note">Catatan (opsional)</label>
                <textarea id="note" name="note" class="form-control" rows="3"></textarea>
                @error('note')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-gold w-full mt-4">Buat Order</button>
        </form>
    </div>

    <script>
        const rankRanges = {
            1: {min: 1, max: 5, label: 'Warrior sampai Legend: 1-5'},
            2: {min: 1, max: 5, label: 'Warrior sampai Legend: 1-5'},
            3: {min: 1, max: 5, label: 'Warrior sampai Legend: 1-5'},
            4: {min: 1, max: 5, label: 'Warrior sampai Legend: 1-5'},
            5: {min: 1, max: 5, label: 'Warrior sampai Legend: 1-5'},
            6: {min: 1, max: 5, label: 'Warrior sampai Legend: 1-5'},
            7: {min: 1, max: 24, label: 'Mythic: 1-24'},
            8: {min: 25, max: 49, label: 'Mythical Honor: 25-49'},
            9: {min: 50, max: 99, label: 'Mythical Glory: 50-99'},
            10: {min: 100, max: 1000, label: 'Mythical Immortal: 100+'},
        };

        const fromRank = document.getElementById('from_rank_id');
        const toRank = document.getElementById('to_rank_id');
        const fromStar = document.getElementById('from_star');
        const toStar = document.getElementById('to_star');
        const fromHint = document.getElementById('from_star_hint');
        const toHint = document.getElementById('to_star_hint');

        function getRankOrder(select) {
            const opt = select.selectedOptions[0];
            return opt ? Number(opt.dataset.orderIndex) : null;
        }

        function updateStarLimits(select, starInput, hint) {
            const rankOrder = getRankOrder(select);
            if (!rankOrder || !rankRanges[rankOrder]) {
                starInput.min = 1;
                starInput.max = 1000;
                hint.textContent = 'Isi sesuai batas rank.';
                return;
            }

            const range = rankRanges[rankOrder];
            starInput.min = range.min;
            starInput.max = range.max;
            hint.textContent = `Batas untuk rank ini: ${range.label}`;
        }

        fromRank.addEventListener('change', () => updateStarLimits(fromRank, fromStar, fromHint));
        toRank.addEventListener('change', () => updateStarLimits(toRank, toStar, toHint));

        updateStarLimits(fromRank, fromStar, fromHint);
        updateStarLimits(toRank, toStar, toHint);
    </script>
@endsection
