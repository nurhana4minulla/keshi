<?php

require_once "../classes/book.php";
$bookObj = new Book();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View</title>

    <style>
        table, tr, td{
            border-collapse: collapse;
        }
        tr, td{
            padding: 10px;
        }
        a{
            text-decoration: none;
            border: 1px solid black;
            margin-bottom: 10px;
            display: inline-block;
            padding: 10px;
        }
        a:hover{
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <h1>List of Products</h1>

    <table border="1">
    
    <button><a href="addBook.php">Add book</a></button>
    <tr>
        <td>NO</td>
        <td>TITLE</td>
        <td>AUTHOR</td>
        <td>GENRE</td>
        <td>PUBLICATION YEAR</td>
    </tr>

    <?php
    $no = 1;
    foreach($bookObj->viewBook() as $book){
    ?> 
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publication_yr"] ?></td>
        </tr>
    
    <?php
    }
    ?>

    </table>
    
</body>
</html>