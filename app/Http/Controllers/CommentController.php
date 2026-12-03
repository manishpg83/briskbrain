<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Mail\CommentAdded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $input = $request->validate([
            'body' => 'required|string|max:3000',
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email:rfc|max:150',
            'post_id' => 'required|integer|exists:posts,id',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);

        // Links are the main payload of comment spam
        if (preg_match_all('~https?://|www\.~i', $input['body']) > 1) {
            return back()->with('message', 'Your comment has been added!');
        }

        $input['user_id'] = auth()->check() ? auth()->user()->id : null;

        // Save the comment
        $comment = Comment::create($input);

        // Send email to admin
        $adminEmail = 'manish.bhuvait@gmail.com'; // Replace with the actual admin email
        Mail::to($adminEmail)->send(new CommentAdded($comment));

        return back()->with('message', 'Your comment has been added!');
    }
}
