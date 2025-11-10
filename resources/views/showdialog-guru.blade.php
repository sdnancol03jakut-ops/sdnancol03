<style>
    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    .modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-content {
        background: #ffffff;
        border-radius: 24px;
        width: 90%;
        max-width: 1000px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        transform: scale(0.8) translateY(20px);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
    }

    .modal-overlay.active .modal-content {
        transform: scale(1) translateY(0);
    }

    .modal-header {
        padding: 30px;
        text-align: center;
        border-bottom: 1px solid #e5e7eb;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px 24px 0 0;
        color: white;
    }

    .modal-profile-picture {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        margin: 0 auto 20px;
        border: 6px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 50px;
        font-weight: 700;
        letter-spacing: 2px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    }

    .modal-teacher-name {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .modal-teacher-nip {
        font-size: 16px;
        font-weight: 400;
        opacity: 0.9;
    }

    .modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
        z-index: 10;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body {
        padding: 40px;
    }

    .menu-section-title {
        font-size: 18px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 20px;
        text-align: center;
        padding-bottom: 10px;
        border-bottom: 2px solid #e5e7eb;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        align-items: stretch;
    }

    .menu-item {
        background: #f8fafc;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #2d3748;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 70px;
        position: relative;
        overflow: hidden;
    }

    .menu-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: left 0.3s ease;
        z-index: 0;
    }

    .menu-item:hover::before {
        left: 0;
    }

    .menu-item:hover {
        border-color: #667eea;
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .menu-item-text {
        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;
        word-wrap: break-word;
        position: relative;
        z-index: 1;
        transition: color 0.3s ease;
    }

    .menu-item:hover .menu-item-text {
        color: white;
    }

    @media (max-width: 768px) {
        .modal-content {
            width: 95%;
            max-height: 95vh;
        }

        .modal-header {
            padding: 20px;
        }

        .modal-profile-picture {
            width: 120px;
            height: 120px;
            font-size: 40px;
        }

        .modal-teacher-name {
            font-size: 22px;
        }

        .modal-body {
            padding: 24px;
        }

        .menu-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .menu-item {
            padding: 14px 10px;
            min-height: 65px;
        }

        .menu-item-text {
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .modal-body {
            padding: 20px;
        }

        .menu-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .menu-item {
            min-height: 60px;
            padding: 12px 8px;
        }

        .menu-item-text {
            font-size: 11px;
        }
    }
</style>

<!-- Modal Dialog -->
<div class="modal-overlay" id="teacherModal">
    <div class="modal-content">
        <button class="modal-close" id="closeModal">&times;</button>
        <div class="modal-header">
            <div class="modal-profile-picture" id="modalProfilePicture"></div>
            <div class="modal-teacher-name" id="modalTeacherName"></div>
            <div class="modal-teacher-nip" id="modalTeacherNip"></div>
        </div>
        <div class="modal-body">
            <div class="menu-section-title">Menu Guru</div>
            <div class="menu-grid" id="menuGrid">
                <a href="#" class="menu-item" data-menu="DAFTAR HADIR">
                    <div class="menu-item-text">DAFTAR HADIR</div>
                </a>
                <a href="#" class="menu-item" data-menu="KKTP">
                    <div class="menu-item-text">KKTP</div>
                </a>
                <a href="#" class="menu-item" data-menu="JURNAL">
                    <div class="menu-item-text">JURNAL</div>
                </a>
                <a href="#" class="menu-item" data-menu="MODUL PEMBELAJARAN">
                    <div class="menu-item-text">MODUL PEMBELAJARAN</div>
                </a>
                <a href="#" class="menu-item" data-menu="ARSIP SOAL">
                    <div class="menu-item-text">ARSIP SOAL</div>
                </a>
                <a href="#" class="menu-item" data-menu="DAFTAR NILAI">
                    <div class="menu-item-text">DAFTAR NILAI</div>
                </a>
                <a href="#" class="menu-item" data-menu="BAHAN AJAR">
                    <div class="menu-item-text">BAHAN AJAR</div>
                </a>
                <a href="#" class="menu-item" data-menu="LAYANAN BK">
                    <div class="menu-item-text">LAYANAN BK</div>
                </a>
                <a href="#" class="menu-item" data-menu="PROTA - PROMES">
                    <div class="menu-item-text">PROTA - PROMES</div>
                </a>
                <a href="#" class="menu-item" data-menu="CAPAIAN & TUJUAN PEMBELAJARAN">
                    <div class="menu-item-text">CAPAIAN & TUJUAN PEMBELAJARAN</div>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Mapping link Google Drive untuk setiap guru
    const guruDriveLinks = {
        'MUDIN': 'https://drive.google.com/drive/folders/1UC9MERYdrjM3ySRSz-Vw_fxajhti5qjY?usp=drive_link',
        'Budi Santoso': 'https://drive.google.com/drive/folders/1y8y9cwJpj7qlWCmSvEEI3DBFidvlBujM?usp=sharing',
        // Tambahkan link untuk guru lainnya di sini
        'Cahya Dewi': '',
        'Eko Firmansyah': '',
        'Gita Handayani': '',
        'Indra Jaya': '',
        'Kartika Lestari': '',
        'Muhammad Nur': '',
        'Oktavia Putri': '',
        'Qori Ramadhan': '',
        'Siti Utami': '',
        'Umar Faruq': '',
        'Wahyu Setiawan': '',
        'Yuni Astuti': '',
        'Ade Bagus': '',
        'Citra Melati': '',
        'Eko Prasetyo': '',
        'Gunawan Taufik': '',
        'Indah Sari': '',
        'Kurniawan': '',
        'Maya Sari': ''
    };

    // Get all profile cards
    const profileCards = document.querySelectorAll('.profile-card');
    const modal = document.getElementById('teacherModal');
    const closeModal = document.getElementById('closeModal');
    const modalProfilePicture = document.getElementById('modalProfilePicture');
    const modalTeacherName = document.getElementById('modalTeacherName');
    const modalTeacherNip = document.getElementById('modalTeacherNip');
    const menuGrid = document.getElementById('menuGrid');
    let currentGuruName = '';

    // Function to update menu links based on selected guru
    function updateMenuLinks(guruName) {
        const driveLink = guruDriveLinks[guruName] || '';
        const menuItems = menuGrid.querySelectorAll('.menu-item');
        const backUrl = '{{ route("profil") }}';
        
        menuItems.forEach(item => {
            const menuName = item.getAttribute('data-menu');
            if (driveLink) {
                item.href = '{{ route("drive") }}?menu=' + encodeURIComponent(menuName) + '&guru=' + encodeURIComponent(guruName) + '&link=' + encodeURIComponent(driveLink) + '&back=' + encodeURIComponent(backUrl);
            } else {
                item.href = '{{ route("drive") }}?menu=' + encodeURIComponent(menuName) + '&guru=' + encodeURIComponent(guruName) + '&back=' + encodeURIComponent(backUrl);
            }
        });
    }

    // Open modal when profile card is clicked
    profileCards.forEach(card => {
        card.addEventListener('click', function() {
            const initial = this.getAttribute('data-initial');
            const name = this.getAttribute('data-name');
            const nip = this.getAttribute('data-nip');
            const guruName = this.getAttribute('data-guru-name');

            // Update modal content
            modalProfilePicture.textContent = initial;
            modalTeacherName.textContent = name;
            modalTeacherNip.textContent = 'NIP: ' + nip;

            // Store current guru name and update menu links
            currentGuruName = guruName;
            updateMenuLinks(guruName);

            // Show modal with smooth animation
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    // Close modal when close button is clicked
    if (closeModal) {
        closeModal.addEventListener('click', function() {
            closeModalHandler();
        });
    }

    // Close modal when clicking outside
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModalHandler();
            }
        });
    }

    // Close modal function
    function closeModalHandler() {
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
            closeModalHandler();
        }
    });
</script>

