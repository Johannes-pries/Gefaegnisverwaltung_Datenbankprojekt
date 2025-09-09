<?php
// index.php (Programme)
// Zeigt eine tabellarische Übersicht aller Programme im aktuellen Gefängnis an.
// Die Daten werden ausschließlich über die Stored Procedure sp_programme_anzeigen geladen.
// Nur für Admins und Mitarbeiter sichtbar.
require_once __DIR__ . '/../inc/auth.php';
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php';
include '../DEV/db_connection.php';
?>
<main>
  <h1>Programme</h1>
  <div style="width:50%;margin:0 auto 24px auto;text-align:right;">
    <a href="neu.php" class="btn-neu" style="font-size:1.2em;padding:10px 24px;">+ Neues Programm anlegen</a>
  </div>
  <table>
    <tr>
        <th>Name</th>
        <th>Dauer</th>
        <th>Kapazität</th>
        <th>Art</th>
    </tr>
    <?php
        // Holt alle Programme für das aktuelle Gefängnis über die SP
        try {
            $conn = openConnection();
            if (!$conn) {
                die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
            }
            $gefaengnisID = (int)$_SESSION['gefaengnisID'];
            $programmID = null; // Alle Programme anzeigen
            $sql = 'BEGIN sp_programme_anzeigen(:p_gefaengnis_id, :p_programm_id, :p_result); END;';
            $stmt = oci_parse($conn, $sql);
            $cursor = oci_new_cursor($conn);
            oci_bind_by_name($stmt, ':p_gefaengnis_id', $gefaengnisID);
            oci_bind_by_name($stmt, ':p_programm_id', $programmID);
            oci_bind_by_name($stmt, ':p_result', $cursor, -1, OCI_B_CURSOR);
            if (!oci_execute($stmt)) {
                $error = oci_error($stmt);
                die("Abfrage fehlgeschlagen: " . $error['message']);
            }
            if (!oci_execute($cursor)) {
                $error = oci_error($cursor);
                die("Cursor-Ausführung fehlgeschlagen: " . $error['message']);
            }
            while ($row = oci_fetch_assoc($cursor)) {
                // Name ist Link zur Programmverwaltung
                echo "<tr>";
                echo '<td><a href="verwaltung.php?programm_id=' . (int)$row['ID'] . '" style="display:block;width:100%;height:100%;text-decoration:none;color:inherit;">' . htmlspecialchars($row['NAME']) . '</a></td>';
                echo "<td>" . htmlspecialchars($row['DAUER']) . "</td>";
                echo "<td>" . htmlspecialchars($row['KAPAZITAET']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ART']) . "</td>";
                echo "</tr>";
            }
            oci_free_statement($stmt);
            oci_free_statement($cursor);
            closeConnection($conn);
        } catch (Exception $e) {
            // Fehlerausgabe bei Problemen mit der Datenbank
            echo "Fehler bei der Verbindung: " . $e->getMessage();
        }
    ?>
  </table>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
