<?php
class PostModel {
    public static function recent($pdo, $limit=30) {
        $s = $pdo->prepare('SELECT * FROM posts ORDER BY created_at DESC LIMIT ?');
        $s->bindValue(1,(int)$limit,PDO::PARAM_INT); $s->execute(); return $s->fetchAll();
    }
}
