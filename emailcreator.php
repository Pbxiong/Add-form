<?php
$firstname  = $_POST['firstname'] ?? '';
$lastname   = $_POST['lastname'] ?? '';
$department = $_POST['department'] ?? '';
$dob        = $_POST['dob'] ?? '';

if (trim($firstname) === '' || trim($lastname) === '' || trim($department) === '' || trim($dob) === '') {
  echo "All fields are required.";
  exit();
}

$firstPart = substr(preg_replace("/\s+/", "", $firstname), 0, 4);
$lastPart  = substr(preg_replace("/\s+/", "", $lastname), 0, 4);

$yearPart = substr(date("Y"), -2);

$email = strtolower($department . "_" . $firstPart . $lastPart . $yearPart . "@jbu.edu");

$deptNames = [
  "cs" => "Computer Science",
  "it" => "Information Technology",
  "ee" => "Electrical Engineering",
  "me" => "Mechanical Engineering"
];
$deptLabel = $deptNames[$department] ?? strtoupper($department);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Generated Student Email</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="title"> Admission Complete</div>
        <div class="subtitle">Official email generated successfully</div>
      </div>
      <div class="pill"><?php echo htmlspecialchars($deptLabel); ?></div>
    </div>

    <div class="card-body">
      <div class="result-grid">
        <div class="row">
          <div class="muted" style="font-weight:800;color:#2b3442;">Student Name</div>
          <div><?php echo htmlspecialchars($firstname . " " . $lastname); ?></div>
        </div>

        <div class="row">
          <div class="muted" style="font-weight:800;color:#2b3442;">Date of Birth</div>
          <div><?php echo htmlspecialchars($dob); ?></div>
        </div>

        <div class="row">
          <div class="muted" style="font-weight:800;color:#2b3442;">Department Code</div>
          <div><?php echo htmlspecialchars(strtoupper($department)); ?></div>
        </div>

        <div class="emailBox">
          <p class="small">Generated Official Student Email</p>
          <p class="email"><?php echo htmlspecialchars($email); ?></p>
        </div>

        <a class="btn-link" href="index.html">➕ Admit Another Student</a>
      </div>
    </div>
  </div>

</body>
</html>