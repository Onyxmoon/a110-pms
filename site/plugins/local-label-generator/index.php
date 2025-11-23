<?php

use Kirby\Cms\App as Kirby;
use Bnomei\Janitor;
use Kirby\CLI\CLI;
use Kirby\Toolkit\Str;
use Kirby\Filesystem\Dir;
use Mpdf\Mpdf;
use Mpdf\QrCode\QrCode;
use Mpdf\QrCode\Output;
use jucksearm\barcode\Datamatrix;

@include_once __DIR__ . '/vendor/autoload.php';

Kirby::plugin('a110/local-label-generator', [
    'commands' => [
        'local-label-generator:generate-name' => [
            'description' => 'Generate a label PDF with client name',
            'args' => [] + Janitor::ARGS,
            'command' => static function (CLI $cli): void {
                // Check authentication
                if (!$cli->kirby()->user()) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 401,
                        'message' => 'Unauthenticated',
                        'error' => 'Authentication required'
                    ]);
                    return;
                }
                
                $pageId = $cli->arg('page');
                $page = $cli->kirby()->page($pageId);

                if (!$page) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 404,
                        'message' => "❌ Seite nicht gefunden: $pageId",
                        'error' => 'Page not found'
                    ]);
                    return;
                }

                // Get client name from order
                $client = $page->client()->toUser();
                if (!$client) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 400,
                        'message' => '❌ Kein Kunde für diesen Auftrag gefunden.',
                        'error' => 'No client found'
                    ]);
                    return;
                }

                $clientName = $client->name()->value();
                if (empty($clientName)) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 400,
                        'message' => '❌ Kundenname ist leer.',
                        'error' => 'Client name is empty'
                    ]);
                    return;
                }

                try {
                    // Generate PDF content with name
                    $pdfContent = generateDMLabel($clientName, $page->title()->value);
                    
                    // Save to temporary file
                    $tmpDir = kirby()->root('media') . '/tmp';
                    Dir::make($tmpDir, true);
                    
                    // Clean up old files (older than 1 hour)
                    cleanupOldFiles($tmpDir);
                    
                    $filename = 'label_name_' . Str::slug($clientName) . '_' . date('Y-m-d_H-i-s') . '.pdf';
                    $tmpPath = $tmpDir . '/' . $filename;
                    
                    file_put_contents($tmpPath, $pdfContent);
                    
                    janitor()->data($cli->arg('command'), [
                        'status' => 200,
                        'message' => "Etikett mit Name für $clientName wurde generiert.",
                        'download' => url('media/tmp/' . $filename),
                    ]);
                    
                } catch (Exception $e) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 500,
                        'message' => '❌ Fehler beim Generieren des Etiketts: ' . $e->getMessage(),
                        'error' => 'PDF generation failed'
                    ]);
                }
            }
        ],
        'local-label-generator:generate-department' => [
            'description' => 'Generate a label PDF with department/area',
            'args' => [] + Janitor::ARGS,
            'command' => static function (CLI $cli): void {
                // Check authentication
                if (!$cli->kirby()->user()) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 401,
                        'message' => 'Unauthenticated',
                        'error' => 'Authentication required'
                    ]);
                    return;
                }
                
                $pageId = $cli->arg('page');
                $page = $cli->kirby()->page($pageId);

                if (!$page) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 404,
                        'message' => "❌ Seite nicht gefunden: $pageId",
                        'error' => 'Page not found'
                    ]);
                    return;
                }

                // Get organizational unit (department/area)
                $orgUnit = $page->organizationalUnit()->value();
                if (empty($orgUnit)) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 400,
                        'message' => '❌ Keine Organisationseinheit für diesen Auftrag gefunden.',
                        'error' => 'No organizational unit found'
                    ]);
                    return;
                }

                try {
                    // Generate PDF content with department
                    $pdfContent = generateDMLabel($orgUnit, $page->title()->value);
                    
                    // Save to temporary file
                    $tmpDir = kirby()->root('media') . '/tmp';
                    Dir::make($tmpDir, true);
                    
                    // Clean up old files (older than 1 hour)
                    cleanupOldFiles($tmpDir);
                    
                    $filename = 'label_dept_' . Str::slug($orgUnit) . '_' . date('Y-m-d_H-i-s') . '.pdf';
                    $tmpPath = $tmpDir . '/' . $filename;
                    
                    file_put_contents($tmpPath, $pdfContent);
                    
                    janitor()->data($cli->arg('command'), [
                        'status' => 200,
                        'message' => "Etikett mit Bereich '$orgUnit' wurde generiert.",
                        'download' => url('media/tmp/' . $filename),
                    ]);
                    
                } catch (Exception $e) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 500,
                        'message' => '❌ Fehler beim Generieren des Etiketts: ' . $e->getMessage(),
                        'error' => 'PDF generation failed'
                    ]);
                }
            }
        ],
        'local-label-generator:generate-qr-name' => [
            'description' => 'Generate a label PDF with client name',
            'args' => [] + Janitor::ARGS,
            'command' => static function (CLI $cli): void {
                // Check authentication
                if (!$cli->kirby()->user()) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 401,
                        'message' => 'Unauthenticated',
                        'error' => 'Authentication required'
                    ]);
                    return;
                }

                $pageId = $cli->arg('page');
                $page = $cli->kirby()->page($pageId);

                if (!$page) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 404,
                        'message' => "❌ Seite nicht gefunden: $pageId",
                        'error' => 'Page not found'
                    ]);
                    return;
                }

                // Get client name from order
                $client = $page->client()->toUser();
                if (!$client) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 400,
                        'message' => '❌ Kein Kunde für diesen Auftrag gefunden.',
                        'error' => 'No client found'
                    ]);
                    return;
                }

                $clientName = $client->name()->value();
                if (empty($clientName)) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 400,
                        'message' => '❌ Kundenname ist leer.',
                        'error' => 'Client name is empty'
                    ]);
                    return;
                }

                try {
                    // Generate PDF content with name
                    $pdfContent = generateQRLabel("zu " . $clientName, $page->title()->value);

                    // Save to temporary file
                    $tmpDir = kirby()->root('media') . '/tmp';
                    Dir::make($tmpDir, true);

                    // Clean up old files (older than 1 hour)
                    cleanupOldFiles($tmpDir);

                    $filename = 'label_name_' . Str::slug($clientName) . '_' . date('Y-m-d_H-i-s') . '.pdf';
                    $tmpPath = $tmpDir . '/' . $filename;

                    file_put_contents($tmpPath, $pdfContent);

                    janitor()->data($cli->arg('command'), [
                        'status' => 200,
                        'message' => "Etikett mit Name für $clientName wurde generiert.",
                        'download' => url('media/tmp/' . $filename),
                    ]);

                } catch (Exception $e) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 500,
                        'message' => '❌ Fehler beim Generieren des Etiketts: ' . $e->getMessage(),
                        'error' => 'PDF generation failed'
                    ]);
                }
            }
        ],
        'local-label-generator:generate-qr-department' => [
            'description' => 'Generate a label PDF with department/area',
            'args' => [] + Janitor::ARGS,
            'command' => static function (CLI $cli): void {
                // Check authentication
                if (!$cli->kirby()->user()) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 401,
                        'message' => 'Unauthenticated',
                        'error' => 'Authentication required'
                    ]);
                    return;
                }

                $pageId = $cli->arg('page');
                $page = $cli->kirby()->page($pageId);

                if (!$page) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 404,
                        'message' => "❌ Seite nicht gefunden: $pageId",
                        'error' => 'Page not found'
                    ]);
                    return;
                }

                // Get organizational unit (department/area)
                $orgUnit = $page->organizationalUnit()->value();
                if (empty($orgUnit)) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 400,
                        'message' => '❌ Keine Organisationseinheit für diesen Auftrag gefunden.',
                        'error' => 'No organizational unit found'
                    ]);
                    return;
                }

                try {
                    // Generate PDF content with department
                    $pdfContent = generateQRLabel($orgUnit, $page->title()->value);

                    // Save to temporary file
                    $tmpDir = kirby()->root('media') . '/tmp';
                    Dir::make($tmpDir, true);

                    // Clean up old files (older than 1 hour)
                    cleanupOldFiles($tmpDir);

                    $filename = 'label_dept_' . Str::slug($orgUnit) . '_' . date('Y-m-d_H-i-s') . '.pdf';
                    $tmpPath = $tmpDir . '/' . $filename;

                    file_put_contents($tmpPath, $pdfContent);

                    janitor()->data($cli->arg('command'), [
                        'status' => 200,
                        'message' => "Etikett mit Bereich '$orgUnit' wurde generiert.",
                        'download' => url('media/tmp/' . $filename),
                    ]);

                } catch (Exception $e) {
                    janitor()->data($cli->arg('command'), [
                        'status' => 500,
                        'message' => '❌ Fehler beim Generieren des Etiketts: ' . $e->getMessage(),
                        'error' => 'PDF generation failed'
                    ]);
                }
            }
        ],
    ]
]);

function generateLabel($name) {
    $fontPath = __DIR__ . '/assets/fonts/';

    $css = '
    body {
        margin: 0;
        padding: 0;
        width: 40mm;
        height: 30mm;
        font-family: "cargan", Arial, sans-serif;
        position: relative;
    }
    
    .header {
        text-align: left;
        padding-left: 2.1mm;
        height: 20mm;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .title {
        font-size: 42pt;
        font-weight: bold;
        line-height: 1;
        letter-spacing: -0.05em;
        margin: 0;
    }
    
    .tagline {
        font-size: 8.5pt;
        font-style: italic;
        margin: -1.5mm 0 0 0;
    }
    
    .footer {
        background: black;
        color: white;
        text-align: left;
        font-size: 10pt;
        font-style: italic;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 10mm;
        display: flex;
        align-items: center;
        padding-top: 1mm;
        padding-left: 2.1mm;
    }
    ';

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>' . $css . '</style>
    </head>
    <body>
        <div class="header">
            <div class="title">A 110</div>
            <div class="tagline">freundlich und hilfsbereit</div>
        </div>
        <div class="footer">
            ' . htmlspecialchars($name) . '
        </div>
    </body>
    </html>';

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [40, 30], // 40mm x 30mm
        'orientation' => 'P',
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'fontDir' => [$fontPath],
        'fontdata' => [
            'cargan' => [
                'R' => 'carganreg.ttf',
                'B' => 'carganbol.ttf', 
                'I' => 'carganita.ttf',
                'BI' => 'carganbolita.ttf',
            ]
        ],
        'default_font' => 'cargan'
    ]);

    $mpdf->WriteHTML($html);

    return $mpdf->Output('', 'S');
}

function generateDMLabel($name, $dmContent) {
    $fontPath = __DIR__ . '/assets/fonts/';

    $css = '
    body {
        margin: 0;
        padding: 0;
        width: 40mm;
        height: 30mm;
        font-family: "cargan", Arial, sans-serif;
        position: relative;
    }
    
    .header {
        text-align: left;
        padding-top: 0.3mm;
        padding-left: 2.5mm;
        height: 20mm;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .title {
        font-size: 42pt;
        font-weight: bold;
        line-height: 1;
        letter-spacing: -0.05em;
        margin: 0;
    }
    
    .tagline {
        font-size: 8.5pt;
        font-style: italic;
        margin: -1.5mm 0 0 0;
    }
    
    .name {
        background: black;
        color: white;
        text-align: left;
        font-size: 10pt;
        font-style: italic;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 9.5mm;
        display: flex;
        line-height: 1.1;
        align-items: center;
        padding-left: 7.6pt;
        padding-top: 1.5mm;
        padding-right: 12mm;
    }
    
    .dm {
        position: absolute;
        margin-left: 0mm;
        width: 7mm;
        bottom: 8;
        right: 8;
        z-index: -99;
    }
    ';

    $dm = Datamatrix::factory()->setCode($dmContent)->setSize(500)->setMargin(0)->setColor("FFF")->getDatamatrixSvgData();
    $name = mb_strlen($name, "UTF-8") < 18 ? "zu " . $name : $name;

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>' . $css . '</style>
    </head>
    <body>
        <div class="header">
            <div class="title">A 110</div>
            <div class="tagline">freundlich und hilfsbereit</div>
        </div>
        <div class="name">
            ' . htmlspecialchars($name) . '
        </div>
        <div class="dm">
            ' .  preg_replace('/^.*?(?=<svg)/s', '', $dm) . '
        </div>
    </body>
    </html>';

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [40, 30], // 40mm x 80mm
        'orientation' => 'P',
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'fontDir' => [$fontPath],
        'fontdata' => [
            'cargan' => [
                'R' => 'carganreg.ttf',
                'M' => 'carganmed.ttf',
                'MI' => 'carganmedita.ttf',
                'B' => 'carganbol.ttf',
                'I' => 'carganita.ttf',
                'BI' => 'carganbolita.ttf',
            ]
        ],
        'default_font' => 'cargan'
    ]);

    $mpdf->WriteHTML($html);

    return $mpdf->Output('', 'S');
}

function generateQRLabel($name, $qrContent) {
    $fontPath = __DIR__ . '/assets/fonts/';

    $css = '
    body {
        margin: 0;
        padding: 0;
        width: 40mm;
        height: 80mm;
        font-family: "cargan", Arial, sans-serif;
        position: relative;
    }
    
    .header {
        text-align: left;
        padding-top: 0.5mm;
        padding-left: 2.5mm;
        height: 20mm;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .title {
        font-size: 42pt;
        font-weight: bold;
        line-height: 1;
        letter-spacing: -0.05em;
        margin: 0;
    }
    
    .tagline {
        font-size: 8.5pt;
        font-style: italic;
        margin: -1.5mm 0 0 0;
    }
    
    .name {
        background: black;
        color: white;
        text-align: left;
        font-size: 8.5pt;
        font-style: italic;
        position: absolute;
        bottom: 182;
        left: 0;
        right: 0;
        height: 11mm;
        display: flex;
        align-items: center;
        padding-top: 1mm;
        padding-left: 7.6pt;
        padding-right: 7.6pt;
    }
    
    .qr {
        position: absolute;
        margin-left: -4.1mm;
        width: 52mm;
        bottom: 16;
        left: 0;
        right: 0;
        z-index: -99;
    }
    
    .content {
        font-size: 8.5pt;
        position: absolute;
        line-height: 110%;
        font-style: italic;
        width: 52mm;
        bottom: 7.6;
        left: 9.8;
        right: 0;
    }
    ';

    $qrCode = new QrCode($qrContent);

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>' . $css . '</style>
    </head>
    <body>
        <div class="header">
            <div class="title">A 110</div>
            <div class="tagline">freundlich und hilfsbereit</div>
        </div>
        <div class="name">
            ' . htmlspecialchars($name) . '
        </div>
        <div class="qr">
            ' .  str_replace('<?xml version="1.0"?>', '', (new Output\Svg())->output($qrCode, 500, 'transparent', 'black')) . '
        </div>
        <div class="content">
            Bitte Abholcode ' . $qrContent . '<br>am Terminal einscannen.
        </div>
    </body>
    </html>';

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [40, 80], // 40mm x 80mm
        'orientation' => 'P',
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'fontDir' => [$fontPath],
        'fontdata' => [
            'cargan' => [
                'R' => 'carganreg.ttf',
                'M' => 'carganmed.ttf',
                'MI' => 'carganmedita.ttf',
                'B' => 'carganbol.ttf',
                'I' => 'carganita.ttf',
                'BI' => 'carganbolita.ttf',
            ]
        ],
        'default_font' => 'cargan'
    ]);

    $mpdf->WriteHTML($html);

    return $mpdf->Output('', 'S');
}

function cleanupOldFiles($tmpDir, $maxAge = 3600) {
    if (!is_dir($tmpDir)) {
        return;
    }
    
    $currentTime = time();
    $files = glob($tmpDir . '/label_*.pdf');
    
    foreach ($files as $file) {
        if (is_file($file) && ($currentTime - filemtime($file)) > $maxAge) {
            unlink($file);
        }
    }
}