<?php

use Bnomei\Janitor;
use Kirby\CLI\CLI;
use Kirby\Toolkit\Str;

return [
    'description' => 'Download single file or create ZIP of all files of current page',
    'args' => [] + Janitor::ARGS,
    'command' => static function (CLI $cli): void {
        $pageId = $cli->arg('page');
        $page = $cli->kirby()->page($pageId);

        if (!$page) {
            $cli->error("❌ Seite nicht gefunden: $pageId");
            return;
        }

        $files = $page->files();

        if ($files->isEmpty()) {
            $cli->error('Keine Dateien vorhanden.');
            return;
        }

        // Fall: Nur eine Datei → direkt herunterladen
        if ($files->count() === 1) {
            $file = $files->first();
            janitor()->data($cli->arg('command'), [
                'status' => 200,
                'message' => 'Einzeldatei – Direkter Download.',
                'download' => $file->url(),
            ]);
            return;
        }

        // Mehrere Dateien → temporäres ZIP erzeugen
        // Zielpfad vorbereiten
        $tmpDir = kirby()->root('media') . '/tmp';
        Dir::make($tmpDir, true); // sicherstellen, dass tmp-Verzeichnis existiert

        $date = date('Ymd');
        $title = Str::slug(Str::upper($page->title()));
        $filename = $date . '-' . $title . '.zip';
        $zipPath = $tmpDir . '/' . $filename;

        // ZIP-Datei erzeugen
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $cli->error('Archiv konnte nicht erstellt werden.');
            return;
        }

        foreach ($files as $file) {
            $zip->addFile($file->root(), $file->filename());
        }

        $zip->close();

        janitor()->data($cli->arg('command'), [
            'status' => 200,
            'message' => 'Archiv mit ' . $files->count() . ' Dateien bereitgestellt.',
            'download' => url('media/tmp/' . $filename),
        ]);
    }
];