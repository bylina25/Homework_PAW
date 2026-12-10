// lyna benlaksira A1
<?php

// List of students
$students = [
    ["20250001", "Benali", "Amine"],
    ["20250002", "Khelifi", "Sara"],
    ["20250003", "Mansouri", "Yacine"]
];

// Display students as HTML table rows
foreach ($students as $student) {
    echo "<tr>";
    echo "<td>" . $student[0] . "</td>";
    echo "<td>" . $student[1] . "</td>";
    echo "<td>" . $student[2] . "</td>";
    echo "<td><input type='checkbox'></td>";
    echo "<td><input type='checkbox'></td>";
    echo "</tr>";
}

/*
    Send student information from PHP to the page using AJAX without reloading the page.
*/

?>
