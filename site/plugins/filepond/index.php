<?php

use Kirby\Cms\App as Kirby;

// Autoload Helper class
require_once __DIR__ . '/src/Helper.php';

Kirby::plugin('a110/filepond',
    extends: [
    'options' => [
        'maxFileSize' => '1024MB',
        'acceptedFileTypes' => ['application/pdf'],
        'maxFiles' => 10,
        'cleanupInterval' => 3600, // 1 hour in seconds
        'tempDir' => '/tmp/uploads',
        'chunkUploads' => true,
        'chunkSize' => 5000000, // 5MB chunks
        'retryDelays' => [500, 1000, 3000],
        'labels' => [
            'idle' => 'Dateien hierherziehen oder <span class="filepond--label-action">durchsuchen</span>',
            'invalidField' => 'Feld enthält ungültige Dateien',
            'fileWaitingForSize' => 'Warte auf Größe',
            'fileSizeNotAvailable' => 'Größe nicht verfügbar',
            'fileLoading' => 'Laden',
            'fileLoadError' => 'Fehler beim Laden',
            'fileProcessing' => 'Upload',
            'fileProcessingComplete' => 'Upload abgeschlossen',
            'fileProcessingAborted' => 'Upload abgebrochen',
            'fileProcessingError' => 'Fehler beim Upload',
            'fileProcessingRevertError' => 'Fehler beim Rückgängigmachen',
            'fileRemoveError' => 'Fehler beim Entfernen',
            'tapToCancel' => 'zum Abbrechen tippen',
            'tapToRetry' => 'zum Wiederholen tippen',
            'tapToUndo' => 'zum Rückgängigmachen tippen',
            'buttonRemoveItem' => 'Entfernen',
            'buttonAbortItemLoad' => 'Abbrechen',
            'buttonRetryItemLoad' => 'Wiederholen',
            'buttonAbortItemProcessing' => 'Abbrechen',
            'buttonUndoItemProcessing' => 'Rückgängig',
            'buttonRetryItemProcessing' => 'Wiederholen',
            'buttonProcessItem' => 'Upload'
        ]
    ],

    'routes' => [
        [
            'pattern' => 'filepond/upload',
            'method' => 'POST',
            'action' => function () {
                return require __DIR__ . '/routes/upload.php';
            }
        ],
        [
            'pattern' => 'filepond/upload',
            'method' => 'DELETE',
            'action' => function () {
                return require __DIR__ . '/routes/delete.php';
            }
        ],
        [
            'pattern' => 'filepond/upload/(:any)',
            'method' => 'DELETE',
            'action' => function ($fileId) {
                return require __DIR__ . '/routes/delete.php';
            }
        ],
        [
            'pattern' => 'filepond/chunk',
            'method' => 'POST',
            'action' => function () {
                return require __DIR__ . '/routes/chunk.php';
            }
        ],
        [
            'pattern' => 'filepond/chunk/(:any)',
            'method' => 'PATCH',
            'action' => function ($transferId) {
                return require __DIR__ . '/routes/chunk.php';
            }
        ],
        [
            'pattern' => 'filepond/chunk/(:any)',
            'method' => 'HEAD',
            'action' => function ($transferId) {
                return require __DIR__ . '/routes/chunk.php';
            }
        ],
    ],

    'snippets' => [
        'filepond' => __DIR__ . '/snippets/filepond.php'
    ],

    'hooks' => [
        'system.loadPlugins:after' => function () {
            // Cleanup old temporary files
            \A110\FilePond\Helper::cleanupTempFiles();
        }
    ],

    'templateFunctions' => [
        'filepondAssets' => function () {
            $css = '<link rel="stylesheet" href="/filepond/assets/css/filepond.css">';
            $js = '<script src="/filepond/assets/js/filepond.min.js"></script>' .
                  '<script src="/filepond/assets/js/filepond-plugin-file-validate-type.min.js"></script>' .
                  '<script src="/filepond/assets/js/filepond-plugin-file-validate-size.min.js"></script>';

            return (object)[
                'css' => $css,
                'js' => $js
            ];
        }
    ]
],
    license: [
        'link'   => 'https://a-110.de',
        'status' => 'active',
    ]);