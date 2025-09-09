<?php
// ============================================================================
// fehlschlag.php (Termine)
// --------------------------------------------------------------------------
// Zeigt eine Fehlermeldung an, wenn das Anlegen eines Besuchstermins nicht erfolgreich war.
// Wird nach Fehlern im Insert-Vorgang aufgerufen.
// ============================================================================
include __DIR__ . '/../inc/header.php'; // Bindet den Header (Navigation, Layout) ein
?>
<main>
  <div class="container" style="margin-top:40px;max-width:420px;">
    <!-- Überschrift für Fehlermeldung -->
    <h1 style="color:#b94a48; font-weight:normal;">Fehlschlag!</h1>
    <!-- Beschreibung des Fehlers für den Benutzer -->
    <p style="text-align:center; color:#007bff; font-size:1.1em; margin-bottom:32px;">
      Der Termin konnte nicht angelegt werden.
    </p>
    <div style="text-align:center;">
      <!-- Button zurück zur Terminübersicht -->
      <a href="index.php" class="btn-neu">Zurück zur Übersicht</a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; // Bindet den Footer ein ?>
