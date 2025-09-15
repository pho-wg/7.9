<?php
$id = $_GET['id'] ?? 0;
$students = [];

// Đọc dữ liệu
if (file_exists('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt')) {
    $lines = file('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    for ($i = 0; $i < count($lines); $i += 5) {
        if (isset($lines[$i])) {
            $students[] = [
                'name' => $lines[$i],
                'birthday' => $lines[$i+1] ?? '',
                'address' => $lines[$i+2] ?? '',
                'image' => $lines[$i+3] ?? 'images/default.jpg',
                'class' => $lines[$i+4] ?? ''
            ];
        }
    }
}

// Xóa sinh viên
if (isset($students[$id])) {
    unset($students[$id]);
    $students = array_values($students); // Reset indexes
    
    // Ghi lại file
    $content = '';
    foreach ($students as $s) {
        $content .= $s['name'] . "\n" . $s['birthday'] . "\n" . 
                   $s['address'] . "\n" . $s['image'] . "\n" . $s['class'] . "\n";
    }
    
    file_put_contents('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt', $content);
}

header('Location: index.php?page=list');
exit();
?>