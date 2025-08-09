<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // Listeleme (JSON)
    public function list(Request $request)
    {
        $books = Book::with(['author:id,name', 'category:id,name'])
            ->when($request->search, function ($q) use ($request) {
                $s = $request->search;
                $q->where('title', 'like', "%$s%")
                  ->orWhereHas('author', fn($a) => $a->where('name', 'like', "%$s%"))
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%$s%"));
            })
            ->orderByDesc('id')
            ->paginate(10);

        return response()->json($books);
    }

    // Ekleme
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'author_id'   => ['required','exists:authors,id'],
            'category_id' => ['required','exists:categories,id'],
            'published_at'=> ['nullable','date'],
            'status'      => ['required', Rule::in(['draft','published'])],
            'stock_count' => ['nullable','integer','min:0'],
        ]);

        $book = Book::create($data);
        return response()->json(['ok'=>true,'book'=>$book->load('author','category')], 201);
    }

    // Güncelleme
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'author_id'   => ['required','exists:authors,id'],
            'category_id' => ['required','exists:categories,id'],
            'published_at'=> ['nullable','date'],
            'status'      => ['required', Rule::in(['draft','published'])],
            'stock_count' => ['nullable','integer','min:0'],
        ]);

        $book->update($data);
        return response()->json(['ok'=>true,'book'=>$book->fresh()->load('author','category')]);
    }

    // Silme
    public function destroy(Book $book)
    {
        $book->delete();
        return response()->json(['ok'=>true]);
    }
}
