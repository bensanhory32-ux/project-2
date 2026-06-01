<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize submitted form data
    $name = strip_tags(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $student_number = strip_tags(trim($_POST['student_number']));
    $year_of_study = strip_tags(trim($_POST['year_of_study']));
    $batch_name = strip_tags(trim($_POST['batch_name']));

    // Simple validation to ensure fields aren't completely empty
    if (!empty($name) && !empty($email) && !empty($student_number) && !empty($year_of_study) && !empty($batch_name)) {

        // Prepare data package as an associative array

        $student_data = [
            'name' => $name,
            'email' => $email,
            'student_number' => $student_number,
            'year_of_study' => $year_of_study,
            'batch_name' => $batch_name
        ];
        // Convert data array to JSON format for clean structure per line
        $json_data = json_encode($student_data) . "\n";

        // Open file in append ('a') mode. This guarantees existing records are not overwritten.
        $file = fopen("students.txt", "a");
        fwrite($file, $json_data);
        fclose($file);

        // Redirect back to index page with a success flag
        header("Location: index.php?status=success");
        exit();
    } else {
        echo "Error: All fields are required.";
    }
} else {
    // If accessed directly without posting data, send back to form
    header("Location: index.php");
    exit();
}
