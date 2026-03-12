<?php
include 'config.php';
include 'header.php';
?>
<style>
.section{padding:60px 20px;text-align:center;animation:fadeIn 1.2s ease-in-out;}
.card{background:white;border-radius:20px;width:280px;padding:25px;margin:25px;display:inline-block;box-shadow:0 8px 25px rgba(0,0,0,0.1);transition:transform 0.4s ease, box-shadow 0.4s ease;position:relative;animation:float 6s ease-in-out infinite;}
.card:hover{transform:translateY(-12px);box-shadow:0 15px 35px rgba(0,0,0,0.25);}
.card img{width:120px;height:120px;border-radius:50%;border:4px solid #004aad;margin-bottom:15px;transition:transform 0.4s ease;}
.card img:hover{transform:scale(1.1) rotate(3deg);}
.founder{background:#004aad;color:white;padding:50px 20px;border-radius:20px;box-shadow:0 10px 25px rgba(0,0,0,0.3);}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes float{0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);}}
</style>

<?php
$query = "SELECT * FROM facilitators";
$result = mysqli_query($conn, $query);
?>

<div class="section founder">
<h1>Founder</h1>
<?php while($row=mysqli_fetch_assoc($result)){
    if(strpos($row['role'],'Founder')!==false){ ?>
    <div class="card">
        <img src="<?php echo $row['image'];?>" alt="<?php echo $row['name'];?>">
        <h2><?php echo $row['name'];?></h2>
        <p><?php echo $row['bio'];?></p>
    </div>
<?php } } ?>
</div>

<div class="section">
<h1>Our Team</h1>
<?php mysqli_data_seek($result,0);
while($row=mysqli_fetch_assoc($result)){
    if(strpos($row['role'],'Founder')===false){ ?>
    <div class="card">
        <img src="<?php echo $row['image'];?>" alt="<?php echo $row['name'];?>">
        <h3><?php echo $row['name'];?></h3>
        <strong><?php echo $row['role'];?></strong>
        <p><?php echo $row['bio'];?></p>
    </div>
<?php } } ?>
</div>

<?php include 'footer.php'; ?>
