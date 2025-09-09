<?php
// ============================================================================
// index.php (Straftaten)
// --------------------------------------------------------------------------
// Zeigt eine tabellarische Übersicht aller Straftaten an.
// Die Daten werden ausschließlich über die Stored Procedure sp_straftat_anzeigen geladen.
// Nur für Admins und Mitarbeiter sichtbar.
// --------------------------------------------------------------------------
// Entwicklerhinweis:
// - Die Seite ist nur für berechtigte Nutzer (Admin, Employee) zugänglich.
// - Die Tabelle zeigt alle vorhandenen Straftaten im System.
// - Die Daten werden aus der Datenbank per Oracle Stored Procedure geladen.
// - Fehler werden benutzerfreundlich ausgegeben.
// ============================================================================
require_once __DIR__ . '/../inc/auth.php'; // Authentifizierung & Rechteprüfung
checkPermission(['Admin', 'Employee']);     // Nur für berechtigte Rollen
include __DIR__ . '/../inc/header.php';     // Kopfbereich & Navigation
include '../DEV/db_connection.php';         // Datenbankverbindung
?>
<main>
  <h1>Straftaten</h1>
  <!-- Button zum Anlegen einer neuen Straftat -->
  <div style="width:50%;margin:0 auto 24px auto;text-align:right;">
    <a href="neu.php" class="btn-neu">+ Neue Straftat</a>
  </div>
  <table>
    <tr>
      <th>Straftat</th>
    </tr>
    <?php
    // Holt alle Straftaten über die Stored Procedure sp_straftat_anzeigen
    try {
        $conn = openConnection(); // Öffnet DB-Verbindung
        $sql = "BEGIN sp_straftat_anzeigen(:p_result); END;"; // SP-Aufruf
        $stmt = oci_parse($conn, $sql); // Statement vorbereiten
        $cursor = oci_new_cursor($conn); // Cursor für Ergebnismenge
        oci_bind_by_name($stmt, ':p_result', $cursor, -1, OCI_B_CURSOR); // Bindet Cursor
        if (!oci_execute($stmt)) {
            // Fehler beim Ausführen der SP
            $error = oci_error($stmt);
            die("Abfrage fehlgeschlagen: " . $error['message']);
        }
        if (!oci_execute($cursor)) {
            // Fehler beim Ausführen des Cursors
            $error = oci_error($cursor);
            die("Cursor-Ausführung fehlgeschlagen: " . $error['message']);
        }
        // Ausgabe aller Straftaten als Tabellenzeilen
        while ($row = oci_fetch_assoc($cursor)) {
            // Gibt jede Straftat als Tabellenzeile aus
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['BESCHREIBUNG']) . "</td>";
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
