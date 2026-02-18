<?php if(isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
    <div class="error-msg">
        Email already exists. Please use another email.
    </div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="add-client-page">
    <div class="crm-container">

    <form method="POST" action="save-client.php" class="crm-form">

    <h3>Add Client</h3>

    <!-- Basic Details -->
    <div class="form-grid">
      <input type="text" name="company_name" placeholder="Company Name" required>
      <input type="text" name="contact_person" placeholder="Contact Person" require>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="password" placeholder="Password" required>
      <input type="tel" name="contact_number" placeholder="Please enter 10 digit contact number" pattern="\d{10}" title="Please enter a valid 10 digit contact number, also add country code." required>

      <select name="plan" required>
        <option value="">Select Plan</option>
        <option value="Basic">Basic</option>
        <option value="Pro">Pro</option>
      </select>

      <input type="date" name="expiry_date" required>
      <input type="number" name="users_limit" placeholder="Users Limit" required>
      <input type="number" step="0.01" name="renewal_amount" placeholder="Renewal Amount">
      <input type="text" name="industry" placeholder="Industry">
      <input type="text" name="lead_source" placeholder="Lead Source">
      <input type="text" name="reference_by" placeholder="Reference By">
    </div>

    <!-- Status -->
    <div class="form-section">
      <h4>Status</h4>
      <label><input type="radio" name="status" value="Active" checked> Active</label>
      <label><input type="radio" name="status" value="Blocked"> Blocked</label>
    </div>

    <!-- Block Message -->
    <div class="form-section">
      <h4>Block Message</h4>
      <textarea name="block_message" placeholder="Message shown when client is blocked"></textarea>
    </div>

    <!-- Core Modules -->
    <div class="form-section">
      <h4>Modules</h4>

      <div class="radio-grid">
        <label>Migrate Data
          <input type="radio" name="migrate_data" value="1"> Yes
          <input type="radio" name="migrate_data" value="0" checked> No
        </label>

        <label>Duplicates
          <input type="radio" name="duplicates" value="1"> Yes
          <input type="radio" name="duplicates" value="0" checked> No
        </label>

        <label>CRM
          <input type="radio" name="crm" value="1"> Yes
          <input type="radio" name="crm" value="0" checked> No
        </label>

        <label>CRM Pro
          <input type="radio" name="crm_pro" value="1"> Yes
          <input type="radio" name="crm_pro" value="0" checked> No
        </label>

        <label>ERP
          <input type="radio" name="erp" value="1"> Yes
          <input type="radio" name="erp" value="0" checked> No
        </label>
      </div>
    </div>

    <!-- Other Options -->
    <div class="form-section">
      <h4>Other Options</h4>

      <div class="radio-grid">
        <label>Tag
          <input type="radio" name="tag" value="1"> Enable
          <input type="radio" name="tag" value="0" checked> Disable
        </label>

        <label>Location
          <input type="radio" name="location" value="1"> Enable
          <input type="radio" name="location" value="0" checked> Disable
        </label>

        <label>Allow Multi Login
          <input type="radio" name="multi_login" value="1"> Yes
          <input type="radio" name="multi_login" value="0" checked> No
        </label>

        <label>IVR Webhook
          <input type="radio" name="ivr_webhook" value="1"> Enable
          <input type="radio" name="ivr_webhook" value="0" checked> Disable
        </label>

        <label>Facebook Integration
          <input type="radio" name="facebook_integration" value="1"> Enable
          <input type="radio" name="facebook_integration" value="0" checked> Disable
        </label>

        <label>Website
          <input type="radio" name="website" value="1"> Enable
          <input type="radio" name="website" value="0" checked> Disable
        </label>
      </div>
    </div>

    <button type="submit" class="btn-primary">Create Client</button>

    </form>
    </div>
</body>