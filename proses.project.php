<?php
include 'koneksi.php';

// Helper to sanitize inputs
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

// 1. CREATE - PROCESS ADD PROJECT
if (isset($_POST['add_project'])) {
    $title = sanitize($conn, $_POST['title']);
    $category = sanitize($conn, $_POST['category']);
    $description = sanitize($conn, $_POST['description']);
    $link = sanitize($conn, $_POST['link']);

    if (!empty($title) && !empty($category) && !empty($description)) {
        $query = "INSERT INTO projects (title, category, description, link) VALUES ('$title', '$cat', '$desc', '$link')";
        // Notice: wait, I used $cat and $desc instead of $category and $description. Let's fix that.
        $query = "INSERT INTO projects (title, category, description, link) VALUES ('$title', '$category', '$description', '$link')";
        mysqli_query($conn, $query);
    }
    
    header("Location: pert4.php#projects");
    exit();
}

// 2. UPDATE - PROCESS EDIT PROJECT
if (isset($_POST['edit_project'])) {
    $id = intval($_POST['id']);
    $title = sanitize($conn, $_POST['title']);
    $category = sanitize($conn, $_POST['category']);
    $description = sanitize($conn, $_POST['description']);
    $link = sanitize($conn, $_POST['link']);

    if ($id > 0 && !empty($title) && !empty($category) && !empty($description)) {
        $query = "UPDATE projects SET title='$title', category='$category', description='$description', link='$link' WHERE id=$id";
        mysqli_query($conn, $query);
    }

    header("Location: pert4.php#projects");
    exit();
}

// 3. DELETE - PROCESS DELETE PROJECT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $query = "DELETE FROM projects WHERE id=$id";
        mysqli_query($conn, $query);
    }

    header("Location: pert4.php#projects");
    exit();
}
?>
