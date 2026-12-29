<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090b12">
    <meta name="description" content="Portofolio Caesar Elang Paksi — Software Engineer & Developer dari Kediri, Indonesia.">
    <title>Caesar Elang Paksi — Software Engineer & Developer</title>
    <link rel="icon" type="image/png" href="{{ asset('CaeCode.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <div class="page-glow page-glow-one" aria-hidden="true"></div>
    <div class="page-glow page-glow-two" aria-hidden="true"></div>
    <div class="noise" aria-hidden="true"></div>

    <header class="site-header">
        <nav class="nav-shell glass" aria-label="Navigasi utama">
            <div class="nav-links" id="primary-navigation">
                <a href="#home" data-section="home" aria-label="Beranda" aria-current="location">
                    <i class="fa-solid fa-house" aria-hidden="true"></i><span class="nav-label">Beranda</span>
                </a>
                <a href="#about" data-section="about" aria-label="Tentang">
                    <i class="fa-solid fa-user-astronaut" aria-hidden="true"></i><span class="nav-label">Tentang</span>
                </a>
                <a href="#skills" data-section="skills" aria-label="Keahlian">
                    <i class="fa-solid fa-code" aria-hidden="true"></i><span class="nav-label">Keahlian</span>
                </a>
                <a href="#projects" data-section="projects" aria-label="Proyek">
                    <i class="fa-solid fa-cubes" aria-hidden="true"></i><span class="nav-label">Proyek</span>
                </a>
                <a href="#contact" data-section="contact" aria-label="Kontak">
                    <i class="fa-regular fa-paper-plane" aria-hidden="true"></i><span class="nav-label">Kontak</span>
                </a>
                <a class="nav-cta" href="{{ asset('cv-caesar-elang.pdf') }}" aria-label="Unduh CV" download="CV-Caesar-Elang-Paksi.pdf">
                    <i class="fa-solid fa-download" aria-hidden="true"></i><span class="nav-label">CV</span>
                </a>
            </div>
        </nav>
    </header>

    <main id="main">
        @php
            $technologyGroups = [
                [
                    'name' => 'Mobile Development',
                    'icon' => 'fa-mobile-screen-button',
                    'tone' => 'icon-lime',
                    'description' => 'Aplikasi Android dan mobile yang praktis, cepat, dan nyaman dipakai.',
                    'technologies' => [
                        ['Kotlin', 'kotlin', '7F52FF'], ['Android', 'android', '3DDC84'],
                        ['Java', 'openjdk', 'ED8B00'], ['Flutter', 'flutter', '02569B'],
                    ],
                ],
                [
                    'name' => 'IoT & Hardware',
                    'icon' => 'fa-microchip',
                    'tone' => 'icon-cyan',
                    'description' => 'Menghubungkan sensor, perangkat, dan sistem yang merespons dunia nyata.',
                    'technologies' => [
                        ['Arduino', 'arduino', '00979D'], ['ESP32', 'espressif', 'E7352C'],
                        ['Raspberry Pi', 'raspberrypi', 'A22846'], ['MicroPython', 'micropython', '2B5B84'],
                        ['Python', 'python', '3776AB'],
                    ],
                ],
                [
                    'name' => 'Backend & Web',
                    'icon' => 'fa-code',
                    'tone' => 'icon-purple',
                    'description' => 'Bahasa, framework, database, dan tools untuk membangun produk end-to-end.',
                    'technologies' => [
                        ['JavaScript', 'javascript', 'F7DF1E'], ['TypeScript', 'typescript', '3178C6'],
                        ['Go', 'go', '00ADD8'], ['Rust', 'rust', 'FFFFFF'], ['PHP', 'php', '777BB4'],
                        ['Next.js', 'nextdotjs', 'FFFFFF'], ['Node.js', 'nodedotjs', '5FA04E'],
                        ['AdonisJS', 'adonisjs', '5A45FF'], ['Lumen', null, 'E74430'],
                        ['Laravel', 'laravel', 'FF2D20'], ['CodeIgniter', 'codeigniter', 'EF4223'],
                        ['Bootstrap', 'bootstrap', '7952B3'], ['PostgreSQL', 'postgresql', '4169E1'],
                        ['Redis', 'redis', 'FF4438'], ['MySQL', 'mysql', '4479A1'],
                        ['Firebase', 'firebase', 'DD2C00'], ['Supabase', 'supabase', '3FCF8E'],
                        ['Docker', 'docker', '2496ED'], ['Apidog', null, '7B61FF'],
                        ['Antigravity', null, 'C6F36B'], ['GitLab', 'gitlab', 'FC6D26'],
                        ['Sourcetree', null, '2684FF'], ['Git', 'git', 'F05032'],
                        ['Postman', 'postman', 'FF6C37'],
                    ],
                ],
                [
                    'name' => 'Design & 3D',
                    'icon' => 'fa-wand-magic-sparkles',
                    'tone' => 'icon-orange',
                    'description' => 'Merancang antarmuka, visual, dan bentuk dari layar hingga ruang 3D.',
                    'technologies' => [
                        ['Figma', 'figma', 'F24E1E'], ['Blender', 'blender', 'E87D0D'],
                        ['SketchUp', 'sketchup', '005F9E'],
                    ],
                ],
            ];
            $technologyFallbacks = [
                'Lumen' => 'fa-bolt',
                'Apidog' => 'fa-plug',
                'Antigravity' => 'fa-wand-magic-sparkles',
                'Sourcetree' => 'fa-code-branch',
            ];
            $portraitOrbitTechnologies = [];
            foreach ($technologyGroups as $group) {
                foreach ($group['technologies'] as $technology) {
                    $portraitOrbitTechnologies[] = $technology;
                }
            }
            $portraitOrbitDuration = 48;
        @endphp

        <section class="hero section-wrap" id="home">
            <div class="hero-copy">
                <p class="eyebrow"><span class="live-dot"></span> SOFTWARE ENGINEER <span class="eyebrow-year">· KEDIRI, INDONESIA</span></p>
                <h1>Caesar Elang<br><span class="headline-gradient">Paksi.</span></h1>
                <p class="hero-intro">Saya merancang dan membangun Website, Aplikasi, serta perangkat IoT dari ide sampai siap digunakan.</p>
                <div class="role-line"><span class="typed-role" data-roles="Software Engineer|Software Developer|Full-Stack Developer|Mobile & IoT Developer"></span><span class="typing-caret" aria-hidden="true"></span></div>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projects">Jelajahi karya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a class="button button-quiet" href="mailto:caesarelangpaksi@gmail.com"><i class="fa-regular fa-paper-plane" aria-hidden="true"></i> Hubungi saya</a>
                </div>
                <div class="hero-meta">
                    <div class="avatar-stack" aria-hidden="true">
                        <img src="{{ asset('profile.png') }}" alt="">
                        <span class="avatar-status"></span>
                    </div>
                    <span>Berbasis di <strong>Kediri, Indonesia</strong></span>
                    <span class="meta-separator"></span>
                    <span class="availability"><i class="fa-solid fa-circle" aria-hidden="true"></i> Terbuka untuk kolaborasi</span>
                </div>
            </div>

            <div class="hero-art" aria-label="Foto Caesar Elang Paksi">
                <div class="portrait-halo" aria-hidden="true"></div>
                <div class="portrait-ring portrait-ring-one" aria-hidden="true"></div>
                <div class="portrait-ring portrait-ring-two" aria-hidden="true"></div>
                <div class="portrait-grid" aria-hidden="true"></div>
                <div class="portrait-orbit-track" aria-hidden="true">
                    @foreach ($portraitOrbitTechnologies as $orbitIndex => [$name, $icon, $color])
                        <span class="portrait-orbit-logo" style="--orbit-angle: {{ $orbitIndex / count($portraitOrbitTechnologies) }}turn; --orbit-delay: -{{ round(($orbitIndex / count($portraitOrbitTechnologies)) * $portraitOrbitDuration, 2) }}s; --orbit-duration: {{ $portraitOrbitDuration }}s">
                            <span class="portrait-orbit-icon">
                                @if ($icon)
                                    <img src="https://cdn.simpleicons.org/{{ $icon }}/{{ $color }}" alt="">
                                @else
                                    <i class="fa-solid {{ $technologyFallbacks[$name] ?? 'fa-code' }}"></i>
                                @endif
                            </span>
                        </span>
                    @endforeach
                </div>
                <img class="hero-portrait" src="{{ asset('profile.png') }}" alt="Caesar Elang Paksi" fetchpriority="high">
            </div>
            <a class="scroll-cue" href="#about"><span></span> GULIR UNTUK MENJELAJAH</a>
        </section>

        <section class="about section-wrap section-pad" id="about">
            <div class="section-heading reveal">
                <p class="eyebrow">01 — TENTANG SAYA</p>
                <h2>Saya suka membuat<br><span class="headline-gradient">software yang berguna.</span></h2>
            </div>
            <div class="about-grid">
                <div class="about-story reveal">
                    <p class="lead-copy">Saya <span class="text-accent">Caesar Elang Paksi</span>, software engineer & developer yang senang mengubah masalah sehari-hari menjadi produk digital yang berguna.</p>
                    <p>Latar belakang Manajemen Informatika membentuk cara saya melihat software secara menyeluruh: memahami kebutuhan, merancang pengalaman, membangun sistem, lalu memastikan semuanya berjalan baik. Saya menikmati proses mengerjakan aplikasi mobile, web dan backend, sampai perangkat IoT yang berinteraksi dengan dunia nyata.</p>
                    <p>Saya juga punya sisi kreatif—UI/UX dan 3D design—serta pengalaman menangani hardware. Kombinasi itu membantu saya melihat produk bukan cuma sebagai kode, tetapi sebagai pengalaman utuh yang dipakai orang.</p>
                    <div class="about-facts">
                        <div><span class="fact-number">16</span><span class="fact-label">Proyek pilihan</span></div>
                        <div><span class="fact-number">4</span><span class="fact-label">Area keahlian</span></div>
                        <div><span class="fact-number">DIII</span><span class="fact-label">Manajemen Informatika</span></div>
                    </div>
                </div>
                <aside class="about-panel glass reveal">
                    <div class="about-panel-glow" aria-hidden="true"></div>
                    <div class="panel-label"><span class="live-dot"></span> CARA SAYA MEMBANGUN</div>
                    <h3>Dari kebutuhan<br>menjadi solusi.</h3>
                    <div class="about-steps">
                        <div><span>01</span><p><strong>Pahami masalah</strong><small>Mulai dari kebutuhan pengguna.</small></p></div>
                        <div><span>02</span><p><strong>Rancang dengan tujuan</strong><small>Alur, antarmuka, dan arsitektur.</small></p></div>
                        <div><span>03</span><p><strong>Bangun sampai siap</strong><small>Kode, integrasi, pengujian, iterasi.</small></p></div>
                    </div>
                    <div class="panel-divider"></div>
                    <div class="profile-detail"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span><small>PENDIDIKAN</small>DIII Manajemen Informatika<br>Politeknik Negeri Malang</span></div>
                    <div class="profile-detail"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span><small>BERBASIS DI</small>Kediri, Jawa Timur, Indonesia</span></div>
                    <a class="text-link" href="{{ asset('cv-caesar-elang.pdf') }}" download="CV-Caesar-Elang-Paksi.pdf">Kenali perjalanan saya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </aside>
            </div>
        </section>

        <section class="skills-section section-wrap section-pad" id="skills">
            <div class="section-heading reveal">
                <p class="eyebrow">02 — YANG SAYA KERJAKAN</p>
                <h2>Toolbox untuk ide besar<span class="accent-dot">.</span></h2>
                <p class="section-description">Dari perangkat keras sampai produk digital, saya senang merakit pengalaman dari ujung ke ujung.</p>
            </div>
            <div class="skills-grid">
                @foreach ($technologyGroups as $group)
                    <article class="skill-card glass reveal">
                        <span class="skill-icon {{ $group['tone'] }}"><i class="fa-solid {{ $group['icon'] }}" aria-hidden="true"></i></span>
                        <h3>{{ $group['name'] }}</h3>
                        <p>{{ $group['description'] }}</p>
                        <div class="skill-tech-lanes">
                            @foreach (array_chunk($group['technologies'], (int) ceil(count($group['technologies']) / 2)) as $rowIndex => $row)
                                <div class="skill-tech-window" role="group" aria-label="Stack {{ $group['name'] }}, baris {{ $rowIndex + 1 }}">
                                    @foreach ([0, 1] as $copyIndex)
                                        <div class="skill-tech-track {{ $rowIndex === 1 ? 'is-reverse' : '' }}" @if ($copyIndex > 0) aria-hidden="true" @endif style="--lane-duration: {{ max(18, count($row) * 2.6) }}s">
                                            @foreach ($row as [$name, $icon, $color])
                                                <span class="skill-tech"><span class="skill-tech-icon">@if ($icon)<img src="https://cdn.simpleicons.org/{{ $icon }}/{{ $color }}" alt="" loading="lazy">@else<i class="fa-solid {{ $technologyFallbacks[$name] ?? 'fa-code' }}" aria-hidden="true"></i>@endif</span>{{ $name }}</span>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        @php
            $projects = [
                ['title' => 'SatriaTracking-IoT', 'category' => 'iot', 'icon' => 'fa-bus', 'description' => 'Aplikasi pelacakan bus Satria Kediri dengan integrasi Arduino untuk pemantauan lokasi real-time.', 'stack' => ['Kotlin', 'Arduino', 'GPS'], 'url' => 'SatriaTracking-IoT'],
                ['title' => 'Presensi IoT Fingerprint', 'category' => 'iot', 'icon' => 'fa-fingerprint', 'description' => 'Sistem absensi otomatis berbasis sensor sidik jari AS608 dan aplikasi Android.', 'stack' => ['Kotlin', 'AS608', 'IoT'], 'url' => 'Aplikasi-Presensi---IoT-Fingerprint'],
                ['title' => 'Sevetion — Seismic Detection', 'category' => 'mobile', 'icon' => 'fa-wave-square', 'description' => 'Aplikasi Android untuk kalibrasi sensor tiga sumbu dan deteksi gelombang seismik.', 'stack' => ['Kotlin', 'Android Sensors'], 'url' => 'Sevetion'],
                ['title' => 'Monitoring Daya Lapangan', 'category' => 'iot', 'icon' => 'fa-bolt', 'description' => 'Monitoring daya dan kontrol lampu lapangan badminton dengan penjadwalan otomatis.', 'stack' => ['Kotlin', 'IoT', 'Smart Lighting'], 'url' => 'Monitoring-Penggunaan-Daya-Lapangan-Badminton-SMAS---IoT'],
                ['title' => 'Feeder Ayam Otomatis', 'category' => 'iot', 'icon' => 'fa-egg', 'description' => 'Otomatisasi pemberian pakan dengan penjadwalan dan kendali manual untuk peternakan.', 'stack' => ['Kotlin', 'IoT', 'Automation'], 'url' => 'Feeder-Ayam-Otomatis---IoT'],
                ['title' => 'Depo Air & Gas — Mobile', 'category' => 'mobile', 'icon' => 'fa-truck-fast', 'description' => 'Aplikasi distribusi multi-peran untuk admin, pengemudi, dan pelanggan dengan navigasi.', 'stack' => ['Kotlin', 'OSRM', 'Xendit'], 'url' => 'Mobile-App-Depo-Air-Gas'],
                ['title' => 'Bengkel Cak Dhi — Mobile', 'category' => 'mobile', 'icon' => 'fa-screwdriver-wrench', 'description' => 'Aplikasi bengkel untuk mengelola layanan dan reservasi kendaraan.', 'stack' => ['Kotlin', 'Native API', 'Booking'], 'url' => 'Mobile-App-Bengkel-Cak-Dhi'],
                ['title' => 'API Bengkel Cak Dhi', 'category' => 'web', 'icon' => 'fa-server', 'description' => 'Backend REST API untuk mendukung aplikasi dan alur manajemen bengkel.', 'stack' => ['PHP', 'REST API', 'MySQL'], 'url' => 'API-Bengkel-Mobil-Cak-Dhi'],
                ['title' => 'ISC Course', 'category' => 'web', 'icon' => 'fa-graduation-cap', 'description' => 'Platform pelatihan online dengan pengelolaan kursus dan sertifikat.', 'stack' => ['Laravel', 'Filament'], 'url' => 'ISC-Course'],
                ['title' => 'Backend Depo Air', 'category' => 'web', 'icon' => 'fa-droplet', 'description' => 'Backend aplikasi mobile dengan navigasi OSRM, geolokasi, dan pembayaran.', 'stack' => ['PHP', 'OSRM', 'Xendit'], 'url' => 'Backend-Depo-Air-Mobile-App'],
                ['title' => 'Rekap Keuangan Filament', 'category' => 'web', 'icon' => 'fa-chart-pie', 'description' => 'Aplikasi untuk rekap keuangan, absensi, dan penggajian karyawan.', 'stack' => ['Laravel', 'Filament', 'HR'], 'url' => 'Rekap-Keuangan---Filament'],
                ['title' => 'Manajemen Karyawan', 'category' => 'web', 'icon' => 'fa-users', 'description' => 'Sistem penggajian, absensi, dan shift dengan dashboard pemantauan.', 'stack' => ['Laravel Blade', 'Payroll'], 'url' => 'Web-Karyawan'],
                ['title' => 'Reservasi Bengkel Mobil', 'category' => 'web', 'icon' => 'fa-calendar-check', 'description' => 'Sistem reservasi dan pengaturan jadwal servis online untuk Bengkel Cak Dhi Pare.', 'stack' => ['Laravel Blade', 'Booking'], 'url' => 'Reservasi-Bengkel-Mobil-'],
                ['title' => 'LAZIZNU — Platform Donasi', 'category' => 'web', 'icon' => 'fa-hand-holding-heart', 'description' => 'Platform donasi online dengan integrasi payment gateway.', 'stack' => ['Laravel Blade', 'Xendit'], 'url' => 'LAZIZNU'],
                ['title' => 'BLK Kabupaten Kediri', 'category' => 'web', 'icon' => 'fa-building-columns', 'description' => 'Website informasi pelatihan dan program ketenagakerjaan untuk layanan publik.', 'stack' => ['Laravel Blade', 'Public Service'], 'url' => 'BLK'],
                ['title' => 'APGI — Web Profile', 'category' => 'web', 'icon' => 'fa-earth-asia', 'description' => 'Website profil organisasi dengan perhatian pada SEO dan performa.', 'stack' => ['Laravel Blade', 'SEO'], 'url' => 'APGI'],
            ];
        @endphp
        <section class="projects-section section-wrap section-pad" id="projects">
            <div class="projects-heading">
                <div class="section-heading reveal"><p class="eyebrow">03 — PILIHAN KARYA</p><h2>Beberapa hal yang<br>pernah saya buat<span class="accent-dot">.</span></h2></div>
                <p class="section-description reveal">Eksperimen, solusi nyata, dan banyak proses belajar—semuanya dimulai dari rasa penasaran.</p>
            </div>
            <div class="project-filters reveal" role="group" aria-label="Filter proyek">
                <button class="filter-button is-active" type="button" data-filter="all" aria-pressed="true">Semua <span>16</span></button>
                <button class="filter-button" type="button" data-filter="mobile" aria-pressed="false">Mobile</button>
                <button class="filter-button" type="button" data-filter="iot" aria-pressed="false">IoT</button>
                <button class="filter-button" type="button" data-filter="web" aria-pressed="false">Web & Backend</button>
            </div>
            <div class="projects-stage" aria-label="Geser atau gunakan tombol panah untuk menjelajahi proyek">
                @foreach ($projects as $index => $project)
                    <article class="project-card glass" data-category="{{ $project['category'] }}" data-index="{{ $index }}" data-title="{{ $project['title'] }}" data-description="{{ $project['description'] }}" data-stack="{{ implode('|', $project['stack']) }}" data-url="{{ $project['url'] }}" tabindex="-1" aria-hidden="true">
                        <div class="project-card-glow" aria-hidden="true"></div>
                        <div class="project-card-top"><span class="project-icon"><i class="fa-solid {{ $project['icon'] }}" aria-hidden="true"></i></span><span class="project-count">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} <span>/ 16</span></span></div>
                        <p class="project-category">{{ ucfirst($project['category']) }} <span>·</span> PILIHAN KARYA</p>
                        <h3>{{ $project['title'] }}</h3>
                        <p class="project-description">{{ $project['description'] }}</p>
                        <div class="project-bottom"><div class="project-tags">@foreach ($project['stack'] as $tag)<span>{{ $tag }}</span>@endforeach</div><span class="project-open">Lihat detail <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span></div>
                    </article>
                @endforeach
            </div>
            <div class="project-controls reveal">
                <div class="project-counter"><span data-project-current>01</span><span class="counter-divider">/</span><span data-project-total>16</span><div class="project-progress"><span data-project-progress></span></div></div>
                <div class="project-dots" aria-label="Pilih proyek"></div>
                <div class="project-arrows"><button type="button" class="project-arrow" data-project-prev aria-label="Proyek sebelumnya"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button><button type="button" class="project-arrow" data-project-next aria-label="Proyek selanjutnya"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button></div>
            </div>
            <div class="github-more reveal"><span>Masih banyak yang sedang dirakit.</span><a class="text-link" href="https://github.com/caesarelang" target="_blank" rel="noopener noreferrer">Lihat GitHub saya <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></div>
        </section>

        <dialog class="project-dialog" aria-labelledby="dialog-title">
            <div class="dialog-panel glass">
                <button class="dialog-close" type="button" aria-label="Tutup detail proyek"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                <span class="dialog-icon"><i class="fa-solid fa-code" aria-hidden="true"></i></span>
                <p class="project-category" data-dialog-category></p>
                <h2 id="dialog-title" data-dialog-title></h2>
                <p class="dialog-description" data-dialog-description></p>
                <div class="dialog-stack" data-dialog-stack></div>
                <a class="button button-primary dialog-link" target="_blank" rel="noopener noreferrer" data-dialog-link>Jelajahi proyek di GitHub <i class="fa-brands fa-github" aria-hidden="true"></i></a>
            </div>
        </dialog>

        <section class="contact-section section-wrap" id="contact">
            <div class="contact-card reveal">
                <div class="contact-orb" aria-hidden="true"></div>
                <p class="eyebrow"><span class="live-dot"></span> PUNYA IDE MENARIK?</p>
                <h2>Mari buat sesuatu<br><span class="headline-gradient">yang berarti.</span></h2>
                <p class="contact-copy">Punya proyek, ide kolaborasi, atau ingin ngobrol soal teknologi? Saya siap mendengarkan.</p>
                <a class="button button-primary" href="mailto:caesarelangpaksi@gmail.com">Mulai percakapan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <div class="contact-email"><i class="fa-regular fa-envelope" aria-hidden="true"></i> caesarelangpaksi@gmail.com</div>
            </div>
        </section>
    </main>

    <footer class="site-footer section-wrap">
        <p class="copyright">© Caesar Elang Paksi 2024</p>
        <div class="footer-socials">
            <a href="https://github.com/caesarelang" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a>
            <a href="https://www.linkedin.com/in/caesar-elang-paksi-317656243/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            <a href="https://instagram.com/caesarelang__" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
        </div>
    </footer>
</body>
</html>
