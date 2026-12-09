<!DOCTYPE html>
<html>
<head>
    <title>Job Application Form</title>
</head>
<body>

<h2>Job Application Form</h2>

<form action="process.php" method="POST" enctype="multipart/form-data">

    <label>Full Name:</label>
    <input type="text" name="name">
    <br><br>

    <label>Email:</label>
    <input type="text" name="email">
    <br><br>

    <label>Phone Number:</label>
    <input type="text" name="phone">
    <br><br>

    <label>Position:</label>
    <select name="position">
        <option value="">Select Position</option>
        <option value="Web Developer">Web Developer</option>
        <option value="Software Engineer">Software Engineer</option>
        <option value="UI/UX Designer">UI/UX Designer</option>
        <option value="Data Analyst">Data Analyst</option>
    </select>
    <br><br>

    <label>Years of Experience:</label>
    <input type="number" name="experience">
    <br><br>

    <label>Cover Letter:</label>
    <br>
    <textarea name="cover_letter" rows="5" cols="40"></textarea>
    <br><br>

    <label>Upload Resume (PDF, DOC or DOCX):</label>
    <input type="file" name="resume">
    <br><br>

    <input type="submit" value="Apply Now">

</form>

</body>
</html>
