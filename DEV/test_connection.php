<?php
//Die Datei mit der Verbindung einbinden
include './db_connection.php';

try {
    // Verbindung herstellen
    $conn = openConnection();
    echo "Verbindung zur Datenbank erfolgreich hergestellt.<br>";

    // Testabfrage (optional, um zu prüfen, ob Abfragen funktionieren)
    $query = "SELECT 'Verbindung erfolgreich' AS Test FROM dual";
    $statement = oci_parse($conn, $query);
    oci_execute($statement);

    // Ergebnis anzeigen
    while ($row = oci_fetch_assoc($statement)) {
        echo "Testausgabe: " . $row['TEST'] . "<br>";
    }

    // Verbindung schließen
    closeConnection($conn);
    echo "Verbindung erfolgreich geschlossen.";
} catch (Exception $e) {
    // Fehler ausgeben
    echo "Fehler bei der Verbindung: " . $e->getMessage();
}

// include 'db_connection.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $username = isset($_POST['username']) ? $_POST['username'] : 'Kein Benutzername';
//     $password = isset($_POST['passwort']) ? $_POST['passwort'] : 'Kein Passwort';
//     echo "Empfangene Daten:<br>";
//     echo "Benutzername: " . htmlspecialchars($username) . "<br>";
//     echo "Passwort: " . htmlspecialchars($password);
// } else {
//     echo "Keine POST-Daten empfangen.";
// }

// try {
//     // Verbindung herstellen
//     $conn = openConnection();
//     echo "Verbindung zur Datenbank erfolgreich hergestellt.<br>";
//     echo $username;

//     // Testabfrage (optional, um zu prüfen, ob Abfragen funktionieren)
//     $query = "SELECT 'Verbindung erfolgreich' AS Test FROM dual";
//     $statement = oci_parse($conn, $query);
//     oci_execute($statement);

//     // Ergebnis anzeigen
//     while ($row = oci_fetch_assoc($statement)) {
//         echo "Testausgabe: " . $row['TEST'] . "<br>";
//     }

//     // Verbindung schließen
//     closeConnection($conn);
//     echo "Verbindung erfolgreich geschlossen.";
// } catch (Exception $e) {
//     // Fehler ausgeben
//     echo "Fehler bei der Verbindung: " . $e->getMessage();
// }

?>
