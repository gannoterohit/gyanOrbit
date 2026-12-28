<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['comment_id', 'visitor_id'])]
class CommentLike extends Model
{
    public $timestamps = true;

    protected $table = 'comment_likes';
}
