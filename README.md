# Lern-App zur IT-Abschlussprüfung

Webbasierte Lernanwendung zur Vorbereitung auf die IT-Abschlussprüfung für Fachinformatiker.

Das Projekt wurde im Rahmen meiner Umschulung zum Fachinformatiker für Anwendungsentwicklung (IHK) mit PHP und MySQL entwickelt.

## Screenshots

### Dashboard

![Dashboard](screenshots/dashboard.png)

### Fragenpool

![Fragenpool](screenshots/fragenpool.png)

### Rangliste

![Rangliste](screenshots/rangliste.png)

### Test

![Test](screenshots/test.png)

## Funktionen

- Registrierung und Anmeldung von Benutzern
- Rollenverwaltung für Benutzer und Administratoren
- Fragenpool mit Kategorien und Schwierigkeitsgraden
- Erstellen, Bearbeiten und Löschen von Fragen
- Multiple-Choice-Test mit automatischer Auswertung
- Speicherung von Testergebnissen
- Persönliche Statistik
- Rangliste der besten Ergebnisse

## Technologien

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- XAMPP / phpMyAdmin

## Installation

1. Projekt in den `htdocs`-Ordner von XAMPP kopieren.
2. Apache und MySQL starten.
3. Die Datei `database/lernapp.sql` in phpMyAdmin importieren.
4. Falls erforderlich die Datenbankverbindung in `config/db.php` anpassen.
5. Projekt im Browser öffnen:

```text
http://localhost/lern-app/
```

## Demo-Zugang

### Administrator

```text
Benutzername: admin@lernapp.de
Passwort: 000000
```

## Benutzerrollen

Neue Benutzer können sich registrieren und erhalten standardmäßig die Rolle `user`.

Für Administratorfunktionen kann die Rolle eines Benutzers in der Datenbank auf `admin` geändert werden.

## Projektstruktur

```text
lern-app/
├── assets/
├── auth/
├── config/
├── dashboard/
├── database/
├── includes/
├── questions/
├── screenshots/
├── statistics/
├── tests/
├── index.php
└── README.md
```

## Sicherheit

- Passwort-Hashing mit `password_hash()` und `password_verify()`
- Prepared Statements
- Rollenbasierte Zugriffskontrolle
- Geschützte Bereiche nur nach erfolgreicher Anmeldung