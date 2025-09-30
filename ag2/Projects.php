<style>

.projects-slider {
  display: flex;
  flex-direction: row;
  overflow-x: auto;
  gap: 24px;
  padding: 16px 0;
  scrollbar-width: thin;
  scrollbar-color: #3466c2 #e0e7ef;
}
.projects-slider::-webkit-scrollbar {
  height: 12px;
}
.projects-slider::-webkit-scrollbar-thumb {
  background: linear-gradient(90deg, #3466c2 0%, #5fb6d9 100%);
  border-radius: 6px;
}
.projects-slider::-webkit-scrollbar-track {
  background: #e0e7ef;
  border-radius: 6px;
}

.project-card {
  min-width: 320px;
  max-width: 340px;
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 2px 12px rgba(60,60,120,.09);
  padding: 18px 14px;
  flex: 0 0 auto;
  transition: box-shadow 0.2s;
  display: flex;
  flex-direction: column;
  align-items: center;
  box-sizing: border-box;
  overflow: hidden;
}
.project-card:hover {
  box-shadow: 0 8px 28px rgba(60,60,120,0.19);
}
.project-image {
  width: 100%;
  text-align: center;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.project-img {
  width: 100%;
  height: 210px;
  object-fit: cover;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(60,60,120,.08);
  transition: transform 0.28s cubic-bezier(.44,.11,.54,1.05), box-shadow 0.28s;
  background: #f7f9fb;
  display: block;
}
.project-card:hover .project-img,
.project-img:hover {
  transform: scale(1.045) rotate(-1.5deg);
  box-shadow: 0 6px 28px rgba(60,60,120,.18);
}
.project-title {
  font-size: 1.15rem;
  font-weight: 700;
  color: #3466c2;
  margin-bottom: 8px;
  text-align: center;
  word-break: break-word;
}
.project-desc {
  font-size: 1rem;
  color: #333;
  text-align: center;
  line-height: 1.6;
  margin-bottom: 0;
  word-break: break-word;
  white-space: pre-line;
  padding: 0 6px;
  border-radius: 8px;
  background: #f7f9fb;
  box-sizing: border-box;
  width: 100%;
}
@media (max-width: 600px) {
  .project-card {
    min-width: 85vw;
    max-width: 90vw;
    padding: 12px 4px;
  }
  .project-img {
    height: 38vw;
    min-height: 110px;
    max-height: 200px;
  }
}
</style>

<?php
include("config.php");

$res = mysqli_query($con, "SELECT * FROM projects ORDER BY id DESC");
echo '<div class="projects-slider">';
while($row = mysqli_fetch_assoc($res)){
  echo '<div class="project-card">';
  echo '<div class="project-image">';
  if(!empty($row['image']) && file_exists('images/'.$row['image'])){
    echo '<img src="images/'.$row['image'].'" alt="'.htmlspecialchars($row['title']).'" class="project-img">';
  } else {
    echo '<img src="images/default_project.png" alt="No image" class="project-img">';
  }
  echo '</div>';
  echo '<div class="project-content">';
  echo '<h3 class="project-title">'.htmlspecialchars($row['title']).'</h3>';
  echo '<p class="project-desc">'.nl2br(htmlspecialchars($row['description'])).'</p>';
  echo '</div>';
  echo '</div>';
}
echo '</div>';
?>