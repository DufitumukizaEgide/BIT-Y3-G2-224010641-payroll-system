<?php
/** Base model: the only place SQL is executed (always as prepared statements). */
abstract class Model
{
    protected static function run(string $sql, array $params = []): PDOStatement
    {
        $st = Database::pdo()->prepare($sql);
        foreach (array_values($params) as $i => $v) {
            $type = is_int($v) ? PDO::PARAM_INT : (is_null($v) ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $st->bindValue($i + 1, $v, $type);
        }
        $st->execute();
        return $st;
    }

    protected static function one(string $sql, array $params = []): ?array
    {
        $row = static::run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    protected static function rows(string $sql, array $params = []): array
    {
        return static::run($sql, $params)->fetchAll();
    }

    protected static function insertId(): int
    {
        return (int)Database::pdo()->lastInsertId();
    }
}
