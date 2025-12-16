<?php
// Pull in the shared header and navigation
require 'header.php';
?>
<h1>Welcome to the Student Portfolio Manager</h1> <!-- Main page title -->
<p>Manage students and uploads.</p> <!-- Brief description -->

<ul> <!-- Simple list of page links -->
    <li><a href="add_student.php">Add Student Info</a></li>
    <li><a href="upload.php">Upload Portfolio File</a></li>
    <li><a href="students.php">View Students</a></li>
</ul>
<?php
// Pull in the shared footer
include 'footer.php';
?>
