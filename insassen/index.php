<?php
// index.php (Insassen)
// Zeigt eine tabellarische Übersicht aller Insassen im aktuellen Gefängnis an.
// Die Daten werden ausschließlich über die Stored Procedure sp_insassen_anzeigen geladen.
// Nur für Admins und Mitarbeiter sichtbar.
require_once __DIR__ . '/../inc/auth.php';
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php';
include '../DEV/db_connection.php';
?>
<main>
  <h1>Insassen</h1>
  <div style="width:50%;margin:0 auto 24px auto;text-align:right;">
    <a href="neu.php" class="btn-neu">+ Neuer Insasse</a>
  </div>
  <table>
    <tr>
        <th>Name</th>
        <th>Straftat</th>
        <th>ZelleID</th>
    </tr>
    <?php
        // Holt alle Insassen für das aktuelle Gefängnis über die SP
        try {
            $conn = openConnection();
            if (!$conn) {
                die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
            }

            $gefaengnisID = (int)$_SESSION['gefaengnisID'];
            $cursor = oci_new_cursor($conn);
            $stmt = oci_parse($conn, 'BEGIN sp_insassen_anzeigen(:gefaengnisid, :result); END;');
            oci_bind_by_name($stmt, ':gefaengnisid', $gefaengnisID, -1, SQLT_INT);
            oci_bind_by_name($stmt, ':result', $cursor, -1, OCI_B_CURSOR);
            if (!oci_execute($stmt)) {
                $error = oci_error($stmt);
                die("Abfrage fehlgeschlagen: " . $error['message']);
            }
            if (!oci_execute($cursor)) {
                $error = oci_error($cursor);
                die("Cursor-Ausführung fehlgeschlagen: " . $error['message']);
            }
            while ($row = oci_fetch_assoc($cursor)) {
                // Name, Straftat und Zellen-ID werden als Link zur Detailansicht ausgegeben
                $name = htmlspecialchars($row['VORNAME'] . ' ' . $row['NACHNAME']);
                $beschreibung = htmlspecialchars($row['BESCHREIBUNG']);
                $zelleid = htmlspecialchars($row['ZELLEID']);
                $insasseId = (int)$row['ID'];
                echo '<tr>';
                echo '<td><a href="insasse.php?id=' . $insasseId . '" style="display:block;width:100%;height:100%;text-decoration:none;color:inherit;">' . $name . '</a></td>';
                echo '<td><a href="insasse.php?id=' . $insasseId . '" style="display:block;width:100%;height:100%;text-decoration:none;color:inherit;">' . $beschreibung . '</a></td>';
                echo '<td><a href="insasse.php?id=' . $insasseId . '" style="display:block;width:100%;height:100%;text-decoration:none;color:inherit;">' . $zelleid . '</a></td>';
                echo '</tr>';
            }
            closeConnection($conn);
        } catch (Exception $e) {
            // Fehlerausgabe bei Problemen mit der Datenbank
            echo "Fehler bei der Verbindung: " . $e->getMessage();
        }
    ?>
  </table>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
