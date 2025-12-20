<?php
require 'header.php';

// This function makes the name look nice: John Doe instead of john doe
function formatName($name) {
    // Step 1: Remove extra spaces from beginning and end
    $name = trim($name);
    // Step 2: Make everything lowercase first
    $name = strtolower($name);
    // Step 3: Capitalize first letter of each word
    $name = ucwords($name);
    return $name;
}

// This function checks if email is valid
function validateEmail($email) {
    // Remove spaces
    $email = trim($email);
    // Check if email format is correct (has @ and .com etc)
    $isValid = filter_var($email, FILTER_VALIDATE_EMAIL);
    return $isValid;
}

// This function converts "PHP, HTML, CSS" into an array ["PHP", "HTML", "CSS"]
function cleanSkills($string) {
    // Step 1: Split the string by commas
    $skillsArray = explode(',', $string);
    
    // Step 2: Remove spaces and empty items
    $cleanedSkills = array();
    foreach ($skillsArray as $skill) {
        $skill = trim($skill); // Remove extra spaces
        if ($skill != '') { // Only keep non-empty skills
            $cleanedSkills[] = $skill;
        }
    }
    
    return $cleanedSkills;
}

// This function saves student data to the students.txt file
function saveStudent($name, $email, $skillsArray) {
    try {
        $filename = 'students.txt';
        
        // Step 1: Convert skills array back to a string: "PHP,HTML,CSS"
        $skillsString = implode(',', $skillsArray);
        
        // Step 2: Create one line of data: "John Doe|john@email.com|PHP,HTML,CSS"
        // We use | to separate name, email, and skills
        $line = $name . '|' . $email . '|' . $skillsString . "\n";
        
        // Step 3: Save to file (FILE_APPEND means add to end of file)
        $result = file_put_contents($filename, $line, FILE_APPEND);
        
        // Step 4: Check if save was successful
        if ($result === false) {
            throw new Exception("Could not save to file. Check file permissions.");
        }
        
        echo "<p><strong>Success:</strong> Student added successfully!</p>";
        return true;
        
    } catch (Exception $e) {
        echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
        return false;
    }
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Step 1: Get data from form
        $name = $_POST['name'];
        $email = $_POST['email'];
        $skillsInput = $_POST['skills'];
        
        // Step 2: Check if any field is empty
        if (empty($name) || empty($email) || empty($skillsInput)) {
            throw new Exception("Please fill in all fields.");
        }
        
        // Step 3: Format the name properly
        $name = formatName($name);
        
        // Step 4: Validate email
        if (!validateEmail($email)) {
            throw new Exception("Please enter a valid email address.");
        }
        
        // Step 5: Check name length
        if (strlen($name) < 2) {
            throw new Exception("Name must be at least 2 characters long.");
        }
        
        // Step 6: Convert skills string to array
        $skillsArray = cleanSkills($skillsInput);
        
        // Step 7: Make sure at least one skill was entered
        if (count($skillsArray) == 0) {
            throw new Exception("Please enter at least one skill.");
        }
        
        // Step 8: Save to file
        saveStudent($name, $email, $skillsArray);
        
    } catch (Exception $e) {
        // Show error message if something went wrong
        echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Add Student Info</h2>
<form method="post">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Skills (comma-separated): <input type="text" name="skills" required></label><br><br>
    <button type="submit">Add Student</button>
</form>

<?php include 'footer.php'; ?>
