<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values

    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);
    $address = htmlspecialchars($_POST['address']);

    // Validate phone number

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        die("Invalid phone number. Please go back and try again.");
    }

    // Save submitted details

    $entry = "Full Name: $fullname\n";
    $entry .= "Email: $email\n";
    $entry .= "Phone: $phone\n";
    $entry .= "Gender: $gender\n";
    $entry .= "Course: $course\n";
    $entry .= "Address: $address\n";
    $entry .= "-----------------------------\n";

    file_put_contents(
        "submissions.txt",
        $entry,
        FILE_APPEND
    );

} else {
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Application Submitted</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="success-card">

    <h2>Application Submitted Successfully 🎉</h2>

    <h3>Submitted Details</h3>

    <p>
        <strong>Full Name:</strong>
        <?php echo $fullname; ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo $email; ?>
    </p>

    <p>
        <strong>Phone:</strong>
        <?php echo $phone; ?>
    </p>

    <p>
        <strong>Gender:</strong>
        <?php echo $gender; ?>
    </p>

    <p>
        <strong>Course:</strong>
        <?php echo $course; ?>
    </p>

    <p>
        <strong>Address:</strong>
        <?php echo $address; ?>
    </p>

    <a href="index.html" class="back-button">
        Back to Form
    </a>

</div>

</body>
</html> 