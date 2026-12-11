@extends('layouts.app')

@section('content')
    <h2>Laporan Penyewaan</h2>
    <h3>Total pendapatan: {{ $totalPendapatan }}</h3>

    <form action="{{ route('rentals.report') }}" method="GET">
        <select name="status">
            <option value="" @selected(request('status') == '')>Semua status</option>
            <option value="pending" @selected(request('status') == 'pending')>Pending</option>
            <option value="disewa" @selected(request('status') == 'disewa')>Disewa</option>
            <option value="dikembalikan" @selected(request('status') == 'dikembalikan')>Dikembalikan</option>
        </select>

        <input type="date" name="start_date" value="{{ request('start_date') }}" />
        <input type="date" name="end_date" value="{{ request('end_date') }}" />

        <button type="submit">Filter data</button>
    </form>



    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Tanggal meminjam</th>
                <th>Tanggal dikembalikan</th>
                <th>Total harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rentals as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r->customer_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->rental_date)->format('Y-m-d') }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->return_date)->format('Y-m-d') }}</td>
                    <td>{{ $r->total_price }}</td>
                    <td class="{{ $r->status->badgeClass() }}">{{ $r->status->label() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Data rental kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
