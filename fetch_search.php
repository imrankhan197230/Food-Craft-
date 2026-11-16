<?php
//fetch.php
require_once('inc/db.php');
$connect = $conn;
$request = mysqli_real_escape_string($connect, $_POST["query"]);
$query = "
 SELECT * FROM `services` WHERE services_name LIKE '%".$request."%'
";
$result = mysqli_query($connect, $query);

$data = array();

if(mysqli_num_rows($result) > 0)
{
 while($row = mysqli_fetch_assoc($result))
 {
  $data[] = $row["services_name"];
 }
 echo json_encode($data);
}

?>
