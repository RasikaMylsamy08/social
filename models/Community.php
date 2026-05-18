<?php
class CommunityModel {
    public static function all($pdo) { return $pdo->query('SELECT * FROM communities ORDER BY name')->fetchAll(); }
}
