<?php
require 'config.php';

// Fetch save slots from DB
$stmt = $pdo->query("SELECT slot, player_name FROM saves ORDER BY slot ASC");
$saves = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // slot => player_name
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ForgeQuest</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="menuBox" class="container d-flex flex-column align-items-center">
  <img id="menuSprite" src="assets/icon.png" alt="Sprite">
  <h1>ForgeQuest</h1>
  <br><br><br>
  <div class="menu-btn w-50" data-bs-toggle="modal" data-bs-target="#newGameModal">New Game</div>
  <div class="menu-btn w-50" onclick="continueGame()">Continue</div>
  <div class="menu-btn w-50" onclick="openSettings()">Settings</div>
</div>

<!-- New Game Modal -->
<div class="modal fade" id="newGameModal" tabindex="-1" aria-labelledby="newGameModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title" id="newGameModalLabel">Select Save Slot</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex flex-column gap-3">
        <?php for($i=1; $i<=3; $i++): ?>
          <?php $name = $saves[$i] ?? "Empty"; ?>
          <button class="btn btn-outline-light" onclick="startNewGame(<?= $i ?>)">
            Slot <?= $i ?> - <?= htmlspecialchars($name) ?>
          </button>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</div>

<!-- Overwrite Confirmation Modal -->
<div class="modal fade" id="overwriteModal" tabindex="-1" aria-labelledby="overwriteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title" id="overwriteModalLabel">Overwrite Save?</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        This slot already has a save. Do you want to overwrite it?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" id="cancelOverwrite" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmOverwrite">Overwrite</button>
      </div>
    </div>
  </div>
</div>

<!-- Player Name Modal -->
<div class="modal fade" id="playerNameModal" tabindex="-1" aria-labelledby="playerNameModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title" id="playerNameModalLabel">Enter Your Name</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="playerNameInput" class="form-control" placeholder="Hero" maxlength="12">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="confirmPlayerName">Start</button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/menu.js"></script>
</body>
</html>
