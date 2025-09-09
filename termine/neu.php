<?php
// neu.php (Termine)
// Formular zum Anlegen eines neuen Besuchstermins für einen Insassen.
// Die Speicherung erfolgt über ein INSERT in die Tabelle Besuch.
// Nur für Admins und Besucher sichtbar.
include '../DEV/db_connection.php'; // Datenbankverbindung

try {
    $conn = openConnection(); // Öffnet DB-Verbindung
    if (!$conn) {
        die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Liest und formatiert die Formulareingaben (Datum, Zeit, Insasse-ID)
      $termin_datum = date('d/m/Y', strtotime($_POST['haftbeginn'])) ?? '';
      $termin_zeit = isset($_POST['termin_zeit']) ? date('H:i', strtotime($_POST['termin_zeit'])) : '';
      $insasse_id = isset($_POST['insasse_id']) ? (int)$_POST['insasse_id'] : null;
      // Debug-Ausgabe für ZellenID (nur temporär, kann später entfernt werden)
      echo '<pre>ZellenID: '; var_dump($zellenid); echo '</pre>';
      // Kombiniere Datum und Zeit zu einem String im Format 'YYYY-MM-DD HH:MI'
      $von = date('Y-m-d H:i', strtotime($_POST['termin_datum'] . ' ' . $_POST['termin_zeit']));
      $query = "INSERT INTO Besuch (VON, InsasseID)
        VALUES (TO_DATE(:von, 'YYYY-MM-DD HH24:MI'), :insasse_id)";
      $statement = oci_parse($conn, $query);
      oci_bind_by_name($statement, ':von', $von);
      oci_bind_by_name($statement, ':insasse_id', $insasse_id);
      if (!oci_execute($statement)) {
        // Fehlerfall: Weiterleitung auf Fehlerseite
        header('Location: fehlschlag.php');
        exit;
      }
      // Nach erfolgreichem Insert weiterleiten
      header('Location: erfolg.php');
      exit;
    }
    // Verbindung schließen
    closeConnection($conn);
} catch (Exception $e) {
    // Fehler ausgeben
    echo "Fehler bei der Verbindung: " . $e->getMessage();
}
?>

<?php
require_once __DIR__ . '/../inc/auth.php'; // Authentifizierung & Rechteprüfung
checkPermission(['Admin', 'Visitor']); // Nur für berechtigte Rollen
include __DIR__ . '/../inc/header.php'; // Kopfbereich & Navigation

// --- Formularverarbeitung (Platzhalter) ---
$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Platzhalter für Validierung und Insert
    $success = true;
}
?>
<main>
  <h1>Termine</h1>
  <section class="form-section">
    <?php if ($success): ?>
      <div class="alert alert-success">Termin wurde erfolgreich gebucht! (Demo)</div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form class="insassen-form" method="post" action="">
      <div class="form-row">
        <label for="termin_datum">Tag</label>
        <input type="date" id="termin_datum" name="termin_datum" required>
      </div>
      <div class="form-row">
        <label for="termin_zeit">Uhrzeit</label>
        <input type="time" id="termin_zeit" name="termin_zeit" required>
      </div>
      <div class="form-row">
        <label for="insasse_id">Insasse</label>
        <select id="insasse_id" name="insasse_id" required>
          <option value="">Bitte wählen</option>
          <?php
            // Insassenliste für Auswahlfeld laden
            try {
                $conn = openConnection();
                if (!$conn) {
                    die("Verbindung zur Datenbank fehlgeschlagen: " . oci_error());
                }
                $query = "SELECT ID, Vorname, Nachname FROM Insasse ORDER BY Nachname, Vorname";
                $statement = oci_parse($conn, $query);
                if (!oci_execute($statement)) {
                    $error = oci_error($statement);
                    die("Abfrage fehlgeschlagen: " . $error['message']);
                }
                $found = false;
                while ($row = oci_fetch_assoc($statement)) {
                    $found = true;
                    echo "<option value=\"" . (int)$row['ID'] . "\">" . htmlspecialchars($row['VORNAME']) . " " . htmlspecialchars($row['NACHNAME']) . "</option>";
                }
                if (!$found) {
                    echo '<option disabled>Keine Zellen gefunden</option>';
                }
                closeConnection($conn);
            } catch (Exception $e) {
                // Fehler ausgeben
                echo "Fehler bei der Verbindung: " . $e->getMessage();
            }
        ?>
        </select>
      </div>
      <div class="form-row">
        <label for="beziehung">Beziehung</label>
        <select id="beziehung" name="beziehung" required>
          <option value="">Bitte wählen</option>
          <option value="Familie">Familie</option>
          <option value="Freund">Freund</option>
          <option value="Geschaeftspartner">Geschäftspartner</option>
          <option value="Kollege">Kollege</option>
          <option value="Bekannter">Bekannter</option>
        </select>
      </div>
      <div class="form-row">
        <button type="submit" class="btn btn-primary">Termin buchen</button>
      </div>
    </form>
    <!-- TODO: Formularverarbeitung & Validierung -->
  </section>
  
</main>
<?php include __DIR__ . '/../inc/footer.php'; // Footer einbinden ?>
