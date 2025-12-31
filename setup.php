<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 * Access via: http://localhost/wedding-invitation-example/setup.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'wedding_invitation';

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Wedding Database Setup</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 50px; background: #f5f1e8; }";
echo ".container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }";
echo "h1 { color: #8B6F47; text-align: center; }";
echo ".success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 5px solid #28a745; }";
echo ".error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 5px solid #f5c6cb; }";
echo ".info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 5px solid #17a2b8; }";
echo ".step { margin: 20px 0; }";
echo "code { background: #f8f9fa; padding: 2px 5px; border-radius: 3px; font-family: monospace; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";
echo "<h1>🎊 Database Setup Wizard</h1>";

// Step 1: Create database connection
echo "<div class='step'>";
echo "<h2>Step 1: Connecting to MySQL...</h2>";

$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    echo "<div class='error'>";
    echo "❌ <strong>Connection Failed!</strong><br>";
    echo "Error: " . $conn->connect_error . "<br><br>";
    echo "Please check:<br>";
    echo "• MySQL/MariaDB is running<br>";
    echo "• Host: " . htmlspecialchars($host) . "<br>";
    echo "• User: " . htmlspecialchars($user) . "<br>";
    echo "• Password: " . (empty($password) ? "(empty)" : "(hidden)") . "<br>";
    echo "</div>";
    die();
} else {
    echo "<div class='success'>";
    echo "✅ <strong>Connected to MySQL!</strong><br>";
    echo "Host: " . htmlspecialchars($host) . "<br>";
    echo "User: " . htmlspecialchars($user) . "<br>";
    echo "</div>";
}
echo "</div>";

// Step 2: Create database
echo "<div class='step'>";
echo "<h2>Step 2: Creating Database...</h2>";

$sql = "CREATE DATABASE IF NOT EXISTS " . $dbname;

if ($conn->query($sql) === TRUE) {
    echo "<div class='success'>";
    echo "✅ <strong>Database created/already exists!</strong><br>";
    echo "Database name: <code>" . htmlspecialchars($dbname) . "</code><br>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "❌ <strong>Error creating database:</strong><br>";
    echo $conn->error;
    echo "</div>";
    die();
}
echo "</div>";

// Step 3: Select database
echo "<div class='step'>";
echo "<h2>Step 3: Selecting Database...</h2>";

$conn->select_db($dbname);

if ($conn->select_db($dbname)) {
    echo "<div class='success'>";
    echo "✅ <strong>Database selected!</strong>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "❌ <strong>Error selecting database:</strong><br>";
    echo $conn->error;
    echo "</div>";
    die();
}
echo "</div>";

// Step 4: Create wishes table
echo "<div class='step'>";
echo "<h2>Step 4: Creating Wishes Table...</h2>";

$wishes_table = "CREATE TABLE IF NOT EXISTS wishes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guest_name VARCHAR(100) NOT NULL,
    wish_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($wishes_table) === TRUE) {
    echo "<div class='success'>";
    echo "✅ <strong>Wishes table created!</strong><br>";
    echo "Table: <code>wishes</code><br>";
    echo "Columns: id, guest_name, wish_text, created_at";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "❌ <strong>Error creating wishes table:</strong><br>";
    echo $conn->error;
    echo "</div>";
    die();
}
echo "</div>";

// Step 5: Create gallery table
echo "<div class='step'>";
echo "<h2>Step 5: Creating Gallery Table...</h2>";

$gallery_table = "CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    image_filename VARCHAR(255) NOT NULL,
    image_caption VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($gallery_table) === TRUE) {
    echo "<div class='success'>";
    echo "✅ <strong>Gallery table created!</strong><br>";
    echo "Table: <code>gallery</code><br>";
    echo "Columns: id, image_filename, image_caption, created_at";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "❌ <strong>Error creating gallery table:</strong><br>";
    echo $conn->error;
    echo "</div>";
    die();
}
echo "</div>";

// Step 6: Verify tables
echo "<div class='step'>";
echo "<h2>Step 6: Verifying Tables...</h2>";

$result = $conn->query("SHOW TABLES");
$tables = array();

if ($result) {
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }
    
    if (in_array('wishes', $tables) && in_array('gallery', $tables)) {
        echo "<div class='success'>";
        echo "✅ <strong>All tables verified!</strong><br>";
        echo "Tables found:<br>";
        echo "• <code>wishes</code><br>";
        echo "• <code>gallery</code>";
        echo "</div>";
    } else {
        echo "<div class='error'>";
        echo "❌ <strong>Some tables are missing!</strong><br>";
        echo "Tables found: " . implode(", ", $tables);
        echo "</div>";
    }
} else {
    echo "<div class='error'>";
    echo "❌ <strong>Error verifying tables:</strong><br>";
    echo $conn->error;
    echo "</div>";
}
echo "</div>";

// Final summary
echo "<div class='step' style='background: #e7f3ff; padding: 20px; border-radius: 5px; border: 2px solid #17a2b8;'>";
echo "<h2 style='color: #0c5460; text-align: center;'>🎉 Setup Complete!</h2>";
echo "<p style='text-align: center; margin: 15px 0;'>";
echo "<strong>Your database is ready!</strong>";
echo "</p>";

echo "<div class='info'>";
echo "<strong>Next Steps:</strong><br>";
echo "1. Edit <code>config.php</code> with your wedding details<br>";
echo "2. Upload <code>couple.jpg</code> to <code>/images/</code> folder<br>";
echo "3. Access your website: <code>http://localhost/wedding-invitation-example/</code><br>";
echo "4. Share with guests!";
echo "</div>";

echo "<div class='info'>";
echo "<strong>Database Information:</strong><br>";
echo "• Database: <code>" . htmlspecialchars($dbname) . "</code><br>";
echo "• Host: <code>" . htmlspecialchars($host) . "</code><br>";
echo "• User: <code>" . htmlspecialchars($user) . "</code><br>";
echo "• Tables: wishes, gallery";
echo "</div>";

echo "<div style='text-align: center; margin-top: 30px;'>";
echo "<a href='index.php' style='display: inline-block; padding: 10px 20px; background: #8B6F47; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Website →</a>";
echo "</div>";
echo "</div>";

echo "</div>";
echo "</body>";
echo "</html>";

$conn->close();
?>
