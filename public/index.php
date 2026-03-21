<?php
session_start();

//リセット関数
function reset_session() {
    $board = [];
    for ($y = 0; $y < 8; $y++) {
        for ($x = 0; $x < 8; $x++) {
            $board[$y][$x] = 0;
        }
    }


    // 初期配置
    $board[3][3] = 2; // 白
    $board[4][4] = 2; // 白
    $board[3][4] = 1; // 黒
    $board[4][3] = 1; // 黒
    $_SESSION['board'] = $board;
}

// 盤面初期化（全部空）
if(!isset($_SESSION["board"])){
    reset_session();
}
else{
    $board = $_SESSION['board'];
}

// POST受信
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $x = $_POST['x'];
    $y = $_POST['y'];

    $player = 1; // とりあえず黒固定

    if ($board[$y][$x] === 0) {
        $board[$y][$x] = $player;

        reverseStones($board, $x, $y, $player);
    }

    $_SESSION['board'] = $board;
}

// 石を反転させる関数
function reverseStones(&$board, $x, $y, $player) {
    $directions = [
        [-1, -1], [0, -1], [1, -1],
        [-1,  0],          [1,  0],
        [-1,  1], [0,  1], [1,  1],
    ];

    $opponent = ($player === 1) ? 2 : 1;

    foreach ($directions as [$dx, $dy]) {
        $nx = $x + $dx;
        $ny = $y + $dy;
        $toFlip = [];

        // 盤面内チェックしながら進む
        while ($nx >= 0 && $nx < 8 && $ny >= 0 && $ny < 8) {

            if ($board[$ny][$nx] === $opponent) {
                $toFlip[] = [$nx, $ny];
            }
            elseif ($board[$ny][$nx] === $player) {
                // 挟めたので反転
                foreach ($toFlip as [$fx, $fy]) {
                    $board[$fy][$fx] = $player;
                }
                break;
            }
            else {
                // 空マスなら終了（挟めない）
                break;
            }

            $nx += $dx;
            $ny += $dy;
        }
    }
}
// タスクの一括削除処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) ){
    reset_session();
    header('Location: ' . $_SERVER['REQUEST_URI']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>オセロゲーム</title>
</head>
<body>
    <h1>オセロゲーム</h1>
    <form method="POST" action="">
        <button type="submit" name="delete" onclick="return confirm('リセットしますか？')">リセット</button>
    </form>
    <table border="1">
        <?php for ($y = 0; $y < 8; $y++): ?>
            <tr>
                <?php for ($x = 0; $x < 8; $x++): ?>
                    <td data-x="<?= $x ?>" 
                        data-y="<?= $y ?>" 
                        class="cell"
                        style="width:50px;height:50px;text-align:center;cursor:pointer;"
                    >
                        <?php if ($board[$y][$x] == 1): ?>
                            ⚫
                        <?php elseif ($board[$y][$x] == 2): ?>
                            ⚪
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

<script src="../js/main.js"></script>

</body>
</html>