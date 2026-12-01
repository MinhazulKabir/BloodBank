<?php

namespace App;

use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $blog_picture
 * @property string $head_line
 * @property string $post
 */
class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'blog_picture', 'head_line', 'post'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class, 'blog_id')->latest();
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $clean = trim((string) $term);
        if ($clean === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($clean) {
            $q->where('head_line', 'LIKE', '%' . $clean . '%')
                ->orWhere('post', 'LIKE', '%' . $clean . '%');
        });
    }

    public function getPictureUrlAttribute(): ?string
    {
        return ImageUploadService::publicUrl($this->blog_picture, false);
    }

    public function getThumbUrlAttribute(): ?string
    {
        return ImageUploadService::publicUrl($this->blog_picture, true);
    }

    public function getSafePostHtmlAttribute(): string
    {
        return HtmlSanitizer::sanitize($this->post);
    }

    public function getExcerptAttribute(): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $this->post))) ?? '');
        return Str::limit($plain, 130);
    }
}
