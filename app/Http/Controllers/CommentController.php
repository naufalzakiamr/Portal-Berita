<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'article_id' => $request->article_id,
            'name' => $request->name,
            'email' => $request->email,
            'content' => $request->content,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Komentar Anda telah dikirim dan menunggu persetujuan.');
    }
}
