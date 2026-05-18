<?php
// Models are simple data-access wrappers (kept minimal for clarity)
class UserModel {
    public static function find($pdo, $id) {
        $s = $pdo->prepare('SELECT * FROM users WHERE id=?'); $s->execute([$id]); return $s->fetch();
    }
}
