<?php
// neu.php (Programme)
// Formular zum Anlegen eines neuen Programms im aktuellen Gefängnis.
// Die Speicherung erfolgt ausschließlich über die Stored Procedure sp_programm_anlegen.
// Nur für Admins und Mitarbeiter sichtbar.
require_once __DIR__ . '/../inc/auth.php';
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php';
include '../DEV/db_connection.php';

$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Liest die Formulareingaben aus
    $name = trim($_POST['name'] ?? '');
    $dauer = trim($_POST['dauer'] ?? '');
    $kapazitaet = trim($_POST['kapazitaet'] ?? '');
    $art = trim($_POST['art'] ?? '');
    $gefaengnisID = (int)$_SESSION['gefaengnisID'];
    try {
        $conn = openConnection();
        // Insert über Stored Procedure
        $sql = "BEGIN sp_programm_anlegen(:name, :dauer, :kapazitaet, :art, :gefaengnisid); END;";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ':name', $name);
        oci_bind_by_name($stmt, ':dauer', $dauer);
        oci_bind_by_name($stmt, ':kapazitaet', $kapazitaet);
        oci_bind_by_name($stmt, ':art', $art);
        oci_bind_by_name($stmt, ':gefaengnisid', $gefaengnisID);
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
        $error = $e->getMessage();
    }
}
?>
<main>
  <h1>Neues Programm anlegen</h1>
  <!-- Formular zum Anlegen eines Programms -->
  <form class="insassen-form" method="post" action="">
    <div class="form-row">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required maxlength="100">
    </div>
    <div class="form-row">
      <label for="dauer">Dauer (in Tagen)</label>
      <input type="number" id="dauer" name="dauer" min="1" required>
    </div>
    <div class="form-row">
      <label for="kapazitaet">Kapazität</label>
      <input type="number" id="kapazitaet" name="kapazitaet" min="1" required>
    </div>
    <div class="form-row">
      <label for="art">Art / Beschreibung</label>
      <input type="text" id="art" name="art" maxlength="255" required>
    </div>
    <div class="form-row">
      <button type="submit" class="btn btn-primary">Programm anlegen</button>
    </div>
  </form>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
