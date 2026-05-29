<?php
header('Content-Type: text/html; charset=utf-8');

echo "<h2 style='color: #06b6d4; font-family: sans-serif;'>Hệ thống khởi tạo cấu trúc tự động (Code Contest v1.0)</h2>";
echo "<pre style='background: #1e293b; color: #f8fafc; padding: 15px; border-radius: 8px; font-family: monospace;'>";

// 1. Danh sách các thư mục cần tạo
$directories = [
    'admin',
    'candidate',
    'core',
    'data',
    'contests',
    'contests/CNT01',
    'contests/CNT01/De',
    'contests/CNT01/Test',
    'contests/CNT01/Test/SUM',
    'contests/CNT01/Test/ARRAY',
    'contests/CNT01/Test_an',
    'contests/CNT01/Test_an/SUM',
    'contests/CNT01/Code',
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
        echo "[SUCCESS] Đã tạo thư mục: $dir\n";
    } else {
        echo "[INFO] Thư mục đã tồn tại: $dir\n";
    }
}

// 2. Khởi tạo file data/config.json mẫu
$config_file = 'data/config.json';
if (!file_exists($config_file)) {
    $config_data = [
        "current_contest" => "CNT01",
        "start_time" => date("Y-m-d H:i:s"), // Lấy thời gian hiện tại làm mốc
        "duration" => 180,
        "max_submit" => 10,
        "penalty" => 5,
        "rank_view" => "all"
    ];
    file_put_contents($config_file, json_encode($config_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "[SUCCESS] Đã tạo file cấu hình mẫu: $config_file\n";
}

// 3. Khởi tạo file data/users.csv mẫu (Mật khẩu mặc định là: 123456)
$csv_file = 'data/users.csv';
if (!file_exists($csv_file)) {
    $csv_content = "username,password,fullname,role\n";
    $csv_content .= "admin," . md5('123456') . ",Giáo Viên Quản Trị,admin\n";
    $csv_content .= "hs01," . md5('123456') . ",Nguyễn Văn An,student\n";
    $csv_content .= "hs02," . md5('123456') . ",Trần Thị Bình,student\n";
    
    file_put_contents($csv_file, $csv_content);
    echo "[SUCCESS] Đã tạo file tài khoản mẫu: $csv_file\n";
}

// 4. Khởi tạo file log test mẫu để test tính năng đọc log sau này
$sample_log = 'contests/CNT01/Code/hs01.SUM.log';
if (!file_exists($sample_log)) {
    $log_content = "⏰ Thời gian chấm: " . date("H:i:s d/m/Y") . "\n";
    $log_content .= "🧑‍💻 Thí sinh: hs01\n";
    $log_content .= "📄 Bài làm: SUM\n";
    $log_content .= "--------------------------------------------------\n";
    $log_content .= "Test 1: Đúng (0.1s) [1.00 điểm]\n";
    $log_content .= "Test 2: Đúng (0.1s) [1.00 điểm]\n";
    $log_content .= "Test 3: Sai số kết quả (0.1s) [0.00 điểm]\n";
    $log_content .= "--------------------------------------------------\n";
    $log_content .= "Tổng điểm: 2.00\n";
    
    file_put_contents($sample_log, $log_content);
    echo "[SUCCESS] Đã tạo file log chấm mẫu: $sample_log\n";
}

echo "\n========================================================\n";
echo "🎉 QUÁ TRÌNH KHỞI TẠO HOÀN TẤT! Hệ thống đã sẵn sàng.\n";
echo "Lưu ý: Hãy xóa hoặc đổi tên file 'init_system.php' này sau khi chạy xong để bảo mật.\n";
echo "</pre>";
?>