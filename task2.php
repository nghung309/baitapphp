<?php
// Số mục trên mỗi trang
$itemsPerPage = 10;

// Lấy trang hiện tại từ URL (mặc định là 1 nếu không có)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Đảm bảo trang không nhỏ hơn 1

// Tính tổng số mục (100 mục)
$totalItems = 100;

// Tính tổng số trang
$totalPages = ceil($totalItems / $itemsPerPage);

// Đảm bảo trang không vượt quá tổng số trang
$page = min($page, $totalPages);

// Tính vị trí bắt đầu và kết thúc của dữ liệu
$start = ($page - 1) * $itemsPerPage;
$end = min($start + $itemsPerPage, $totalItems);

// Tạo dữ liệu động
$data = [];
for ($i = 1; $i <= $totalItems; $i++) {
    $data[] = [
        'stt' => $i,
        'ten_sach' => "Tensach{$i}",
        'noi_dung_sach' => "Noidung{$i}"
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài tập 2: Viết PHP hiển thị thông tin</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 5px;
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            text-decoration: none;
            border-radius: 20px;
            transition:  0.3s ease, transform 0.2s ease;
        }
        .pagination a:hover {
            background: linear-gradient(45deg, #2980b9, #1f6391);
            transform: scale(1.05);
        }
        .pagination .active {
            background: #2ecc71;
        }
        .note {
            font-size: 1.1em;
            color: #34495e;
            line-height: 1.6;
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
            th, td {
                padding: 8px;
                font-size: 0.9em;
            }
            .pagination a {
                padding: 6px 10px;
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
        <h1>Bài tập 2: Viết PHP hiển thị thông tin</h1>
        <table>
            <tr>
                <th>STT</th>
                <th>Tên sách</th>
                <th>Nơi đăng sách</th>
            </tr>
            <?php for ($i = $start; $i < $end; $i++): ?>
            <tr>
                <td><?php echo htmlspecialchars($data[$i]['stt']); ?></td>
                <td><?php echo htmlspecialchars($data[$i]['ten_sach']); ?></td>
                <td><?php echo htmlspecialchars($data[$i]['noi_dung_sach']); ?></td>
            </tr>
            <?php endfor; ?>
        </table>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <p class="note">
            <strong>Ghi chú:</strong> Xử lý dữ liệu hiển thị trong vòng 10 dòng, có các cột này được hiển thị trên giao diện.
        </p>
        <a href="index.html" class="back-button">Quay lại</a>
    </div>
</body>
</html>
</html>