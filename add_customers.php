<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Customer</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #e8f5e9, #f1f8f3);
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #198754;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #444;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #198754;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button,
        a {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        button {
            background: #198754;
            color: white;
        }

        button:hover {
            background: #146c43;
        }

        .back {
            background: #6c757d;
            color: white;
        }

        @media(max-width:600px) {
            .buttons {
                flex-direction: column;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <div class="card">

        <h1>👤 Add Customer</h1>

        <form method="POST">

            <label>Customer Name</label>

            <input type="text"
                   name="customer_name"
                   placeholder="Enter customer name"
                   required>

            <label>Contact Person</label>

            <input type="text"
                   name="contact_person"
                   placeholder="Enter contact person"
                   required>

            <label>Phone Number</label>

            <input type="tel"
                   name="phone"
                   placeholder="Enter phone number"
                   required>

            <label>Email</label>

            <input type="email"
                   name="email"
                   placeholder="Enter email address">

            <label>Address</label>

            <textarea name="address"
                      placeholder="Enter customer address"></textarea>

            <div class="buttons">

                <a href="customers.php" class="back">
                    Cancel
                </a>

                <button type="submit">
                    Save Customer
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>