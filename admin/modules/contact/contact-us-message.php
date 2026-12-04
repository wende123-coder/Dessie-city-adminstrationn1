<?php
require_once('../../config/database-customer.php');



if(isset($_GET['delete']) && $_GET['delete'] === "true" && !empty($_GET['id'])){
	$id = (int)$_GET['id'];
	$sql = "DELETE FROM service2 WHERE id=" . $id;

	if (mysqli_query($con, $sql)) {
	//   echo "Record deleted successfully";
	} else {
	//   echo "Error deleting record: " . mysqli_error($con);
	}
}

if(isset($_POST['submitForm'])){
	
	$fullname=$_POST['fullname'];
	$phone=$_POST['phone'];
	$email=$_POST['email'];
	$subject=$_POST['subject'];
	$message=$_POST['message'];

	// echo "name: $fullnme<br> phone:$phone <br> email: $email <br> ;


	$sql = "INSERT INTO service2(fullname, phone, email, subject, message) 
	VALUES ('$fullname','$phone','$email','$subject','$message')";
	
	// echo $sql;
if($con->query($sql)=== TRUE)
{
// echo "Added to database";
}
 else{
//  echo "something went wrong";

}}
else{
	// echo "no submite" ;
 }


 
// $sql = "SELECT id, fullname, phone FROM service2";
// $result = $con->query($sql);

// if ($result->num_rows > 0) {
//   // output data of each row
//   while($row = $result->fetch_assoc()) {
//     echo "id: " . $row["id"]. " - fullName: " . $row["fullname"]. " " . $row["phone"]. "<br>";
//   }
// } else {
//   echo "0 results";
// } 



//
 	?>









<br><br>
<div class="content-box">
	
	<h4>Contact Us Message</h4>
	<br>
	<div class="table-responsive">
		<table class="table">
			<tr>
				<th>S.N</th>
				<th>Full Name</th>
				<th>Email</th>
				<th>phone</th>
				<th>subject</th>
				<th>Message</th>
				<th>Delete</th>
			</tr>
			<?php
  $sql1="SELECT * FROM service2 ORDER BY id DESC";
  $res1= $con->query($sql1);
  if($res1->num_rows>0)
  {$i=1;
   while($data=$res1->fetch_assoc()){
   	?>
   	<tr>
   		<td><?php echo $i; ?></td>
   		<td><?php echo htmlspecialchars($data['fullname']); ?></td>
   		<td><?php echo htmlspecialchars($data['email']); ?></td>
   		<td><?php echo htmlspecialchars($data['phone']); ?></td>
		<td><?php echo htmlspecialchars($data['subject']); ?></td>
   		<td><?php echo htmlspecialchars($data['message']); ?></td>
   		<td><a href="dashboard.php?cat=contact&subcat=contact-us-message&id=<?php echo $data['id']; ?>&delete=true" class="text-danger delete" name="service2" id="<?php echo $data['id']; ?>"><i class='far fa-trash-alt'></i></a></td>
   	</tr>
   	<?php
   $i++;}
}else{

?>
<tr>
	<td colspan="6">No Message</td>
</tr>
<?php } ?>
		</table>
	</div>
</div>
