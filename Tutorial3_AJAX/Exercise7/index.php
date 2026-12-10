// louisa mostefai A4
<!--
Use Case: Dynamic Student Loading in the Attendance Page

The professor can load the list of students dynamically using AJAX
without reloading the attendance page.

The PHP script returns the students' information as HTML table rows,
and jQuery displays them in the attendance table.
The total number of students is also calculated and displayed automatically.

Benefits:
- Saves time by avoiding page reloads.
- Makes the attendance page more interactive.
- Displays the student list and its total number dynamically.
-->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <a href="#">Home</a>
        <a href="#">Courses</a>
        <a href="#">Add Student</a>
        <a href="#">Complaints</a>
        <a href="#">Log out</a>
    </nav>

    <div class="layout">

        <!-- Sidebar -->
        <aside class="sidebar">
            <h3>Sessions</h3>
            <a href="#">Session 1</a>
            <a href="#">Session 2</a>
            <a href="#">Session 3</a>
            <a href="#">Session 4</a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">

            <header>
                <h1>Advanced Web Programming</h1>
                <p>Session date: 2026-10-28</p>
            </header>

            <!-- Student Count -->
            <section class="count-section">
                <h2>Student Information</h2>

                <p id="studentCount">Loading students...</p>

                <p id="message"></p>
            </section>

            <!-- Attendance Table -->
            <section class="attendance-section">
                <h2>Student Attendance</h2>

                <table id="studentsTable">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Last Name</th>
                            <th>First Name</th>
                            <th>Present</th>
                            <th>Participated</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Students will be loaded using AJAX -->
                    </tbody>
                </table>
            </section>

        </main>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- JavaScript -->
    <script src="script.js"></script>

</body>
</html>
