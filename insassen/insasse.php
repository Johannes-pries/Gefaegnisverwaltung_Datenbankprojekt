<?php
// insasse.php (Insassen)
// Detailansicht für einen einzelnen Insassen.
// Zeigt alle relevanten Daten des Insassen an, geladen über die Stored Procedure sp_insassen_anzeigen.
// Nur für Admins und Mitarbeiter sichtbar.
require_once __DIR__ . '/../inc/auth.php';
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php';
include '../DEV/db_connection.php';

// Prüft, ob eine gültige Insassen-ID übergeben wurde
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<main><div class="formular"><h2>Ungültige Insassen-ID.</h2></div></main>';
    include __DIR__ . '/../inc/footer.php';
    exit;
}
$insasseId = (int)$_GET['id'];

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
    $insasse = null;
    while ($row = oci_fetch_assoc($cursor)) {
        // Suche nach dem Insassen mit der gewünschten ID
        if ((int)$row['ID'] === $insasseId) {
            $insasse = $row;
            break;
        }
    }
    closeConnection($conn);
    if (!$insasse) {
        // Kein Insasse gefunden
        echo '<main><div class="formular"><h2>Insasse nicht gefunden.</h2></div></main>';
        include __DIR__ . '/../inc/footer.php';
        exit;
    }
} catch (Exception $e) {
    // Fehlerausgabe bei Problemen mit der Datenbank
    echo '<main><div class="formular"><h2>Fehler: ' . htmlspecialchars($e->getMessage()) . '</h2></div></main>';
    include __DIR__ . '/../inc/footer.php';
    exit;
}
?>
<main>
  <div class="formular" style="max-width:500px;margin:32px auto;">
    <h2 style="font-size:2em;font-weight:600;margin-bottom:24px;text-align:center;letter-spacing:0.5px;color:#007bff;">Insasse: <?= htmlspecialchars($insasse['VORNAME'] . ' ' . $insasse['NACHNAME']) ?></h2>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Straftat:</strong> <?= htmlspecialchars($insasse['BESCHREIBUNG']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Zelle:</strong> <?= htmlspecialchars($insasse['ZELLEID']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Haftbeginn:</strong> <?= htmlspecialchars($insasse['HAFTBEGINN']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Haftende:</strong> <?= htmlspecialchars($insasse['HAFTENDE']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Geburtsdatum:</strong> <?= htmlspecialchars($insasse['GEBURTSDATUM']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Geschlecht:</strong> <?= htmlspecialchars($insasse['GESCHLECHT']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Sicherheitsstufe:</strong> <?= htmlspecialchars($insasse['SICHERHEITSSTUFEID']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Gefängnisaufenthalt:</strong> <?= htmlspecialchars($insasse['VON']) ?> bis <?= htmlspecialchars($insasse['BIS']) ?></div>
    <div style="margin-bottom:14px;font-size:1.1em;"><strong>Status:</strong> <?= htmlspecialchars($insasse['STATUS']) ?></div>
    <div style="text-align:center;">
      <a href="index.php" class="btn-neu" style="display:inline-block;font-size:1.1em;padding:10px 24px;margin-top:18px;">&larr; Zurück zur Übersicht</a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
