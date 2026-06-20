<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | M. Ridho Laksmana - Teknik Informatika UIR</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Sticky Navigation Bar -->
    <nav class="navbar">
        <div class="nav-logo">
            <span class="gradient-text">Aksaa.dev</span>
        </div>
        <ul class="nav-links">
            <li><a href="#hero">Beranda</a></li>
            <li><a href="#about">Tentang Saya</a></li>
            <li><a href="#projects">Proyek Showcase</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
        <div class="nav-actions">
            <button id="theme-toggle" class="btn-theme" title="Ubah Tema">🌙</button>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container">
        
        <!-- Hero Section -->
        <section id="hero" class="hero-section">
            <div class="hero-content">
                <span class="hero-subtitle">Mahasiswa Teknik Informatika UIR</span>
                <h1 class="hero-title">Halo, Saya <br><span class="gradient-text">M. Ridho Laksmana</span></h1>
                <p class="hero-desc">
                    Seorang mahasiswa Informatika yang berfokus pada pengembangan Full-Stack Web Development, antarmuka pengguna yang bersih, serta manajemen basis data. Berdedikasi untuk menciptakan solusi digital yang efisien dan interaktif.
                </p>
                <div class="hero-actions">
                    <a href="#projects" class="btn gradient-btn">Lihat Proyek</a>
                    <a href="#contact" class="btn btn-secondary">Hubungi Saya</a>
                </div>
                <div class="hero-socials">
                    <a href="https://github.com/Aksaa1825" target="_blank" class="social-icon" title="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="social-icon" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://www.instagram.com/ridholaksamana/" target="_blank" class="social-icon" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="mailto:ridho@example.com" class="social-icon" title="Email">
                        <i class="far fa-envelope"></i>
                    </a>
                </div>
            </div>
            
            <div class="hero-image-wrapper">
                <div class="hero-image-glow"></div>
                <img src="image/M. Ridho Laksmana.jpeg" alt="Foto Profil M. Ridho Laksmana" class="profile-img">
            </div>
        </section>

        <!-- About & Skills Section -->
        <section id="about" class="page-section">
            <div class="section-title-wrapper">
                <span class="section-subtitle">Resume Singkat</span>
                <h2 class="section-title">Tentang Saya</h2>
            </div>
            <div class="about-grid">
                <div class="about-text">
                    <h3>Pendidikan & Kompetensi</h3>
                    <p>
                        Saat ini saya sedang menempuh perkuliahan program studi S1 Teknik Informatika di Universitas Islam Riau (UIR). Saya aktif mempelajari teknologi web terbaru untuk membangun sistem aplikasi yang dinamis dan berorientasi pada database.
                    </p>
                    <div class="edu-wrapper">
                        <h4>Riwayat Pendidikan</h4>
                        <div class="table-responsive">
                            <table class="edu-table">
                                <thead>
                                    <tr>
                                        <th>Jenjang</th>
                                        <th>Institusi</th>
                                        <th>Periode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Sekolah Menengah Atas</td>
                                        <td>SMAN 6 Mandau</td>
                                        <td>2021 - 2024</td>
                                    </tr>
                                    <tr>
                                        <td>S1 Teknik Informatika</td>
                                        <td>Universitas Islam Riau</td>
                                        <td>2024 - Sekarang</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="skills-wrapper">
                    <h3>Keterampilan Teknis</h3>
                    <p>
                        Beberapa teknologi dan perkakas pengembangan perangkat lunak yang saya gunakan dalam membangun aplikasi:
                    </p>
                    <div class="skills-grid">
                        <div class="skill-badge" style="--color-primary: #f06529; --color-primary-rgb: 240, 101, 41;">
                            <i class="fab fa-html5" style="color: #f06529;"></i> HTML5
                        </div>
                        <div class="skill-badge" style="--color-primary: #2965f1; --color-primary-rgb: 41, 101, 241;">
                            <i class="fab fa-css3-alt" style="color: #2965f1;"></i> CSS3
                        </div>
                        <div class="skill-badge" style="--color-primary: #f0db4f; --color-primary-rgb: 240, 219, 79;">
                            <i class="fab fa-js-square" style="color: #ecd014;"></i> JavaScript
                        </div>
                        <div class="skill-badge" style="--color-primary: #8993be; --color-primary-rgb: 137, 147, 190;">
                            <i class="fab fa-php" style="color: #777bb4;"></i> PHP (Backend)
                        </div>
                        <div class="skill-badge" style="--color-primary: #00758f; --color-primary-rgb: 0, 117, 143;">
                            <i class="fas fa-database" style="color: #00758f;"></i> MySQL / Database
                        </div>
                        <div class="skill-badge" style="--color-primary: #f1502f; --color-primary-rgb: 241, 80, 47;">
                            <i class="fab fa-git-alt" style="color: #f1502f;"></i> Git & GitHub
                        </div>
                        <div class="skill-badge" style="--color-primary: #ff61f6; --color-primary-rgb: 255, 97, 246;">
                            <i class="fas fa-pencil-ruler" style="color: #ff61f6;"></i> UI/UX Design
                        </div>
                        <div class="skill-badge" style="--color-primary: #38bdf8; --color-primary-rgb: 56, 189, 248;">
                            <i class="fab fa-react" style="color: #38bdf8;"></i> React & Tailwind
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Showcase (CRUD Section) -->
        <section id="projects" class="page-section">
            <div class="section-title-wrapper">
                <span class="section-subtitle">Pengelolaan CRUD</span>
                <h2 class="section-title">Showcase Proyek</h2>
            </div>
            
            <div class="projects-header">
                <div class="projects-header-info">
                    <h2>Daftar Proyek Akademik & Pribadi</h2>
                    <p>Daftar proyek di bawah ini dikelola secara dinamis langsung dari database MySQL.</p>
                </div>
                <button onclick="openAddModal()" class="btn gradient-btn">
                    <i class="fas fa-plus"></i> &nbsp;Tambah Proyek
                </button>
            </div>

            <div class="projects-grid">
                <?php
                // Mengambil seluruh data proyek dari database
                $query = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
                if (mysqli_num_rows($query) == 0) {
                    echo '<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary); padding: 3rem 0;">Belum ada proyek yang ditambahkan. Silakan klik tombol "Tambah Proyek" di atas.</p>';
                } else {
                    while ($row = mysqli_fetch_assoc($query)) {
                        $safe_id = $row['id'];
                        $safe_title = htmlspecialchars($row['title']);
                        $safe_category = htmlspecialchars($row['category']);
                        $safe_description = htmlspecialchars($row['description']);
                        $safe_link = htmlspecialchars($row['link']);
                        
                        // JSON escape helper for javascript function params
                        $js_title = addslashes($safe_title);
                        $js_category = addslashes($safe_category);
                        $js_description = addslashes($safe_description);
                        $js_link = addslashes($safe_link);
                ?>
                    <div class="project-card">
                        <div class="project-card-header">
                            <span class="project-cat"><?php echo $safe_category; ?></span>
                            <div class="project-actions-quick">
                                <button class="action-icon-btn edit" onclick="openEditModal(<?php echo $safe_id; ?>, '<?php echo $js_title; ?>', '<?php echo $js_category; ?>', '<?php echo $js_description; ?>', '<?php echo $js_link; ?>')" title="Edit Proyek">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="proses.project.php?delete=<?php echo $safe_id; ?>" class="action-icon-btn delete" onclick="return confirm('Apakah Anda yakin ingin menghapus proyek \'<?php echo $js_title; ?>\'?')" title="Hapus Proyek">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                        <div class="project-body">
                            <h3 class="project-title"><?php echo $safe_title; ?></h3>
                            <p class="project-desc"><?php echo $safe_description; ?></p>
                        </div>
                        <?php if (!empty($safe_link)): ?>
                            <div class="project-footer">
                                <a href="<?php echo $safe_link; ?>" target="_blank" class="project-link">
                                    Lihat Kode Sumber <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php 
                    }
                } 
                ?>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="page-section">
            <div class="section-title-wrapper">
                <span class="section-subtitle">Mari Terhubung</span>
                <h2 class="section-title">Hubungi Saya</h2>
            </div>
            
            <div class="contact-grid">
                <div class="contact-info-wrapper">
                    <h3>Hubungi Secara Langsung</h3>
                    <p>Silakan tinggalkan pesan melalui form di samping, atau hubungi saya melalui jalur resmi di bawah ini:</p>
                    
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-info-text">
                            <h4>Lokasi</h4>
                            <p>Pekanbaru, Riau, Indonesia</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-info-text">
                            <h4>Nomor Telepon / WhatsApp</h4>
                            <p>+62 823 - 7996 - 1952</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-info-text">
                            <h4>Surel / Email</h4>
                            <p>m.ridho.laksmana@student.uir.ac.id</p>
                        </div>
                    </div>
                </div>
                
                <form action="#" method="POST" class="contact-form" onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda berhasil dikirim (simulasi).'); this.reset();">
                    <div class="form-group">
                        <label for="contact-name">Nama Lengkap</label>
                        <input type="text" id="contact-name" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-email">Email</label>
                        <input type="email" id="contact-email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-message">Pesan Anda</label>
                        <textarea id="contact-message" class="form-control" placeholder="Tuliskan pesan atau penawaran kerja sama..." required></textarea>
                    </div>
                    <button type="submit" class="btn gradient-btn" style="width: 100%; justify-content: center; margin-top: 1rem;">
                        Kirim Pesan &nbsp;<i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container footer-content">
            <span class="footer-logo gradient-text">Aksaa.dev</span>
            <p>&copy; 2026 Teknik Informatika UIR. Dikerjakan oleh M. Ridho Laksmana.</p>
        </div>
    </footer>

    <!-- Glassmorphic Modal Overlay for Project Add/Edit Form -->
    <div id="project-modal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h3 id="modal-title" class="modal-title">Tambah Proyek Baru</h3>
                <button onclick="closeModal()" class="modal-close-btn">&times;</button>
            </div>
            
            <form id="project-form" action="proses.project.php" method="POST">
                <input type="hidden" name="id" id="project-id">
                
                <div class="form-group">
                    <label for="project-title">Nama Proyek *</label>
                    <input type="text" name="title" id="project-title" class="form-control" placeholder="Misal: Sistem Pakar Diagnosis Penyakit" required>
                </div>
                
                <div class="form-group">
                    <label for="project-category">Kategori Proyek *</label>
                    <input type="text" name="category" id="project-category" class="form-control" placeholder="Misal: Web Application, Machine Learning" required>
                </div>
                
                <div class="form-group">
                    <label for="project-description">Deskripsi Proyek *</label>
                    <textarea name="description" id="project-description" class="form-control" placeholder="Tuliskan gambaran umum, teknologi yang dipakai, dan tujuan proyek..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="project-link">Link Proyek / GitHub</label>
                    <input type="url" name="link" id="project-link" class="form-control" placeholder="https://github.com/username/project">
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary btn-modal-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" id="btn-submit-modal" name="add_project" class="btn gradient-btn">Tambah Proyek</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="skript.js"></script>
</body>
</html>