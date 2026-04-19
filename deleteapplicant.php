<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Delete Applicant</title>
	<style>
		body {
			font-family: "Arial";
		}
		input, button {
			font-size: 1.5em;
			height: 50px;
			width: 200px;
			cursor: pointer;
		}
		.studentContainer {
			border-style: solid; 
			font-family: 'Arial';
			padding: 20px;
			width: 50%;
			margin-bottom: 20px;
		}
	</style>
</head>
<body>
	<h1>Are you sure you want to delete this user?</h1>
	<?php $getApplicantById = getApplicantById($pdo, $_GET['applicant_id']); ?>
	
	<div class="studentContainer">
		<p>First Name: <?php echo $getApplicantById['first_name']; ?></p>
		<p>Last Name: <?php echo $getApplicantById['last_name']; ?></p>
		<p>Gender: <?php echo $getApplicantById['gender']; ?></p>
		<p>Date of Birth: <?php echo $getApplicantById['date_of_birth']; ?></p>
		<p>Contact Number: <?php echo $getApplicantById['contact_number']; ?></p>
		<p>Email: <?php echo $getApplicantById['email']; ?></p>
		<p>Preferred Role: <?php echo $getApplicantById['preferred_role']; ?></p>
		<p>Certifications: <?php echo $getApplicantById['certifications']; ?></p>
		<p>GitHub Username: <?php echo $getApplicantById['github_username']; ?></p>
	</div>

	<form action="core/handleForms.php" method="POST">
		<input type="hidden" name="applicant_id" value="<?php echo $_GET['applicant_id']; ?>">
		
		<input type="submit" name="deleteApplicantBtn" value="Delete" style="background-color: #ffcccc; border: 1px solid red;">
		<button type="button" onclick="window.location.href='index.php';">Cancel</button>
	</form>

</body>
</html>