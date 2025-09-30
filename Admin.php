<?php
include ("config.php") ;

// حذف المشروع
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = mysqli_query($con, "SELECT image FROM projects WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if($row && !empty($row['image']) && file_exists("images/".$row['image'])){
        unlink("images/".$row['image']); // حذف الصورة من السيرفر
    }
    mysqli_query($con, "DELETE FROM projects WHERE id=$id");
    echo "<div style='color:red; margin-bottom: 10px;'>تم حذف المشروع.</div>";
}

// عرض نموذج التعديل
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $res = mysqli_query($con, "SELECT * FROM projects WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if($row){
?>
<div class="section">
    <h1>تعديل مشروع</h1>
    <form method="post" action="" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
        <label>عنوان المشروع</label>
        <input type="text" name="edit_title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
        <label>وصف المشروع</label>
        <textarea name="edit_desc" rows="4" required><?php echo htmlspecialchars($row['description']); ?></textarea>
        <label>تغيير الصورة (اختياري)</label>
        <input type="file" name="edit_image" accept="image/*">
        <input type="submit" value="حفظ التعديل" name="update_project">
    </form>
    <div style="margin:10px 0;">
        <img src="images/<?php echo $row['image']; ?>" width="120" style="border-radius:6px;">
    </div>
</div>
<?php
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Font import inside CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css?family=Inter:400,600&display=swap');
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f4f7fa;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(60,60,120,.12);
            padding: 32px;
        }
        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #3466c2;
            margin-bottom: 14px;
            letter-spacing: 1px;
        }
        .section {
            margin-bottom: 40px;
        }
        form {
            margin-top: 10px;
        }
        input[type="file"], textarea {
            margin: 8px 0;
            width: 100%;
            padding: 12px;
            border: 1px solid #d2d4da;
            border-radius: 6px;
            font-size: 1rem;
            background: #f9fbfd;
        }
        input[type="submit"] {
            background: linear-gradient(90deg, #3466c2 0%, #5fb6d9 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 38px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background: linear-gradient(90deg, #27509e 0%, #347e97 100%);
        }
        .row {
            display: flex;
            gap: 28px;
        }
        .col {
            flex: 1;
            background: #f7f9fb;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(80,80,120,.06);
        }
        @media (max-width: 900px) {
            .row {
                flex-direction: column;
            }
        }
        label {
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="section">
    <h1>رفع صور السلايدر</h1>
    <form method="post" enctype="multipart/form-data" action="">
        <label for="slider_image">اختر صورة للسلايدر</label>
        <input type="file" name="slider_image" id="slider_image" accept="image/*" required>
        <input type="submit" name="upload_slider_image" value="رفع الصورة">
    </form>
    <?php
    if(isset($_POST['upload_slider_image'])){
        $slider_img = $_FILES['slider_image']['name'];
        $target_dir = "slider/";
        $target_file = $target_dir . basename($slider_img);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","png","gif");
        if($slider_img && in_array($imageFileType,$extensions_arr)){
            if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

            // اجلب عدد الصور الحالية في السلايدر
            $count = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) FROM slider_images"))[0];
            if ($count >= 3) {
                // اجلب أقدم صورة واحذفها من قاعدة البيانات والسيرفر
                $old = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM slider_images ORDER BY id ASC LIMIT 1"));
                if ($old && !empty($old['name']) && file_exists($target_dir.$old['name'])) {
                    unlink($target_dir.$old['name']);
                }
                mysqli_query($con, "DELETE FROM slider_images WHERE id=".$old['id']);
            }

            // أضف الصورة الجديدة
            move_uploaded_file($_FILES['slider_image']['tmp_name'], $target_file);
            $query = "INSERT INTO slider_images (name) VALUES ('$slider_img')";
            mysqli_query($con, $query);
            echo "<div style='color:green;margin-top:10px;'>تم رفع الصورة للسلايدر.</div>";
        } else {
            echo "<div style='color:#c23a3a;margin-top:10px;'>صيغة الصورة غير مدعومة.</div>";
        }
    }
    ?>
</div>
<div class="container">

    <div class="section">
        <h1>Main area Image</h1>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF'];  ?>" enctype='multipart/form-data'>
            <label for="file">Upload image</label>
            <input type='file' name='file' id="file"/>
            <input type='submit' value='Save name' name='but_upload'>
        </form>
        <?php
        if(isset($_POST['but_upload'])){
            $name = $_FILES['file']['name'];
            $target_dir = "upload/";
            $target_file = $target_dir . basename($_FILES["file"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            $extensions_arr = array("jpg","jpeg","png","gif");
            if( in_array($imageFileType,$extensions_arr) ){
                if(move_uploaded_file($_FILES['file']['tmp_name'],$target_dir.$name)){
                    $query = "insert into images(name) values('".$name."')";
                    mysqli_query($con,$query);
                    echo "<div style='color:green; margin-top:10px;'>Image uploaded successfully.</div>";
                }
            } else {
                echo "<div style='color:#c23a3a; margin-top:10px;'>Invalid file type! Please upload an image.</div>";
            }
        }
        ?>
    </div>

    <div class="section">
        <h1>Main area Text</h1>
        <form action="<?php echo $_SERVER['PHP_SELF'] ;?>" method="POST">   
            <label for="msg1">Your Message</label>
            <textarea name="msg1" cols="30" rows="5" placeholder="Your Message!" id="msg1"></textarea>
            <input type="submit" name="send1" value="Send">
        </form>
        <?php
        if(isset($_POST['send1']))
        {
            $query = "insert into main_area_text(content) values('".$_POST['msg1']."')";
            mysqli_query($con,$query);
            echo "<div style='color:green; margin-top:10px;'>Text saved successfully.</div>";
        }
        ?>
    </div>

    <div class="row">
        <div class="col">
            <h1>Left side headlines</h1>
            <form action="<?php echo $_SERVER['PHP_SELF'] ;?>" method="POST">  
                <label for="msg2">Headline 1</label>
                <textarea name="msg2" cols="30" rows="3" placeholder="Your Message!" id="msg2"></textarea>
                <label for="msg3">Headline 2</label>
                <textarea name="msg3" cols="30" rows="3" placeholder="Your Message!" id="msg3"></textarea>
                <input type="submit" name="send2" value="Send">
            </form>
            <?php
            if(isset($_POST['send2']))
            {
                $query = "insert into leftside_text(content1,content2) values('".$_POST['msg2']."','".$_POST['msg3']."')";
                mysqli_query($con,$query);
                echo "<div style='color:green; margin-top:10px;'>Left side headlines saved.</div>";
            }
            ?>
        </div>
        <div class="col">
            <h1>Right side Text</h1>
            <form method="post" action="<?php echo $_SERVER['PHP_SELF'];  ?>" enctype='multipart/form-data'>
                <label for="rightSide_file">Upload text file</label>
                <input type='file' name='rightSide_file' id="rightSide_file"/>
                <input type='submit' value='Save name' name='file_upload'>
            </form>
            <?php
            if(isset($_POST['file_upload'])){
                $name = $_FILES['rightSide_file']['name'];
                $target_dir = "myfiles/";
                $target_file = $target_dir . basename($_FILES["rightSide_file"]["name"]);
                $FileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
                $extensions_arr = array("txt");
                if( in_array($FileType,$extensions_arr) ){
                    if(move_uploaded_file($_FILES['rightSide_file']['tmp_name'],$target_dir.$name)){
                        $query = "insert into rightside(name) values('".$name."')";
                        mysqli_query($con,$query);
                        echo "<div style='color:green; margin-top:10px;'>Text file uploaded.</div>";
                    }
                } else {
                    echo "<div style='color:#c23a3a; margin-top:10px;'>Only .txt files are allowed.</div>";
                }
            } 
            ?>
        </div>
    </div>

</div>



<div class="section">
    <h1>إضافة مشروع جديد</h1>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
        <label for="project_title">عنوان المشروع</label>
        <input type="text" name="project_title" id="project_title" required>
        <label for="project_desc">وصف المشروع</label>
        <textarea name="project_desc" id="project_desc" rows="4" required></textarea>
        <label for="images">صورة المشروع</label>
        <input type="file" name="images" id="images" accept="image/*" required>
        <input type="submit" value="إضافة المشروع" name="add_project">
    </form>
    <?php
    if(isset($_POST['add_project'])){
        $title = mysqli_real_escape_string($con, $_POST['project_title']);
        $desc = mysqli_real_escape_string($con, $_POST['project_desc']);
        $image = $_FILES['images']['name'];
        $target_dir = "images/";
        $target_file = $target_dir . basename($image);
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","png","gif");

        if($image && in_array($imageFileType,$extensions_arr)){
            move_uploaded_file($_FILES['images']['tmp_name'],$target_file);
            $query = "INSERT INTO projects (title, description, image) VALUES ('$title', '$desc', '$image')";
            mysqli_query($con,$query);
            echo "<div style='color:green; margin-top:10px;'>تمت إضافة المشروع بنجاح.</div>";
        } else {
            echo "<div style='color:#c23a3a; margin-top:10px;'>صيغة الصورة غير مدعومة.</div>";
        }
    }
    ?>
</div>




<h1>كل المشاريع</h1>
<table border="1" width="100%" style="margin:20px 0; border-collapse:collapse;">
    <tr>
        <th>الصورة</th>
        <th>العنوان</th>
        <th>الوصف</th>
        <th>تعديل</th>
        <th>حذف</th>
    </tr>
    <?php

    // حفظ التعديلات
if(isset($_POST['update_project'])){
    $id = intval($_POST['edit_id']);
    $title = mysqli_real_escape_string($con, $_POST['edit_title']);
    $desc = mysqli_real_escape_string($con, $_POST['edit_desc']);
    $image = $_FILES['edit_image']['name'];
    $query_img = "";
    if($image){
        $target_dir = "images/";
        $target_file = $target_dir . basename($image);
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        $extensions_arr = array("jpg","jpeg","png","gif");
        if(in_array($imageFileType,$extensions_arr)){
            move_uploaded_file($_FILES['edit_image']['tmp_name'],$target_file);
            // حذف الصورة القديمة
            $res = mysqli_query($con, "SELECT image FROM projects WHERE id=$id");
            $old = mysqli_fetch_assoc($res);
            if($old && !empty($old['image']) && file_exists("images/".$old['image'])){
                unlink("images/".$old['image']);
            }
            $query_img = ", image='$image'";
        }
    }
    mysqli_query($con, "UPDATE projects SET title='$title', description='$desc' $query_img WHERE id=$id");
    echo "<div style='color:green; margin-bottom: 10px;'>تم تعديل المشروع.</div>";
}

    $res = mysqli_query($con, "SELECT * FROM projects ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>";
        echo "<td><img src='images/{$row['image']}' width='80' style='border-radius:6px;'></td>";
        echo "<td>".htmlspecialchars($row['title'])."</td>";
        echo "<td style='max-width:250px;'>" . nl2br(htmlspecialchars($row['description'])) . "</td>";
        echo "<td><a href='?edit=".$row['id']."' style='color:blue;'>تعديل</a></td>";
        echo "<td><a href='?delete=".$row['id']."' style='color:red;' onclick=\"return confirm('هل أنت متأكد من الحذف؟');\">حذف</a></td>";
        echo "</tr>";
    }
    ?>
</table>


</body>
</html>