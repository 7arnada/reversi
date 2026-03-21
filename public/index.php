<?php
$pdo = new PDO('mysql:host=localhost;dbname=reversi;charset=utf8', 'root', '');

// =====================
// 初期盤面作成
// =====================
function createInitialBoard() {
    $board = [];
    for ($y = 0; $y < 8; $y++) {
        for ($x = 0; $x < 8; $x++) {
            $board[$y][$x] = 0;
        }
    }

    $board[3][3] = 2;
    $board[4][4] = 2;
    $board[3][4] = 1;
    $board[4][3] = 1;

    return $board;
}

// =====================
// 新規ゲーム作成
// =====================
if (!isset($_GET['game_id'])) {

    $board = createInitialBoard();

    $stmt = $pdo->prepare("
        INSERT INTO games (board, player)
        VALUES (:board, 1)
    ");

    $stmt->execute([
        ':board' => json_encode($board)
    ]);

    $gameId = $pdo->lastInsertId();

    header("Location: ?game_id=$gameId&color=1");
    exit;
}

// =====================
// ゲーム取得
// =====================
$gameId = $_GET['game_id'];
$myColor = $_GET['color'] ?? 1;

$stmt = $pdo->prepare("SELECT * FROM games WHERE id = :id");
$stmt->execute([':id' => $gameId]);
$game = $stmt->fetch();

$board = json_decode($game['board'], true);
$player = $game['player'];

// =====================
// POST処理（リセット優先）
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // リセット
    if (isset($_POST['delete'])) {
        $board = createInitialBoard();

        $stmt = $pdo->prepare("
            UPDATE games
            SET board = :board, player = 1
            WHERE id = :id
        ");

        $stmt->execute([
            ':board' => json_encode($board),
            ':id' => $gameId
        ]);

        header("Location: ?game_id=$gameId&color=$myColor");
        exit;
    }

    // ターンチェック
    if ($player != $myColor) {
        exit("相手のターンです");
    }

    $x = $_POST['x'];
    $y = $_POST['y'];

    if (canPlace($board, $x, $y, $player)) {

        $board[$y][$x] = $player;
        reverseStones($board, $x, $y, $player);

        $nextPlayer = ($player === 1) ? 2 : 1;

        // パス処理
        if (!hasValidMove($board, $nextPlayer)) {
            $nextPlayer = $player;
        }

        $stmt = $pdo->prepare("
            UPDATE games
            SET board = :board, player = :player
            WHERE id = :id
        ");

        $stmt->execute([
            ':board' => json_encode($board),
            ':player' => $nextPlayer,
            ':id' => $gameId
        ]);
    }

    header("Location: ?game_id=$gameId&color=$myColor");
    exit;
}

// =====================
// ゲーム終了判定
// =====================
$game_over = !hasValidMove($board, 1) && !hasValidMove($board, 2);

// =====================
// 関数群
// =====================
function reverseStones(&$board, $x, $y, $player) {
    $directions = [
        [-1,-1],[0,-1],[1,-1],
        [-1,0],[1,0],
        [-1,1],[0,1],[1,1]
    ];

    $opponent = ($player === 1) ? 2 : 1;

    foreach ($directions as [$dx,$dy]) {
        $nx = $x + $dx;
        $ny = $y + $dy;
        $toFlip = [];

        while ($nx >= 0 && $nx < 8 && $ny >= 0 && $ny < 8) {
            if ($board[$ny][$nx] === $opponent) {
                $toFlip[] = [$nx,$ny];
            } elseif ($board[$ny][$nx] === $player) {
                foreach ($toFlip as [$fx,$fy]) {
                    $board[$fy][$fx] = $player;
                }
                break;
            } else {
                break;
            }
            $nx += $dx;
            $ny += $dy;
        }
    }
}

function canPlace($board, $x, $y, $player) {
    if ($board[$y][$x] !== 0) return false;

    $directions = [
        [-1,-1],[0,-1],[1,-1],
        [-1,0],[1,0],
        [-1,1],[0,1],[1,1]
    ];

    $opponent = ($player === 1) ? 2 : 1;

    foreach ($directions as [$dx,$dy]) {
        $nx = $x + $dx;
        $ny = $y + $dy;
        $found = false;

        while ($nx >= 0 && $nx < 8 && $ny >= 0 && $ny < 8) {
            if ($board[$ny][$nx] === $opponent) {
                $found = true;
            } elseif ($board[$ny][$nx] === $player) {
                if ($found) return true;
                break;
            } else {
                break;
            }
            $nx += $dx;
            $ny += $dy;
        }
    }
    return false;
}

function hasValidMove($board, $player) {
    for ($y=0;$y<8;$y++){
        for ($x=0;$x<8;$x++){
            if (canPlace($board,$x,$y,$player)) return true;
        }
    }
    return false;
}

function countStones($board) {
    $b=0;$w=0;
    for ($y=0;$y<8;$y++){
        for ($x=0;$x<8;$x++){
            if ($board[$y][$x]===1) $b++;
            if ($board[$y][$x]===2) $w++;
        }
    }
    return [$b,$w];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reversi</title>
</head>
<body>

<h1>Reversi</h1>

<form method="POST">
    <button name="delete">リセット</button>
</form>

<table border="1">
<?php for ($y=0;$y<8;$y++): ?>
<tr>
<?php for ($x=0;$x<8;$x++): ?>
<td class="cell" data-x="<?= $x ?>" data-y="<?= $y ?>" style="width:50px;height:50px;text-align:center;">
<?php if ($board[$y][$x]==1): ?>⚫
<?php elseif ($board[$y][$x]==2): ?>⚪
<?php endif; ?>
</td>
<?php endfor; ?>
</tr>
<?php endfor; ?>
</table>

<?php if ($game_over): ?>
<?php list($b,$w)=countStones($board); ?>
<p>ゲームオーバー</p>
<p>⚫<?= $b ?> / ⚪<?= $w ?></p>
<?php endif; ?>

<p>現在のターン：<?= $player==1?'⚫黒':'⚪白' ?></p>

<script>
const gameId = <?= $gameId ?>;
const myColor = <?= $myColor ?>;

document.querySelectorAll('.cell').forEach(cell=>{
    cell.addEventListener('click',()=>{
        const x=cell.dataset.x;
        const y=cell.dataset.y;

        fetch(`?game_id=${gameId}&color=${myColor}`,{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`x=${x}&y=${y}`
        }).then(()=>location.reload());
    });
});

setInterval(()=>location.reload(),2000);
</script>

</body>
</html>