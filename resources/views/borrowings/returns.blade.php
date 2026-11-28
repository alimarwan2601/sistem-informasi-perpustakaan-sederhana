@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('header', 'Pengembalian Buku')

@section('content')

<div class="content-card">

    <div class="page-heading">
        <h1>Daftar Pengembalian Buku</h1>
        <p>Daftar transaksi peminjaman yang belum dikembalikan.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowings->firstItem() + $loop->index }}</td>
                        <td>{{ $borrowing->member->name }}</td>
                        <td>{{ $borrowing->user->name }}</td>
                        <td>{{ $borrowing->borrowed_at->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
                        <td>
                            @php
                                $today = now()->startOfDay();
                                $dueDate = \Carbon\Carbon::parse($borrowing->due_date)->startOfDay();
                            @endphp

                            @if ($dueDate->lt($today))
                                @php
                                    $lateDays = (int) $dueDate->diffInDays($today);
                                @endphp

                                <span style="display:inline-block; background:#fee2e2; color:#991b1b; padding:6px 10px; border-radius:6px; font-size:13px;">
                                    Belum Dikembalikan
                                </span>

                                <div style="margin-top:6px; color:#dc2626; font-size:13px; font-weight:600;">
                                    Terlambat {{ $lateDays }} hari
                                </div>
                            @else
                                <span class="status-badge status-borrowed">
                                    Belum Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('borrowings.show', $borrowing) }}"
                               class="btn btn-primary btn-small">
                                Proses Pengembalian
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Tidak ada buku yang menunggu pengembalian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $borrowings->links() }}
    </div>

</div>

@endsection
