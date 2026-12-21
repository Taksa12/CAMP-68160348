<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop HTML Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background: #e9eef3;
            color: #1f2933;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
            background: #fff;
            padding: 32px;
            border-radius: 10px;
            border-top: 5px solid #1d5c8f;
            box-shadow: 0 6px 20px rgba(31, 41, 51, 0.12);
        }

        h1 {
            font-size: 24px;
            text-align: center;
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border: 1px solid #c5ced8;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: 2px solid #1d5c8f;
            border-color: transparent;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1d5c8f;
            color: #fff;
            border: none;
            border-radius: 6px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #164a73;
        }
    </style>
</head>
<body>

    <div class="form-box">
        <h1>ฟอร์มติดต่อ</h1>

        <form action="" method="GET">
            <label for="name">ชื่อ-นามสกุล</label>
            <input type="text" id="name" name="name" required>

            <label for="email">อีเมล</label>
            <input type="email" id="email" name="email" required>

            <label for="message">ข้อความ</label>
            <textarea id="message" name="message" rows="4"></textarea>

            <button type="submit">ส่งข้อมูล</button>
        </form>
    </div>

</body>
</html>
