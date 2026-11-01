<br><br>
<?php
require_once('db.php');
if(isset($_POST['sendtovaccancy'])){
	
	
	$typeofvacancy=$_POST['typeofvacancy'];
	$needsofemploy=$_POST['needsofemploy'];
	$criteria= $_POST['criteria'];
	$date=$_POST['date'];
	// $photophotoname=basename($_FILES["photo"]["name"]);;
	//$photolocation="./photo/";//=$_POST['photolocation'];
	// $filename=basename($_FILES["file"]["name"]);
	// $filelocation="C:/xampp/htdocs/Dessie city adminstration/dessie admin/contact/file/";//=$_POST['filelocation'];

	// echo "name: $fullnme<br> phone:$phone <br> email: $email <br> ;
	// if($_FILES['file']['name'] !="" )
	// {
	// 	if(move_uploaded_file($_FILES["file"]["tmp_name"], $filelocation.$filename) ){ }
	// 	else echo ( "Could not copy file!" );
	// }
	// else
	// {
	// 	die( "No file specified!" );
	// }

	$sql = "INSERT INTO vacancy( typeofvacancy, needsofemploy, Criteria, date) 
	VALUES ('$typeofvacancy','$needsofemploy','$criteria', '$date')";
if($con->query($sql)=== TRUE)
{
// echo "Added to database";
}
 else{
//  echo "something went wrong";

}

}
else{
	// echo "no submite" ;
 }
?>
	<form name="frmContact" id="" frmContact="" method="post" enctype="multipart/form-data">
	<div class="row">
		<div class="col">
			<h4>New Announcemnt for Vaccancy</h4>
		</div>
		<div class="col">
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col">
			<div class="form-group">
				<label>types of vaccancy</label>
				<input type="text" name="typeofvacancy" class="form-control" value="" id="typeofvacancy">
			</div>
		</div>
		<div class="col">
			<div class="form-group">
				<label>needs of employ</label>
				<input type="text" name="needsofemploy" class="form-control" value=""id="needsofemploy">
			</div>
		</div>

	</div>
		<div class="row">
		<div class="col">
			<div class="form-group">
				<label>criteria</label>
				<input type="text" name="criteria" class="form-control" value="" id="criteria">
			</div>
		</div>
		<div class="col">
			<div class="form-group">
				<label>Date</label>
				<input type="text" name="date" class="form-control" value=""id="date">
			</div>
		</div>

	</div>
		<div class="row">
		<div class="col">
			<input class="button" type="submit" name="sendtovaccancy" value="send to vaccancy">
		</div>
	</div>
</form>