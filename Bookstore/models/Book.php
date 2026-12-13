<?php 
// Book Model 
// Handles database operations related to books. 
 
require_once __DIR__ . '/database.php'; 
 
// Retrieve all books from the database 
function getAllBooks() { 
    global $conn; 
 
    $sql = "SELECT * FROM Books ORDER BY BookID ASC"; 
    $result = $conn->query($sql); 
 
    if (!$result) { 
        die("Error retrieving books: " . $conn->error); 
    } 
 
    $books = []; 
 
    while ($row = $result->fetch_assoc()) { 
        $books[] = $row; 
    } 
 
    return $books; 
} 
 
// Retrieve one book using its ID 
function getBookById($bookID) { 
    global $conn; 
 
    $sql = "SELECT * FROM Books WHERE BookID = ?"; 
    $stmt = $conn->prepare($sql); 
 
    if (!$stmt) { 
        die("Error preparing book query: " . $conn->error); 
    } 
 
    $stmt->bind_param("i", $bookID); 
    $stmt->execute(); 
 
    $result = $stmt->get_result(); 
    $book = $result->fetch_assoc(); 
 
    $stmt->close(); 
 
    return $book; 
} 
?> 