<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Member hanya lihat loan miliknya
        if ($user->role == 'member') {
            $loans = Loan::with(['book', 'librarian', 'member'])
                        ->where('member_id', $user->id)
                        ->get();
        } else {
            $loans = Loan::with(['book', 'librarian', 'member'])->get();
        }
        
        if (request()->ajax()) {
            return response()->json($loans);
        }
        
        $books = Book::all();
        $librarians = User::whereIn('role', ['admin', 'librarian'])->get();
        $members = User::where('role', 'member')->get();
        
        return view('loans.index', compact('loans', 'books', 'librarians', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'librarian_id' => 'required|exists:users,id',
            'member_id' => 'required|exists:users,id',
            'loan_at' => 'required|date',
            'returned_at' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $loan = Loan::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Loan berhasil ditambahkan!',
            'data' => $loan->load(['book', 'librarian', 'member'])
        ]);
    }

    public function show(Loan $loan)
    {
        // Member hanya bisa lihat loan miliknya
        if (auth()->user()->role == 'member' && $loan->member_id != auth()->id()) {
            abort(403);
        }
        
        return response()->json($loan->load(['book', 'librarian', 'member']));
    }

    public function update(Request $request, Loan $loan)
    {
        // Member tidak boleh edit
        if (auth()->user()->role == 'member') {
            abort(403);
        }

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'librarian_id' => 'required|exists:users,id',
            'member_id' => 'required|exists:users,id',
            'loan_at' => 'required|date',
            'returned_at' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $loan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Loan berhasil diupdate!',
            'data' => $loan->load(['book', 'librarian', 'member'])
        ]);
    }

    public function destroy(Loan $loan)
    {
        // Member tidak boleh delete
        if (auth()->user()->role == 'member') {
            abort(403);
        }

        $loan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Loan berhasil dihapus!'
        ]);
    }
}
