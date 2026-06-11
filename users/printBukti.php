<?php
$data = $_POST;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print</title>
    <link rel="stylesheet" href="../asset/print.css">
</head>
<body>

<div id="printArea"></div>

<script>
    const data = <?= json_encode($data); ?>;
</script>

<script src="../asset/js/print.js"></script>

</body>
</html>