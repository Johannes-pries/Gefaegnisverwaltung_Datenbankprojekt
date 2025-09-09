<?php
// neu.php (Insassen)
// Formular und Logik zum Anlegen eines neuen Insassen.
// Die Speicherung erfolgt über die Stored Procedure sp_insasse_anlegen.
// Nur für Admins und Mitarbeiter sichtbar.
include '../DEV/db_connection.php'; // Datenbankverbindung
require_once __DIR__ . '/../inc/auth.php'; // Authentifizierung & Rechteprüfung
checkPermission(['Admin', 'Employee']); // Nur für berechtigte Rollen

try {
    $conn = openConnection(); // Öffnet DB-Verbindung
    if (!$conn) {
        die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Liest und formatiert die Formulareingaben
      $id = null;
      $vorname = $_POST['vorname'] ?? '';
      $nachname = $_POST['nachname'] ?? '';
      $haftbeginn = date('d/m/Y', strtotime($_POST['haftbeginn'])) ?? '';
      $geburtsdatum = date('d/m/Y', strtotime($_POST['geburtsdatum'])) ?? '';
      $geschlecht = $_POST['geschlecht'] ?? '';
      $sicherheitsstufe = isset($_POST['sicherheitsstufe']) ? (int)$_POST['sicherheitsstufe'] : null;
      $zellenid = isset($_POST['zellenid']) ? (int)$_POST['zellenid'] : null;
      $straftatid = isset($_POST['straftat']) ? (int)$_POST['straftat'] : null;
      $strafmass = $_POST['strafmass'] ?? '';
      
      
      
      // Aufruf des neuen Stored Procedures für Insassen-Anlage
      $gefaengnisid = (int)$_SESSION['gefaengnisID'];
      $status = 'aktiv';
      $bis = null;
      $sql = "BEGIN sp_insasse_anlegen(:vorname, :nachname, TO_DATE(:haftbeginn, 'DD/MM/YYYY'), TO_DATE(:geburtsdatum, 'DD/MM/YYYY'), :geschlecht, :sicherheitsstufe, :zellenid, :gefaengnisid, TO_DATE(:von, 'DD/MM/YYYY'), :bis, :status, :straftatid, :strafmass); END;";
      $stmt = oci_parse($conn, $sql);
      oci_bind_by_name($stmt, ':vorname', $vorname);
      oci_bind_by_name($stmt, ':nachname', $nachname);
      oci_bind_by_name($stmt, ':haftbeginn', $haftbeginn);
      oci_bind_by_name($stmt, ':geburtsdatum', $geburtsdatum);
      oci_bind_by_name($stmt, ':geschlecht', $geschlecht);
      oci_bind_by_name($stmt, ':sicherheitsstufe', $sicherheitsstufe);
      oci_bind_by_name($stmt, ':zellenid', $zellenid);
      oci_bind_by_name($stmt, ':gefaengnisid', $gefaengnisid);
      oci_bind_by_name($stmt, ':von', $haftbeginn);
      oci_bind_by_name($stmt, ':bis', $bis);
      oci_bind_by_name($stmt, ':status', $status);
      oci_bind_by_name($stmt, ':straftatid', $straftatid);
      oci_bind_by_name($stmt, ':strafmass', $strafmass);
      
      // Debug-Ausgaben entfernt
      
      if (!oci_execute($stmt)) {
        //$e = oci_error($stmt);
        //echo '<pre style="color:red;">Fehler bei oci_execute: ' . print_r($e, true) . '</pre>';
        header('Location: fehlschlag.php');
        exit;
      } else {
        // Nach erfolgreichem Insert weiterleiten
        header('Location: erfolg.php');
        exit;
      }
    }

    // Verbindung schließen
    closeConnection($conn);
} catch (Exception $e) {
    // Fehler ausgeben
    echo "Fehler bei der Verbindung: " . $e->getMessage();
}
?>

<?php
require_once __DIR__ . '/../inc/auth.php'; // Authentifizierung & Rechteprüfung (erneut für Sicherheit)
checkPermission(['Admin', 'Employee']);
include __DIR__ . '/../inc/header.php'; // Kopfbereich & Navigation
?>
<main>
  <h1>Neuen Insassen anlegen</h1>
  <!-- Formular zum Anlegen eines neuen Insassen -->
  <form class="insassen-form" action="#" method="post">
    <div class="form-row">
      <label for="vorname">Vorname</label>
      <input type="text" id="vorname" name="vorname" required />
    </div>
    <div class="form-row">
      <label for="nachname">Nachname</label>
      <input type="text" id="nachname" name="nachname" required />
    </div>
    <div class="form-row">
      <label for="haftbeginn">Haftbeginn</label>
      <input type="date" id="haftbeginn" name="haftbeginn" required />
    </div>
    <div class="form-row">
      <label for="geburtsdatum">Geburtsdatum</label>
      <input type="date" id="geburtsdatum" name="geburtsdatum" required />
    </div>
    <div class="form-row">
      <label for="geschlecht">Geschlecht</label>
      <select id="geschlecht" name="geschlecht" required>
        <option value="">Bitte wählen</option>
        <option value="m">Männlich</option>
        <option value="w">Weiblich</option>
      </select>
    </div>
    <div class="form-row">
      <label for="straftat">Straftat</label>
      <select id="straftat" name="straftat" required>
        <option value="">Bitte wählen</option>
        <?php
          // Straftaten für Auswahlfeld laden
          try {
              $conn = openConnection();
              if (!$conn) {
                  die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
              }
              $sql = 'BEGIN sp_straftat_anzeigen(:p_result); END;';
              $stmt = oci_parse($conn, $sql);
              $cursor = oci_new_cursor($conn);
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
                  echo "<option value=" . (int)$row['ID'] . ">" . htmlspecialchars($row['BESCHREIBUNG']) . "</option>";
              }
              oci_free_statement($stmt);
              oci_free_statement($cursor);
              closeConnection($conn);
          } catch (Exception $e) {
              echo "Fehler bei der Verbindung: " . $e->getMessage();
          }
        ?>
      </select>
    </div>
    <div class="form-row">
      <label for="sicherheitsstufe">Sicherheitsstufe</label>
      <select id="sicherheitsstufe" name="sicherheitsstufe" required>
        <option value="">Bitte wählen</option>
        <?php
          // Sicherheitsstufen für Auswahlfeld laden
          try {
              $conn = openConnection();
              if (!$conn) {
                  die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
              }
              $sql = 'BEGIN sp_sicherheitsstufe_anzeigen(:p_result); END;';
              $stmt = oci_parse($conn, $sql);
              $cursor = oci_new_cursor($conn);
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
                  echo "<option value=" . (int)$row['ID'] . ">" . htmlspecialchars($row['BESCHREIBUNG']) . "</option>";
              }
              oci_free_statement($stmt);
              oci_free_statement($cursor);
              closeConnection($conn);
          } catch (Exception $e) {
              echo "Fehler bei der Verbindung: " . $e->getMessage();
          }
        ?>
      </select>
    </div>
    <div class="form-row">
      <label for="strafmass">Strafmaß</label>
      <input type="text" id="strafmass" name="strafmass" required />
    </div>
    <div class="form-row">
      <label for="zellenid">ZellenID</label>
      <select id="zellenid" name="zellenid" required>
        <option value="">Bitte wählen</option>
        <?php
          // Zellen für Auswahlfeld laden (gefiltert nach Gefängnis)
          try {
              $conn = openConnection();
              if (!$conn) {
                  die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
              }
              $gefaengnisid = (int)$_SESSION['gefaengnisID'];
              $sql = 'BEGIN sp_zelle_anzeigen(:p_gefaengnis_id, :p_result); END;';
              $stmt = oci_parse($conn, $sql);
              $cursor = oci_new_cursor($conn);
              oci_bind_by_name($stmt, ':p_gefaengnis_id', $gefaengnisid);
              oci_bind_by_name($stmt, ':p_result', $cursor, -1, OCI_B_CURSOR);
              if (!oci_execute($stmt)) {
                  $error = oci_error($stmt);
                  die("Abfrage fehlgeschlagen: " . $error['message']);
              }
              if (!oci_execute($cursor)) {
                  $error = oci_error($cursor);
                  die("Cursor-Ausführung fehlgeschlagen: " . $error['message']);
              }
              $found = false;
              while ($row = oci_fetch_assoc($cursor)) {
                  $found = true;
                  echo "<option value=\"" . (int)$row['ID'] . "\">" . htmlspecialchars($row['ID']) . " - " . htmlspecialchars($row['ZELLENTYP']) . "</option>";
              }
              if (!$found) {
                  echo '<option disabled>Keine Zellen gefunden</option>';
              }
              oci_free_statement($stmt);
              oci_free_statement($cursor);
              closeConnection($conn);
          } catch (Exception $e) {
              echo "Fehler bei der Verbindung: " . $e->getMessage();
          }
        ?>
      </select>
    </div>
    <div class="form-row" style="text-align:right;">
      <button type="submit" class="btn-neu">Insasse anlegen</button>
    </div>
  </form>
</main>
<?php include __DIR__ . '/../inc/footer.php'; // Footer einbinden ?>
