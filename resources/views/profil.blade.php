<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Profil Guru</title>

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
                color: #1f2933;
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
                margin-bottom: 50px;
                position: relative;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                padding: 30px 40px;
                border-radius: 20px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .header h1 {
                font-size: 36px;
                font-weight: 800;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                margin-bottom: 8px;
                letter-spacing: -0.5px;
            }

            .header p {
                font-size: 18px;
                color: #718096;
                font-weight: 500;
            }

            .logout-btn {
                position: absolute;
                top: 20px;
                right: 20px;
            }

            .btn-logout {
                padding: 12px 24px;
                border-radius: 12px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                border: none;
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: #ffffff;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
                position: relative;
                overflow: hidden;
            }

            .btn-logout::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: translate(-50%, -50%);
                transition: width 0.6s, height 0.6s;
            }

            .btn-logout:hover::before {
                width: 300px;
                height: 300px;
            }

            .btn-logout:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            }

            .btn-logout:active {
                transform: translateY(0);
            }

            @media (max-width: 768px) {
                .logout-btn {
                    position: static;
                    margin-top: 20px;
                    display: flex;
                    justify-content: center;
                }

                .header {
                    padding: 24px 20px;
                }
            }

            .profiles-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 24px;
                justify-items: center;
            }

            .profile-card {
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                border-radius: 24px;
                box-shadow: 
                    0 4px 6px -1px rgba(0, 0, 0, 0.1),
                    0 2px 4px -1px rgba(0, 0, 0, 0.06),
                    0 0 0 1px rgba(102, 126, 234, 0.05);
                padding: 32px 24px;
                text-align: center;
                width: 100%;
                max-width: 300px;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                cursor: pointer;
                border: 1px solid rgba(255, 255, 255, 0.3);
                position: relative;
                overflow: hidden;
                animation: fadeInUp 0.5s ease forwards;
                opacity: 0;
            }

            .profile-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 5px;
                background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                transform: scaleX(0);
                transform-origin: left;
                transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .profile-card::after {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
                opacity: 0;
                transition: opacity 0.4s ease;
                pointer-events: none;
            }

            .profile-card:hover::before {
                transform: scaleX(1);
            }

            .profile-card:hover::after {
                opacity: 1;
            }

            .profile-card:hover {
                transform: translateY(-12px) scale(1.03);
                box-shadow: 
                    0 20px 25px -5px rgba(102, 126, 234, 0.2),
                    0 10px 10px -5px rgba(102, 126, 234, 0.1),
                    0 0 0 1px rgba(102, 126, 234, 0.1);
                border-color: rgba(102, 126, 234, 0.2);
            }

            .profile-picture-wrapper {
                position: relative;
                display: inline-block;
                margin-bottom: 24px;
            }

            .profile-picture {
                width: 140px;
                height: 140px;
                border-radius: 50%;
                margin: 0 auto;
                border: 6px solid rgba(255, 255, 255, 0.9);
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
                font-size: 44px;
                font-weight: 800;
                letter-spacing: 1.5px;
                box-shadow: 
                    0 10px 30px rgba(102, 126, 234, 0.3),
                    0 0 0 8px rgba(102, 126, 234, 0.05),
                    inset 0 2px 4px rgba(255, 255, 255, 0.2);
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                z-index: 1;
            }

            .profile-picture::before {
                content: '';
                position: absolute;
                inset: -8px;
                border-radius: 50%;
                padding: 8px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                -webkit-mask: 
                    linear-gradient(#fff 0 0) content-box, 
                    linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                opacity: 0;
                transition: opacity 0.4s ease;
                z-index: -1;
            }

            .profile-card:hover .profile-picture {
                transform: scale(1.15) rotate(8deg);
                box-shadow: 
                    0 15px 40px rgba(102, 126, 234, 0.4),
                    0 0 0 12px rgba(102, 126, 234, 0.08),
                    inset 0 2px 4px rgba(255, 255, 255, 0.3);
            }

            .profile-card:hover .profile-picture::before {
                opacity: 1;
            }

            .profile-info {
                margin-top: 8px;
                position: relative;
                z-index: 1;
            }

            .teacher-name {
                font-size: 20px;
                font-weight: 800;
                color: #1a202c;
                margin-bottom: 12px;
                line-height: 1.3;
                transition: all 0.3s ease;
                letter-spacing: -0.3px;
            }

            .profile-card:hover .teacher-name {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                transform: translateY(-2px);
            }

            .teacher-nip {
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
                letter-spacing: 0.5px;
                line-height: 1.5;
                padding: 10px 16px;
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
                border-radius: 12px;
                display: inline-block;
                border: 1px solid rgba(102, 126, 234, 0.1);
                transition: all 0.3s ease;
                text-transform: uppercase;
            }

            .profile-card:hover .teacher-nip {
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
                border-color: rgba(102, 126, 234, 0.2);
                color: #475569;
                transform: translateY(-2px);
            }

            .stats-bar {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 16px;
                margin-top: 16px;
                padding-top: 16px;
                border-top: 1px solid rgba(0, 0, 0, 0.05);
            }

            .stat-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
            }

            .stat-value {
                font-size: 18px;
                font-weight: 700;
                color: #667eea;
            }

            .stat-label {
                font-size: 11px;
                color: #718096;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            @media (max-width: 768px) {
                body {
                    padding: 20px 15px;
                }

                .profiles-grid {
                    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                    gap: 20px;
                }

                .header h1 {
                    font-size: 28px;
                }

                .header p {
                    font-size: 16px;
                }

                .profile-card {
                    padding: 28px 20px;
                }

                .profile-picture {
                    width: 120px;
                    height: 120px;
                    font-size: 38px;
                    border-width: 5px;
                }

                .teacher-name {
                    font-size: 18px;
                }

                .teacher-nip {
                    font-size: 11px;
                    padding: 8px 14px;
                }
            }

            @media (min-width: 1200px) {
                .profiles-grid {
                    grid-template-columns: repeat(4, 1fr);
                }
            }

            @media (min-width: 992px) and (max-width: 1199px) {
                .profiles-grid {
                    grid-template-columns: repeat(3, 1fr);
                }
            }

            @media (max-width: 480px) {
                .profiles-grid {
                    grid-template-columns: 1fr;
                }

                .header {
                    padding: 20px 16px;
                }

                .header h1 {
                    font-size: 24px;
                }
            }

            /* Loading animation for cards */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .profile-card:nth-child(1) { animation-delay: 0.05s; }
            .profile-card:nth-child(2) { animation-delay: 0.1s; }
            .profile-card:nth-child(3) { animation-delay: 0.15s; }
            .profile-card:nth-child(4) { animation-delay: 0.2s; }
            .profile-card:nth-child(5) { animation-delay: 0.25s; }
            .profile-card:nth-child(6) { animation-delay: 0.3s; }
            .profile-card:nth-child(7) { animation-delay: 0.35s; }
            .profile-card:nth-child(8) { animation-delay: 0.4s; }
            .profile-card:nth-child(9) { animation-delay: 0.45s; }
            .profile-card:nth-child(10) { animation-delay: 0.5s; }
            .profile-card:nth-child(11) { animation-delay: 0.55s; }
            .profile-card:nth-child(12) { animation-delay: 0.6s; }
            .profile-card:nth-child(13) { animation-delay: 0.65s; }
            .profile-card:nth-child(14) { animation-delay: 0.7s; }
            .profile-card:nth-child(15) { animation-delay: 0.75s; }
            .profile-card:nth-child(16) { animation-delay: 0.8s; }
            .profile-card:nth-child(17) { animation-delay: 0.85s; }
            .profile-card:nth-child(18) { animation-delay: 0.9s; }
            .profile-card:nth-child(19) { animation-delay: 0.95s; }
            .profile-card:nth-child(20) { animation-delay: 1s; }
            .profile-card:nth-child(21) { animation-delay: 1.05s; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <div class="logout-btn">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
                <h1>DAFTAR GURU</h1>
                <p>SDN ANCOL 03</p>
            </div>

            <div class="profiles-grid">
                @php
                    $initials = ['AH', 'AY', 'DH', 'DM', 'EN', 'ER', 'ED', 'EB', 'IB', 'IK', 'IS', 'KN', 'MI', 'MU', 'NN', 'NO', 'PB', 'RN', 'SA', 'SU', 'YA'];
                    $names = [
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
                        'Nimah Nuwairoh',
                        'Novi Nurhayati',
                        'Pida Budiarti',
                        'RETNO SETIA NINGSIH',
                        'Sabardiman',
                        'Sudarwatiniyati',
                        'Yuni Rostina Bunga Asih'
                    ];
                @endphp
                @for($i = 0; $i < 21; $i++)
                <div class="profile-card" 
                     data-initial="{{ $initials[$i] }}"
                     data-name="{{ $names[$i] }}"
                     data-guru-name="{{ $names[$i] }}"
                     data-nip="{{ str_pad(19780000 + ($i + 1), 8, '0', STR_PAD_LEFT) }} {{ str_pad(200500 + ($i + 1), 6, '0', STR_PAD_LEFT) }} 1 {{ str_pad($i + 1, 3, '0', STR_PAD_LEFT) }}">
                    <!-- Foto Profil -->
                    <div class="profile-picture-wrapper">
                        <div class="profile-picture">{{ $initials[$i] }}</div>
                    </div>
                    
                    <!-- Informasi di bawah profil -->
                    <div class="profile-info">
                        <div class="teacher-name">{{ $names[$i] }}</div>
                        <div class="teacher-nip">NIP: {{ str_pad(19780000 + ($i + 1), 8, '0', STR_PAD_LEFT) }} {{ str_pad(200500 + ($i + 1), 6, '0', STR_PAD_LEFT) }} 1 {{ str_pad($i + 1, 3, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
                @endfor
            </div>
        </div>

        @include('showdialog-guru')
    </body>
</html>
