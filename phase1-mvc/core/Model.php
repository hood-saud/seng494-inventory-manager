<?php

abstract class Model
{
    public function __construct(protected PDO $db) {}

    protected function run(string $sql, array $values = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        foreach ($values as $name => $value) {
            $statement->bindValue(':'.$name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->execute();

        return $statement;
    }
}
