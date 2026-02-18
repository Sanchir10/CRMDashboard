<?php
/*
Step 1 -
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20),

    plan VARCHAR(100),
    industry VARCHAR(100),
    lead_source VARCHAR(100),
    reference_by VARCHAR(255),

    expiry_date DATE,
    users_limit VARCHAR(255),
    short_name VARCHAR(100),
    renewal_amount DECIMAL(10,2),

    status ENUM('Active','Blocked') DEFAULT 'Active',
    migrate_data TINYINT(1) DEFAULT 0,
    duplicates TINYINT(1) DEFAULT 0,

    crm TINYINT(1) DEFAULT 0,
    crm_pro TINYINT(1) DEFAULT 0,
    erp TINYINT(1) DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
http://localhost/CRM/get-data-api.php?email=sanchi@test.local //example API call to fetch client data by email
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRM</title>
</head>
<body>
    <a href="add-client.php">Add Client</a>
</body>