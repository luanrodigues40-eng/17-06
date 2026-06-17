<?php 
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <!DOCTYPE html>
<html>
<head>
    <title>Exibir Imagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<form method="post">
    <input type="text" name="url" placeholder="Insira a URL da imagem" size="50">
    <button type="submit">Mostrar Imagem</button>
</form>

<?php
if (isset($_POST['url'])) {
    $url = $_POST['url'];
    echo "<br><img src='$url' alt='Imagem' style='max-width:560px;'>";
}
else {
    echo "<div>Sua imagem ficará aqui</div>";
}
?>

</body>
</html>
       