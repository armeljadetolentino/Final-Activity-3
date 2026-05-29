<!DOCTYPE html>
<html>
<body>
A
<h2>GET vs POST Comparison</h2>

<h3>GET Method</h3>
<form method="get">A
    Name: <input type="text" name="name_get">
    <input type="submit" value="Submit GET">
</form>

<?php
if (isset($_GET['name_get'])) {
    echo "GET Result: " . htmlspecialchars($_GET['name_get']);
}
?>

<h3>POST Method</h3>
<form method="post">
    Name: <input type="text" name="name_post">
    <input type="submit" value="Submit POST">
</form>

<?php
if (isset($_POST['name_post'])) {
    echo "POST Result: " . htmlspecialchars($_POST['name_post']);
}
?>

</body>
</html>