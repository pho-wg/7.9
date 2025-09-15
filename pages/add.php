<div class="add">
    <form method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td colspan="2" align="center">Them sinh vien moi</td>
            </tr>
            <tr>
                <td>Full name: </td>
                <td>
                    <label><input type="text" id="txtname" name="txtname"></label>
                </td>
            </tr>
            <tr> 
                <td>Birthday: </td>
                <td>
                    <label><input type="date" name="bday" id="bday"></label>
                </td>
            </tr>
            <tr>
                <td>Address: </td>
                <td>
                    <label><input type="text" name="txtaddress" id="txtaddress"></label>
                </td>
            </tr>
            <tr>
                <td>Image: </td>
                <td>
                    <label><input type="file" name="anh" id="anh"></label>
                </td>
            </tr>
            <tr>
                <td>Class: </td>
                <td>
                    <label><input type="text" name="txtclass" id="txtclass"></label>
                </td>
            </tr>
            <tr>
                <td align="right"><input type="reset" value="reset"></td>
                <td><input type="submit" name="btnluu" id="btnluu" value="Luu"></td>
            </tr>
        </table>

        <?php 
        if(isset($_POST['btnluu'])){
            $name = $_POST['txtname'];
            $bday = $_POST['bday'];
            $address = $_POST['txtaddress'];
            $class = $_POST['txtclass'];

            $image = $_FILES['anh']['name'];
            $tmpName = $_FILES['anh']['tmp_name'];
            move_uploaded_file($tmpName, __DIR__ . "/../uploads/" . $image);
            
            $file = fopen("C:\\xampp\\htdocs\\th3.5-16\\web11-file-qlsv\\data\\student.txt", "a+");
            fwrite($file, $name. "\n");
            fwrite($file, $bday. "\n");
            fwrite($file, $address. "\n");
            fwrite($file, $image. "\n");
            fwrite($file, $class. "\n");
            
            fclose($file);
        }
        ?>
    </form>
</div>