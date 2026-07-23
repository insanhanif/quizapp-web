import "./bootstrap";
import "admin-lte/dist/js/adminlte.min.js";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

import Swal from "sweetalert2";
window.Swal = Swal;

import Chart from "chart.js/auto";
window.Chart = Chart;

// Inisialisasi Fitur setelah DOM Siap
document.addEventListener("DOMContentLoaded", () => {
    // 1. Sidebar Toggle (Mobile)
    const toggle = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");
    const overlay = document.querySelector(".sidebar-overlay");

    if (toggle && sidebar && overlay) {
        toggle.addEventListener("click", () => {
            sidebar.classList.toggle("show");
            overlay.classList.toggle("show");
        });

        overlay.addEventListener("click", () => {
            sidebar.classList.remove("show");
            overlay.classList.remove("show");
        });
    }

    // 2. SweetAlert2 Toast Notification
    const toast = document.body.dataset.toast;
    const toastType = document.body.dataset.toastType;

    if (toast) {
        Swal.fire({
            toast: true,
            position: "top-end",
            icon: toastType || "success",
            title: toast,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
        });
    }
});
