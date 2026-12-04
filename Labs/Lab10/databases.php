
<?php
function db_connection($host, $port, $dbname, $username, $password)
{
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname";

    try {
        $conn = new PDO($dsn, $username, $password);

        
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "<p>Connected successfully</p>";

        return $conn;

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return null;
    }
}

function select_all_databases($conn)
{
    $sql_query = "SHOW DATABASES;";

    
    $stmt = $conn->prepare($sql_query);

    
    $stmt->execute();

    
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    
    return $result;
}


$conn = db_connection("localhost", 3306, "mysql", "root", "");


if ($conn !== null) {

    $databases = select_all_databases($conn);

    echo "<h2>Databases:</h2>";

    foreach ($databases as $db) {
        echo htmlspecialchars($db["Database"]) . "<br>";
    }
}
?>
