<?php
// index.php - Нэг файлтай сайт (GET method ашиглан хуудас сонгоно)
// UTF-8 тэмдэгттэй ажиллана
header('Content-Type: text/html; charset=utf-8');

// ----- Жижиг туслах функц -----
function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// ----- Өгөгдлүүд (тухайн хэрэгцээнд зориулж өөрчлөх) -----
$siteTitle = "NBA Мэдээний Веб";

// Мэдээний массив
$news = [
    [
        'id' => 0,
        'title' => 'Los Angeles Lakers vs Golden State Warriors',
        'date' => '2025-10-03',
        'result' => '115 - 108',
        'content' => 'Lakers баг Warriors багийг 115-108 оноогоор яллаа. LeBron James 32 оноо, 8 самбар авч шилдэг тоглогч боллоо. Steph Curry 30 оноо авч багтаа хүчин чармайлт гаргасан ч Lakers-ын хамгаалалт сайн ажилласан.'
    ],
    [
        'id' => 1,
        'title' => 'Brooklyn Nets vs Boston Celtics',
        'date' => '2025-10-02',
        'result' => '112 - 105',
        'content' => 'Nets баг Celtics-ийг 112-105 оноогоор давжээ.'
    ],
    [
        'id' => 2,
        'title' => 'Miami Heat vs Chicago Bulls',
        'date' => '2025-10-02',
        'result' => '99 - 102',
        'content' => 'Bulls баг хаалтаа сайн тогтоож Miami-г 102-99-өөр ялсан.'
    ],
];

// Галерейн массив (img файлын нэр, нэр, баг)
$gallery = [
    ['file'=>'LeBron James wallpaper.jpg','name'=>'LeBron James','team'=>'Lakers'],
    ['file'=>'download.jpg','name'=>'Stephen Curry','team'=>'Warriors'],
    ['file'=>'Kevin Durant 2017 MVP & Championship.jpg','name'=>'Kevin Durant','team'=>'Nets'],
    ['file'=>'download (1).jpg','name'=>'Jimmy Butler','team'=>'Heat'],
    ['file'=>'TikTok · picsandvibesong.jpg','name'=>'Ja Morant','team'=>'Memphis'],
    ['file'=>'Kobe Bryant.jpg','name'=>'Kobe Bryant','team'=>'Lakers'],
    ['file'=>'Kyrie Irving.jpg','name'=>'Kyrie Irving','team'=>'Dallas'],
    ['file'=>'download (2).jpg','name'=>'Jason Tatum','team'=>'Celtics'],
    ['file'=>'Nikola Jokic.jpg','name'=>'Nikola Jokić','team'=>'Denver'],
    ['file'=>'download (3).jpg','name'=>'Luka Dončić','team'=>'Mavericks'],
];

// Онооны хүснэгт (жишээ)
$standings = [
    'West' => [
        ['team'=>'Los Angeles Lakers','w'=>45,'l'=>20],
        ['team'=>'Golden State Warriors','w'=>40,'l'=>25],
        ['team'=>'Dallas Mavericks','w'=>38,'l'=>27],
    ],
    'East' => [
        ['team'=>'Brooklyn Nets','w'=>42,'l'=>23],
        ['team'=>'Boston Celtics','w'=>39,'l'=>26],
        ['team'=>'Miami Heat','w'=>37,'l'=>28],
    ],
];

// ----- Routing (GET параметр) -----
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// ----- Header function -----
function render_header($siteTitle){
    ?>
    <!DOCTYPE html>
    <html lang="mn">
    <head>
      <meta charset="UTF-8">
      <title><?= h($siteTitle) ?></title>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <style>
        /* Таны CSS-ээс гол дүрс эсвэл хүсэх өөрчлөлтүүдийг энд оруулж болно */
        body { background-color:#f4f4f4; }
        header { background-color:#1d1d1d; color:white; padding:20px; text-align:center; }
        nav a { color:#fff; font-weight:700; margin:0 10px; text-decoration:none; }
        nav a:hover { color:#ff4500; }
        footer { background:#1d1d1d; color:#fff; padding:15px; margin-top:20px; text-align:center; }
      </style>
    </head>
    <body class="bg-light">
    <header class="bg-dark text-white py-4 text-center">
      <h1>NBA Мэдээ</h1>
      <nav class="nav justify-content-center mt-3">
        <a class="nav-link text-white fw-bold" href="index.php?page=home">Нүүр</a>
        <a class="nav-link text-white fw-bold" href="index.php?page=news">Мэдээ</a>
        <a class="nav-link text-white fw-bold" href="index.php?page=standings">Онооны хүснэгт</a>
        <a class="nav-link text-white fw-bold" href="index.php?page=gallery">Галерей</a>
      </nav>
    </header>
    <div class="container my-5">
    <?php
}

// ----- Footer function -----
function render_footer($year = null){
    if(!$year) $year = date('Y');
    ?>
    </div> <!-- container -->
    <footer class="bg-dark text-white text-center py-3">
      © <?= h($year) ?> NBA Мэдээний Веб
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}

// ----- Хуудас бүрийн логик -----
render_header($siteTitle);

if ($page === 'home') {
    // Нүүр хуудас (хийж өгсөн index)
    ?>
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h2 class="card-title">Сайн байна уу! NBA Мэдээ сайт руу тавтай морилсон.</h2>
        <p>Энд та сүүлийн мэдээнүүд, галерей, болон онооны хүснэгтүүдийг үзэх боломжтой.</p>
      </div>
    </div>

    <div class="row g-4">
      <?php foreach (array_slice($gallery,0,4) as $g): ?>
      <div class="col-6 col-md-3 text-center">
        <img src="<?= h($g['file']) ?>" class="img-fluid rounded shadow-sm" alt="<?= h($g['name']) ?>">
        <strong><?= h($g['name']) ?></strong><br><small><?= h($g['team']) ?></small>
      </div>
      <?php endforeach; ?>
    </div>
    <?php

} elseif ($page === 'news') {
    // Мэдээний жагсаалт
    foreach($news as $n){
        ?>
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h3 class="card-title"><?= h($n['title']) ?></h3>
            <p><strong>Он сар өдөр:</strong> <?= h($n['date']) ?></p>
            <p><strong>Үр дүн:</strong> <?= h($n['result']) ?></p>
            <a class="btn btn-primary" href="index.php?page=news_detail&id=<?= urlencode($n['id']) ?>">Дэлгэрэнгүй</a>
          </div>
        </div>
        <?php
    }

} elseif ($page === 'news_detail') {
    // Мэдээ дэлгэрэнгүй (id-ээр)
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $found = null;
    foreach($news as $n) if($n['id'] === $id) $found = $n;
    if(!$found){
        echo '<div class="alert alert-warning">Мэдээ олдсонгүй.</div>';
    } else {
        ?>
        <div class="card shadow-sm p-4">
          <h2><?= h($found['title']) ?></h2>
          <p class="text-muted"><?= h($found['date']) ?> | <?= h($found['result']) ?></p>
          <p><?= nl2br(h($found['content'])) ?></p>
          <a class="btn btn-outline-secondary" href="index.php?page=news">Буцах</a>
        </div>
        <?php
    }

} elseif ($page === 'gallery') {
    // Галерей
    ?>
    <div class="row g-4">
      <?php foreach($gallery as $g): ?>
      <div class="col-6 col-md-4 col-lg-3 text-center">
        <img src="<?= h($g['file']) ?>" class="img-fluid rounded shadow-sm" alt="<?= h($g['name']) ?>">
        <strong><?= h($g['name']) ?></strong><br><small><?= h($g['team']) ?></small>
      </div>
      <?php endforeach; ?>
    </div>
    <?php

} elseif ($page === 'standings') {
    // Онооны хүснэгт
    foreach($standings as $conf => $rows){
        ?>
        <h2><?= h($conf) ?> Conference</h2>
        <table class="table table-striped table-bordered mt-3">
          <thead class="table-dark">
            <tr><th>Баг</th><th>Ялалт</th><th>Ялагдал</th></tr>
          </thead>
          <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?= h($r['team']) ?></td>
              <td><?= h($r['w']) ?></td>
              <td><?= h($r['l']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php
    }

} else {
    // 404
    echo '<div class="alert alert-danger">Хуудас олдсонгүй: ' . h($page) . '</div>';
}

render_footer(2025);
?>
