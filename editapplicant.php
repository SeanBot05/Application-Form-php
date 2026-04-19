<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Applicant</title>
    <style>
        body {
            font-family: "Arial";
        }
        input, button {
            font-size: 1.5em;
            height: 50px;
            width: 250px; 
        }
        table, th, td {
          border:1px solid black;
        }
    </style>
</head>
<body>
    <h1>Edit Applicant Details</h1>
    <?php $getApplicantById = getApplicantById($pdo, $_GET['applicant_id']); ?>
    <form action="core/handleForms.php" method="POST">
        <input type="hidden" name="applicant_id" value="<?php echo $getApplicantById['applicant_id']; ?>">

        <p>
            <label for="firstName">First Name</label> 
            <input type="text" name="firstName" value="<?php echo $getApplicantById['first_name']; ?>">
        </p>
        <p>
            <label for="lastName">Last Name</label> 
            <input type="text" name="lastName" value="<?php echo $getApplicantById['last_name']; ?>">
        </p>
        <p>
            <label for="gender">Gender</label>
            <input type="text" name="gender" value="<?php echo $getApplicantById['gender']; ?>">
        </p>
        <p>
            <label for="dateOfBirth">Date of Birth</label>
            <input type="date" name="dateOfBirth" value="<?php echo $getApplicantById['date_of_birth']; ?>">
        </p>
        <p>
            <label for="contactNumber">Contact Number</label>
            <input type="text" name="contactNumber" value="<?php echo $getApplicantById['contact_number']; ?>">
        </p>
        <p>
            <label for="email">Email</label>
            <input type="email" name="email" value="<?php echo $getApplicantById['email']; ?>">
        </p>

        <p>
            <label for="preferredRole">Preferred Role</label>
            <input type="text" name="preferredRole" value="<?php echo $getApplicantById['preferred_role']; ?>">
        </p>
        <p>
            <label for="certifications">Certifications</label>
            <input type="text" name="certifications" value="<?php echo $getApplicantById['certifications']; ?>">
        </p>
        <p>
            <label for="githubUsername">GitHub Username</label>
            <input type="text" name="githubUsername" value="<?php echo $getApplicantById['github_username']; ?>">
        </p>

        <p>
            <input type="submit" name="editApplicantBtn" value="Update Applicant">
            <button type="button" onclick="window.location.href='index.php';">Cancel</button>
        </p>
    </form>
</body>
</html>