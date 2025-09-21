<?php

// include, include_once
// require, require_once

require_once "database.php";


class Book {
    public $id = "";
    public $title ="";
    public $author ="";
    public $genre = "";
    public $publication_yr = "";

    protected  $db;

    public  function __construct(){
        $this->db = new Database();
    }

    public function addBook(){
        $sql = "INSERT INTO book (title,  author, genre, publication_yr) VALUE (:title, :author, :genre, :publication_yr)";
        $query = $this->db->connect()->prepare($sql);

        //bind
        $query->bindParam (":title", $this->title);
        $query->bindParam (":author", $this->author);
        $query->bindParam (":genre", $this->genre);
        $query->bindParam (":publication_yr", $this->publication_yr);


        return $query->execute();

    }

    public function viewBook(){
        $sql = "SELECT * FROM book ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":search", $search);

        if($query -> execute()){
            return $query -> fetchAll();
        }else{
            return null;
        }

    }
}