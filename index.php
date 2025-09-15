<?php
    //index.php
    $page=$_GET['page']??'home';
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Login</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <?php include "/xampp/htdocs/th3.5-16/web11-file-qlsv/pages/menu.php"; ?>
            <div class="main">
                <div class="center">
                    <?php
                    $page=$_GET['page']??'home';
                    switch($page){
                        case "add":
                            include "/xampp/htdocs/th3.5-16/web11-file-qlsv/pages/add.php";
                            break;
                        case "list":
                            include "/xampp/htdocs/th3.5-16/web11-file-qlsv/pages/list.php";
                            break;
                        case "edit":
                            include "/xampp/htdocs/th3.5-16/web11-file-qlsv/pages/edit.php";
                            break;
                        case "detail":
                            include "/xampp/htdocs/th3.5-16/web11-file-qlsv/pages/detail.php";
                            break;
                        case "delete":
                            include "/xampp/htdocs/th3.5-16/web11-file-qlsv/pages/delete.php";
                            break;
                        case "home":
                        default:
                            include "/xampp/htdocs/th3.5-16/web7-session/pages/home.php";
                            break;
                    }
                    ?>
                </div>
            </div>
        </div>
    </body>
</html>
