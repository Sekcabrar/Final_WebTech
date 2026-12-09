<?php

$name = $_GET["name"] ?? "";
$position = $_GET["position"] ?? "";
$file = $_GET["file"] ?? "";

$request_name = $_REQUEST["name"] ?? "";
$request_position = $_REQUEST["position"] ?? "";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Successful</title>
</head>
<body>

<h2>Application Submitted Successfully</h2>

<p>
    <strong>Applicant Name:</strong>
    <?php echo htmlspecialchars($name); ?>
</p>

<p>
    <strong>Applied Position:</strong>
    <?php echo htmlspecialchars($position); ?>
</p>

<p>
    <strong>Uploaded Resume:</strong>
    <?php echo htmlspecialchars($file); ?>
</p>

<p>
    <strong>Request Name:</strong>
    <?php echo htmlspecialchars($request_name); ?>
</p>

<p>
    <strong>Request Position:</strong>
    <?php echo htmlspecialchars($request_position); ?>
</p>

<a href="index.php">Submit Another Application</a>

</body>
</html>
