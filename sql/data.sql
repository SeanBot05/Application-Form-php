CREATE TABLE Applicants (
    applicant_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    gender VARCHAR(50),
    date_of_birth DATE,
    contact_number VARCHAR(50),
    email VARCHAR(50),
    preferred_role VARCHAR(100), 
    certifications VARCHAR(255),  
    github_username VARCHAR(100),
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);