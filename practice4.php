<?php
function safe_int($v){
    $n = (int)$v;
    if($n < 1) return 0;
    if($n > 100) return 100;
    return $n;
}
$n = isset($_GET['n']) ? safe_int($_GET['n']) : 0;
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Multiplication Table</title></head>
<body>
  <h1>Multiplication Table</h1>
  <form method="get">
    Enter n: <input name="n" type="number" min="1" max="100" value="<?php echo htmlspecialchars($n); ?>">
    <button type="submit">Generate</button>
  </form>

<?php if($n > 0): ?>
  <table border="1" cellpadding="5">
    <thead>
      <tr>
        <th></th>
        <?php for($c=1;$c<=$n;$c++): ?>
          <th><?php echo $c; ?></th>
        <?php endfor; ?>
      </tr>
    </thead>
    <tbody>
      <?php for($r=1;$r<=$n;$r++): ?>
        <tr>
          <th><?php echo $r; ?></th>
          <?php for($c=1;$c<=$n;$c++): ?>
            <td><?php echo $r * $c; ?></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>
<?php endif; ?>

</body>
</html>
