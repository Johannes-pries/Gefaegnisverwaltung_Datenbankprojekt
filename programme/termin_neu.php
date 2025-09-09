<?php
// termin_neu.php (Programme)
// Formular zum Anlegen eines neuen Termins für ein Programm.
// Die Speicherung erfolgt ausschließlich über die Stored Procedure sp_termin_anlegen.
// Nur für Admins und Mitarbeiter sichtbar.
require_once __DIR__ . '/../inc/auth.php';
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php';
include '../DEV/db_connection.php';

$programm_id = isset($_GET['programm_id']) ? (int)$_GET['programm_id'] : 0;
$gefaengnisID = (int)$_SESSION['gefaengnisID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Liest die Formulareingaben aus (Datum & Zeit)
    $von = isset($_POST['von']) ? str_replace('T', ' ', $_POST['von']) : '';
    $bis = isset($_POST['bis']) ? str_replace('T', ' ', $_POST['bis']) : '';
    try {
        $conn = openConnection();
        // Insert über Stored Procedure
        $sql = "BEGIN sp_termin_anlegen(:von, :bis, :pid); END;";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':von', $von);
        oci_bind_by_name($stmt, ':bis', $bis);
        oci_bind_by_name($stmt, ':pid', $programm_id, -1, SQLT_INT);
        if (!oci_execute($stmt)) {
            // Fehlerfall: Weiterleitung auf Fehlerseite
            header('Location: fehlschlag.php');
            exit;
        }
        closeConnection($conn);
        // Erfolgreich: Weiterleitung auf Erfolgsmeldung
        header('Location: erfolg.php');
        exit;
    } catch (Exception $e) {
        // Fehlerfall: Weiterleitung auf Fehlerseite
        header('Location: fehlschlag.php');
        exit;
    }
}
?>
<main>
  <h1>Neuen Termin für Programm anlegen</h1>
  <!-- Formular zum Anlegen eines neuen Programm-Termins -->
  <form class="insassen-form" method="post" action="">
    <div class="form-row">
      <label for="von">Von (Datum & Zeit)</label>
      <input type="datetime-local" id="von" name="von" required>
    </div>
    <div class="form-row">
      <label for="bis">Bis (Datum & Zeit)</label>
      <input type="datetime-local" id="bis" name="bis" required>
    </div>
    <div class="form-row">
      <button type="submit" class="btn btn-primary">Termin anlegen</button>
    </div>
  </form>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
