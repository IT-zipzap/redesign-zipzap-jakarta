<?php

namespace App\Models;

use App\Models\Concerns\ClearsFrontendCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

/**
 * @property string $title
 * @property string $slug
 * @property string $category
 * @property string|null $excerpt
 * @property string $content
 * @property string|null $image
 * @property bool $is_featured
 * @property array|null $tags
 * @property int $author_id
 * @property \Illuminate\Support\Carbon|null $published_at
 */
class Blog extends Model
{
    use HasFactory;
    use ClearsFrontendCache;

    protected $fillable = [
        'title',
        'image_alt',
        'meta_title',
        'slug',
        'category',
        'excerpt',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'content',
        'image',
        'image_alt',
        'is_featured',
        'tags',
        'author_id',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'tags' => 'json',
            'published_at' => 'datetime',
        ];
    }

    public function getWebpImageAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        $webp = preg_replace('/\.[^.]+$/', '.webp', $this->image);

        return $webp !== $this->image && file_exists(public_path('assets/images/' . $webp))
            ? $webp
            : $this->image;
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get tags as a comma separated string.
     */
    public function getTagStringAttribute(): string
    {
        if (!$this->tags || !is_iterable($this->tags)) {
            return '';
        }

        return collect($this->tags)
            ->filter(fn($t) => is_string($t))
            ->implode(', ');
    }
}
