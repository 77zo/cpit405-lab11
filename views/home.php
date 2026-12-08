<?php
// Abdulaziz Bukhari - 2338742
declare(strict_types=1);

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 11 · Abdulaziz Bukhari - 2338742</title>
  <link rel="stylesheet" href="css/lab.css">
  <script src="js/results.js" defer></script>
</head>
<body><main>
  <h1>Lab 11 · Movie Night Vote</h1>
  <p>Abdulaziz Bukhari - 2338742</p>
  <p><a href="assessment/index.html">Open the JSON assessment</a></p>
  <section>
    <h2>Room results</h2>
    <form id="results-form" action="controllers/results.php" method="get">
      <label>Room code <input name="code" value="DECAFB01" pattern="[A-Fa-f0-9]{8}" maxlength="8" required></label>
      
      <button>Load room results</button>
    </form>
    <p id="status" role="status"></p>
    <div id="results" hidden>
      <h3 id="room-title"></h3>
      <p id="round"></p>
      <table>
        <caption>Final vote totals</caption>
        <thead><tr><th scope="col">Film</th><th scope="col">Votes</th></tr></thead>
        <tbody id="films"></tbody>
      </table>
    </div>
  </section>
</main></body>
</html>
