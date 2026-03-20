<?php
// 0: 空, 1: 黒, 2: 白
$board = [];

// 盤面初期化（全部空）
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
                    <td style="width:50px;height:50px;">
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
</body>
</html>