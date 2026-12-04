<br><br>
<?php
require_once('../../config/database-customer.php');
$vacancyMsg = '';
if(isset($_POST['sendtovaccancy'])){
    $typeofvacancy = trim($_POST['typeofvacancy']);
    $needsofemploy = trim($_POST['needsofemploy']);
    $criteria      = trim($_POST['criteria']);
    $date          = trim($_POST['date']);

    if(!empty($typeofvacancy) && !empty($needsofemploy) && !empty($criteria) && !empty($date)){
        $stmt = $con->prepare("INSERT INTO vacancy(typeofvacancy, needsofemploy, Criteria, date) VALUES (?, ?, ?, ?)");
        if($stmt){
            $stmt->bind_param("ssss", $typeofvacancy, $needsofemploy, $criteria, $date);
            if($stmt->execute()){
                $vacancyMsg = "<div class='alert alert-success'>Vacancy announcement saved successfully.</div>";
            } else {
                $vacancyMsg = "<div class='alert alert-danger'>Error saving vacancy: " . htmlspecialchars($stmt->error) . "</div>";
            }
            $stmt->close();
        }
    } else {
        $vacancyMsg = "<div class='alert alert-warning'>All fields are required.</div>";
    }
}
?>
	<form name="frmContact" id="frmVacancy" method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" enctype="multipart/form-data">
	<?php echo $vacancyMsg; ?>
	<div class="row">
		<div class="col">
			<h4>New Announcement for Vacancy</h4>
		</div>
		<div class="col">
		</div>
	</div>
	<br>
	<div class="row">
		<div class="col">
			<div class="form-group">
				<label>Type of Vacancy</label>
				<input type="text" name="typeofvacancy" class="form-control" value="" id="typeofvacancy" placeholder="e.g. Engineer, Teacher">
			</div>
		</div>
		<div class="col">
			<div class="form-group">
				<label>Number of Employees Needed</label>
				<input type="number" name="needsofemploy" class="form-control" value="" id="needsofemploy" min="1">
			</div>
		</div>

	</div>
		<div class="row">
		<div class="col">
			<div class="form-group">
				<label>Criteria / Requirements</label>
				<input type="text" name="criteria" class="form-control" value="" id="criteria" placeholder="Qualifications required">
			</div>
		</div>
		<div class="col">
			<div class="form-group">
				<label>Deadline Date</label>
				<input type="date" name="date" class="form-control" value="" id="date">
			</div>
		</div>

	</div>
		<div class="row">
		<div class="col">
			<input class="btn btn-secondary" type="submit" name="sendtovaccancy" value="Post Vacancy">
		</div>
	</div>
</form>
