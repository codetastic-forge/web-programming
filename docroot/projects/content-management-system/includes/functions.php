<?php
  function html_escape(string $string): string
  {
    return htmlspecialchars($string, ENT_QUOTES|ENT_HTML5, 'UTF-8', true);
  }

  function format_date(string $string) 
  {
    $date = strtotime($string);
    return date('F d, Y', $date);
  }

  function pdo(PDO $pdo, string $sql, array $arguments = []) 
  {
    if (empty($arguments)) {
      return $pdo->query($sql);
    } else {
      $statement = $pdo->prepare($sql);
      $statement->execute($arguments);
      return $statement;
    }
  }

  function redirect(string $location, array $parameters = [], $response_code = 302)
  {
    $qs = $parameters ? '?' . http_build_query($parameters) : '';
    $location = $location . $qs;
    header('Location: ' . $location, $response_code);
    exit;
  }