<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>Task Manager</title>


    <style>
        * {
            box-sizing: border-box;
        }


        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
            color: #333;
        }


        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }


        h1 {
            color: #1f2937;
        }


        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }


        textarea {
            min-height: 80px;
        }


        button {
            cursor: pointer;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
        }


        .btn-primary {
            background: #2563eb;
            color: white;
        }


        .btn-danger {
            background: #dc2626;
            color: white;
        }


        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }


        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }


        th {
            background: #f3f4f6;
        }


        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
        }


        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }


        .badge-in_progress {
            background: #dbeafe;
            color: #1e40af;
        }


        .badge-completed {
            background: #dcfce7;
            color: #166534;
        }


        .actions {
            display: flex;
            gap: 5px;
        }


        .empty-state {
            text-align: center;
            padding: 20px;
        }


        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 1000;
        }


        .modal-content {
            background: white;
            width: 450px;
            max-width: 100%;
            border-radius: 10px;
            padding: 20px;
        }


        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }


        .modal-close {
            background: #e5e7eb;
            font-size: 20px;
        }


        .modal-body {
            margin-top: 15px;
        }


        hr {
            margin: 25px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
    </style>
</head>


<body>


    <div class="container">


        @yield('content')


    </div>


    @stack('scripts')


</body>
</html>