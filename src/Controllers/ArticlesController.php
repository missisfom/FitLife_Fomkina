<?php

require_once __DIR__ . '/../Models/Article.php';
require_once __DIR__ . '/../Models/User.php';

class ArticlesController
{
    public function show(int $id)
    {
        $article = Article::getById($id);

        $author = User::getById(
            $article['author_id']
        );

        $title = $article['title'];

        include __DIR__ . '/../View/articles/show.php';
    }
}