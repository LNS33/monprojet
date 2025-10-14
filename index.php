<?php
echo "<h2>TEST INDEX ACTUEL</h2>";  // repère visuel

$dsn = 'mysql:host=localhost;dbname=test_db;charset=utf8mb4';
$u   = 'root';
$p   = '';

try {
  $db = new PDO($dsn, $u, $p, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  echo "<p>Connexion MySQL OK</p>";

  $stmt = $db->query("SELECT id, contenu, created_at FROM messages ORDER BY id DESC");
  echo "<ul>";
  foreach ($stmt as $row) {
    echo "<li>#{$row['id']} — {$row['contenu']} <em>({$row['created_at']})</em></li>";
  }
  echo "</ul>";
} catch (PDOException $e) {
  http_response_code(500);
  echo "<b>Erreur DB :</b> ".$e->getMessage();
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $contenu = trim($_POST['contenu'] ?? '');
  if ($contenu !== '') {
    $ins = $db->prepare("INSERT INTO messages (contenu) VALUES (:c)");
    $ins->execute([':c'=>$contenu]);
    header("Location: /monprojet/"); exit;
  }
}
?>
<form method="post" style="margin:1rem 0;">
  <input name="contenu" placeholder="Votre message" />
  <button>Envoyer</button>
</form>
