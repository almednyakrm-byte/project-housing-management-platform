**create_مشاريع.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $start_date = trim($_POST['start_date']);
    $end_date = trim($_POST['end_date']);

    // Check for empty fields
    if (empty($name) || empty($description) || empty($start_date) || empty($end_date)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert new record into database
        $query = "INSERT INTO مشاريع (name, description, start_date, end_date) VALUES ('$name', '$description', '$start_date', '$end_date')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list page
            header('Location: list_مشاريع.php');
            exit;
        } else {
            $error = 'Failed to create new record';
        }
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create new project form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Create New Project</h2>

    <?php if (isset($error)) : ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm" role="alert">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form id="create-project-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Project Name</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Project Name">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Project Description</label>
            <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Project Description"></textarea>
        </div>

        <div class="mb-4">
            <label for="start_date" class="block text-slate-900 text-sm font-bold mb-2">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="end_date" class="block text-slate-900 text-sm font-bold mb-2">End Date</label>
            <input type="date" id="end_date" name="end_date" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder-slate-400 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Project</button>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>


**create_مشاريع.js**
javascript
$(document).ready(function() {
    // Submit form via AJAX
    $('#create-project-form').submit(function(e) {
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: '../backend/مشاريع.php',
            data: $(this).serialize(),
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_مشاريع.php';
                } else {
                    alert('Failed to create new record');
                }
            }
        });
    });
});


**Note:** Make sure to replace `../backend/db.php` and `../backend/header.php` and `../backend/footer.php` with your actual database connection file and header and footer files. Also, make sure to adjust the form fields and validation according to your specific requirements.