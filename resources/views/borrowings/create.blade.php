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

    <div class="form-group">
        <label for="member_id">Anggota Peminjam</label>
        <select name="member_id" id="member_id"
                class="form-control" form="borrowing-form" required>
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

    {{-- Form pencarian GET --}}
    <form action="{{ route('borrowings.create') }}"
          method="GET"
          style="display:flex; align-items:center; gap:10px; margin-bottom:18px;">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari judul, penulis, atau ISBN buku..."
            value="{{ request('search') }}"
        >

        <button type="submit" 
                style="padding: 10px 15px; background: #334155; color: white; border: none; border-radius: 6px;">
            Cari
        </button>

        @if (request('search'))
            <a href="{{ route('borrowings.create') }}">
            Reset
            </a>
        @endif
    </form>

    {{-- Form peminjaman POST --}}
    <form action="{{ route('borrowings.store') }}"
          method="POST"
          id="borrowing-form">
        @csrf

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
                        <tr>
                            <td>
                                <input type="checkbox"
                                       class="book-checkbox"
                                       value="{{ $book->id }}"
                                       data-book="{{ $book->id }}">
                            </td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->category->name ?? '-' }}</td>
                            <td>{{ $book->stock }}</td>
                            <td>
                                <input type="number"
                                       id="quantity-{{ $book->id }}"
                                       class="form-control quantity-input"
                                       min="1"
                                       max="{{ $book->stock }}"
                                       value="1"
                                       data-book="{{ $book->id }}"
                                       disabled
                                       style="width:100px;">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Tidak ada buku yang cocok atau stok buku sedang habis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $books->links() }}
        </div>

        <div id="selected-books-container"></div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan Peminjaman
            </button>

            <a href="{{ route('borrowings.index') }}"
                style="margin-left: 10px;">
                Kembali
            </a>
        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const storageKey = 'perpustakaan_selected_books';
    const form = document.getElementById('borrowing-form');
    const container = document.getElementById('selected-books-container');

    let selectedBooks = {};

    try {
        selectedBooks = JSON.parse(
            sessionStorage.getItem(storageKey) || '{}'
        );
    } catch (error) {
        selectedBooks = {};
    }

    const oldSelected = @json(old('selected_books', []));
    const oldQuantities = @json(old('books', []));

    oldSelected.forEach(function (id) {
        if (!selectedBooks[id]) {
            selectedBooks[id] = oldQuantities[id] || 1;
        }
    });

    function saveSelection() {
        sessionStorage.setItem(storageKey, JSON.stringify(selectedBooks));
    }

    document.querySelectorAll('.book-checkbox').forEach(function (checkbox) {

        const id = checkbox.dataset.book;
        const quantity = document.getElementById('quantity-' + id);

        if (selectedBooks[id]) {
            checkbox.checked = true;
            quantity.disabled = false;
            quantity.value = selectedBooks[id];
        }

        checkbox.addEventListener('change', function () {
            if (this.checked) {
                quantity.disabled = false;

                if (Number(quantity.value) < 1) {
                    quantity.value = 1;
                }

                selectedBooks[id] = quantity.value;
            } else {
                delete selectedBooks[id];
                quantity.disabled = true;
            }

            saveSelection();
        });

        quantity.addEventListener('input', function () {
            if (checkbox.checked) {
                selectedBooks[id] = this.value;
                saveSelection();
            }
        });
    });

    saveSelection();

    form.addEventListener('submit', function (event) {

        if (Object.keys(selectedBooks).length === 0) {
            event.preventDefault();
            alert('Pilih minimal satu buku terlebih dahulu.');
            return;
        }

        container.innerHTML = '';

        Object.keys(selectedBooks).forEach(function (id) {

            const selectedInput = document.createElement('input');
            selectedInput.type = 'hidden';
            selectedInput.name = 'selected_books[]';
            selectedInput.value = id;

            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'books[' + id + ']';
            quantityInput.value = selectedBooks[id];

            container.appendChild(selectedInput);
            container.appendChild(quantityInput);
        });

    });

    document.getElementById('cancel-borrowing')
        .addEventListener('click', function () {
            sessionStorage.removeItem(storageKey);
        });

});
</script>

@endsection
