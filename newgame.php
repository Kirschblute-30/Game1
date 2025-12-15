<?php
require 'config.php';

$slot = intval($_GET['slot'] ?? 0);
if ($slot < 1 || $slot > 3) {
    die("Invalid slot");
}

$player_name = trim($_GET['name'] ?? "Hero");

$hp = 100;
$level = 1;
$xp = 0;

try {
    // Use slot as UNIQUE key, not primary key
    $sql = "
    INSERT INTO saves (slot, player_name, hp, level, xp, created_at)
    VALUES (:slot, :name, :hp, :level, :xp, NOW())
    ON DUPLICATE KEY UPDATE
      player_name = VALUES(player_name),
      hp = VALUES(hp),
      level = VALUES(level),
      xp = VALUES(xp),
      created_at = NOW()
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':slot'  => $slot,
        ':name'  => $player_name,
        ':hp'    => $hp,
        ':level' => $level,
        ':xp'    => $xp
    ]);

    // Redirect back to menu (or to game page if you have one)
    header("Location: index.php?success=1");
    exit;
    
} catch (PDOException $e) {
    die("Error creating save: " . $e->getMessage());
}
?>