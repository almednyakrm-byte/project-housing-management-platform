<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة مشاريع بناء سكني</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="flex justify-between items-center p-4">
        <h1 class="text-3xl font-bold">منصة إدارة مشاريع بناء سكني</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="max-w-7xl mx-auto p-4">
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold">مرحباً بكم</h2>
            <p>منصة إدارة مشاريع بناء سكني</p>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold">مشاريع</h3>
                    <p id="projects-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold">مواقع بناء</h3>
                    <p id="construction-sites-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold">مواد بناء</h3>
                    <p id="building-materials-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold">روابط سريعة</h2>
            <ul class="list-none p-0">
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">مشاريع</a></li>
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">مواقع بناء</a></li>
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">مواد بناء</a></li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('projects-count').textContent = data.projects_count;
                document.getElementById('construction-sites-count').textContent = data.construction_sites_count;
                document.getElementById('building-materials-count').textContent = data.building_materials_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call to the backend files.

Note: You need to replace `/api/stats` with the actual API endpoint URL that returns the stats data. Also, make sure to create the `logout.php` file to handle the logout functionality.