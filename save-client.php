<?php
include "db.php";

/* ================= BASIC DETAILS ================= */
$company_name   = $_POST['company_name'] ?? '';
$contact_person = $_POST['contact_person'] ?? '';
$email          = $_POST['email'] ?? '';
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$contact_number = $_POST['contact_number'] ?? '';

$plan           = $_POST['plan'] ?? '';
$industry       = $_POST['industry'] ?? '';
$lead_source    = $_POST['lead_source'] ?? '';
$reference_by   = $_POST['reference_by'] ?? '';

$expiry_date    = $_POST['expiry_date'] ?? NULL;
$users_limit    = $_POST['users_limit'] ?? 0;
$renewal_amount = $_POST['renewal_amount'] ?? 0;

$status         = $_POST['status'] ?? 'Active';
$block_message  = $_POST['block_message'] ?? '';

/* ================= MODULES ================= */
$migrate_data = $_POST['migrate_data'] ?? 0;
$duplicates   = $_POST['duplicates'] ?? 0;
$crm          = $_POST['crm'] ?? 0;
$crm_pro      = $_POST['crm_pro'] ?? 0;
$erp          = $_POST['erp'] ?? 0;

/* ================= OTHER OPTIONS ================= */
$tag                   = $_POST['tag'] ?? 0;
$location              = $_POST['location'] ?? 0;
$multi_login           = $_POST['multi_login'] ?? 0;
$ivr_webhook           = $_POST['ivr_webhook'] ?? 0;
$facebook_integration  = $_POST['facebook_integration'] ?? 0;
$website               = $_POST['website'] ?? 0;

/* ================= INSERT QUERY ================= */

$stmt = $conn->prepare("INSERT INTO clients (
    company_name, contact_person, email, password, contact_number,
    plan, industry, lead_source, reference_by,
    expiry_date, users_limit, renewal_amount,
    status, block_message,
    migrate_data, duplicates, crm, crm_pro, erp,
    tag, `location`, multi_login, ivr_webhook, facebook_integration, website
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

$stmt->bind_param(
    "sssssssssssssssssssssssss",
    $company_name,
    $contact_person,
    $email,
    $password,
    $contact_number,
    $plan,
    $industry,
    $lead_source,
    $reference_by,
    $expiry_date,
    $users_limit,
    $renewal_amount,
    $status,
    $block_message,
    $migrate_data,
    $duplicates,
    $crm,
    $crm_pro,
    $erp,
    $tag,
    $location,
    $multi_login,
    $ivr_webhook,
    $facebook_integration,
    $website
);

/* ================= EXECUTE ================= */

if (!$stmt->execute()) {

    if ($stmt->errno == 1062) {
        header("Location: add-client.php?error=email_exists");
        exit;
    } else {
        echo "Database Error: " . $stmt->error;
    }

} else {
    header("Location: dashboard.php?success=1");
    exit;
}

