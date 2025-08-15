<?php

// Hàm tìm giá trị lớn nhất trong mảng
function findMax($arr) {
    if (empty($arr)) {
        return null;
    }
    return max($arr);
}

// Hàm tìm giá trị nhỏ nhất trong mảng
function findMin($arr) {
    if (empty($arr)) {
        return null;
    }
    return min($arr);
}

// Hàm tính tổng các phần tử trong mảng
function sumArray($arr) {
    if (empty($arr)) {
        return 0;
    }
    return array_sum($arr);
}

// Hàm tính tích các phần tử trong mảng
function productArray($arr) {
    if (empty($arr)) {
        return 1;
    }
    return array_product($arr);
}

// Hàm kiểm tra xem một phần tử có thuộc mảng hay không
function checkElement($arr, $element) {
    return in_array($element, $arr, true); // Sử dụng strict mode
}

// Hàm sắp xếp mảng theo thứ tự tăng dần
function sortArray($arr) {
    $sortedArr = $arr;
    sort($sortedArr);
    return $sortedArr;
}

// Hàm kiểm tra và xử lý đầu vào mảng
function parseArrayInput($input) {
    if (empty($input)) {
        return ['error' => 'Vui lòng nhập mảng'];
    }
    $arr = array_filter(array_map('trim', explode(',', $input)));
    $numbers = [];
    foreach ($arr as $item) {
        if (!is_numeric($item) || !preg_match('/^-?\d+$/', $item)) {
            return ['error' => 'Mảng chỉ được chứa số nguyên'];
        }
        $numbers[] = (int)$item;
    }
    if (empty($numbers)) {
        return ['error' => 'Mảng không chứa phần tử hợp lệ'];
    }
    return ['numbers' => $numbers];
}

// Xử lý form nếu được submit
$inputArray = [];
$max = null;
$min = null;
$sum = null;
$product = null;
$hasElement = null;
$sorted = [];
$elementToCheck = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = trim($_POST['array_input'] ?? '');
    $elementToCheck = trim($_POST['element_check'] ?? '');

    // Kiểm tra phần tử cần tìm
    if (!is_numeric($elementToCheck) || !preg_match('/^-?\d+$/', $elementToCheck)) {
        $error = 'Phần tử cần kiểm tra phải là số nguyên';
    } else {
        $elementToCheck = (int)$elementToCheck;
        // Xử lý mảng đầu vào
        $result = parseArrayInput($input);
        if (isset($result['error'])) {
            $error = $result['error'];
        } else {
            $inputArray = $result['numbers'];
            $max = findMax($inputArray);
            $min = findMin($inputArray);
            $sum = sumArray($inputArray);
            $product = productArray($inputArray);
            $hasElement = checkElement($inputArray, $elementToCheck) ? 'Có' : 'Không';
            $sorted = sortArray($inputArray);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Xử Lý Mảng PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #007bff;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            background: #e9ecef;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .result p {
            margin: 5px 0;
            font-size: 16px;
        }
        .array-list {
            list-style: none;
            padding: 0;
        }
        .array-list li {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 5px 10px;
            margin: 5px;
            border-radius: 4px;
        }
        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .empty-message {
            color: #555;
            font-style: italic;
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
            transition: 0.3s ease, transform 0.2s ease;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Demo Các Hàm Xử Lý Mảng</h1>
        <form method="post">
            <label for="array_input">Nhập mảng (các số nguyên cách nhau bằng dấu phẩy):</label>
            <input type="text" id="array_input" name="array_input" value="<?php echo htmlspecialchars($input ?? ''); ?>" placeholder="Ví dụ: 1,2,3,4,5">
            
            <label for="element_check">Phần tử cần kiểm tra:</label>
            <input type="text" id="element_check" name="element_check" value="<?php echo htmlspecialchars($_POST['element_check'] ?? ''); ?>" placeholder="Ví dụ: 3">
            
            <button type="submit">Thực Hiện</button>
        </form>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif (!empty($inputArray)): ?>
            <div class="result">
                <p><strong>Mảng đầu vào:</strong></p>
                <ul class="array-list">
                    <?php foreach ($inputArray as $val): ?>
                        <li><?php echo htmlspecialchars($val); ?></li>
                    <?php endforeach; ?>
                </ul>
                
                <p><strong>Giá trị lớn nhất:</strong> <?php echo htmlspecialchars($max ?? 'Không xác định'); ?></p>
                <p><strong>Giá trị nhỏ nhất:</strong> <?php echo htmlspecialchars($min ?? 'Không xác định'); ?></p>
                <p><strong>Tổng các phần tử:</strong> <?php echo htmlspecialchars($sum); ?></p>
                <p><strong>Tích các phần tử:</strong> <?php echo htmlspecialchars($product); ?></p>
                <p><strong>Phần tử <?php echo htmlspecialchars($elementToCheck); ?> có thuộc mảng:</strong> <?php echo htmlspecialchars($hasElement); ?></p>
                
                <p><strong>Mảng sắp xếp tăng dần:</strong></p>
                <ul class="array-list">
                    <?php foreach ($sorted as $val): ?>
                        <li><?php echo htmlspecialchars($val); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="empty-message">Chưa có dữ liệu để hiển thị. Vui lòng nhập mảng và phần tử cần kiểm tra.</div>
        <?php endif; ?>
    </div>
       <a href="index.html" class="back-button">Quay lại</a>
</body>
</html>