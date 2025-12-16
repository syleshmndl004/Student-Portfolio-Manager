<?php
require 'header.php'; // show the shared header and navigation

// Make the name tidy (lowercase then capitalize words)
function formatName($name) {
    return trim(ucwords(strtolower($name))); // trim spaces and fix casing
}

// Check if the email looks valid
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL); // returns email or false
}

// Split skills by comma, trim spaces, drop empties
function cleanSkills($string) {
    $parts = explode(',', $string); // break on commas
    $trimmed = array_map('trim', $parts); // remove outer spaces
    return array_values(array_filter($trimmed, fn($s) => $s !== '')); // keep non-empty
}

// Save one student line to the students.txt file
function saveStudent($name, $email, $skillsArray) {
    $file = 'students.txt'; // file name to store data
    $data = $name . '|' . $email . '|' . implode(',', $skillsArray) . "\n"; // build line

    // Create the file if it does not exist
    if (!file_exists($file)) {
        if (file_put_contents($file, '') === false) { // try to make empty file
            echo "<p>Could not create students.txt. Check folder permissions.</p>";
            return false;
        }
    }

    // Make sure file can be written
    if (!is_writable($file)) {
        echo "<p>students.txt is not writable. Check folder permissions.</p>";
        return false;
    }

    // Append the student line
    $result = file_put_contents($file, $data, FILE_APPEND | LOCK_EX);
    if ($result === false) { // write failed
        echo "<p>Could not save the student. Please try again.</p>";
        return false;
    }

    echo "<p>Student information saved.</p>"; // success message
    return true;
}

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Make sure nothing is blank
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['skills'])) {
        echo "<p>Please fill in all fields.</p>";
    } else {
        $name = formatName($_POST['name']); // clean the name
        $email = trim($_POST['email']); // trim email
        $skillsString = $_POST['skills']; // raw skills text

        // Validate the email
        if (!validateEmail($email)) {
            echo "<p>Please enter a valid email.</p>";
        } elseif (strlen($name) < 2) { // name length check
            echo "<p>Name should have at least 2 characters.</p>";
        } else {
            $skillsArray = cleanSkills($skillsString); // get cleaned skills list
            if (empty($skillsArray)) { // ensure at least one skill
                echo "<p>Please enter at least one skill.</p>";
            } else {
                saveStudent($name, $email, $skillsArray); // write to file
            }
        }
    }
}
?>

<h2>Add Student Info</h2> <!-- Form heading -->
<form method="post"> <!-- Send data with POST back to this page -->
    <label>
        Name: <input type="text" name="name" required> <!-- Name input -->
    </label>
    <br>
    <label>
        Email: <input type="email" name="email" required> <!-- Email input -->
    </label>
    <br>
    <label>
        Skills (comma-separated): <input type="text" name="skills" required> <!-- Skills input -->
    </label>
    <br>
    <button type="submit">Add Student</button> <!-- Submit button -->
</form>

<?php
include 'footer.php'; // show the shared footer
?>
