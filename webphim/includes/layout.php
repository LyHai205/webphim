<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BETU CINEMA</title>
  <link rel="stylesheet" href="/webphim/css/style.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>

  <!-- Navbar -->
  <?php include __DIR__ . "/nav.php";?>

  <div class="container mt-4">
    <?php if (!isset($hideSlider) || $hideSlider === false) {
    include 'slider.php';
} ?>
    <?php include __DIR__ . "/../html/quangcao.html"; ?>
    <?= $content ?>
    <?php include __DIR__ . "/featured_movies.php"; ?>
  </div>

  <?php include __DIR__ . "/footer.php"; ?>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="/webphim/js/script.js"></script>

</body>

</html>
