<?php

require_once 'dbConfig.php';

function insertIntoApplicantRecords($pdo, $first_name, $last_name, $gender, $date_of_birth, $contact_number, $email, $preferred_role, $certifications, $github_username) {
    $sql = "INSERT INTO Applicants (first_name, last_name, gender, date_of_birth, contact_number, email, preferred_role, certifications, github_username) VALUES (?,?,?,?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $done = $stmt->execute([$first_name, $last_name, $gender, $date_of_birth, $contact_number, $email, $preferred_role, $certifications, $github_username]);
    if ($done) {
        return true;
    }
}

function seeAllApplicantRecords($pdo) {
    $sql = "SELECT * FROM Applicants";
    $stmt = $pdo->prepare($sql);
    $done = $stmt->execute();
    if ($done) {
        return $stmt->fetchAll();
    }
}

function getApplicantByID($pdo, $applicant_id) {
    $sql = "SELECT * FROM Applicants WHERE applicant_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$applicant_id])) {
        return $stmt->fetch();
    }
}

function updateAnApplicant($pdo, $applicant_id, $first_name, $last_name, $gender, $date_of_birth, $contact_number, $email, $preferred_role, $certifications, $github_username) {
    $sql = "UPDATE Applicants
    SET first_name = ?,
    last_name = ?,
    gender = ?,
    date_of_birth = ?,
    contact_number = ?,
    email = ?,
    preferred_role = ?,
    certifications = ?,
    github_username = ?
    WHERE applicant_id = ?";
    
    $stmt = $pdo->prepare($sql);
    
    $done = $stmt->execute([$first_name, $last_name, $gender, $date_of_birth, $contact_number, $email, $preferred_role, $certifications, $github_username, $applicant_id]);
    
    if ($done) {
        return true;
    }
}

function deleteAnApplicant($pdo, $applicant_id) {
    $sql = "DELETE FROM Applicants WHERE applicant_id = ?";
    $stmt = $pdo->prepare($sql);
    $done = $stmt->execute([$applicant_id]);
    if ($done) {
        return true;
    }
}

?>