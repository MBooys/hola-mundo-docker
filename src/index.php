<?php

$host = "mysql";
$user = "usuario";
$password = "123456";
$database = "prueba";

$conn = new mysqli($host, $user, $password, $database);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hola Mundo</title>
</head>
<body>

<h1>Hola Mundo usando Docker Compose</h1>

<?php

if ($conn->connect_error) {
    die("<h2>Error de conexión: " . $conn->connect_error . "</h2>");
}

echo "<h2>Conexión exitosa a MySQL</h2>";

?>

</body>
</html>