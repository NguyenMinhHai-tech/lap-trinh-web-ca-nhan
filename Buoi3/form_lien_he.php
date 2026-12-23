<?php
// Hàm mã hóa HTML an toàn để tránh XSS
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Khởi tạo các biến lưu dữ liệu cũ và mảng lỗi
$hoten = $email = $chude = $noidung = '';
$allowedTopics = ['Hỗ trợ kỹ thuật', 'Góp ý dịch vụ', 'Hợp tác', 'Khác'];
$errors = [];
$success = '';
$uploadedImagePath = '';

// Tạo thư mục uploads nếu chưa tồn tại
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Xử lý khi người dùng bấm nút Gửi liên hệ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoten = trim($_POST['hoten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $chude = trim($_POST['chude'] ?? '');
    $noidung = trim($_POST['noidung'] ?? '');

    // 1. Kiểm tra Họ tên không rỗng
    if (empty($hoten)) {
        $errors['hoten'] = 'Vui lòng nhập họ tên.';
    }

    // 2. Kiểm tra Email đúng định dạng
    if (empty($email)) {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    // 3. Kiểm tra Chủ đề có nằm trong danh sách cho phép không (chống sửa value qua F12)
    if (!in_array($chude, $allowedTopics, true)) {
        $errors['chude'] = 'Chủ đề không hợp lệ.';
    }

    // 4. Kiểm tra Nội dung (từ 10 đến 500 ký tự)
    $doDaiNoiDung = mb_strlen($noidung, 'UTF-8');
    if ($doDaiNoiDung < 10 || $doDaiNoiDung > 500) {
        $errors['noidung'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    // 5. Kiểm tra Upload ảnh đại diện (Đã chọn, Đuôi file, MIME thật, Dung lượng <= 2MB)
    $fileExt = '';
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['avatar'] = 'Vui lòng chọn ảnh đại diện.';
    } else {
        $file = $_FILES['avatar'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['avatar'] = 'Có lỗi xảy ra khi tải ảnh lên.';
        } else {
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $maxSize = 2 * 1024 * 1024;

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!in_array($fileExt, $allowedExts, true) || !in_array($mime, $allowedMimes, true)) {
                $errors['avatar'] = 'Chỉ chấp nhận file ảnh hợp lệ có định dạng JPG, JPEG, PNG hoặc GIF.';
            } elseif ($file['size'] > $maxSize) {
                $errors['avatar'] = 'Dung lượng ảnh không được vượt quá 2MB.';
            }
        }
    }

    // Nếu không có lỗi nào -> Lưu file với tên ngẫu nhiên & hiển thị thông báo thành công
    if (empty($errors)) {
        $newFileName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $fileExt;
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $uploadedImagePath = $targetPath;
            $success = 'Gửi liên hệ thành công! Cảm ơn bạn đã phản hồi.';
            // Xóa dữ liệu form sau khi gửi thành công
            $hoten = $email = $chude = $noidung = '';
        } else {
            $errors['avatar'] = 'Không thể lưu file ảnh vào máy chủ.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Liên Hệ</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .form-container {
            background: #fff;
            width: 100%;
            max-width: 480px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .form-container h2 {
            text-align: center;
            color: #164e78;
            margin: 0 0 8px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 6px;
            color: #222;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }
        textarea {
            resize: vertical;
            min-height: 110px;
        }
        .input-error {
            border-color: #dc2626 !important;
        }
        .error-text {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        .btn-submit {
            width: 100%;
            background-color: #1261a0;
            color: white;
            border: none;
            padding: 12px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-submit:hover {
            background-color: #0e4d80;
        }
        .success-box {
            background-color: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 14px;
        }
        .preview-img {
            max-width: 100px;
            border-radius: 6px;
            margin-top: 10px;
            border: 1px solid #d1d5db;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Liên hệ</h2>
    <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if (!empty($success)): ?>
        <div class="success-box">
            <strong><?php echo e($success); ?></strong>
            <?php if (!empty($uploadedImagePath)): ?>
                <br>
                <img src="<?php echo e($uploadedImagePath); ?>" alt="Ảnh đại diện" class="preview-img">
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" novalidate>
        <!-- Họ tên -->
        <div class="form-group">
            <label for="hoten">Họ tên</label>
            <input type="text" id="hoten" name="hoten"
                   value="<?php echo e($hoten); ?>"
                   placeholder="Nhập họ tên..."
                   class="<?php echo isset($errors['hoten']) ? 'input-error' : ''; ?>">
            <?php if (isset($errors['hoten'])): ?>
                <span class="error-text"><?php echo e($errors['hoten']); ?></span>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?php echo e($email); ?>"
                   placeholder="example@edu.vn"
                   class="<?php echo isset($errors['email']) ? 'input-error' : ''; ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="error-text"><?php echo e($errors['email']); ?></span>
            <?php endif; ?>
        </div>

        <!-- Chủ đề -->
        <div class="form-group">
            <label for="chude">Chủ đề</label>
            <select id="chude" name="chude" class="<?php echo isset($errors['chude']) ? 'input-error' : ''; ?>">
                <?php foreach ($allowedTopics as $topic): ?>
                    <option value="<?php echo e($topic); ?>" <?php echo ($chude === $topic) ? 'selected' : ''; ?>>
                        <?php echo e($topic); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['chude'])): ?>
                <span class="error-text"><?php echo e($errors['chude']); ?></span>
            <?php endif; ?>
        </div>

        <!-- Upload ảnh đại diện -->
        <div class="form-group">
            <label for="avatar">Ảnh đại diện (JPG, PNG, GIF - tối đa 2MB)</label>
            <input type="file" id="avatar" name="avatar"
                   accept=".jpg,.jpeg,.png,.gif"
                   class="<?php echo isset($errors['avatar']) ? 'input-error' : ''; ?>">
            <?php if (isset($errors['avatar'])): ?>
                <span class="error-text"><?php echo e($errors['avatar']); ?></span>
            <?php endif; ?>
        </div>

        <!-- Nội dung -->
        <div class="form-group">
            <label for="noidung">Nội dung</label>
            <textarea id="noidung" name="noidung"
                      placeholder="Nhập nội dung liên hệ..."
                      class="<?php echo isset($errors['noidung']) ? 'input-error' : ''; ?>"><?php echo e($noidung); ?></textarea>
            <?php if (isset($errors['noidung'])): ?>
                <span class="error-text"><?php echo e($errors['noidung']); ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-submit">Gửi liên hệ</button>
    </form>
</div>

</body>
</html>
