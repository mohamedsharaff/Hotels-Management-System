<?php


    class Main {

        public static function Create ($table, $columns , $values) {

            global $conn;

            $query = "INSERT INTO $table ($columns) VALUES ($values) ";
            
            return mysqli_query($conn , $query);

        }

        public static function Read ($table) {

            global $conn;

            $query = "SELECT * FROM $table";

            return mysqli_query($conn , $query);

        }

        public static function UpdateById ($table , $update ,$id) {

            global $conn;

            $query = "UPDATE $table SET $update WHERE id = '$id'";

            return mysqli_query($conn , $query);

        }

        public static function RemoveById ($table , $id) {

            global $conn;

            $query = "DELETE FROM $table WHERE id = '$id'";

            return mysqli_query($conn , $query);

        }

        public static function ReadByID ($table , $id) {

            global $conn;

            $query = "SELECT * FROM $table WHERE id = '$id'";
            $result =  mysqli_query($conn , $query);

            return mysqli_fetch_assoc($result);

        }
    
        

    }





?>