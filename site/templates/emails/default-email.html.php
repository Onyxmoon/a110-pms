<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Simple Transactional Email</title>
  <style media="all" type="text/css">
    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganthi.otf') format('opentype');
      font-weight: 100;
      font-style: normal;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganthiita.otf') format('opentype');
      font-weight: 100;
      font-style: italic;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganxlig.otf') format('opentype');
      font-weight: 200;
      font-style: normal;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganxligita.otf') format('opentype');
      font-weight: 200;
      font-style: italic;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganlig.otf') format('opentype');
      font-weight: 300;
      font-style: normal;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganligita.otf') format('opentype');
      font-weight: 300;
      font-style: italic;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganreg.otf') format('opentype');
      font-weight: 400;
      font-style: normal;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganita.otf') format('opentype');
      font-weight: 400;
      font-style: italic;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganmed.otf') format('opentype');
      font-weight: 500;
      font-style: normal;
    }

    @font-face {
      font-family: 'Cargan';
      src: url('https://a-110.de/assets/fonts/cargan/carganmedita.otf') format('opentype');
      font-weight: 500;
      font-style: italic;
    }

    html {
      margin: 0 20px;
    }

    body {
      font-family: 'Cargan', 'Palatino Linotype', Georgia, serif;
      font-size: 16px;
      line-height: 1.3;
      background-color: #f4f5f6;
      margin: 0;
      padding: 0;
    }
  </style>
</head>
<body>
  <h1> <?= site()->title() ?></h1>
  <?= $body ?>
</body>
</html>
