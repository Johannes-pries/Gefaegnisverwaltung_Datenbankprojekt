<?php
session_start();
// Die Datei mit der Verbindung einbinden
include 'db_connection.php';


try {

    $conn = openConnection();
    if (!$conn) {
        die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = isset($_POST['username']) ? $_POST['username'] : '';
        $password = isset($_POST['passwort']) ? $_POST['passwort'] : '';
        $gueltig     = 0;
        $rollenname  = '';
        $gefaegnisID = 0000;  

        $query = "BEGIN sp_login_check(:username, :password, :gueltig, :rollenname, :gefaengnisID); END;";
        $statement = oci_parse($conn, $query);

        // Binde den Parameter sicher
        oci_bind_by_name($statement, ':username', $username);
        oci_bind_by_name($statement, ':password', $password);
        oci_bind_by_name($statement, ':gueltig', $gueltig, 1);
        oci_bind_by_name($statement, ':rollenname', $rollenname, 100);
        oci_bind_by_name($statement, ':gefaengnisID', $gefaegnisID, -1, SQLT_INT);

        // 6. Prozedur ausführen
        if (!oci_execute($statement)) {
            $error = oci_error($statement);
            die("Abfrage fehlgeschlagen: " . $error['message']);
        }

        // 7. Auswerten
        $found = false;
        if ($gueltig == 1) {
            $found = true;
            echo "Login erfolgreich. Rolle: $rollenname";
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $rollenname;
            $_SESSION['gefaengnisID'] = $gefaegnisID;
            header("Location: ../index.php");
            exit; // Beendet das Skript nach der Umleitung
        } else {
            echo "Login fehlgeschlagen.";
        }

        if (!$found) {
            // Kein Benutzer gefunden
            header("Location: login.html?error=Ungültige Anmeldedaten");
            exit;
        }
    } else {
        echo "Keine POST-Daten empfangen.";
    }

    // Verbindung schließen
    closeConnection($conn);
    echo "Verbindung erfolgreich geschlossen.";
} catch (Exception $e) {
    // Fehler ausgeben
    echo "Fehler bei der Verbindung: " . $e->getMessage();
}


?>