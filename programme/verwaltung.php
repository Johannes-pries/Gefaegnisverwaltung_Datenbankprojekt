<?php
// verwaltung.php (Programme)
// Zeigt die Detailansicht und alle Termine eines Programms an.
// Lädt Programmdaten und Termine ausschließlich über Stored Procedures.
// Nur für Admins und Mitarbeiter sichtbar.
require_once __DIR__ . '/../inc/auth.php';
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php';
include '../DEV/db_connection.php';

$programm_id = isset($_GET['programm_id']) ? (int)$_GET['programm_id'] : 0;
$gefaengnisID = (int)$_SESSION['gefaengnisID'];

// Programminfo laden (über SP)
$programm = null;
try {
    $conn = openConnection();
    $sql = "BEGIN sp_programme_anzeigen(:gefaengnisID, :programmID, :p_result); END;";
    $stmt = oci_parse($conn, $sql);
    $cursor = oci_new_cursor($conn);
    oci_bind_by_name($stmt, ':gefaengnisID', $gefaengnisID, -1, SQLT_INT);
    oci_bind_by_name($stmt, ':programmID', $programm_id, -1, SQLT_INT);
    oci_bind_by_name($stmt, ':p_result', $cursor, -1, OCI_B_CURSOR);
    if (!oci_execute($stmt)) {
        $error = oci_error($stmt);
        throw new Exception($error['message']);
    }
    if (!oci_execute($cursor)) {
        $error = oci_error($cursor);
        throw new Exception($error['message']);
    }
    $programm = oci_fetch_assoc($cursor);
    oci_free_statement($stmt);
    oci_free_statement($cursor);
    closeConnection($conn);
} catch (Exception $e) { $programm = null; }
?>
<main>
  <h1>Programm: <?= htmlspecialchars($programm['NAME'] ?? 'Unbekannt') ?></h1>
  <div style="width:50%;margin:0 auto 24px auto;text-align:right;">
    <a href="termin_neu.php?programm_id=<?= $programm_id ?>" class="btn-neu" style="font-size:1.2em;padding:10px 24px;">+ Neuen Termin anlegen</a>
  </div>
  <table>
    <tr>
      <th>Von</th>
      <th>Bis</th>
    </tr>
    <?php
    // Lädt alle Termine für das aktuelle Programm über die SP
    try {
        $conn = openConnection();
        $sql = "BEGIN sp_termine_anzeigen(:pid, :gefaengnisID, :p_result); END;";
        $stmt = oci_parse($conn, $sql);
        $cursor = oci_new_cursor($conn);
        oci_bind_by_name($stmt, ':pid', $programm_id, -1, SQLT_INT);
        oci_bind_by_name($stmt, ':gefaengnisID', $gefaengnisID, -1, SQLT_INT);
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
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['VON']) . "</td>";
            echo "<td>" . htmlspecialchars($row['BIS']) . "</td>";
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
