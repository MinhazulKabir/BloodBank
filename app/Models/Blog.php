<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $blog_picture
 * @property string $head_line
 * @property string $post
 */
#[Fillable(['user_id', 'blog_picture', 'head_line', 'post'])]
class Blog extends Model
{
    use HasFactory, SoftDeletes;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'blog_id')->latest();
    }

    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $clean = trim((string) $term);
        if ($clean === '') {
            return;
        }

        $pattern = '%' . $clean . '%';
        $query->where(function (Builder $q) use ($pattern): void {
            $q->whereLike('head_line', $pattern)
                ->orWhereLike('post', $pattern);
        });
    }

    protected function pictureUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => ImageUploadService::publicUrl($this->blog_picture, false));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => ImageUploadService::publicUrl($this->blog_picture, true));
    }

    protected function safePostHtml(): Attribute
    {
        return Attribute::get(fn (): string => HtmlSanitizer::sanitize($this->post));
    }

    protected function excerpt(): Attribute
    {
        return Attribute::get(function (): string {
            $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $this->post))) ?? '');

            return Str::limit($plain, 130);
        });
    }
}
