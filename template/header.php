
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10 Web - PHP OOP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        header {
            background: #222;
            color: white;
            padding: 20px;
        }

        .layout {
            display: flex;
            min-height: 80vh;
        }

        nav {
            width: 220px;
            background: #333;
            padding: 20px;
        }

        nav a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
        }

        nav a:hover {
            background: #555;
        }

        main {
            flex: 1;
            padding: 25px;
            background: white;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        input, select, textarea {
            padding: 8px;
            margin: 5px 0;
            max-width: 100%;
        }

        button, .btn {
            padding: 8px 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        footer {
            background: #222;
            color: white;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <h2>Aplikasi Data Barang - Praktikum 10</h2>
</header>

<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>

    <main>
