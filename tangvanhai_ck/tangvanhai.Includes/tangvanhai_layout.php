<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo isset($title) ? htmlspecialchars($title) : 'Sách Online'; ?></title>

<link href="css/bootstrap.css" rel="stylesheet" />
 <script src="js/jquery-1.11.3.min.js"></script>
<script src="js/bootstrap.js"></script> 

<style type="text/css">
.imgbook{
	transition:all 1s ease-in;
	width:400px;
}
.imgbook:hover{
	transform:scale(0.9);
	cursor:pointer;
}
.imgsachbannhieu{
	width:100px;
}
</style>
</head>
<body>
<?php include 'tangvanhai_Header.php';?>
<?php include 'tangvanhai_slider.php';?>
<div class="container">
  <div class="row">
  	<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
          <?php include 'tangvanhai_chude.php';?>
          <br>
          <?php include 'tangvanhai_NXB.php';?>
    </div>
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
      
    <?php echo $content; ?>
  </div>
 <hr>
 </div>
</div>
<?php include 'tangvanhai_SachBanNhieu.php';?>
<?php include 'tangvanhai_Footer.php';?>
</body>
</html>