@extends('layouts.app')

@section('title', 'Tambah Peminjaman')
@section('header', 'Tambah Peminjaman')

@section('content')

<div class="content-card">

    <div class="page-heading">
        <h1>Form Peminjaman Buku</h1>
        <p>Tanggal peminjaman otomatis hari ini dan jatuh tempo tujuh hari berikutnya.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="member_id">Anggota Peminjam</label>

            <select name="member_id" id="member_id" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>

                @foreach ($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->member_code }} - {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="section-heading">
            <h3>Daftar Buku</h3>
            <p>Centang buku yang ingin dipinjam, lalu masukkan jumlahnya.</p>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pilih</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Jumlah Pinjam</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($books as $book)
                        @php
                            $isSelected = in_array(
                                $book->id,
                                old('selected_books', [])
                            );
                        @endphp

                        <tr>
                            <td>
                                <input
                                    type="checkbox"
                                    name="selected_books[]"
                                    value="{{ $book->id }}"
                                    class="book-checkbox"
                                    data-book="{{ $book->id }}"
                                    {{ $isSelected ? 'checked' : '' }}
                                >
                            </td>

                            <td>{{ $book->title }}</td>
                            <td>{{ $book->category->name ?? '-' }}</td>
                            <td>{{ $book->stock }}</td>

                            <td>
                                <input
                                    type="number"
                                    name="books[{{ $book->id }}]"
                                    id="quantity-{{ $book->id }}"
                                    class="form-control quantity-input"
                                    min="1"
                                    max="{{ $book->stock }}"
                                    value="{{ old('books.' . $book->id, 1) }}"
                                    data-book="{{ $book->id }}"
                                    {{ $isSelected ? '' : 'disabled' }}
                                    style="width:100px;"
                                >
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Tidak ada buku dengan stok tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan Peminjaman
            </button>

            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

<script>
    document.querySelectorAll('.book-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            const bookId = this.dataset.book;
            const quantityInput = document.getElementById('quantity-' + bookId);

            quantityInput.disabled = !this.checked;

            if (this.checked && quantityInput.value < 1) {
                quantityInput.value = 1;
            }
        });
    });
</script>

@endsection
