<?php
include 'db.php';

// validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];

/* ================= FETCH CLIENT ================= */
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: dashboard.php");
    exit;
}

$client = $result->fetch_assoc();

/* ================= UPDATE CLIENT ================= */
if (isset($_POST['update_client'])) {

    $company_name = $_POST['company_name'];
    $contact_person = $_POST['contact_person'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $contact_number = $_POST['contact_number'];
    $plan = $_POST['plan'];
    $industry = $_POST['industry'];
    $lead_source = $_POST['lead_source'];
    $reference_by = $_POST['reference_by'];
    $expiry_date = $_POST['expiry_date'];
    $users_limit = $_POST['users_limit'];
    $renewal_amount = $_POST['renewal_amount'];
    $block_message = $_POST['block_message'];

    /* radio / checkbox values */
    $migrate_data = isset($_POST['migrate_data']) ? 1 : 0;
    $duplicates = isset($_POST['duplicates']) ? 1 : 0;
    $crm = isset($_POST['crm']) ? 1 : 0;
    $crm_pro = isset($_POST['crm_pro']) ? 1 : 0;
    $erp = isset($_POST['erp']) ? 1 : 0;
    $tag = isset($_POST['tag']) ? 1 : 0;
    $location = isset($_POST['location']) ? 1 : 0;
    $multi_login = isset($_POST['multi_login']) ? 1 : 0;
    $ivr_webhook = isset($_POST['ivr_webhook']) ? 1 : 0;
    $facebook_integration = isset($_POST['facebook_integration']) ? 1 : 0;
    $website = isset($_POST['website']) ? 1 : 0;

    $update = $conn->prepare("
        UPDATE clients SET
            company_name=?,
            contact_person=?,
            email=?,
            password=?,
            contact_number=?,
            plan=?,
            expiry_date=?,
            users_limit=?,
            renewal_amount=?,
            industry=?,
            lead_source=?,
            reference_by=?,
            block_message=?,
            migrate_data=?,
            duplicates=?,
            crm=?,
            crm_pro=?,
            erp=?,
            tag=?,
            `location`=?,
            multi_login=?,
            ivr_webhook=?,
            facebook_integration=?,
            website=?
        WHERE id=?
    ");

    $update->bind_param(
        "sssssssiissssiiiiiiiiiiii",
        $company_name,
        $contact_person,
        $email,
        $password,
        $contact_number,
        $plan,
        $expiry_date,
        $users_limit,
        $renewal_amount,
        $industry,
        $lead_source,
        $reference_by,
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
        $website,
        $id
    );

    if ($update->execute()) {
        header("Location: dashboard.php?updated=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Client</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="edit-client-page">

<div class="crm-container">
<div class="dashboard-card">

<h2>Edit Client</h2>

<form method="post">

<label>Company Name</label>
<input type="text" name="company_name" value="<?= htmlspecialchars($client['company_name']) ?>" required>

<label>Contact Person</label>
<input type="text" name="contact_person" value="<?= htmlspecialchars($client['contact_person']) ?>">

<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>">

<label>Password</label>
<input type="text" name="password" value="********">

<label>Mobile</label>
<input type="text" name="contact_number" value="<?= htmlspecialchars($client['contact_number']) ?>">

<label>Plan</label>
<select name="plan">
    <option <?= $client['plan']=='Basic'?'selected':'' ?>>Basic</option>
    <option <?= $client['plan']=='Pro'?'selected':'' ?>>Pro</option>
    <option <?= $client['plan']=='Enterprise'?'selected':'' ?>>Enterprise</option>
</select>

<label>Expiry Date</label>
<input type="date" name="expiry_date" value="<?= $client['expiry_date'] ?>">

<label>Users Limit</label>
<input type="number" name="users_limit" value="<?= $client['users_limit'] ?>">

<label>Renewal Amount</label>
<input type="number" name="renewal_amount" value="<?= $client['renewal_amount'] ?>">

<label>Industry</label>
<input type="text" name="industry" value="<?= $client['industry'] ?>">

<label>Lead Source</label>
<input type="text" name="lead_source" value="<?= $client['lead_source'] ?>">

<label>Reference</label>
<input type="text" name="reference_by" value="<?= $client['reference_by'] ?>">

<label>Block Message</label>
<textarea name="block_message"><?= htmlspecialchars($client['block_message']) ?></textarea>

<h4>Modules</h4>
<label><input type="checkbox" name="migrate_data" <?= $client['migrate_data']?'checked':'' ?>> Migrate Data</label>
<label><input type="checkbox" name="duplicates" <?= $client['duplicates']?'checked':'' ?>> Duplicates</label>
<label><input type="checkbox" name="crm" <?= $client['crm']?'checked':'' ?>> CRM</label>
<label><input type="checkbox" name="crm_pro" <?= $client['crm_pro']?'checked':'' ?>> CRM Pro</label>
<label><input type="checkbox" name="erp" <?= $client['erp']?'checked':'' ?>> ERP</label>

<h4>Other Options</h4>
<label><input type="checkbox" name="tag" <?= $client['tag']?'checked':'' ?>> Tag</label>
<label><input type="checkbox" name="location" <?= $client['location']?'checked':'' ?>> Location</label>
<label><input type="checkbox" name="multi_login" <?= $client['multi_login']?'checked':'' ?>> Multi Login</label>
<label><input type="checkbox" name="ivr_webhook" <?= $client['ivr_webhook']?'checked':'' ?>> IVR Webhook</label>
<label><input type="checkbox" name="facebook_integration" <?= $client['facebook_integration']?'checked':'' ?>> Facebook Integration</label>
<label><input type="checkbox" name="website" <?= $client['website']?'checked':'' ?>> Website</label>

<br><br>

<button type="submit" name="update_client" class="btn-primary">Update Client</button>
<a href="dashboard.php" class="btn-edit">Cancel</a>

</form>

</div>
</div>

</body>
</html>
