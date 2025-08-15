<?php
// Khởi tạo biến kết quả và lỗi
$mathResult = '';
$mathError = '';
$checkResult = '';
$checkError = '';

// Xử lý form phép tính số học
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['math_operation'])) {
    $num1 = isset($_POST['num1']) ? floatval($_POST['num1']) : 0;
    $num2 = isset($_POST['num2']) ? floatval($_POST['num2']) : 0;
    $operation = $_POST['math_operation'];

    switch ($operation) {
        case 'add':
            $mathResult = $num1 + $num2;
            break;
        case 'subtract':
            $mathResult = $num1 - $num2;
            break;
        case 'multiply':
            $mathResult = $num1 * $num2;
            break;
        case 'divide':
            if ($num2 == 0) {
                $mathError = "Không thể chia cho 0!";
            } else {
                $mathResult = $num1 / $num2;
            }
            break;
        default:
            $mathError = "Vui lòng chọn phép tính!";
    }
}

// Xử lý form kiểm tra số
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check_operation'])) {
    $checkNum = isset($_POST['check_num']) ? floatval($_POST['check_num']) : 0;
    $checkType = $_POST['check_operation'];

    switch ($checkType) {
        case 'isPrime':
            $checkResult = isPrime($checkNum) ? "Là số nguyên tố" : "Không phải số nguyên tố";
            break;
        case 'isEven':
            $checkResult = isEven($checkNum) ? "Là số chẵn" : "Là số lẻ";
            break;
        default:
            $checkError = "Vui lòng chọn kiểm tra!";
    }
}

// Hàm kiểm tra số nguyên tố
function isPrime($number) {
    if ($number < 2) return false;
    for ($i = 2; $i <= sqrt($number); $i++) {
        if ($number % $i == 0) return false;
    }
    return true;
}

// Hàm kiểm tra số chẵn
function isEven($number) {
    return $number % 2 == 0;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài tập 3: Máy tính PHP</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #74ebd5, #acb6e5);
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        h1 {
            color: #1a3c5e;
            font-size: 2em;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #2980b9;
            font-size: 1.5em;
            margin-bottom: 10px;
        }
        .calculator label {
            font-size: 1.1em;
            color: #34495e;
            margin-right: 10px;
        }
        .calculator input[type="number"] {
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100px;
        }
        .calculator select {
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 200px;
        }
        .calculator button {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            margin-top: 10px;
        }
        .calculator button:hover {
            background: linear-gradient(45deg, #2980b9, #1f6391);
            transform: scale(1.05);
        }
        .result {
            margin-top: 20px;
            font-size: 1.2em;
            color: #27ae60;
            font-weight: bold;
        }
        .error {
            color: #e74c3c;
            margin-top: 10px;
        }
        .back-button {
            display: inline-block;
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .back-button:hover {
            background: linear-gradient(45deg, #2980b9, #1f6391);
            transform: scale(1.05);
        }
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }
            h1 {
                font-size: 1.5em;
            }
            .section h2 {
                font-size: 1.2em;
            }
            .calculator input[type="number"] {
                width: 80px;
            }
            .calculator select {
                width: 150px;
            }
            .calculator button {
                padding: 8px 16px;
                font-size: 0.9em;
            }
            .back-button {
                padding: 8px 16px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài tập 3: Máy tính PHP</h1>

        <!-- Phần phép tính số học -->
        <div class="section">
            <h2>Phép tính số học</h2>
            <form class="calculator" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label>Số 1:</label>
                <input type="number" name="num1" step="any" required><br>
                <label>Số 2:</label>
                <input type="number" name="num2" step="any" required><br>
                <label>Chọn phép tính:</label>
                <select name="math_operation">
                    <option value="">-- Chọn phép tính --</option>
                    <option value="add">Tổng</option>
                    <option value="subtract">Hiệu</option>
                    <option value="multiply">Tích</option>
                    <option value="divide">Thương</option>
                </select><br>
                <button type="submit">Tính toán</button>
            </form>
            <?php if ($mathResult !== '' || $mathError !== ''): ?>
                <div class="result">
                    <?php echo $mathError ? $mathError : "Kết quả: " . $mathResult; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Phần kiểm tra số -->
        <div class="section">
            <h2>Kiểm tra số</h2>
            <form class="calculator" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label>Số cần kiểm tra:</label>
                <input type="number" name="check_num" step="any" required><br>
                <label>Chọn kiểm tra:</label>
                <select name="check_operation">
                    <option value="">-- Chọn kiểm tra --</option>
                    <option value="isPrime">Kiểm tra số nguyên tố</option>
                    <option value="isEven">Kiểm tra số chẵn</option>
                </select><br>
                <button type="submit">Kiểm tra</button>
            </form>
            <?php if ($checkResult !== '' || $checkError !== ''): ?>
                <div class="result">
                    <?php echo $checkError ? $checkError : $checkResult; ?>
                </div>
            <?php endif; ?>
        </div>

        <a href="index.html" class="back-button">Quay lại</a>
    </div>
</body>
</html>