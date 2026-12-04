<!DOCTYPE html>
<html lang="en">
<head>
  <title>List of vaccancy</title>
  <meta charset="utf-8">
</head>

<body>

<br></br>
<div class="content-box">
<div class="row">

  <div class="col">

  </div>
</div>
<br>	<?php
require_once('../../config/database-customer.php');



if(isset($_GET['delete'])=="true"){


	$sql = "DELETE FROM vacancy WHERE id=".$_GET['id'];

	if (mysqli_query($con, $sql)) {
	//   echo "Record deleted successfully";
	} else {
	//   echo "Error deleting record: " . mysqli_error($con);
	}
}
	?>
<br><br>
<div class="content-box">
	
	<h4>List Of Vaccancy</h4>
	<br>
	<div class="table-responsive">
		<table class="table">
			<tr>
				<th>S.N</th>
				<th>Types of vacancy</th>
				<th>Needs of employs</th>
				<th>Criteria</th>
				<th>Registration Date</th>
				<th>Delete</th>
				
			</tr>
			<?php
  $sql1="SELECT * FROM vacancy ORDER BY date DESC";
  $res1= $con->query($sql1);
  if($res1->num_rows>0)
  {$i=1;
   while($data=$res1->fetch_assoc()){
   	?>
   	<tr>
   		<td><?php echo $i; ?></td>
   		<td><?php echo htmlspecialchars($data['typeofvacancy']); ?></td>
   		<td><?php echo htmlspecialchars($data['needsofemploy']); ?></td>
   		<td><?php echo htmlspecialchars($data['criteria']); ?></td>
		<td><?php echo htmlspecialchars($data['date']); ?></td>
    <td ><a   href="dashboard.php?cat=contact&subcat=vacancy-list&id=<?php echo $data['id']; ?>&delete=true" class="text-danger delete btn" menu="header_menu" name="vacancy" id="<?php echo $data['id']; ?>"><i class='far fa-trash-alt'></i></a></td>
   	</tr>
   	<?php
   $i++;}
}else{

?>
<tr>
	<td colspan="6">No Vacancy</td>
</tr>
<?php } ?>
		</table>
	</div>
</div>
</body>
</html>
