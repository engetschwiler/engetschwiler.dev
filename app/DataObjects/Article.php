<?php

namespace App\DataObjects;

use Illuminate\Support\Carbon;

final readonly class Article
{
    public function __construct(
        public Carbon $date,
        public string $slug,
        public string $title,
        public string $description,
        public string $html,
        public ?string $french = null,
        public ?string $cover = null,
    ) {}

    public function url(): string
    {
        return route('articles.show', [
            'year' => $this->date->format('Y'),
            'month' => $this->date->format('m'),
            'day' => $this->date->format('d'),
            'slug' => $this->slug,
        ]);
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? url($this->cover) : null;
    }

    public function wordCount(): int
    {
        return str_word_count(strip_tags($this->html));
    }
}
