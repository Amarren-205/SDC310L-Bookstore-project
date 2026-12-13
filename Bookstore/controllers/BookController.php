<?php 
// Book Controller 
// Retrieves book information for the catalog. 
 
require_once __DIR__ . '/../models/Book.php'; 
 
// Get all books from the database 
function showBookCatalog() {
    return getAllBooks();
} 
?>