<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Eval Sanggar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            display: flex;
        }

        .sidebar {
            width: 250px;
            position: fixed;
            height: 100vh;
            background-color: black;
            padding-top: 20px;
            color: white;
        }

        .content {
            margin-left: 260px; /* Sesuaikan dengan sidebar */
            
            width: 100%;
        }

        .nav-link:hover {
            color: gold !important;
            background-color: rgb(0, 0, 0) !important;
        }

        .dropdown-item:hover {
            color: gold !important;
            background-color: rgb(0, 0, 0) !important;
        }
    </style>
</head>

<body>

    

    <div class="content">
        @include('layout_admin.navbar')
        <div class="container-fluid mt-4">
            @include('layout_admin.tabeldashboard')
        </div>
</div>
<div class="sidebar">
        @include('layout_admin.sidebar')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
