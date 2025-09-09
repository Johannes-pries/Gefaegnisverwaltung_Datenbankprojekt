<?php
// ============================================================================
// neu.php (Straftaten)
// --------------------------------------------------------------------------
// Formular zum Anlegen einer neuen Straftat.
// Die Speicherung erfolgt ausschließlich über die Stored Procedure sp_straftat_anlegen.
// Nur für Admins und Mitarbeiter sichtbar.
// --------------------------------------------------------------------------
// Entwicklerhinweis:
// - Die Seite ist nur für berechtigte Nutzer (Admin, Employee) zugänglich.
// - Nach erfolgreichem Anlegen erfolgt eine Weiterleitung auf erfolg.php.
// - Bei Fehlern wird eine Fehlermeldung angezeigt oder auf fehlschlag.php weitergeleitet.
// ============================================================================
require_once __DIR__ . '/../inc/auth.php'; // Authentifizierung & Rechteprüfung
checkPermission(['Admin', 'Employee']);     // Nur für berechtigte Rollen
include __DIR__ . '/../inc/header.php';     // Kopfbereich & Navigation
include '../DEV/db_connection.php';         // Datenbankverbindung

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Liest die Formulareingabe (Beschreibung der Straftat) aus
    $beschreibung = trim($_POST['beschreibung'] ?? '');
    if ($beschreibung !== '') {
        try {
            $conn = openConnection(); // Öffnet DB-Verbindung
            $sql = "BEGIN sp_straftat_anlegen(:beschreibung); END;"; // SP-Aufruf
            $stmt = oci_parse($conn, $sql); // Statement vorbereiten
            oci_bind_by_name($stmt, ':beschreibung', $beschreibung); // Bindet Parameter
            if (!oci_execute($stmt)) {
                // Fehler beim Insert
                $error = 'Fehler beim Anlegen der Straftat.';
            } else {
                closeConnection($conn); // Verbindung schließen
                header('Location: erfolg.php'); // Weiterleitung bei Erfolg
                exit;
            }
            closeConnection($conn);
        } catch (Exception $e) {
            // Fehlerbehandlung bei Exception
            $error = $e->getMessage();
        }
    } else {
        // Fehler, falls keine Beschreibung eingegeben wurde
        $error = 'Bitte eine Beschreibung angeben!';
    }
}
?>
<main>
  <h1>Neue Straftat anlegen</h1>
  <!-- Formular zum Anlegen einer neuen Straftat -->
  <form class="insassen-form" action="#" method="post">
    <div class="form-row">
      <label for="beschreibung">Beschreibung</label>
      <input type="text" id="beschreibung" name="beschreibung" required />
    </div>
    <div class="form-row" style="text-align:right;">
      <button type="submit" class="btn-neu">Straftat anlegen</button>
    </div>
    <!-- Fehleranzeige -->
    <?php if ($error): ?>
      <div style="color:#b94a48; margin-top:10px;"> <?= htmlspecialchars($error) ?> </div>
    <?php endif; ?>
  </form>
</main>
<?php include __DIR__ . '/../inc/footer.php'; // Footer einbinden ?>
