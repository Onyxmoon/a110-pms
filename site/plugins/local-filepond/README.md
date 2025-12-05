# FilePond Plugin für A110-PMS

Dieses Plugin integriert FilePond als Progressive Enhancement für File-Uploads in das A110-PMS System. Es ermöglicht asynchrone Uploads großer Dateien mit Fallback auf normale Form-Uploads.

## Features

- **Progressive Enhancement**: Funktioniert mit und ohne JavaScript
- **Asynchrone Uploads**: Große Dateien werden im Hintergrund hochgeladen
- **Chunk-Uploads**: Unterstützt große Dateien durch Aufteilung in Segmente
- **Validierung**: Dateityp und -größe werden bereits client-seitig validiert
- **Berechtigungen**: Nur angemeldete Benutzer können Dateien hochladen
- **Kirby-Integration**: Nahtlose Integration mit bestehendem File-Blueprint
- **Automatic Cleanup**: Alte temporäre Dateien werden automatisch gelöscht

## Installation

Das Plugin ist bereits installiert und konfiguriert. Es erweitert automatisch alle `input[type="file"]` Felder mit FilePond-Funktionalität.

## Konfiguration

Die Plugin-Einstellungen können in der `config.php` überschrieben werden:

```php
return [
    'a110.local-filepond.maxFileSize' => '150MB',
    'a110.local-filepond.acceptedFileTypes' => ['application/pdf'],
    'a110.local-filepond.maxFiles' => 10,
    'a110.local-filepond.cleanupInterval' => 3600, // 1 Stunde
    'a110.local-filepond.chunkUploads' => true,
    'a110.local-filepond.chunkSize' => 1024 * 1024 * 5, // 5MB
];
```

## Verwendung

### Automatische Enhancement

Alle bestehenden File-Input-Felder werden automatisch erweitert:

```html
<input type="file" name="file[]" multiple accept="application/pdf">
```

### Fallback deaktivieren

Um FilePond für ein spezifisches Feld zu deaktivieren:

```html
<input type="file" name="file[]" data-no-filepond multiple accept="application/pdf">
```

## API Endpoints

Das Plugin registriert folgende API-Endpoints:

- `POST /api/filepond/upload` - Upload einzelner Dateien
- `DELETE /api/filepond/upload/{id}` - Löschen temporärer Dateien
- `POST /api/filepond/chunk` - Chunk-Upload für große Dateien

## Sicherheit

- Alle Uploads erfordern eine Benutzeranmeldung
- Dateien werden validiert (Typ, Größe)
- Temporäre Dateien werden in sicherem Verzeichnis gespeichert
- Automatische Bereinigung alter temporärer Dateien
- Zugriffsrechte entsprechend Kirby-Benutzerrichtlinien

## Integration mit bestehenden Formularen

Das Plugin integriert sich nahtlos in das bestehende Order-System:

1. FilePond-Dateien werden asynchron hochgeladen
2. Temp-IDs werden beim Form-Submit übertragen
3. Controller verarbeitet sowohl normale als auch FilePond-Uploads
4. Verwendung des bestehenden File-Blueprints
5. Automatische Bereinigung nach Verarbeitung

## Technische Details

### Progressive Enhancement

1. **Mit JavaScript**: FilePond übernimmt die File-Inputs
2. **Ohne JavaScript**: Normale HTML File-Inputs funktionieren weiter
3. **Fallback**: Bei FilePond-Fehlern wird auf normale Uploads umgestellt

### File Processing

1. Temporäre Uploads werden in `/content/uploads/temp/` gespeichert
2. Beim Form-Submit werden Temp-IDs übertragen
3. Controller verarbeitet Temp-Dateien und normale Uploads einheitlich
4. Files werden mit bestehender Logik an Order-Pages angehängt

### Cleanup

- Alte temporäre Dateien (>1h) werden beim System-Start gelöscht
- Verarbeitete Temp-Dateien werden sofort nach Upload-Verarbeitung gelöscht
- Fehlerhafte Uploads werden automatisch bereinigt

## Styling

Das Plugin verwendet die bestehenden CSS-Variablen des A110-PMS Systems:

- `--hsfl-blue` für Akzentfarben
- `--hsfl-red` für Fehlerzustände  
- `--hsfl-purple` für Erfolgsstatus
- Dark Mode wird automatisch unterstützt

## Troubleshooting

### FilePond lädt nicht

- Prüfen Sie, ob die CDN-Links erreichbar sind
- JavaScript-Konsole auf Fehler überprüfen
- Fallback auf normale File-Inputs sollte funktionieren

### Upload-Fehler

- Server-Logs prüfen
- Benutzeranmeldung überprüfen
- Dateigrößen und -typen validieren

### Temporäre Dateien

- Verzeichnis `/content/uploads/temp/` muss beschreibbar sein
- Cleanup erfolgt automatisch beim nächsten Seitenaufruf
