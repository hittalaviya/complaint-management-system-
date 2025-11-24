<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint Form</title>

    <!-- Font Awesome CDN for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            top: 12px;
            left: 12px;
            color: #777;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #fafafa;
            font-size: 14px;
            transition: 0.3s border-color;
        }

        input:focus,
        textarea:focus {
            border-color: #007BFF;
            outline: none;
            background-color: #fff;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
            color: #666;
        }

        .footer a {
            color: #007BFF;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .back-button {
            display: inline-block;
            margin-top: 20px;
            background-color: #6c757d;
            color: #fff;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #5a6268;
        }

        @media screen and (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fa-solid fa-comment-dots"></i> Submit a Complaint</h2>
    <form action="submit_complaint.php" method="POST">
        <label for="name">Your Name</label>
        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="name" id="name" required>
        </div>

        <label for="email">Your Email (optional)</label>
        <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" id="email">
        </div>

        <label for="subject">Complaint Subject</label>
        <div class="input-group">
            <i class="fa-solid fa-tag"></i>
            <input type="text" name="subject" id="subject" required>
        </div>

        <label for="message">Complaint Details</label>
        <div class="input-group">
            <i class="fa-solid fa-message"></i>
            <textarea name="message" id="message" rows="5" required></textarea>
        </div>

        <input type="submit" value="Submit Complaint">
    </form>

    <div class="footer">
        <p><a href="view_complaints.php"><i class="fa-solid fa-list"></i> View All Complaints</a></p>
        <a href="javascript:history.back()" class="back-button"><i class="fa-solid fa-arrow-left"></i> Go Back</a>
    </div>
</div>

</body>
</html>
