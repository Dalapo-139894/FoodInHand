<!DOCTYPE html>
<html lang="en">
</head>
         <meta http-equiv="X-UA-Compatible" content="IE=edge">
         <meta name="viewport" content="width=device-width, initial-scale=1">
         <!-- mobile metas -->
         <meta name="viewport" content="width=device-width, initial-scale=1">
         <meta name="viewport" content="initial-scale=1, maximum-scale=1">
         <!-- site metas -->
         <title>Blog</title>
         <meta name="keywords" content="">
         <meta name="description" content="">
         <meta name="author" content="">
         <!-- bootstrap css -->
         <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
         <!-- style css -->
         <link rel="stylesheet" type="text/css" href="css/style.css?v=<?php echo filemtime(__DIR__ . '/css/style.css'); ?>">
         <!-- Responsive-->
         <link rel="stylesheet" href="css/responsive.css">
         <!-- fevicon -->
         <link rel="icon" href="images/fevicon.png" type="image/gif" />
         <!-- font css -->
         <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
         <!-- Scrollbar Custom CSS -->
         <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
         <!-- Tweaks for older IEs-->
         <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
</head>

<body>
<!-- Recipe start -->
    <?php
$host = "localhost";
$db = "foodinhand";     
$user = "root";        
$pass = "";     

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = intval($_GET['id']); 
$sql = "SELECT * FROM posts WHERE id=$id";
$result = $conn->query($sql);
$post = $result->fetch_assoc();
?>

<?php if($post): ?>
    <div class="container">
        <p class="mt-3 mb-1">
            <a href="blog.php" class="btn btn-outline-secondary btn-sm">Back</a>
        </p>
        <div class="recipe-card">
            <div class="row">
                <div class="col-md-5 mb-3 mb-md-0">
                    <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['dish_name']) ?>" class="recipe-image img-fluid">
                </div>
                <div class="col-md-7">
                    <h1 class="recipe-title"><?= htmlspecialchars($post['dish_name']) ?></h1>
                    <p class="recipe-meta">By: <?= htmlspecialchars($post['user_name']) ?></p>
                    <div class="recipe-content lead"><?= nl2br(htmlspecialchars($post['content'])) ?></div>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="container"><div class="recipe-card"><p>Recipe not found!</p></div></div>
<?php endif; ?>

<?php $conn->close(); ?>
<!-- Recipe end -->
</body>
</html>


