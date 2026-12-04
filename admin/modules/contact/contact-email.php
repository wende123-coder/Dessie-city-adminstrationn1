<!-- scheduling and email notification page -->
<?php
// session already started by dashboard.php when loaded via include; start only if accessed directly
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../../config/database-customer.php');
if(isset($_GET['delete']) && $_GET['delete'] === "true" && !empty($_GET['id'])){
	$delId = (int)$_GET['id'];
	$sql = "DELETE FROM list_of_scheduled WHERE id=" . $delId;

	if (mysqli_query($con, $sql)) {
	//   echo "Record deleted successfully";
	} else {
	//   echo "Error deleting record: " . mysqli_error($con);
	}
}
if(isset($_POST['save'])){
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $date  = trim($_POST['date']);
    $time  = trim($_POST['time']);

    if(!empty($name) && !empty($email) && !empty($date) && !empty($time)){
        $stmt = $con->prepare("INSERT INTO list_of_scheduled(name, email, date, time) VALUES (?, ?, ?, ?)");
        if($stmt){
            $stmt->bind_param("ssss", $name, $email, $date, $time);
            $stmt->execute();
            $stmt->close();
        }
    }
}
?>

	<h4>Scheduling clients</h4>
	<br>
	<form name="frmContact" id="" frmContact="" method="post" enctype="multipart/form-data">
	<div class="row">
		<div class="col-sm-4">
			<div class="form-group">
				<label>Name of client</label>
				<input type="text" name="name" class="form-control" value="">

			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" class="form-control" value="">

			</div>
			<div class="form-group">
				<label>Date</label>
				<input type="date" name="date" class="form-control" value="">
			</div>
			<div class="form-group">
				<label>Time</label>
				<input type="time" name="time" class="form-control" value="">
			</div>
			<div class="form-group">
				<button class="btn btn-secondary" name="save">Save</button>
			</div>
		</div>
		<div class="col-sm-8">

			<div class="table-responsive">
				<table class="table">
					<tr>
					<th>S.N</th>
					<th>Scheduled clients</th>
					<th>Email</th>
					<th>Date</th>
					<th>Time</th>
					<th>Delete</th>
					</tr>
<?php
  $sql1="SELECT * FROM list_of_scheduled ORDER BY id DESC";
  $res1= $con->query($sql1);
  if($res1->num_rows>0)
  {$i=1;
   while($data=$res1->fetch_assoc()){
   	?>
   	<tr>
   		<td><?php echo $i; ?></td>
   		<td><?php echo htmlspecialchars($data['name']); ?></td>
		   <td><?php echo htmlspecialchars($data['email']); ?></td>
		 <td><?php echo htmlspecialchars($data['date']); ?></td>
		 <td><?php echo htmlspecialchars($data['time']); ?></td>

		<td><a href="dashboard.php?cat=contact&subcat=contact-email&id=<?php echo $data['id']; ?>&delete=true" class="text-danger delete btn" menu="header_menu" name="list_of_scheduled" id="<?php echo $data['id']; ?>"><i class='far fa-trash-alt'></i></a></td>
	</tr>
   	<?php
   $i++;}
}else{

?>
<tr>
	<td colspan="4">No Message</td>
</tr>
<?php } ?>
				</table>
			</div>

		</div>

	</div>

</form>


<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// session_start();

if(isset($_POST['send'])){

    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];


    //Load composer's autoloader
    require __DIR__ . '/../../../dessie admin/contact/vendor/autoload.php';

    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'leulsileshi6@gmail.com';
        $mail->Password = 'fcfwygylnbgxpsyw';
        $mail->SMTPOptions = array(
            'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
            )
        );
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        //Send Email
        $mail->setFrom('leulsileshi6@gmail.com');

        //Recipients
        $mail->addAddress($email);
        $mail->addReplyTo('leulsileshi6@gmail.com');

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();

       $_SESSION['result'] = 'Message has been sent';
	   $_SESSION['status'] = 'ok';
    } catch (Exception $e) {
	   $_SESSION['result'] = 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo;
	   $_SESSION['status'] = 'error';
    }

	// header("location: contact-email.php");

}
?>


<div class="col-md-3"></div>
	<div class="col-md-6 well">
		<h3 class="text-primary">Notifiy Client</h3>
		<hr style="border-top:1px dotted #ccc;"/>
		<div class="col-md-3"></div>
		<div class="col-md-6">
			<form method="POST">
				<div class="form-group">
					<label>Email:</label>
					<input type="email" class="form-control" name="email" required="required"/>
				</div>
				<div class="form-group">
					<label>Subject</label>
					<input type="text" class="form-control" name="subject" required="required"/>
				</div>
				<div class="form-group">
					<label>Message</label>
					<input type="text" class="form-control" name="message" required="required"/>
				</div>
				<center><button name="send" class="btn btn-primary"><span class="glyphicon glyphicon-envelope"></span> Send</button></center>
			</form>
			<br />
			<?php
				if(ISSET($_SESSION['status'])){
					if($_SESSION['status'] == "ok"){
			?>
						<div class="alert alert-info"><?php echo $_SESSION['result']?></div>
			<?php
					}else{
			?>
						<div class="alert alert-danger"><?php echo $_SESSION['result']?></div>
			<?php
					}

					unset($_SESSION['result']);
					unset($_SESSION['status']);
				}
			?>
		</div>
	</div>
	<!---==============form end============-->


	</div>
