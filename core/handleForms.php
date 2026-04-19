<?php
require_once 'dbConfig.php';
require_once 'models.php';

if (isset($_POST['insertNewApplicantBtn'])) {
	$firstName = trim($_POST['firstName']);
	$lastName = trim($_POST['lastName']);
	$gender = trim($_POST['gender']);
	$dateOfBirth = trim($_POST['dateOfBirth']);
	$contactNumber = trim($_POST['contactNumber']);
	$email = trim($_POST['email']);
	$preferredRole = trim($_POST['preferredRole']);
	$certifications = trim($_POST['certifications']);
	$githubUsername = trim($_POST['githubUsername']);
if (!empty($firstName) && !empty($lastName) && !empty($gender) && !empty($dateOfBirth) && !empty($contactNumber) && !empty($email) && !empty($preferredRole) && !empty($certifications) && !empty($githubUsername)) {
        $query = insertIntoApplicantRecords($pdo, $firstName, $lastName, $gender, $dateOfBirth, $contactNumber, $email, $preferredRole, $certifications, $githubUsername);

    if ($query) {
        header("Location: ../index.php");
    }
    else {
        echo "Insertion failed";
    }
}
else {
    echo "Make sure that no fields are empty";
}
}

if (isset($_POST['editApplicantBtn'])) {
	$applicant_id = trim($_POST['applicant_id']);
	$firstName = trim($_POST['firstName']);
	$lastName = trim($_POST['lastName']);
	$gender = trim($_POST['gender']);
	$dateOfBirth = trim($_POST['dateOfBirth']);
	$contactNumber = trim($_POST['contactNumber']);
	$email = trim($_POST['email']);
	$preferredRole = trim($_POST['preferredRole']);
	$certifications = trim($_POST['certifications']);
	$githubUsername = trim($_POST['githubUsername']);

if (!empty($applicant_id) && !empty($firstName) && !empty($lastName) && !empty($gender) && !empty($dateOfBirth) && !empty($contactNumber) && !empty($email) && !empty($preferredRole) && !empty($certifications) && !empty($githubUsername)) {

    $query = updateAnApplicant($pdo, $applicant_id, $firstName, $lastName, $gender, $dateOfBirth, $contactNumber, $email, $preferredRole, $certifications, $githubUsername);

    if ($query) {
        header("Location: ../index.php");
    }
    else {
        echo "Update failed";
    }
}
else {
    echo "Make sure that no fields are empty";
}
}
if (isset($_POST['deleteApplicantBtn'])) {
	$query = deleteAnApplicant($pdo, $_POST['applicant_id']);
if ($query) {
    header("Location: ../index.php");
}
else {
    echo "Deletion failed";
}
}
?>