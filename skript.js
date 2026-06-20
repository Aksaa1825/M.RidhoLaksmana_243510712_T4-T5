document.addEventListener("DOMContentLoaded", () => {
    // Theme Toggle Handler
    const themeToggle = document.getElementById("theme-toggle");
    
    // Check local storage for theme preference
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
        themeToggle.innerHTML = "☀️";
    } else {
        document.body.classList.remove("dark");
        themeToggle.innerHTML = "🌙";
    }

    themeToggle.addEventListener("click", () => {
        document.body.classList.toggle("dark");
        if (document.body.classList.contains("dark")) {
            themeToggle.innerHTML = "☀️";
            localStorage.setItem("theme", "dark");
        } else {
            themeToggle.innerHTML = "🌙";
            localStorage.setItem("theme", "light");
        }
    });

    // Modal Variables
    const projectModal = document.getElementById("project-modal");
    const modalTitle = document.getElementById("modal-title");
    const projectForm = document.getElementById("project-form");
    const btnSubmit = document.getElementById("btn-submit-modal");
    
    const inputId = document.getElementById("project-id");
    const inputTitle = document.getElementById("project-title");
    const inputCategory = document.getElementById("project-category");
    const inputDescription = document.getElementById("project-description");
    const inputLink = document.getElementById("project-link");

    // Open Add Modal
    window.openAddModal = () => {
        // Reset form
        projectForm.reset();
        inputId.value = "";
        
        // Configure for CREATE
        modalTitle.textContent = "Tambah Proyek Baru";
        btnSubmit.name = "add_project";
        btnSubmit.textContent = "Tambah Proyek";
        
        // Show Modal
        projectModal.classList.add("active");
        document.body.style.overflow = "hidden"; // Prevent background scroll
    };

    // Open Edit Modal
    window.openEditModal = (id, title, category, description, link) => {
        // Prefill form
        inputId.value = id;
        inputTitle.value = title;
        inputCategory.value = category;
        inputDescription.value = description;
        inputLink.value = link;

        // Configure for UPDATE
        modalTitle.textContent = "Edit Proyek";
        btnSubmit.name = "edit_project";
        btnSubmit.textContent = "Simpan Perubahan";

        // Show Modal
        projectModal.classList.add("active");
        document.body.style.overflow = "hidden";
    };

    // Close Modal
    window.closeModal = () => {
        projectModal.classList.remove("active");
        document.body.style.overflow = ""; // Re-enable background scroll
    };

    // Close modal when clicking outside the container
    projectModal.addEventListener("click", (e) => {
        if (e.target === projectModal) {
            closeModal();
        }
    });

    // Form validation before submit
    projectForm.addEventListener("submit", (e) => {
        const titleVal = inputTitle.value.trim();
        const categoryVal = inputCategory.value.trim();
        const descVal = inputDescription.value.trim();

        if (titleVal === "" || categoryVal === "" || descVal === "") {
            e.preventDefault();
            alert("Harap isi semua kolom wajib (Judul, Kategori, dan Deskripsi)!");
        }
    });

    // Polish Navbar on Scroll
    const navbar = document.querySelector(".navbar");
    window.addEventListener("scroll", () => {
        if (window.scrollY > 20) {
            navbar.style.boxShadow = "var(--shadow-md)";
            navbar.style.padding = "0 6%";
            navbar.style.height = "65px";
        } else {
            navbar.style.boxShadow = "";
            navbar.style.padding = "0 8%";
            navbar.style.height = "var(--navbar-height)";
        }
    });
});
