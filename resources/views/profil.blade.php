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
                background: #f5f7fa;
                background-image: 
                    radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.03) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                    radial-gradient(circle at 40% 20%, rgba(120, 119, 198, 0.02) 0%, transparent 50%);
                color: #1f2933;
                min-height: 100vh;
                padding: 40px 20px;
            }

            .container {
                max-width: 1400px;
                margin: 0 auto;
            }

            .header {
                text-align: center;
                margin-bottom: 40px;
                position: relative;
            }

            .header h1 {
                font-size: 32px;
                font-weight: 700;
                color: #2d3748;
                margin-bottom: 8px;
            }

            .header p {
                font-size: 16px;
                color: #718096;
            }

            .logout-btn {
                position: absolute;
                top: 0;
                right: 0;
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

            @media (max-width: 768px) {
                .logout-btn {
                    position: static;
                    margin-top: 20px;
                    display: flex;
                    justify-content: center;
                }
            }

            .profiles-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 24px;
                justify-items: center;
            }

            .profile-card {
                background: #ffffff;
                border-radius: 16px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
                padding: 24px;
                text-align: center;
                width: 100%;
                max-width: 300px;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                cursor: pointer;
            }

            .profile-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12), 0 4px 8px rgba(0, 0, 0, 0.08);
            }

            .profile-picture {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                margin: 0 auto 20px;
                border: 4px solid #f0f4f8;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
                font-size: 40px;
                font-weight: 600;
                letter-spacing: 1px;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
            }

            .profile-info {
                margin-top: 8px;
            }

            .teacher-name {
                font-size: 18px;
                font-weight: 600;
                color: #2d3748;
                margin-bottom: 8px;
                line-height: 1.4;
            }

            .teacher-nip {
                font-size: 13px;
                font-weight: 500;
                color: #718096;
                letter-spacing: 0.3px;
                line-height: 1.5;
            }

            @media (max-width: 768px) {
                .profiles-grid {
                    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                    gap: 20px;
                }

                .header h1 {
                    font-size: 24px;
                }

                body {
                    padding: 20px 15px;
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
                        'Ni\'mah Nuwairoh',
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
                    <div class="profile-picture">{{ $initials[$i] }}</div>
                    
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
