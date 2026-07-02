<?php
session_start();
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
    <title>منصة إدارة أعمال تقنية</title>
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
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة أعمال تقنية</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism bg-white p-4 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-emerald-600 mb-4">مرحباً <?= $_SESSION['username'] ?></h2>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/3 xl:w-1/3 p-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">إحصائيات</h3>
                        <div id="stats-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/3 xl:w-1/3 p-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">إدارة</h3>
                        <ul class="list-none mb-0">
                            <li class="mb-2"><a href="clients.php" class="text-teal-500 hover:text-teal-700">زبون</a></li>
                            <li class="mb-2"><a href="services.php" class="text-teal-500 hover:text-teal-700">خدمات</a></li>
                            <li class="mb-2"><a href="technicians.php" class="text-teal-500 hover:text-teal-700">فنيون</a></li>
                            <li class="mb-2"><a href="service-requests.php" class="text-teal-500 hover:text-teal-700">طلبات_خدمة</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajax({
                type: 'GET',
                url: 'api/stats.php',
                success: function(data) {
                    var statsGrid = $('#stats-grid');
                    $.each(data, function(index, value) {
                        var stat = `
                            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                                <h3 class="text-lg font-bold text-emerald-600 mb-2">${value.title}</h3>
                                <p class="text-lg font-bold text-teal-500">${value.value}</p>
                            </div>
                        `;
                        statsGrid.append(stat);
                    });
                }
            });
        });
    </script>
</body>
</html>


Please note that you need to replace `api/stats.php` with the actual URL of your API endpoint that returns the stats data. Also, you need to create the API endpoint to fetch the stats data.

You also need to create the following files:

- `login.php`: The login page for the application.
- `logout.php`: The logout page for the application.
- `clients.php`: The page for managing clients.
- `services.php`: The page for managing services.
- `technicians.php`: The page for managing technicians.
- `service-requests.php`: The page for managing service requests.
- `api/stats.php`: The API endpoint for fetching stats data.

You also need to create the database tables and the necessary PHP code to interact with the database.

Please note that this is just a basic example and you may need to modify it to fit your specific requirements.