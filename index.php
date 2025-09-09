<?php
// index.php (Projekt-Root)
// Startseite der Gefängnisverwaltung mit Navigation zu allen Hauptbereichen.
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="/css/styles.css" />
  <title>Gefängnisverwaltung</title>
</head>
<body>
  <?php include __DIR__ . '/inc/header.php'; ?>
  <div class="container">
    <h1>Gefängnisverwaltung</h1>
    <p style="text-align: center">
      Willkommen! Wählen Sie einen Bereich aus oder nutzen Sie die Navigation oben.
    </p>
    <div class="bereiche">
      <!-- Link zu Insassenverwaltung -->
      <a class="bereich" href="<?php echo isset($base) ? $base : './'; ?>insassen/index.php">
        <h2>Insassen</h2>
        <p>Alle Insassen anzeigen, neue Insassen anlegen und verwalten.</p>
      </a>
      <!-- Link zu Straftatenverwaltung -->
      <a class="bereich" href="<?php echo isset($base) ? $base : './'; ?>straftaten/index.php">
        <h2>Straftaten</h2>
        <p>Straftaten erfassen und bestehenden Insassen zuordnen.</p>
      </a>
      <!-- Link zu Programmeverwaltung -->
      <a class="bereich" href="<?php echo isset($base) ? $base : './'; ?>programme/index.php">
        <h2>Programme</h2>
        <p>Programme verwalten und Teilnahme von Insassen steuern.</p>
      </a>
      <!-- Link zu Terminverwaltung -->
      <a class="bereich" href="<?php echo isset($base) ? $base : './'; ?>termine/index.php">
        <h2>Termine</h2>
        <p>Besuchstermine für Insassen buchen und verwalten.</p>
      </a>
    </div>
  </div>
  <?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
