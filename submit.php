
<?php
$host = "localhost";
$db = "foodinhand";     
$user = "root";        
$pass = "";     


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $title = $conn->real_escape_string($_POST['dish_name']);
    $user_name = $conn->real_escape_string($_POST['user_name']);
    $content = $conn->real_escape_string($_POST['content']);

     $image = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = 'uploads/' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $sql = "INSERT INTO posts (category, dish_name, user_name, content, image) 
            VALUES ('$category', '$title', '$user_name', '$content', '$image')";
    if ($conn->query($sql) === TRUE) {
        echo "Blog post submitted successfully! <a href='index.html'>Go back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>