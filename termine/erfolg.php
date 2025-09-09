<?php
// ============================================================================
// erfolg.php (Termine)
// --------------------------------------------------------------------------
// Zeigt eine Erfolgsmeldung an, wenn das Anlegen eines Besuchstermins erfolgreich war.
// Wird nach erfolgreichem Insert-Vorgang aufgerufen.
// ============================================================================
include __DIR__ . '/../inc/header.php'; // Kopfbereich & Navigation
?>
<main>
  <div class="container" style="margin-top:40px;max-width:420px;">
    <h1 style="color:#28a745; font-weight:normal;">Erfolg!</h1>
    <p style="text-align:center; color:#007bff; font-size:1.1em; margin-bottom:32px;">
      Der Termin wurde erfolgreich angelegt.
    </p>
    <div style="text-align:center;">
      <a href="index.php" class="btn-neu">Zurück zur Übersicht</a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; // Footer einbinden ?>
