<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Resources\Post\Postresource;
use App\Models\Post\Like;
use App\Models\Post\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function addPost(Request $request){
        $request->validate([
            'image_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
        ]);

        $imagePath = $request->file('image_url')->store('posts', 'public');

        $post = Post::create([
            'image_url' => $imagePath,
            'description' => $request->description,
            'user_id' => Auth::user()->id,
        ]);
        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
  }
   public function UpdatePost( Request $request){
        $post = Post::find($request->id);
        $request->validate([
            'image_url' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required',
        ]);
        
       if (!$post) {
           return response()->json([
               'message' => 'Post not found',
           ], 404);
       }
       return response()->json([
           'message' => 'Post updated successfully',
           'post' => $post
       ], 200);
   }


    public function addLike(Request $request){
       $request->validate([
            'post_id' => 'required',
        ]);
        $liked = Like::where('post_id', $request->post_id)->where('user_id', Auth::user()->id)->first();
        if($liked){
            $liked->delete();
            return response()->json([
                'message' => 'You are Unliked this post',
            ], 201);
        }
        $like = Like::create([
            'post_id' => $request->post_id,
            'user_id' => Auth::user()->id,
            'user_name' => Auth::user()->name,
        ]);
        $liked_count = Like::where('post_id', $request->post_id)->count();
        return response()->json([
            'message' => 'Liked successfully',
            'like' => $like,
            'Liked_count'=>$liked_count,
            'user_id' => Auth::user()->id,
            'user_name' => Auth::user()->name,
        ], 201);
    }
    public function getPost($id){
        $post = Post::find($id);
        if(!$post){
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }   
        return response()->json( [
             new Postresource($post)
        ], 200);

    }
    public function getAllPost(){
        $posts = Post::all();
        return response()->json(
            Postresource::collection($posts)
        , 200);
    }

}
