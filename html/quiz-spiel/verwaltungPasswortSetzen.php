<?php

$host = 'localhost';
$dbname = 'spieleServer1';
$username = 'root2';
$password = 'my-new-password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    //$pdo = new PDO($dsn, $username, $password, $options);
    $pdo = new PDO($dsn, $username, $password);
} catch (\PDOException $e) {
    echo \PDOException($e->getMessage(), (int)$e->getCode());
}

if (isset($_GET['loginName'])) {
    $loginName = htmlspecialchars($_GET['loginName']);
}
if (isset($_GET['loginPassword'])) {
    $loginPassword = htmlspecialchars($_GET['loginPassword']);
}

$queryString = "USE spieleServer1;";
$queryOut = $pdo->prepare($queryString);
$queryOut->execute();

$passwortOut =  password_hash($loginPassword, PASSWORD_DEFAULT);
echo $passwortOut; 
echo "<br>";

$queryString = "UPDATE `user` SET `passwort` = '$passwortOut' WHERE `loginName` = '$loginName';";
echo $queryString;
$queryOut = $pdo->prepare($queryString);
$queryOut->execute();
?>
