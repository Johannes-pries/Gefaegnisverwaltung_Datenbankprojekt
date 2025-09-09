<?php
// header.php
// Dynamischer Header mit Navigation und CSS-Einbindung für alle Seiten.
// Passt Pfade automatisch an, je nach Unterverzeichnis.

// Prüft, ob die aktuelle Seite in einem Unterverzeichnis liegt (z.B. /insassen/)
$inSubdir = (strpos($_SERVER['PHP_SELF'], '/insassen/') !== false
    || strpos($_SERVER['PHP_SELF'], '/straftaten/') !== false
    || strpos($_SERVER['PHP_SELF'], '/programme/') !== false
    || strpos($_SERVER['PHP_SELF'], '/termine/') !== false);
$cssPath = $inSubdir ? '../css/styles.css' : 'css/styles.css';
$base = $inSubdir ? '../' : './';
$logoPath = $inSubdir ? '../DEV/src/img/Iron_Grid_Network_Logo.png' : 'DEV/src/img/Iron_Grid_Network_Logo.png';
$homePath = $inSubdir ? '../index.php' : 'index.php';
?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Zentrales Stylesheet für das gesamte Projekt -->
  <link rel="stylesheet" href="<?php echo $cssPath; ?>" />
  <title>Gefängnisverwaltung</title>
</head>
<!-- Navigation für alle Hauptbereiche -->
<nav>
  <ul class="navigation" style="align-items:center;">
    <li style="margin-right:18px;">
      <a href="<?php echo $homePath; ?>" style="padding:0; background:none;">
        <img src="<?php echo $logoPath; ?>" alt="Gefängnisverwaltung Logo" style="height:40px; max-width:110px; vertical-align:middle; display:block;" />
      </a>
    </li>
    <li><a href="<?php echo $base; ?>insassen/index.php">Insassen</a></li>
    <li><a href="<?php echo $base; ?>straftaten/index.php">Straftaten</a></li>
    <li><a href="<?php echo $base; ?>programme/index.php">Programme</a></li>
    <li><a href="<?php echo $base; ?>termine/index.php">Termine</a></li>
    <li><a href="<?php echo $base; ?>DEV/login.html">Log-in</a></li>
  </ul>
</nav>
