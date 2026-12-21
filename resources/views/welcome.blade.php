<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
            max-width: 560px;
            background: #fff;
            padding: 32px;
            border-radius: 10px;
            border-top: 5px solid #1d5c8f;
            box-shadow: 0 6px 20px rgba(31, 41, 51, 0.12);
        }

        h1 { font-size: 26px; text-align: center; margin-bottom: 24px; }

        .row {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px;
        }

        .row > label, .title { font-weight: 600; }

        input[type="text"], input[type="date"], input[type="number"],
        select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #c5ced8;
            border-radius: 6px;
            font: inherit;
        }

        textarea { resize: vertical; }

        .choices { display: flex; flex-wrap: wrap; gap: 16px; }

        .consent { display: block; margin: 20px 0; }

        .buttons { display: flex; justify-content: space-between; }

        button {
            padding: 10px 32px;
            border: 1px solid #1d5c8f;
            border-radius: 6px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        button[type="reset"] { background: #fff; color: #1d5c8f; }
        button[type="submit"] { background: #1d5c8f; color: #fff; }

        @media (max-width: 480px) {
            .row { grid-template-columns: 1fr; gap: 4px; }
        }
    </style>
</head>
<body>

    <div class="form-box">
        <h1>Workshop #HTML - FORM</h1>

        <form action="" method="GET">
            <div class="row">
                <label for="firstname">ชื่อ</label>
                <input type="text" id="firstname" name="firstname">
            </div>

            <div class="row">
                <label for="lastname">สกุล</label>
                <input type="text" id="lastname" name="lastname">
            </div>

            <div class="row">
                <label for="birthdate">วัน/เดือน/ปีเกิด</label>
                <input type="date" id="birthdate" name="birthdate">
            </div>

            <div class="row">
                <label for="age">อายุ</label>
                <input type="number" id="age" name="age" min="0">
            </div>

            <div class="row">
                <span class="title">เพศ</span>
                <div class="choices">
                    <label><input type="radio" name="gender" value="male"> ชาย</label>
                    <label><input type="radio" name="gender" value="female"> หญิง</label>
                </div>
            </div>

            <div class="row">
                <label for="photo">รูป</label>
                <input type="file" id="photo" name="photo" accept="image/*">
            </div>

            <div class="row">
                <label for="address">ที่อยู่</label>
                <textarea id="address" name="address" rows="5"></textarea>
            </div>

            <div class="row">
                <label for="color">สีที่ชอบ</label>
                <select id="color" name="color">
                    <option value="red">สีแดง</option>
                    <option value="green">สีเขียว</option>
                    <option value="blue">สีน้ำเงิน</option>
                </select>
            </div>

            <div class="row">
                <span class="title">แนวเพลงที่ชอบ</span>
                <div class="choices">
                    <label><input type="radio" name="music" value="life"> เพื่อชีวิต</label>
                    <label><input type="radio" name="music" value="country"> ลูกทุ่ง</label>
                    <label><input type="radio" name="music" value="other"> อื่นๆ</label>
                </div>
            </div>

            <label class="consent">
                <input type="checkbox" name="consent"> ยินยอมให้เก็บข้อมูล
            </label>

            <div class="buttons">
                <button type="reset">Reset</button>
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>

</body>
</html>
