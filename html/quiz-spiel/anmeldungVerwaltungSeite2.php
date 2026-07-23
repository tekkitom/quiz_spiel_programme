<?php
$host = 'localhost';
$dbname = 'spieleServer1';
$username = 'root2';
$password = 'my-new-password';
$charset = 'utf8mb4';

if (isset($_GET['loginName'])) {
    $loginName = htmlspecialchars($_GET['loginName']);
}
if (isset($_GET['loginPassword'])) {
    $loginPassword = htmlspecialchars($_GET['loginPassword']);
}

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
try {
    $pdo = new PDO($dsn, $username, $password);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
$queryString = "USE spieleServer1;";
$queryOut = $pdo->prepare($queryString);
$queryOut->execute();

$queryString = "SELECT `passwort` FROM `user` WHERE `loginName` = '$loginName';";
$queryOut = $pdo->prepare($queryString);
$queryOut->execute();

$result = $queryOut->fetch(PDO::FETCH_BOTH);

$pwDb = $result["passwort"];
/*
print_r($result);
print "\n <br>\n";
print_r($pwDb);
print "\n <br>\n";
print_r(password_hash($loginPassword, PASSWORD_DEFAULT));
print "\n <br>\n";
*/

try {
    if (password_verify($loginPassword, $pwDb)) {
        //echo "Passwort ist korrekt!";
        print <<<TEXT
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Quiz-Spiele - Auswahl: Spielen oder Verwaltung</title>
  <style>
  </style>
</head>
<body>
  <h1>Quiz spielen oder Verwaltung?</h1>
  <a href = "spielStart.html"> Spiel Starten </a> <br>
  <a href = "verwaltung.html"> Verwaltung erledigen</a>
</body>
</html>
TEXT;
print PHP_EOL;
        
        
        
    } else {
        echo "Falsches Passwort.";
    }
} catch (\Exception $e) {
    throw new \Exception($e->getMessage(), (int)$e->getCode());
}
?>
