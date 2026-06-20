<?php
include 'koneksi.php';

// Create projects table
$sql_table = "CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    link VARCHAR(255) DEFAULT '',
    image_url VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_table)) {
    echo "Table 'projects' verified/created successfully.\n";
} else {
    die("Error creating table: " . mysqli_error($conn) . "\n");
}

// Check if table is empty
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM projects");
$count_data = mysqli_fetch_assoc($count_query);

if ($count_data['total'] == 0) {
    // Seed database with sample projects
    $projects = [
        [
            'title' => 'Sistem Informasi Akademik TI',
            'description' => 'Aplikasi web akademik interaktif untuk manajemen KRS, transkrip nilai, dan informasi mahasiswa Teknik Informatika UIR.',
            'category' => 'Web Application',
            'link' => 'https://github.com/m-ridho-laksmana/siakad-ti'
        ],
        [
            'title' => 'Personal Portfolio Web',
            'description' => 'Desain website portofolio pribadi modern dengan implementasi glassmorphism, mode gelap/terang dinamis, serta integrasi database CRUD.',
            'category' => 'Frontend & UI Design',
            'link' => 'https://github.com/m-ridho-laksmana/portfolio'
        ],
        [
            'title' => 'Aplikasi Monitoring Tugas Akhir',
            'description' => 'Platform kolaboratif berbasis PHP untuk mempermudah bimbingan tugas akhir antara mahasiswa dan dosen pembimbing.',
            'category' => 'Database System',
            'link' => 'https://github.com/m-ridho-laksmana/monitoring-ta'
        ]
    ];

    foreach ($projects as $proj) {
        $title = mysqli_real_escape_string($conn, $proj['title']);
        $desc = mysqli_real_escape_string($conn, $proj['description']);
        $cat = mysqli_real_escape_string($conn, $proj['category']);
        $link = mysqli_real_escape_string($conn, $proj['link']);

        $sql_insert = "INSERT INTO projects (title, description, category, link) VALUES ('$title', '$desc', '$cat', '$link')";
        if (mysqli_query($conn, $sql_insert)) {
            echo "Seeded project: $title\n";
        } else {
            echo "Error seeding project: " . mysqli_error($conn) . "\n";
        }
    }
} else {
    echo "Table already has data, seeding skipped.\n";
}
?>
