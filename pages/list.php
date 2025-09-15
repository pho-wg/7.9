<div class="danhsach">
    <?php 
    echo ("<table width='450px' height= '100%' border=1 cellpaddin='8' cellspacing='0' align='center' style='text-align:center;'>
            <tr><td>STT</td><td>ten</td><td>Ngay sinh</td>
            <td>Dia chi</td><td>Anh</td><td>lop</td>
            <td>Thao tac</td></tr>
    ");

    $fstudent = fopen("C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt", "r");
    $num = 1;
    while(!feof($fstudent)){
        echo ("
            <tr>
                <td>".$num."</td>
                <td>".fgets($fstudent)."</td>
                <td>".fgets($fstudent)."</td>
                <td>".fgets($fstudent)."</td>
                <td><img src='uploads/".trim(fgets($fstudent))."' width='80' height='80'></td>
                <td>".fgets($fstudent)."</td>
                <td><a href='index.php?page=detail&id=".($num-1)."'>Detail</a></td> |
                <td><a href='index.php?page=edit&id=".($num-1)."'>Edit</a></td> |
                <td><a href='index.php?page=delete&id=".($num-1)."' onclick='return confirm(\"xoa sinh vien nay?\")'>Delete</a></td>
            </tr>
        ");
        $num++;
    }
    fclose($fstudent);
    echo ("</table>");
    ?>
</div>