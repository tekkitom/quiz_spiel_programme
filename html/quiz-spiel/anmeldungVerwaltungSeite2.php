<?php
require_once 'dbCredentials.php';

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

$queryString = "SELECT `passwort`, `rolleId`, `nickname` FROM `user` WHERE `loginName` = '$loginName';";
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
        $rolleId = $result["rolleId"];
        $nickname = $result["nickname"];
        
        $queryString = "SELECT * FROM `rolle` WHERE `rolleId` = '$rolleId';";
        $queryOut = $pdo->prepare($queryString);
        $queryOut->execute();
        $result = $queryOut->fetch(PDO::FETCH_BOTH);
        
        if($result["name"] == "Admin")
            startAdmin();
        if($result["name"] == "Spielleitung")
            startTrainer();
        if($result["name"] == "Spielende")
            startPlayer();
        if($result["name"] == "InfoWand")
            startInfoWall();
        
        //echo "Passwort ist korrekt!";
               
    } else {
        echo "Falsches Passwort.";
    }
} catch (\Exception $e) {
    throw new \Exception($e->getMessage(), (int)$e->getCode());
}

function startAdmin(){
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
}

function startTrainer(){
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
}

function startPlayer(){
}

function startInfoWall(){
print <<<TEXT
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Quiz-Spiele - Verkn&uuml;pfen</title>
  <style>
  </style>
</head>
<body>
  <h1>Infowand mit Spiel verknüpfen</h1>
  
</body>
</html>
TEXT;
print PHP_EOL; 
}

?>
