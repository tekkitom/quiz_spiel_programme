<?php
$host = 'localhost';
$dbname = 'spieleServer1';
$username = 'root2';
$password = 'my-new-password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
try {
    $pdo = new PDO($dsn, $username, $password);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
$queryString = "USE spieleServer1;";
$queryOut = $pdo->prepare($queryString);
$queryOut->execute();

$queryString = "SELECT * FROM `frage` Join `antwort` ON frage.frageId = antwort.frageId;";
$queryOut = $pdo->prepare($queryString);
$queryOut->execute();

$result = $queryOut->fetchAll();
print <<<TEXT
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Quiz-Spiele - Frage</title>
  <style>
  </style>
</head>
<body>
  <h1>
TEXT;
echo $result[0]["titel"];
echo "</h1>\n";
echo "<p>\n <table>";
foreach($result as $line){
    echo "<tr>";
    echo $line["antwortText"] . "<br>";
    echo "</tr>";
}
echo "</table>";

print <<<TEXT
  </body>
</html>
TEXT;

?>
