<?php

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $position = $_POST["position"] ?? "";
    $experience = $_POST["experience"] ?? "";
    $cover_letter = trim($_POST["cover_letter"] ?? "");

    if (empty($name)) {
        $errors[] = "Full name is required.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Name must contain at least 3 characters.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        $errors[] = "Phone number must contain 10 to 15 digits.";
    }

    $allowed_positions = [
        "Web Developer",
        "Software Engineer",
        "UI/UX Designer",
        "Data Analyst"
    ];

    if (empty($position)) {
        $errors[] = "Please select a position.";
    } elseif (!in_array($position, $allowed_positions)) {
        $errors[] = "Invalid position selected.";
    }

    if ($experience === "") {
        $errors[] = "Years of experience is required.";
    } elseif (!filter_var($experience, FILTER_VALIDATE_INT) || $experience < 0 || $experience > 50) {
        $errors[] = "Experience must be a whole number between 0 and 50.";
    }

    if (empty($cover_letter)) {
        $errors[] = "Cover letter is required.";
    } elseif (strlen($cover_letter) < 30) {
        $errors[] = "Cover letter must contain at least 30 characters.";
    }

    if (!isset($_FILES["resume"]) || $_FILES["resume"]["error"] != 0) {

        $errors[] = "Please upload your resume.";

    } else {

        $file_name = $_FILES["resume"]["name"];
        $file_size = $_FILES["resume"]["size"];
        $file_tmp = $_FILES["resume"]["tmp_name"];

        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ["pdf", "doc", "docx"];

        if (!in_array($file_extension, $allowed_extensions)) {
            $errors[] = "Only PDF, DOC and DOCX files are allowed.";
        }

        if ($file_size > 2 * 1024 * 1024) {
            $errors[] = "Resume size must be less than 2 MB.";
        }
    }

    if (count($errors) == 0) {

        $upload_folder = "uploads/";

        $new_file_name = time() . "_" . basename($file_name);

        $file_path = $upload_folder . $new_file_name;

        if (move_uploaded_file($file_tmp, $file_path)) {

            header(
                "Location: success.php?name=" .
                urlencode($name) .
                "&position=" .
                urlencode($position) .
                "&file=" .
                urlencode($new_file_name)
            );

            exit();

        } else {
            $errors[] = "There was a problem uploading your resume.";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Result</title>
</head>
<body>

<h2>Application Result</h2>

<?php

if (count($errors) > 0) {

    echo "<h3>Application Failed</h3>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="index.php">Go Back</a>';

} else {

    echo "<p>Application submitted successfully.</p>";

}

?>

</body>
</html>
