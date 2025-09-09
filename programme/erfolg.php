<?php
// ============================================================================
// erfolg.php (programme)
// --------------------------------------------------------------------------
// Zeigt eine Fehlermeldung an, wenn das Anlegen eines Programm(termin) erfolgreich war.
// Wird nach erfolgreichem Insert-Vorgang aufgerufen.
// ============================================================================
include __DIR__ . '/../inc/header.php';
?>
<main>
  <div class="container" style="margin-top:40px;max-width:420px;">
    <h1 style="color:#28a745; font-weight:normal;">Erfolg!</h1>
    <p style="text-align:center; color:#007bff; font-size:1.1em; margin-bottom:32px;">Das Programm oder der Termin wurden erfolgreich hinzugefügt.</p>
    <div style="text-align:center;">
      <a href="index.php" class="btn-neu">Zurück zur Übersicht</a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
