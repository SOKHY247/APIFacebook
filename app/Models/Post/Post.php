<?php

namespace App\Models\Post;

use App\Models\Comment\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $table = "posts";
    protected $guarded = ["id"];

    public function getUser(){
        return $this->belongsTo(User::class, 'user_id');
    }

      public function getAllComment(){
        return $this->hasMany(Comment::class, 'post_id');
    
    }
    public function getAllLike(){
        return $this->hasMany(Like::class, 'post_id');
    }
}


