<?php
// auth.php
// Session- und Rollenverwaltung für die Gefängnisverwaltung.
// Enthält Funktionen zur Rechteprüfung und Rollenerkennung.

session_start(); // Startet die Session, falls noch nicht geschehen

// Prüft, ob der aktuelle Benutzer eine der erlaubten Rollen besitzt
function checkPermission($roles) {
    if (!isset($_SESSION['role'])) {
        // Nicht eingeloggt: Weiterleitung zum Login mit Fehlermeldung
        header('Location: ../DEV/login.html?error=Nicht eingeloggt');
        exit;
    }
    // Einzelrolle in Array umwandeln, falls nötig
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    // Prüft, ob die aktuelle Rolle erlaubt ist
    if (!in_array($_SESSION['role'], $roles)) {
        // Keine Berechtigung: Weiterleitung auf Fehlerseite
        header('Location: ../no_permission.php');
        exit;
    }
}

// Hilfsfunktion: Ist der aktuelle Benutzer ein Admin?
function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

// Hilfsfunktion: Ist der aktuelle Benutzer ein Besucher?
function isVisitor(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Visitor';
}
