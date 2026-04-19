<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Security Application</title>
    <style>
        body {
            font-family: "Arial";
        }
        input {
            font-size: 1.2em;
            height: 35px;
            width: 300px;
        }
        table, th, td {
          border:1px solid black;
          border-collapse: collapse;
          padding: 8px;
          text-align: left;
        }
        .submit-btn {
            height: 50px;
            width: 200px;
            font-size: 1.5em;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h3>Welcome to the Application for Cyber Security. Input your details here to register</h3>
    
    <form action="core/handleForms.php" method="POST">
        <p><label for="firstName">First Name</label> <input type="text" name="firstName"></p>
        <p><label for="lastName">Last Name</label> <input type="text" name="lastName"></p>
        <p><label for="gender">Gender</label> <input type="text" name="gender"></p>
        <p><label for="dateOfBirth">Date of Birth</label> <input type="date" name="dateOfBirth"></p>
        <p><label for="contactNumber">Contact Number</label> <input type="text" name="contactNumber"></p>
        <p><label for="email">Email</label> <input type="email" name="email"></p>
        <p><label for="preferredRole">Preferred Role</label> <input type="text" name="preferredRole"></p>
        <p><label for="certifications">Certifications</label> <input type="text" name="certifications"></p>
        <p><label for="githubUsername">GitHub Username</label> <input type="text" name="githubUsername"></p>
        
        <p><input type="submit" name="insertNewApplicantBtn" class="submit-btn"></p>
    </form>

    <table style="width:90%; margin-top: 50px;">
      <tr>
        <th>Applicant ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Gender</th>
        <th>Date of Birth</th>
        <th>Contact Number</th>
        <th>Email</th>
        <th>Preferred Role</th>
        <th>Certifications</th>
        <th>GitHub</th>
        <th>Date Added</th>
        <th>Action</th>
      </tr>

      <?php $seeAllApplicantRecords = seeAllApplicantRecords($pdo); ?>
      <?php foreach ($seeAllApplicantRecords as $row) { ?>
      <tr>
        <td><?php echo $row['applicant_id']; ?></td>
        <td><?php echo $row['first_name']; ?></td>
        <td><?php echo $row['last_name']; ?></td>
        <td><?php echo $row['gender']; ?></td>
        <td><?php echo $row['date_of_birth']; ?></td>
        <td><?php echo $row['contact_number']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['preferred_role']; ?></td>
        <td><?php echo $row['certifications']; ?></td>
        <td><?php echo $row['github_username']; ?></td>
        <td><?php echo $row['date_created']; ?></td>
        <td>
            <a href="editapplicant.php?applicant_id=<?php echo $row['applicant_id'];?>">Edit</a>
            <a href="deleteapplicant.php?applicant_id=<?php echo $row['applicant_id'];?>">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </table>

</body>
</html>