**edit_مواد-بناء.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$existingRecord = json_decode(file_get_contents('../backend/مواد-بناء.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مواد بناء</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Noto Kufi Arabic', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-slate-900 text-lg font-bold mb-4">تعديل مواد بناء</h2>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="text-slate-900 text-sm font-bold">اسم المادة</label>
                <input type="text" id="name" name="name" class="w-full p-2 text-sm text-gray-600 border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" value="<?= $existingRecord['name'] ?>">
            </div>
            <div>
                <label for="description" class="text-slate-900 text-sm font-bold">وصف المادة</label>
                <textarea id="description" name="description" class="w-full p-2 text-sm text-gray-600 border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" rows="5"><?= $existingRecord['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">حفظ التغييرات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مواد-بناء.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert(response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/مواد-بناء.php**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$existingRecord = array();
if ($id) {
    $db = new PDO('sqlite:database.db');
    $stmt = $db->prepare('SELECT * FROM مواد_بناء WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $existingRecord = $stmt->fetch();
    $db = null;
}

// Update record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $updateData);
    $db = new PDO('sqlite:database.db');
    $stmt = $db->prepare('UPDATE مواد_بناء SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $updateData['name']);
    $stmt->bindParam(':description', $updateData['description']);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $db = null;
    echo json_encode(array('success' => true));
} else {
    echo json_encode($existingRecord);
}