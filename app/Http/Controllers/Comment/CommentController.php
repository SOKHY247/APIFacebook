<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Models\Comment\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function addComment(Request $request)
    {
        $request->validate([
            "post_id" => "required",
            "body" => "required"

        ]);
       $comment =  Comment::create([
            'post_id'=> $request->post_id,
            'body' => $request->body,
            'user_id' => Auth::user()->id,
            'user_name' => Auth::user()->name,
        ]);
        return response()->json([
            "message" => "Comment created successfully",
            "comment" => $comment
        ], 201);
    }
    public function getComment($id){
        $comment = Comment::where('post_id', $id)->all();
        if(!$comment){
            return response()->json([
                'message' => 'Comment not found',
            ], 404);
        }
        return response()->json([
            'message' => 'Comment retrieved successfully',
            'comment' => $comment,
        ], 200);
    }
    public function Update(Request $request){
        $comment = Comment::find($request->id);
       
        if(!$comment){
            return response()->json([
                'message' => 'Comment not found',
            ], 404);
        }
        $comment->update(request()->all());
        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => $comment,
        ], 200);
    }
}
