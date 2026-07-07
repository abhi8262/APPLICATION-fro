<?php
include "db.php";

$company = "ASM Indias Pvt. Ltd.";
$job_title = "Business Development";
$location = "Hadapsar Pune";
$experience = "0-2 Years";
$industry = "Non IT Services";
$job_type = "Full Time";
$state = "Maharashtra";
$city = "Pune";
$country = "India";
$date_opened = "2026-08-01";
$description = "Business Development Job";

$sql = "INSERT INTO jobs
(company, job_title, location, experience, industry, job_type, state, city, country, date_opened, description)
VALUES
('$company','$job_title','$location','$experience','$industry','$job_type','$state','$city','$country','$date_opened','$description')";

if ($conn->query($sql) === TRUE) {
    echo "Job inserted successfully.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>

