<?php
session_start();

// 盤面初期化（全部空）
if(!isset($_SESSION["board"])){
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
else{
    $board = $_SESSION['board'];
}

// POST受信
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $x = $_POST['x'];
    $y = $_POST['y'];

    // とりあえず黒置く（仮）
    $board[$y][$x] = 2;
    
    // セッションに保存
    $_SESSION['board'] = $board;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>オセロゲーム</title>
</head>
<body>
    <h1>オセロゲーム</h1>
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
                            ⚪
                        <?php elseif ($board[$y][$x] == 2): ?>
                            ⚫
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

<script src="../js/main.js"></script>

</body>
</html>