<?php
// Student ID: 2307260
// Name: Yarin Aldaheri
// CPIT-405 Lab 10 - Task 3: Connect to the database and retrieve all databases names

function db_connection($host, $port, $dbname, $username, $password)
{
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname";
    try {
        // Create a PDO connection object and connect to the database
        $conn = new PDO($dsn, $username, $password);
        // throw exceptions whenever a database error occurs.
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p>Connected successfully</p>";
        return $conn;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

function select_all_databases()
{
    $sql_query = "SHOW DATABASES;";
    $stmt = $GLOBALS["conn"]->prepare($sql_query);
    if ($stmt) {
        // execute the prepared statement
        $stmt->execute();
        // fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // return the result
        return $result;
    }
}

$conn = db_connection("localhost", 3306, "mysql", "root", "");

// only run the query if the connection succeeded
if ($conn) {
    $databases = select_all_databases();

    echo "<h2>Databases:</h2>";
    foreach ($databases as $db) {
        echo $db["Database"] . "<br>";
    }
}
?>