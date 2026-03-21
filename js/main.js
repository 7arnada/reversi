document.querySelectorAll('.cell').forEach(cell => {
  cell.addEventListener('click', () => {
    const x = cell.dataset.x;// data-x属性からx座標を取得
    const y = cell.dataset.y;// data-y属性からy座標を取得

    // POST送信
    fetch('index.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: `x=${x}&y=${y}`
    })
    .then(() => location.reload());
  });
});