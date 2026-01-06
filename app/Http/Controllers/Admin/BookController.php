<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;




class BookController extends Controller
{
    public function index(Request $request)
{
    $query = Book::query();

    // Tìm kiếm theo keyword
    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $query->where('title', 'LIKE', "%$keyword%");
    }

    // Phân trang + giữ keyword khi chuyển trang
    $books = $query->orderBy('id', 'DESC')
                   ->paginate(10)
                   ->withQueryString();

    return view('admin.books.index', compact('books'));
}



    public function create()
{
    return view('admin.books.create', [
        'authors'    => Author::all(),
        'publishers' => Publisher::all(),
        'categories' => Category::all(),
        
    ]);
}


    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:books,slug',
            'price'       => 'required|numeric',
            'quantity'    => 'nullable|integer|min:0',
            'cover_file'  => 'nullable|image|max:4096',
            'cover_url'   => 'nullable|url',
        ]);

        // ==============================
        //  UPLOAD ẢNH SANG BOOKSHOP
        // ==============================
        $coverImage = null;

        if ($request->hasFile('cover_file')) {
            // Lưu vào thư mục của project BookShop
            $coverImage = $request->file('cover_file')->store('books', 'public_bookshop');

        } elseif ($request->filled('cover_url')) {
            $coverImage = $request->cover_url;
        }

        $slug = $request->filled('slug')
            ? $request->slug
            : Str::slug($request->title . '-' . time());

        $book = Book::create([
            'category_id'    => $request->category_id,
            'author_id'      => $request->author_id,
            'publisher_id'   => $request->publisher_id,

            'title'          => $request->title,
            'slug'           => $slug,
            'price'          => $request->price,
            'quantity'       => $request->quantity ?? 0,
            'cover_image'    => $coverImage,
            'description'    => $request->description,

            'target_audience' => $request->target_audience,
            'size'            => $request->size,
            'pages'           => $request->pages,
            'format'          => $request->format,
        ]);


        return redirect()->route('admin.books.index')
            ->with('success', 'Thêm sách thành công.');
    }


    public function edit($id)
    {
        return view('admin.books.edit', [
            'book'       => Book::findOrFail($id),
            'authors'    => Author::all(),
            'publishers' => Publisher::all(),
            'categories' => Category::all(),
            
        ]);
    }


    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => ['nullable', 'string', Rule::unique('books')->ignore($book->id)],
            'price'       => 'required|numeric',

            'cover_file'  => 'nullable|image|max:4096',
            'cover_url'   => 'nullable|url',
        ]);

        // ==============================
        //  UPDATE ẢNH → LƯU SANG BOOKSHOP
        // ==============================

        if ($request->hasFile('cover_file')) {

            if ($book->cover_image && !filter_var($book->cover_image, FILTER_VALIDATE_URL)) {
                Storage::disk('public_bookshop')->delete($book->cover_image);
            }

            $book->cover_image = $request->file('cover_file')->store('books', 'public_bookshop');

        } elseif ($request->filled('cover_url')) {

            if ($book->cover_image && !filter_var($book->cover_image, FILTER_VALIDATE_URL)) {
                Storage::disk('public_bookshop')->delete($book->cover_image);
            }

            $book->cover_image = $request->cover_url;
        }

        // ==============================
        //  UPDATE SÁCH
        // ==============================
        $book->update([
            'category_id'    => $request->category_id,
            'author_id'      => $request->author_id,
            'publisher_id'   => $request->publisher_id,
            'title'          => $request->title,
            'slug'           => $request->slug ?: $book->slug,
            'price'          => $request->price,
            'quantity'       => $request->quantity,
            'description'    => $request->description,

            'target_audience' => $request->target_audience,
            'size'            => $request->size,
            'pages'           => $request->pages,
            'format'          => $request->format,
        ]);

        

        return redirect()->route('admin.books.index')
            ->with('success', 'Cập nhật sách thành công.');
    }


    public function destroy(Book $book)
    {
        if ($book->cover_image && !filter_var($book->cover_image, FILTER_VALIDATE_URL)) {
            Storage::disk('public_bookshop')->delete($book->cover_image);
        }

        

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Đã xoá sách thành công!');
    }
}
