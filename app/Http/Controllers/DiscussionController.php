<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    public function index(Product $product)
    {
        $discussions = Discussion::where('product_id', $product->id)->latest()->get();
        return view('pages.forum.index', compact('product', 'discussions'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        Discussion::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Topik diskusi berhasil dibuat');
    }

    public function show(Discussion $discussion)
    {
        return view('pages.forum.show', compact('discussion'));
    }

    public function destroy(Discussion $discussion)
    {
        if ($discussion->user_id !== Auth::id()) {
            abort(403);
        }

        $discussion->delete();
        return back()->with('success', 'Diskusi dihapus');
    }
}
