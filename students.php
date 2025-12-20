<?php
require 'header.php';

// This function reads students from file and displays them
function displayStudents() {
    try {
        $filename = 'students.txt';
        
        // Step 1: Check if file exists
        if (!file_exists($filename)) {
            echo "<p>No students found yet. <a href='add_student.php'>Add your first student</a>.</p>";
            return;
        }
        
        // Step 2: Read all lines from file
        $allLines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        // Step 3: Check if file is empty
        if (count($allLines) == 0) {
            echo "<p>No students in the list. <a href='add_student.php'>Add a student</a>.</p>";
            return;
        }
        
        // Step 4: Loop through each line (each line is one student)
        $studentNumber = 1;
        foreach ($allLines as $line) {
            
            // Step 5: Split the line by | to get name, email, skills
            // Example line: "John Doe|john@email.com|PHP,HTML,CSS"
            $parts = explode('|', $line);
            
            // Step 6: Make sure we have all 3 parts
            if (count($parts) >= 3) {
                
                // Step 7: Get each piece of data
                $studentName = $parts[0];
                $studentEmail = $parts[1];
                $skillsString = $parts[2];
                
                // Step 8: Convert skills string to array
                // "PHP,HTML,CSS" becomes ["PHP", "HTML", "CSS"]
                $skillsArray = explode(',', $skillsString);
                
                // Step 9: Display student information
                echo "<h3>Student #" . $studentNumber . "</h3>";
                echo "<p><strong>Name:</strong> " . htmlspecialchars($studentName) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($studentEmail) . "</p>";
                echo "<p><strong>Skills:</strong></p>";
                
                // Step 10: Display each skill as a list
                echo "<ul>";
                foreach ($skillsArray as $skill) {
                    $skill = trim($skill); // Remove extra spaces
                    echo "<li>" . htmlspecialchars($skill) . "</li>";
                }
                echo "</ul>";
                echo "<hr>";
                
                $studentNumber++;
            }
        }
        
    } catch (Exception $e) {
        echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    }
}
?>

<h2>View Students</h2>
<?php displayStudents(); ?>

<?php include 'footer.php'; ?>
