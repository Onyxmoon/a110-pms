# Changelog - A110 Print Management System

Alle wichtigen Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

## 2025

### August 2025 - E-Mail Management, Segmentierung & Bemaßung
- ✨ **Auftragsstornierung**: Kunden und Admins können im Frontend offene Aufträge selbst stornieren mit benutzerfreundlicher Fehlerbehandlung
- ✨ **Produkt-Bemaßung**: Neue optionale Bemaßungsfunktion für Produktformate mit konfigurierbaren Einheiten, Voreinstellungen und Admin-Toggle
- ✨ **Monatliche E-Mail-Segmentierung**: E-Mails können jetzt nach Monaten gefiltert und segmentiert werden
- ✨ **Jahresweise Segmentierung**: Erweiterte Segmentierung für Bestellungen und E-Mails nach Jahren
- 🔧 **FilePond Integration**: Moderne Drag-&-Drop-Dateiupload-Funktionalität mit Chunk-Verarbeitung
- 🎨 **UI-Verbesserungen**: Angepasste Höhe der Upload-Zone und optimierte Button-Sichtbarkeit
- 🏢 **Dynamische Organisationsfelder**: Verbesserte Handhabung von Organisationstypen und -einheiten
- 🐛 **Stabilität**: Behebung von Context-Data-Problemen und Form-Event-Handlern

### Juni - Juli 2025 - System-Modernisierung
- 🚀 **Kirby 5.0.0 Release**: Upgrade auf die finale Version des Content Management Systems
- ✨ **Erweiterte Bereiche**: Administratoren können benutzerdefinierte Bereiche für Bestellungen definieren
- 🏢 **Frontend-Organisationskontext**: Kontextauswahl direkt im Bestellformular verfügbar
- 🔧 **Kirby 5.0.0-RC.1**: Update auf Release Candidate mit verbesserter Stabilität
- 🎨 **Alert-System**: Globale Benachrichtigungen mit anpassbaren Farben über Color-Picker
- 📁 **Material-Verwaltung**: Dateien können jetzt zu Material-Blueprints hinzugefügt werden

### Mai 2025 - Download-Features & Uploads
- 📥 **Janitor Download-Button**: Neue Download-Funktionalität für Bestellungen über das Admin-Panel
- 📄 **Jahres-Übersicht**: Neue Template-Seite für jahresbasierte Bestellungsübersichten
- 🐛 **Upload-Fixes**: Behebung von MIME-Type- und Dateinamen-Problemen bei Uploads
- ✨ **Stornierungsnachrichten**: Automatische Kundenbenachrichtigung und interne Notizen bei Stornierungen
- 🔧 **Kirby 5 Beta-Kompatibilität**: Anpassungen für neue Feld-Handhabung in Kirby 5

### April 2025 - Benutzerfreundlichkeit
- 🚫 **Bestellsystem-Steuerung**: Visualisierung auf der Startseite, wenn Bestellungen deaktiviert sind
- 📧 **E-Mail-Verbesserungen**: Produktbeschreibungen in Mail-Templates und ReplyTo-Funktionalität

### Februar 2025 - E-Mail-System & StudIP-Integration
- 📧 **Dynamisches Mail-System**: Erweiterte E-Mail-Funktionalität mit Bot-Nutzer-Typ
- 🔐 **StudIP API-Update**: Aktualisierung der Login-Integration mit neuer StudIP-API
- 🎨 **Mail-Styling**: Standard-Hintergrundfarben für E-Mails
- 📊 **Dashboard-Client**: Client-Informationen im Dashboard verfügbar
- 🔧 **Kirby 5 Beta**: Migration auf Kirby 5 Beta-Version
- 🐛 **Sortierungs-Fixes**: Korrekte Sortierung von Bestellungen nach Datum

## 2024

### November 2024 - Bestellbearbeitung
- 👤 **Bearbeiterzuweisung**: Automatische Zuweisung von Bestellungen an aktuell eingeloggten Benutzer
- ✨ **Terminology-Update**: "Menge" wurde zu "Auflage/Number of Copies" geändert

### Juli 2024 - Styling & Accessibility
- 🎨 **Code-Styling**: Verbessertes Styling für `<code>`-Elemente
- 🔍 **Sichtbarkeit**: Fettgedruckte Texte in globalen Alerts besser sichtbar gemacht

### Juni 2024 - Datei-Verwaltung & UX
- 📋 **Druckdaten-Anweisungen**: Neues Textfeld für spezielle Druckdaten-Hinweise
- 📁 **Datei-Anzeige**: Hochgeladene Dateien werden auf der Bestellseite angezeigt
- 👤 **Benutzer-Zuordnung**: `belongsToUser`-Methode für benutzerbasierte Bestellfilterung
- 🎨 **Alert-Farben**: Farbkodierung für verschiedene Alert-Typen
- 💾 **Kontaktdaten**: Speicherbare Kontaktinformationen für Benutzer
- 👑 **Admin-Ansicht**: Admins können alle Bestellungen im Frontend einsehen

### Mai 2024 - E-Mail-Übersicht & Backend
- 📧 **E-Mail-Historie**: Vollständige Implementierung der Mail-Historie mit Plugin
- 📊 **E-Mail-Übersicht**: Übersicht über gesendete E-Mails mit zugehörigen Bestellungen
- 🔗 **Mail-Verknüpfung**: Bestellungen zeigen verknüpfte E-Mails im Backend
- 🗂️ **Panel-Tabs**: Neue Tab-Struktur mit Weiterleitungen für Sammlungsseiten
- 🏢 **Organisationseinheiten**: Verbesserte Eingabe und automatische Kontaktdaten-Ableitung

### Mai 2024 - Grundlegende Features
- ⚙️ **Bestellsystem-Toggle**: Bestellungen können systemweit deaktiviert werden
- 🌙 **Dark Mode**: Vollständige Dark-Mode-Unterstützung
- 🚨 **Globale Alerts**: Systemweite Benachrichtigungen für wichtige Informationen
- 📁 **Datei-Namen**: Originale Dateinamen werden bei Uploads gespeichert
- ♿ **Accessibility**: Korrekte Überschriften-Hierarchie für bessere Barrierefreiheit
- 🎨 **Panel-Design**: Cargan-Theme im Admin-Panel integriert
- 👥 **Kirby-Sponsoring**: Sponsoring-Hinweis im Footer
- 📋 **Bestellstatus**: "In Bearbeitung"-Sektion für laufende Bestellungen
- 🔐 **Login-Text**: Angepasste Formulierungen für institutionelle Anmeldung
- 🏗️ **Benachrichtigungssystem**: Erweiterte Bestellstatus-Verwaltung mit Benachrichtigungen

### April 2024
- 📏 **Produktformate**: Abfrage für Dimensionseinheiten in Produktformat-Blueprints

## Technische Highlights

### 🏗️ **System-Architektur**
- **Kirby CMS 5.0.0**: Moderne Content-Management-Basis
- **PHP 8.1+ Kompatibilität**: Unterstützung für aktuelle PHP-Versionen
- **Responsive Design**: Optimiert für verschiedene Bildschirmgrößen
- **File-based Content**: Kirby's bewährtes dateibasiertes Content-System

### 🔐 **Sicherheit & Authentication**
- **StudIP-Integration**: Nahtlose Anbindung an die Hochschul-Infrastruktur
- **Session-basierte Authentifizierung**: Sichere Benutzerverwaltung
- **Rollenbasierte Zugriffskontrolle**: Admin- und Benutzer-Bereiche

### 🎨 **Benutzeroberfläche**
- **Dark Mode Support**: Vollständige Unterstützung für dunkle Designs
- **Accessibility-konform**: Barrierefreie Navigation und Inhalte
- **Mobile-optimiert**: Responsive Design für alle Geräte
- **FilePond-Integration**: Moderne Datei-Upload-Erfahrung

### 📊 **Daten-Management**
- **E-Mail-Historie**: Vollständige Nachverfolgung aller versendeten E-Mails
- **Bestellverfolgung**: Umfassende Status-Verwaltung und -Benachrichtigungen
- **Segmentierung**: Flexible Daten-Organisation nach Zeit und Kontext
- **Export-Funktionen**: Download-Möglichkeiten für Bestelldaten

---

*Dieses System wird kontinuierlich weiterentwickelt, um den Anforderungen der Hochschule Flensburg gerecht zu werden.*