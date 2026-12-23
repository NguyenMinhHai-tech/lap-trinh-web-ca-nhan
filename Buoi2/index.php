<?php
// 1. Hàm tính điểm tổng kết học phần
function tinhDiemTongKet($a11, $a12, $a2) {
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

// 2. Hàm phân loại kết quả của sinh viên
function phanLoaiSinhVien($diemTK) {
    if ($diemTK >= 8) {
        return "Giỏi";
    } elseif ($diemTK >= 6.5) {
        return "Khá";
    } elseif ($diemTK >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

// 3. Tạo mảng gồm 5 sinh viên
$danhSachSV = [
    ["name" => "Nguyễn Minh Hải", "class" => "CNTT2025_N1", "A11" => 8.5, "A12" => 8.0, "A2" => 9.0],
    ["name" => "Trần Văn Vượng", "class" => "CNTT2025_N1", "A11" => 7.0, "A12" => 6.5, "A2" => 7.5],
    ["name" => "Lê Thành Trung", "class" => "CNTT2025_N1", "A11" => 5.5, "A12" => 6.0, "A2" => 5.0],
    ["name" => "Phạm Thu Hiền", "class" => "CNTT2025_N1", "A11" => 8.0, "A12" => 7.5, "A2" => 8.5],
    ["name" => "Đỗ Hoàng Nam", "class" => "CNTT2025_N1", "A11" => 4.0, "A12" => 4.5, "A2" => 4.5]
];

// Xử lý dữ liệu form cho Yêu cầu 2
$errors = [];
$ketQuaForm = null;
$inputName = $inputClass = $inputA11 = $inputA12 = $inputA2 = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputName = trim($_POST["name"] ?? "");
    $inputClass = trim($_POST["class"] ?? "");
    $inputA11 = $_POST["a11"] ?? "";
    $inputA12 = $_POST["a12"] ?? "";
    $inputA2 = $_POST["a2"] ?? "";

    // Validate dữ liệu
    if (empty($inputName)) {
        $errors[] = "Vui lòng nhập họ tên sinh viên.";
    }
    if (empty($inputClass)) {
        $errors[] = "Vui lòng nhập lớp.";
    }

    // Kiểm tra các đầu điểm từ 0 đến 10
    $diemFields = ["A11" => $inputA11, "A12" => $inputA12, "A2" => $inputA2];
    foreach ($diemFields as $tenDiem => $giaTri) {
        if ($giaTri === "" || !is_numeric($giaTri) || $giaTri < 0 || $giaTri > 10) {
            $errors[] = "Điểm $tenDiem phải là số trong khoảng từ 0 đến 10.";
        }
    }

    // Nếu không có lỗi thì tính toán kết quả
    if (empty($errors)) {
        $a11Val = (float)$inputA11;
        $a12Val = (float)$inputA12;
        $a2Val = (float)$inputA2;

        $tongKet = tinhDiemTongKet($a11Val, $a12Val, $a2Val);
        $xepLoai = phanLoaiSinhVien($tongKet);

        $ketQuaForm = [
            "name" => htmlspecialchars($inputName),
            "class" => htmlspecialchars($inputClass),
            "tongKet" => $tongKet,
            "xepLoai" => $xepLoai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập PHP cơ bản - B2</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.6; }
        h2 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        .form-box { max-width: 450px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background: #fafafa; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 18px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: #d9534f; background: #f2dede; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .result { color: #155724; background: #d4edda; padding: 12px; border-radius: 4px; margin-top: 15px; }
    </style>
</head>
<body>

    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($danhSachSV as $index => $sv): 
                $diemTK = tinhDiemTongKet($sv["A11"], $sv["A12"], $sv["A2"]);
                $phanLoai = phanLoaiSinhVien($diemTK);
            ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td style="text-align: left;"><?= htmlspecialchars($sv["name"]) ?></td>
                <td><?= htmlspecialchars($sv["class"]) ?></td>
                <td><?= $sv["A11"] ?></td>
                <td><?= $sv["A12"] ?></td>
                <td><?= $sv["A2"] ?></td>
                <td><strong><?= $diemTK ?></strong></td>
                <td><?= $phanLoai ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <div class="form-box">
        <?php if (!empty($errors)): ?>
            <div class="error">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>
            <div class="form-group">
                <label for="name">Họ tên sinh viên:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($inputName) ?>" placeholder="Ví dụ: Nguyễn Văn A">
            </div>
            <div class="form-group">
                <label for="class">Lớp:</label>
                <input type="text" id="class" name="class" value="<?= htmlspecialchars($inputClass) ?>" placeholder="Ví dụ: CNTT2025_N1">
            </div>
            <div class="form-group">
                <label for="a11">Điểm A11 (30%):</label>
                <input type="number" step="0.1" id="a11" name="a11" value="<?= htmlspecialchars($inputA11) ?>" placeholder="0 - 10">
            </div>
            <div class="form-group">
                <label for="a12">Điểm A12 (30%):</label>
                <input type="number" step="0.1" id="a12" name="a12" value="<?= htmlspecialchars($inputA12) ?>" placeholder="0 - 10">
            </div>
            <div class="form-group">
                <label for="a2">Điểm A2 (40%):</label>
                <input type="number" step="0.1" id="a2" name="a2" value="<?= htmlspecialchars($inputA2) ?>" placeholder="0 - 10">
            </div>
            <button type="submit">Tính điểm &amp; Phân loại</button>
        </form>

        <?php if ($ketQuaForm): ?>
            <div class="result">
                <strong>Kết quả sinh viên vừa nhập:</strong><br>
                - Tên: <?= $ketQuaForm["name"] ?><br>
                - Lớp: <?= $ketQuaForm["class"] ?><br>
                - Điểm tổng kết: <strong><?= $ketQuaForm["tongKet"] ?></strong><br>
                - Phân loại: <strong><?= $ketQuaForm["xepLoai"] ?></strong>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
