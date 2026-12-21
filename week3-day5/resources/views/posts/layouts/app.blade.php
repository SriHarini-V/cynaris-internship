
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRUD Application')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4efff;
            color: #302345;
        }

        .navbar {
            background: #ffffff;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #ddd3ee;
        }

        .navbar h2 {
            color: #7952a8;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #e3d9f0;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            border: none;
            border-radius: 7px;
            background: #8661b5;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #68448f;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #d8c8eb;
            border-radius: 7px;
        }

        label {
            font-weight: bold;
        }

        .danger {
            background: #dc6b83;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee5f7;
        }

        th {
            background: #f1eaff;
        }

        .error {
            color: #d33;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h2>Lavender CRUD</h2>
        <a href="{{ route('posts.index') }}" class="btn">Home</a>
    </nav>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
