<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $blog_id
 * @property string $author_name
 * @property string $comment
 */
class BlogComment extends Model
{
    protected $fillable = ['blog_id', 'author_name', 'comment'];

    public function blog()
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}
