<?php

require_once __DIR__ . '/../DB.php';

class Article
{
    public static function getById(int $id)
    {
        $db = DB::getConnection();

        $result = $db->query(
            "SELECT * FROM articles WHERE id=$id"
        );

        return $result->fetch_assoc();
    }
}