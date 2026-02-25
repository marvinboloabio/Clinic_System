<?php
include 'config.php';

/* ======================
   LABORATORY TEST FUNCTIONS
====================== */

/**
 * Get all tests
 */
function getTests() {
    global $conn;
    return mysqli_query($conn,"SELECT * FROM tests ORDER BY id DESC");
}

/**
 * Add new test
 */
function addTest($name, $category, $price){
    global $conn;

    $name = mysqli_real_escape_string($conn,$name);
    $category = mysqli_real_escape_string($conn,$category);
    $price = floatval($price);

    mysqli_query($conn,"
        INSERT INTO tests (test_name, category, price, created_at)
        VALUES ('$name','$category','$price',NOW())
    ");
}


/**
 * Update existing test
 */
function updateTest($id,$name,$category,$price){
    global $conn;

    $id = intval($id);
    $name = mysqli_real_escape_string($conn,$name);
    $category = mysqli_real_escape_string($conn,$category);
    $price = floatval($price);

    mysqli_query($conn,"
        UPDATE tests 
        SET test_name='$name',
            category='$category',
            price='$price'
        WHERE id=$id
    ");
}

/**
 * Delete test
 */
function deleteTest($id){
    global $conn;
    mysqli_query($conn,"DELETE FROM tests WHERE id=$id");
}
?>
