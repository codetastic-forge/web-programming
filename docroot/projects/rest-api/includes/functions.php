<?php

function pdo(PDO $pdo, string $sql, array $arguments = []) {
    if (empty($arguments)) {
      return $pdo->query($sql);
    } else {
      $statement = $pdo->prepare($sql);
      $statement->execute($arguments);
      return $statement;
    }
}