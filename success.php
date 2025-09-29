<!DOCTYPE html>
<html>
<head>
    <title>Error</title>
</head>
<body>
    <h2>Oops! Something went wrong.</h2>
    <p><?php echo isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : "Unknown error"; ?></p>
    <a href="index.php">Try Again</a>
</body>
</html>
