<?php
// index.php (Termine)
// Zeigt eine tabellarische Übersicht aller Besuchstermine an.
// Sichtbar für Admins, Mitarbeiter und Besucher (mit Filter auf eigene Termine).
require_once __DIR__ . '/../inc/auth.php'; // Authentifizierung & Rechteprüfung
checkPermission(['Admin', 'Employee', 'Visitor']); // Rollenprüfung
include __DIR__ . '/../inc/header.php'; // Kopfbereich & Navigation

include '../DEV/db_connection.php'; // Datenbankverbindung
?>
<main>
  <h1>Insassen</h1>
  <!-- Button zum Anlegen eines neuen Termins -->
  <div style="width:50%;margin:0 auto 24px auto;text-align:right;">
    <a href="neu.php" class="btn-neu">+ Neuer Termin</a>
  </div>
  <table>
    <tr>
        <th>Besucher</th>
        <th>Insasse</th>
        <th>Beziehung</th>
        <th>Ankunft</th>
        <th>Endzeit</th>
    </tr>
    <?php
    // Besuchstermine werden über eine Stored Procedure geladen
    try {
        $conn = openConnection(); // Öffnet DB-Verbindung
        if (!$conn) {
            die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
        }

        $gefaengnisID = (int)$_SESSION['gefaengnisID']; // Gefängnis-ID aus Session
        $isVisitor = (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'visitor');
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
        $besucher_id = null;
        if ($isVisitor && $username) {
            // Besucher-ID ermitteln über Stored Procedure
            $sqlBesucher = "BEGIN sp_besucher_id_ermitteln(:username, :besucher_id); END;";
            $stmtBesucher = oci_parse($conn, $sqlBesucher);
            oci_bind_by_name($stmtBesucher, ':username', $username);
            oci_bind_by_name($stmtBesucher, ':besucher_id', $besucher_id, -1, SQLT_INT);
            oci_execute($stmtBesucher);
        }
        // Besuchstermine über Stored Procedure holen
        $sql = "BEGIN sp_besuch_termine_anzeigen(:gefaengnisID, :besucherid, :p_result); END;";
        $stmt = oci_parse($conn, $sql);
        $cursor = oci_new_cursor($conn);
        oci_bind_by_name($stmt, ':gefaengnisID', $gefaengnisID, -1, SQLT_INT);
        if ($isVisitor && $username && isset($besucher_id) && is_numeric($besucher_id)) {
            // Besucher sieht nur eigene Termine
            oci_bind_by_name($stmt, ':besucherid', $besucher_id, -1, SQLT_INT);
        } else {
            // Admin/Mitarbeiter sehen alle Termine
            $null = null;
            oci_bind_by_name($stmt, ':besucherid', $null);
        }
        oci_bind_by_name($stmt, ':p_result', $cursor, -1, OCI_B_CURSOR);
        if (!oci_execute($stmt)) {
            // Fehler beim Ausführen der SP
            $error = oci_error($stmt);
            echo '<pre style="color:red;">Fehler bei oci_execute: ' . print_r($error, true) . '</pre>';
            die("Abfrage fehlgeschlagen: " . $error['message']);
        }
        if (!oci_execute($cursor)) {
            // Fehler beim Ausführen des Cursors
            $error = oci_error($cursor);
            echo '<pre style="color:red;">Fehler bei oci_execute (Cursor): ' . print_r($error, true) . '</pre>';
            die("Cursor-Ausführung fehlgeschlagen: " . $error['message']);
        }
        // Ausgabe aller Besuchstermine als Tabellenzeilen
        while ($row = oci_fetch_assoc($cursor)) {
            // Gibt jeden Termin als Tabellenzeile aus
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['BESUCHER']) . "</td>";
            echo "<td>" . htmlspecialchars($row['INSASSE']) . "</td>";
            echo "<td>" . htmlspecialchars($row['BEZIEHUNG']) . "</td>";
            echo "<td>" . htmlspecialchars($row['VON']) . "</td>";
            echo "<td>" . htmlspecialchars($row['BIS']) . "</td>";
            echo "</tr>";
        }
        // Ressourcen freigeben
        oci_free_statement($stmt);
        oci_free_statement($cursor);
        closeConnection($conn); // Verbindung schließen
    } catch (Exception $e) {
        // Fehlerausgabe bei Problemen mit der Datenbank
        echo "Fehler bei der Verbindung: " . $e->getMessage();
    }
    ?>
  </table>
</main>
<?php include __DIR__ . '/../inc/footer.php'; // Footer einbinden ?>
