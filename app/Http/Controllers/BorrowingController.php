<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'member'])
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create(Request $request)
    {
    $members = Member::orderBy('name')->get();

    $books = Book::with('category')
        ->where('stock', '>', 0)
        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        })
        ->orderBy('title')
        ->paginate(10)
        ->withQueryString();

        return view('borrowings.create', compact('members', 'books'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'selected_books' => 'required|array|min:1',
            'selected_books.*' => 'required|integer|distinct|exists:books,id',
            'books' => 'required|array',
            'books.*' => 'nullable|integer|min:1',
        ], [
            'selected_books.required' => 'Pilih minimal satu buku untuk dipinjam.',
            'selected_books.min' => 'Pilih minimal satu buku untuk dipinjam.',
        ]);

        $selectedBooks = [];

        foreach ($validated['selected_books'] as $bookId) {
            $quantity = (int) ($validated['books'][$bookId] ?? 0);

            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    'books' => 'Jumlah buku yang dipilih minimal 1.',
                ]);
            }

            $selectedBooks[$bookId] = $quantity;
        }

        $borrowing = DB::transaction(function () use ($validated, $selectedBooks) {
            $today = now()->toDateString();

            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'borrowed_at' => $today,
                'due_date' => now()->addDays(7)->toDateString(),
                'status' => 'borrowed',
            ]);

            $bookIds = array_keys($selectedBooks);
            sort($bookIds);

            foreach ($bookIds as $bookId) {
                $quantity = $selectedBooks[$bookId];

                $book = Book::whereKey($bookId)
                    ->lockForUpdate()
                    ->first();

                if (!$book) {
                    throw ValidationException::withMessages([
                        'books' => 'Buku yang dipilih tidak ditemukan.',
                    ]);
                }

                if ($book->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'books' => "Stok buku {$book->title} tidak mencukupi. Stok tersedia: {$book->stock}.",
                    ]);
                }

                $borrowing->borrowingDetails()->create([
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                ]);

                $book->decrement('stock', $quantity);
            }

            return $borrowing;
        });

        return redirect()->route('borrowings.show', $borrowing)
            ->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }


    public function show(Borrowing $borrowing)
    {
        $borrowing->load([
            'user',
            'member',
            'borrowingDetails.book',
        ]);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->status !== 'borrowed') {
                throw ValidationException::withMessages([
                    'borrowing' => 'Pengembalian tidak dapat diproses karena status transaksi tidak valid.',
                ]);
            }

            $details = $borrowing->borrowingDetails()
                ->orderBy('book_id')
                ->get();

            foreach ($details as $detail) {
                $book = Book::whereKey($detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $book->increment('stock', $detail->quantity);
            }

            $borrowing->update([
                'returned_at' => now()->toDateString(),
                'status' => 'returned',
            ]);
        });

        return redirect()->route('borrowings.show', $borrowing)
            ->with('success', 'Buku berhasil dikembalikan dan stok telah diperbarui.');
    }

    public function returns()
    {
        $borrowings = Borrowing::with(['user', 'member'])
            ->where('status', 'borrowed')
            ->latest()
            ->paginate(10);

        return view('borrowings.returns', compact('borrowings'));
    }

}