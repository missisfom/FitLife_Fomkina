<?php

require_once __DIR__ . '/../DB.php';

class User
{
    public static function getById(int $id)
    {
        $db = DB::getConnection();

        $result = $db->query(
            "SELECT * FROM users WHERE id=$id"
        );

        return $result->fetch_assoc();
    }
}