<?php

namespace App\Actions\Article;

use App\Actions\GenerateUniqueSlug;
use App\Actions\Media\SyncArticleMedia;
use App\Models\Article;
use App\Models\User;

class CreateArticle
{
    public function __construct(private GenerateUniqueSlug $slug,  private SyncArticleMedia $media,) {}

    public function execute(User $user, array $data): Article
    {
        $article = Article::create([
            'user_id'     => $user->id,
            'category_id' => $data['category_id'] ?? null,
            'title'       => $data['title'],
            'slug'        => $this->slug->execute(Article::class, $data['title']),
            'content'     => $data['content'],
            'status'      => $data['status'],
        ]);

        if (!empty($data['tags'])) {
            //->sync($data['tags']) => Tells Laravel to update the pivot table(article_tag) so this $article is linked to only the tag IDs in $data['tags'].
            $article->tags()->sync($data['tags']);
        }
        // if i have removed any media while creating the article!
        $this->media->execute($article);

        return $article;
    }
}
