<?php
// events.php

// SSE-Header
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache, no-transform');
header('Connection: keep-alive');

// Output-Buffering ausknipsen
while (ob_get_level() > 0) { ob_end_flush(); }
ob_implicit_flush(true);

// Für manche Setups hilfreich
ini_set('output_buffering', 'off');
ini_set('zlib.output_compression', '0');

function sse_send($data, $event = null) {
    if ($event) {
        echo "event: {$event}\n";
    }
    // data kann ein String/JSON sein; jede Zeile bekommt "data:"
    $lines = explode("\n", (string)$data);
    foreach ($lines as $line) {
        echo "data: {$line}\n";
    }
    echo "\n"; // Event-Abschluss
    @flush();
}

// Beispiel: Heartbeat + dann “Updates”
sse_send("connected", "status");

// Heartbeat alle 20 Sekunden, damit Proxies/Nginx die Verbindung nicht “still” töten
$lastSent = time();

while (true) {
    // Client weg? Dann beenden.
    if (connection_aborted()) {
        break;
    }

    // Heartbeat
    if (time() - $lastSent >= 20) {
        // SSE Comment-Ping ist erlaubt: ": ping\n\n"
        echo ": ping\n\n";
        @flush();
        $lastSent = time();
    }

    // Hier würdest du deine Logik einbauen:
    // z.B. prüfen, ob neue Daten verfügbar sind (DB/Cache/Datei/etc.)
    
    //Datenbank abfragen, ob ein Spiel ausgewählt wurde
    scanDbSelected();
    
    // Demo: alle 5 Sekunden ein Update
    static $t = 0;
    $t++;

    if ($t % 5 === 0) {
        $payload = [
            'type' => 'update',
            'ts' => date('c'),
            'value' => rand(1, 100)
        ];

        sse_send(json_encode($payload), "message");
    }

    sleep(1);
}

scanDbSelected(){
require_once 'dbCredentials.php';
    
    
}
?>
