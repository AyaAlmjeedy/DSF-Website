<?php
include("config.php");
?>


<style>
/* ========== قسم المدونة العصري والفخم لهوية المنظمة ========== */

#blog-section {
  background: linear-gradient(107deg, #f4f3fb 0%, #e4e4fa 100%);
  border-radius: 36px;
  box-shadow: 0 10px 50px rgba(110, 80, 200, 0.13), 0 2px 8px rgba(80, 40, 150, 0.08);
  max-width: 1000px;
  margin: 80px auto 64px auto;
  padding: 56px 0 56px 0;
  isolation: isolate;
  border-bottom: 8px solid #7b39ff22;
  position: relative;
  direction: rtl;
  z-index: 2;
}

#blog-section::before {
  content: '';
  position: absolute;
  top: -20px;
  left: 50%;
  transform: translateX(-50%);
  width: 130px;
  height: 9px;
  border-radius: 13px;
  background: linear-gradient(90deg, #a8fffa 10%, #7b39ff 100%);
  opacity: 0.7;
  z-index: 3;
}

#blog-section .section-title {
  font-size: 2.7rem;
  letter-spacing: 2px;
  font-weight: 900;
  color: #6333b9;
  background: linear-gradient(90deg, #7d43ff 40%, #a8fffa 90%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin-bottom: 36px;
  text-align: center;
}

/* ترتيب تخطيط المدونة */
#blog-section .blog-flex-layout {
  display: flex;
  gap: 32px;
  justify-content: space-between;
  align-items: flex-start;
  padding: 0 32px;
}

@media (max-width: 992px) {
  #blog-section .blog-flex-layout {
    flex-direction: column;
    gap: 24px;
    padding: 0 6vw;
  }
}

@media (max-width: 600px) {
  #blog-section {
    padding: 18px 0 20px 0;
    border-radius: 10px;
  }
  #blog-section .blog-flex-layout {
    flex-direction: column;
    gap: 14px;
    padding: 0 2vw;
  }
  #blog-section .section-title {
    font-size: 2rem;
  }
}

/* الجانب الأيمن والأيسر */
.left-side, .right-side {
  flex: 1 1 170px;
  background: #fff;
  border-radius: 26px;
  padding: 24px 16px;
  min-width: 0;
  box-shadow: 0 4px 24px rgba(120, 88, 255, 0.05);
  margin-top: 0;
  margin-bottom: 0;
  margin-left: 0;
  margin-right: 0;
}

.left-side {
  background: linear-gradient(120deg, #ede9fb 62%, #e3f6ff 100%);
  border-left: 4px solid #7b39ff33;
  box-shadow: 0 8px 14px rgba(120, 88, 255, 0.07);
}

.right-side {
  background: linear-gradient(120deg, #e3f6ff 24%, #ede9fb 100%);
  border-right: 4px solid #7b39ff33;
  box-shadow: 0 8px 14px rgba(120, 88, 255, 0.07);
}

@media (max-width: 992px) {
  .left-side, .right-side {
    border-radius: 16px;
    padding: 13px 5px;
    min-width: 0;
  }
}

/* الوسط */
main {
  flex: 2 1 370px;
  background: #fff;
  border-radius: 36px;
  padding: 32px 26px;
  margin: 0 12px;
  box-shadow: 0 8px 44px rgba(80, 30, 170, 0.07);
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
}

@media (max-width: 992px) {
  main {
    border-radius: 18px;
    margin: 0;
    padding: 18px 8px;
  }
}

/* صورة التدوينة */
.sent-img {
  width: 100%;
  max-width: 350px;
  margin: 0 auto 26px auto;
  border-radius: 26px;
  overflow: hidden;
  box-shadow: 0 2px 14px rgba(120, 88, 255, 0.11);
  background: #f4f3fb;
}
.sent-img img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 18px;
  transition: transform 0.3s cubic-bezier(.4,0,.2,1);
}

.sent-img img:hover {
  transform: scale(1.04) rotate(-1deg);
}

/* نصوص */
.sent-content {
  font-size: 1.1rem;
  color: #502fa5;
  background: transparent;
  margin-bottom: 14px;
  line-height: 2;
  font-family: 'Tajawal', 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  letter-spacing: 0.01em;
  word-break: break-word;
  border-radius: 9px;
}

.left-side .sent-content, .right-side .sent-content {
  color: #5d4b97;
  font-size: 1.06rem;
  margin-bottom: 12px;
  background: #f8f7fd;
  padding: 8px 13px;
  border-radius: 9px;
}

.left-side .sent-content a, .right-side .sent-content a {
  color: #6333b9;
  font-weight: 700;
  text-decoration: none;
  transition: color 0.2s;
}
.left-side .sent-content a:hover, .right-side .sent-content a:hover {
  color: #21e3e0;
  text-decoration: underline;
}

/* روابط */
main .sent-content a {
  color: #a162f7;
  font-weight: bold;
  text-decoration: underline;
  transition: color 0.2s;
}
main .sent-content a:hover {
  color: #21e3e0;
}

/* فصل المدونة عن القسم الذي يليها */
#blog-section {
  margin-bottom: 88px;
  border-bottom: 8px solid #7b39ff22;
  box-shadow: 0 12px 48px rgba(80,70,170,0.13), 0 2px 8px rgba(30,10,60,0.09);
}

/* زخرفة خلفية خفيفة */
#blog-section::after {
  content: '';
  position: absolute;
  right: -60px;
  bottom: -60px;
  width: 220px;
  height: 220px;
  background: radial-gradient(ellipse at center, #a8fffa33 0%, #fff0 75%);
  z-index: 0;
  border-radius: 50%;
}

/* ========== نهاية استايل المدونة ========== */
</style>

<section>
    <aside class="left-side">
        <div>
        <?php
            $sql = "SELECT content1, content2 FROM leftside_text WHERE id=(SELECT MAX(id) FROM leftside_text)";
            $result = mysqli_query($con,$sql);
            $row = mysqli_fetch_array($result);
            
            echo "<div class='sent-content'><a href='#' style='text-decoration:none;'>".$row['content1']."</a></div>";
            echo "<div class='sent-content'><a href='#' style='text-decoration:none;'>".$row['content2']."</a></div>";
        ?>
        </div>  
    </aside>
   
    <main>
        <?php
            $sql = "SELECT name FROM images WHERE id=(SELECT MAX(id) FROM images)";
            $result = mysqli_query($con,$sql);
            $row = mysqli_fetch_array($result);
            $image_src = "upload/".$row['name'];
        ?>
        <div class='sent-img'>
            <img src='<?php echo $image_src; ?>' alt="Main Image">
        </div>
        
        <div class='sent-content'>
        <?php
            $sql = "SELECT content FROM main_area_text WHERE id=(SELECT MAX(id) FROM main_area_text)";
            $result = mysqli_query($con,$sql);
            $row = mysqli_fetch_array($result);
            echo $row['content'];
        ?>
        </div>
    </main>

    <aside class="right-side">
        <div>
        <?php
            $sql = "SELECT name FROM rightside WHERE id=(SELECT MAX(id) FROM rightside)";
            $result = mysqli_query($con,$sql);
            $row = mysqli_fetch_array($result);
            
            $filePath = "myfiles/".$row['name'];
            if(file_exists($filePath)){
                $content = file_get_contents($filePath);
                echo "<div class='sent-content'>".$content."</div>";
            }
        ?>
        </div>
    </aside>
</section>
