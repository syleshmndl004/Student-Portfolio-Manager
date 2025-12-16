<?php
require 'header.php'; // show shared header/nav

// Read students.txt and print each student
function displayStudents() {
    if (!file_exists('students.txt')) { // file missing
        echo "<p>No students found. Add your first student.</p>";
        return;
    }

    $lines = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES); // read lines

    if (empty($lines)) { // nothing inside
        echo "<p>No students found. Add your first student.</p>";
        return;
    }

    foreach ($lines as $index => $line) { // loop each line
        $parts = explode('|', $line); // split saved data
        if (count($parts) >= 3) { // ensure name, email, skills present
            $name = htmlspecialchars($parts[0]); // safe name
            $email = htmlspecialchars($parts[1]); // safe email
            $skills = array_map('htmlspecialchars', explode(',', $parts[2])); // safe skills list

            echo "<h3>Student #" . ($index + 1) . "</h3>"; // student number
            echo "<p><strong>Name:</strong> $name</p>"; // show name
            echo "<p><strong>Email:</strong> $email</p>"; // show email
            echo "<p><strong>Skills:</strong></p><ul>"; // list heading
            foreach ($skills as $skill) { // each skill item
                echo "<li>" . trim($skill) . "</li>";
            }
            echo "</ul>"; // end skills list
        }
    }
}
?>

<h2>View Students</h2> <!-- Page heading -->
<?php displayStudents(); ?> <!-- Call the listing function -->

<?php
include 'footer.php'; // show shared footer
?>
