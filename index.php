<!DOCTYPE html>
<html lang="ko">
<head>
  <title>카운터 — PHP Demo</title>
  <?php include 'partials/head.php'; ?>
</head>
<body>
  <?php include 'partials/header.php'; ?>

  <main class="page-content">
    <div class="card">
      <h1>카운터</h1>
      <p class="count" id="count">0</p>
      <div class="buttons">
        <button id="decrease">− 감소</button>
        <button id="reset">↺ 초기화</button>
        <button id="increase">+ 증가</button>
      </div>
    </div>
  </main>

  <?php include 'partials/footer.php'; ?>

  <script src="/js/counter.js"></script>
  <script src="/js/main.js"></script>
</body>
</html>
