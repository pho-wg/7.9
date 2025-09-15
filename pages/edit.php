<div class="edit">
    <?php 
    $id = $_GET['id'] ?? 0;
    $student = [];
    if(file_exists('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt')){
        $lines = file('C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        for($i= 0; $i< count($lines); $i+=5){
            if(isset($lines[$i])){
                $student[] = [
                    'name' => $lines[$i],
                    'bday' => $lines[$i+1] ?? '',
                    'address' => $lines[$i+2] ?? '',
                    'image' => $lines[$i+3] ?? 'images/default.jpg',
                    'class' => $lines[$i+4] ?? ''
                ];
            }
        }
    }

    if(isset($student[$id])){
        $s = $student[$id];

    if(isset($_POST['btnluu'])){
        $new_name = $_POST['txtname'];
        $new_bday = $_POST['bday'];
        $new_address = $_POST['txtaddress'];
        $new_class = $_POST['txtclass'];

        if (!empty($_FILES['anh']['name'])) {
            $new_image = $_FILES['anh']['name'];
            move_uploaded_file($_FILES['anh']['tmp_name'], "uploads/" .$new_image);
        }else {
            $new_image = $s['image'];
        }

        $index = $id * 5;
        $lines[$index] = $new_name;
        $lines[$index + 1] = $new_bday;
        $lines[$index + 2] = $new_address;
        $lines[$index + 3] = $new_image;
        $lines[$index + 4] = $new_class;

        file_put_contents("C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt", implode("\n", $lines). "\n");
        echo "<p style= 'color:green'>Cap nhat thanh cong! </p>";

        $s = [
            'name' => $new_name,
            'bday' => $new_bday,
            'address' => $new_address,
            'image' => $new_image,
            'class' => $new_class
        ];
    }
    ?>

    <form method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Full name: </td>
                <td><input type="text" name="txtname" id="txtname" value="<?php echo $s['name']; ?>"></td>
            </tr>
            <tr>
                <td>Birthday: </td>
                <td><input type="date" name="bday" id="bday" value="<?php echo $s['bday']; ?>"></td>
            </tr>
            <tr>
                <td>Address: </td>
                <td><input type="text" name="txtaddress" id="txtaddress" value="<?php echo $s['address']; ?>"></td>
            </tr>
            <tr>
                <td>Image: </td>
                <td>
                    <img src="uploads/<?php echo $s['image']; ?>" width="80px"><br>
                    <input type="file" name="anh" id="anh">
                </td>
            </tr>
            <tr>
                <td>Class: </td>
                <td><input type="text" name="txtclass" id="txtclass" value="<?php echo $s['class']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btnluu" value="luu">
                    <a href="index.php?page=list">Huy</a>
                </td>
            </tr>
        </table>
    </form>

    <?php 
    }else {
        echo "<p>khong tim thay sinh vien! </p>";
    }
    ?>
</div>


