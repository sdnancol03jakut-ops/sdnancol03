<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Profil Admin</title>

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                background-attachment: fixed;
                color: #2d3748;
                min-height: 100vh;
                padding: 40px 20px;
                position: relative;
                overflow-x: hidden;
            }

            /* Animated background elements */
            body::before {
                content: '';
                position: fixed;
                width: 500px;
                height: 500px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                top: -250px;
                right: -250px;
                animation: float 20s ease-in-out infinite;
                z-index: 0;
            }

            body::after {
                content: '';
                position: fixed;
                width: 400px;
                height: 400px;
                background: rgba(255, 255, 255, 0.08);
                border-radius: 50%;
                bottom: -200px;
                left: -200px;
                animation: float 15s ease-in-out infinite reverse;
                z-index: 0;
            }

            @keyframes float {
                0%, 100% { transform: translate(0, 0) rotate(0deg); }
                33% { transform: translate(30px, -30px) rotate(120deg); }
                66% { transform: translate(-20px, 20px) rotate(240deg); }
            }

            .container {
                max-width: 1400px;
                margin: 0 auto;
                position: relative;
                z-index: 1;
            }

            .header {
                text-align: center;
                margin-bottom: 40px;
                position: relative;
            }

            .header h1 {
                font-size: 32px;
                font-weight: 700;
                color: white;
                margin-bottom: 8px;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            }

            .header p {
                font-size: 16px;
                color: rgba(255, 255, 255, 0.9);
            }

            .header-actions {
                position: absolute;
                top: 0;
                right: 0;
                display: flex;
                gap: 12px;
                flex-wrap: wrap;
            }

            .logout-btn {
                position: static;
            }

            .btn-logout {
                padding: 10px 20px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
                border: none;
                background: #e2e8f0;
                color: #4a5568;
                text-decoration: none;
                display: inline-block;
            }

            .btn-logout:hover {
                background: #cbd5e0;
                transform: translateY(-2px);
            }

            .btn-token-info {
                padding: 10px 20px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
                border: none;
                background: #10b981;
                color: white;
                text-decoration: none;
                display: inline-block;
                box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
            }

            .btn-token-info:hover {
                background: #059669;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            }

            .teachers-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 24px;
                margin-top: 40px;
            }

            .profile-card {
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(20px);
                border-radius: 20px;
                padding: 30px 25px;
                text-align: center;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1), 
                            inset 0 1px 0 rgba(255, 255, 255, 0.2);
                transition: all 0.3s ease;
                position: relative;
                overflow: visible;
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .profile-card:hover {
                transform: translateY(-8px);
                background: rgba(255, 255, 255, 0.2);
                box-shadow: 0 12px 48px rgba(0, 0, 0, 0.2),
                            inset 0 1px 0 rgba(255, 255, 255, 0.3);
            }

            .avatar-container {
                position: relative;
                display: inline-block;
                margin-bottom: 20px;
            }

            .avatar {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0.2) 100%);
                margin: 0 auto;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 40px;
                font-weight: 600;
                color: white;
                border: 4px solid rgba(255, 255, 255, 0.4);
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2),
                            inset 0 1px 0 rgba(255, 255, 255, 0.3);
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                object-fit: cover;
                backdrop-filter: blur(10px);
            }

            .avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }

            .avatar-upload-btn {
                position: absolute;
                bottom: 0;
                right: 0;
                width: 36px;
                height: 36px;
                background: rgba(102, 126, 234, 0.9);
                backdrop-filter: blur(10px);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.3s ease;
                border: 3px solid rgba(255, 255, 255, 0.5);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                opacity: 0;
                transform: scale(0.8);
            }

            .profile-card:hover .avatar-upload-btn {
                opacity: 1;
                transform: scale(1);
            }

            .avatar-upload-btn:hover {
                background: rgba(118, 75, 162, 0.9);
                transform: scale(1.1);
                box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
            }

            .avatar-upload-btn svg {
                width: 18px;
                height: 18px;
                fill: white;
            }

            .avatar-initials {
                display: block;
            }

            .avatar img {
                display: block;
            }

            .avatar-input {
                display: none;
            }

            .teacher-name {
                font-size: 18px;
                font-weight: 600;
                color: white;
                margin-bottom: 8px;
                line-height: 1.4;
                text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            }

            .teacher-title {
                font-size: 13px;
                color: rgba(255, 255, 255, 0.85);
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .card-number {
                position: absolute;
                top: 15px;
                right: 15px;
                width: 32px;
                height: 32px;
                background: rgba(255, 255, 255, 0.25);
                backdrop-filter: blur(10px);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 13px;
                font-weight: 600;
                color: white;
                border: 2px solid rgba(255, 255, 255, 0.3);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .upload-loading {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 40px;
                height: 40px;
                border: 3px solid rgba(255, 255, 255, 0.3);
                border-top-color: white;
                border-radius: 50%;
                animation: spin 0.8s linear infinite;
            }

            @keyframes spin {
                to { transform: translate(-50%, -50%) rotate(360deg); }
            }

            .upload-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                border-radius: 50%;
                display: none;
                align-items: center;
                justify-content: center;
            }

            .upload-overlay.active {
                display: flex;
            }

            @media (max-width: 768px) {
                .header h1 {
                    font-size: 24px;
                }

                body {
                    padding: 20px 15px;
                }

                .header-actions {
                    position: static;
                    margin-top: 20px;
                    display: flex;
                    justify-content: center;
                    flex-wrap: wrap;
                    gap: 10px;
                }

                .logout-btn {
                    position: static;
                }

                .teachers-grid {
                    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                    gap: 20px;
                    margin-top: 30px;
                }

                .profile-card {
                    padding: 25px 20px;
                }

                .avatar {
                    width: 100px;
                    height: 100px;
                    font-size: 32px;
                }

                .teacher-name {
                    font-size: 16px;
                }
            }

            @media (max-width: 480px) {
                .teachers-grid {
                    grid-template-columns: 1fr;
                    gap: 16px;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <div class="header-actions">
                    <a href="{{ route('admin.token-info') }}" target="_blank" class="btn-token-info">
                        📄 Token Info
                    </a>
                    <div class="logout-btn">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    </div>
                </div>
                <h1>DAFTAR GURU</h1>
                <p>SDN ANCOL 03 - Progress Pelaporan</p>
            </div>

            <div class="teachers-grid">
                @php
                    $teachers = [
                        'Ali Hamzah Al Husainy',
                        'Ayub, S.Ag',
                        'Danang Hermansyah',
                        'Deasy Mutiatara',
                        'ELIN NURYATI',
                        'Endang Sri Puspito Rini',
                        'Endra Asih Dwiyani',
                        'Eti Bariroh',
                        'Ida Hastuti Buamona',
                        'Ika',
                        'Indrawati Sagita',
                        'Kiswatun Nijwah',
                        'Meta Mulia Istikhasari',
                        'Mudin',
                        'Ni\'mah Nuwairoh',
                        'Novi Nurhayati',
                        'Pida Budiarti',
                        'RETNO SETIA NINGSIH',
                        'Sabardiman',
                        'Sudarwatiniyati',
                        'Yuni Rostina Bunga Asih'
                    ];
                @endphp

                @foreach($teachers as $index => $teacher)
                    @php
                        $words = explode(' ', $teacher);
                        $initials = '';
                        if (count($words) >= 2) {
                            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[count($words) - 1], 0, 1));
                        } else {
                            $initials = strtoupper(substr($teacher, 0, 2));
                        }
                        $teacherId = 'teacher-' . ($index + 1);
                    @endphp
                    <div class="profile-card" data-teacher-id="{{ $teacherId }}" data-teacher-name="{{ $teacher }}">
                        <div class="card-number">{{ $index + 1 }}</div>
                        <div class="avatar-container">
                            <div class="avatar" id="avatar-{{ $teacherId }}">
                                <span class="avatar-initials">{{ $initials }}</span>
                            </div>
                            <div class="upload-overlay" id="overlay-{{ $teacherId }}">
                                <div class="upload-loading"></div>
                            </div>
                            <label for="photo-input-{{ $teacherId }}" class="avatar-upload-btn" title="Ubah Foto">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                            </label>
                            <input type="file" 
                                   id="photo-input-{{ $teacherId }}" 
                                   class="avatar-input" 
                                   accept="image/*"
                                   data-teacher-id="{{ $teacherId }}"
                                   data-teacher-name="{{ $teacher }}">
                        </div>
                        <div class="teacher-name">{{ $teacher }}</div>
                        <div class="teacher-title">Guru SDN Ancol 03</div>
                    </div>
                @endforeach
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const photoInputs = document.querySelectorAll('.avatar-input');
                
                // Load saved photos from localStorage and server
                photoInputs.forEach(input => {
                    const teacherId = input.dataset.teacherId;
                    const teacherName = input.dataset.teacherName;
                    const avatar = document.getElementById(`avatar-${teacherId}`);
                    
                    // Try to load from localStorage first
                    const savedPhoto = localStorage.getItem(`teacher-photo-${teacherId}`);
                    if (savedPhoto) {
                        avatar.innerHTML = `<img src="${savedPhoto}" alt="Profile Photo">`;
                    } else {
                        // Try to load from server
                        fetch(`{{ route('teacher.get-photo') }}?teacher_name=${encodeURIComponent(teacherName)}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success && data.url) {
                                    avatar.innerHTML = `<img src="${data.url}" alt="Profile Photo">`;
                                    localStorage.setItem(`teacher-photo-${teacherId}`, data.url);
                                }
                            })
                            .catch(error => {
                                // Silently fail if no photo exists
                                console.log('No photo found for', teacherName);
                            });
                    }
                });

                photoInputs.forEach(input => {
                    input.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (!file) return;

                        const teacherId = input.dataset.teacherId;
                        const teacherName = input.dataset.teacherName;
                        const avatar = document.getElementById(`avatar-${teacherId}`);
                        const overlay = document.getElementById(`overlay-${teacherId}`);

                        // Validate file type
                        if (!file.type.startsWith('image/')) {
                            alert('Silakan pilih file gambar!');
                            return;
                        }

                        // Validate file size (max 2MB)
                        if (file.size > 2 * 1024 * 1024) {
                            alert('Ukuran file maksimal 2MB!');
                            return;
                        }

                        // Show loading
                        overlay.classList.add('active');

                        // Create FormData
                        const formData = new FormData();
                        formData.append('photo', file);
                        formData.append('teacher_name', teacherName);
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                        // Upload photo
                        fetch('{{ route("teacher.upload-photo") }}', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            overlay.classList.remove('active');
                            
                            if (data.success && data.url) {
                                // Use server URL
                                avatar.innerHTML = `<img src="${data.url}" alt="Profile Photo">`;
                                // Save to localStorage
                                localStorage.setItem(`teacher-photo-${teacherId}`, data.url);
                            } else {
                                alert('Gagal mengupload foto: ' + (data.message || 'Terjadi kesalahan'));
                            }
                        })
                        .catch(error => {
                            overlay.classList.remove('active');
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat mengupload foto');
                        });
                    });
                });
            });
        </script>
    </body>
</html>
