// lyna benlaksira A1
$(document).ready(function() {

    // Send an AJAX request to get students from PHP
    $.ajax({
        url: "get_students.php",
        type: "GET",

        success: function(response) {

            // Insert the returned HTML rows into the table
            $("#studentsTable tbody").html(response);

            // Count the students
            var total = $("#studentsTable tbody tr").length;

            $("#studentCount").text("Total Students: " + total);

            $("#message").text("Students loaded successfully!");
        },

        error: function() {

            // Display an error if the request fails
            $("#message").text("An error occurred while loading students.");
        }
    });

});

/*
    Load the students dynamically using jQuery AJAX without refreshing the attendance page.
*/
