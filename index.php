<?php
require 'connect.php';
if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $age = trim($_POST['age']);
    $city_id = trim($_POST['city_id']);

    if ($name !== '' && $email !== '') {

        $sql = "INSERT INTO exam_players (player_name, age, city_id)
                VALUES (:name, :age, :city)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':age', $age);
        $stmt->bindValue(':city', $city);


        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
$sql = "SELECT exam_players.city_id,
               exam_cities.city_id,
        FROM exam_cities
        INNER JOIN exam_players
        ON exam_players = exam_cities.city_id";

$stmt = $pdo->prepare($sql);
$joinedStudents = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
<title>Page Title</title>
</head>
<body>

<h1>Players</h1>
<form>
  <label for="text">players_name:</label>
  <input type="text" id="text" name="name" placeholder="name"><br><br>
  <label for="input number">age:</label>
  <input type="text" id="number" name="age"placeholder="age"><br> <br>
  <label for="number">city_id:</label>
  <input type="text" id="number" name="city name"placeholder="city">
</form><br>
<button type="submit">Submit</button>

<div type=box>
<table>
  <tr>
    <th>Player_name</th>
    <th>age</th>
    <th>city_name</th>
  </tr>
  <tr>
    <td></td>
     <td></td>
    <td>kathmandu</td>
  </tr>
  <tr>
    <td></td>
     <td></td>
     <td>chitwan</td>
  </tr>
  <tr>
    <td></td>
     <td></td>
     <td>dharan</td>
  </tr>
  <tr>
    <td></td>
     <td></td>
     <td>butwal</td>
  </tr>
</table>
</div>
</body>
</html>