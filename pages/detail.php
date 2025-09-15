<div class="detail">
    <?php 
    $id = $_GET['id'] ?? 0;
    $student = [];

    if(file_exists('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt')){
        $lines = file('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        for($i = 0; $i<count($lines); $i+=5){
            if(isset($lines[$i])){
                $student[] = [
                    'name' => $lines[$i],
                    'bday' => $lines[$i+1] ?? '',
                    'address' => $lines[$i+2] ?? '',
                    'image' => 'uploads/' . ($lines[$i+3] ?? '/default.jpg'),
                    'class' => $lines[$i+4] ?? ''
                ];
            }
        }
    }
    
    $student = $student[$id] ?? null;
    if(!$student){
        echo "student not found!";
        exit();
    }
    ?>

    <h2>Thong tin sinh vien</h2>
    <div style="display: flex; gap:20px;">
        <div>
            <img src="<?php echo $student['image']; ?>" width="200px" height="200px"  >
        </div>
        <div>
            <p><strong>Name: </strong><?php echo htmlspecialchars($student['name']); ?></p>
            <p><strong>Birthday: </strong><?php echo htmlspecialchars($student['bday']);  ?></p>
            <p><strong>Address: </strong><?php echo htmlspecialchars($student['address']); ?></p>
            <p><strong>Class: </strong><?php echo htmlspecialchars($student['class']); ?> </p>
        </div>
    </div>
    <br>
    <a href="index.php?page=list">Back to list</a>
</div>