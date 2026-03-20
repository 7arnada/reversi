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
            <td style="width:50px;height:50px;"></td>
    <?php endfor; ?>
    </tr>
<?php endfor; ?>
</table>
</body>
</html>