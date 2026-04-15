@php
    $themeChoice = $school['theme'] ?? 'pink';
    $themes = [
        'green'  => ['p' => '#2e7d32', 'd' => '#1b5e20', 'a' => '#81c784', 'bg' => '#f1f8e9'],
        'red'    => ['p' => '#800000', 'd' => '#4a0000', 'a' => '#a52a2a', 'bg' => '#fdfafb'],
        'pink'   => ['p' => '#e91e63', 'd' => '#c2185b', 'a' => '#f06292', 'bg' => '#fff5f8'],
        'blue'   => ['p' => '#1565c0', 'd' => '#0d47a1', 'a' => '#64b5f6', 'bg' => '#e3f2fd'],
        'yellow' => ['p' => '#fbc02d', 'd' => '#f9a825', 'a' => '#fff176', 'bg' => '#fffde7'],
        'purple' => ['p' => '#6a1b9a', 'd' => '#4a148c', 'a' => '#ba68c8', 'bg' => '#f3e5f5'],
        'gray'   => ['p' => '#455a64', 'd' => '#263238', 'a' => '#90a4ae', 'bg' => '#eceff1'],
    ];
    $c = $themes[$themeChoice] ?? $themes['pink'];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $school['school_name'] ?? 'Katalog Sekolah' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: {{ $c['p'] }};
            --primary-dark: {{ $c['d'] }};
            --accent: {{ $c['a'] }};
            --bg: {{ $c['bg'] }};
            --white: #ffffff;
            --text-main: #2c3e50;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg); color: var(--text-main); min-height: 100vh; display: flex; flex-direction: column; }
        .container { max-width: 1100px; margin: 0 auto; padding: 20px; flex: 1; }

        /* Header */
        header { text-align: center; padding: 30px 20px 20px 20px; }
        header h1 { font-size: 2.5rem; color: var(--primary); font-weight: 600; margin-top: 0; margin-bottom: 5px; line-height: 1.2; }
        .tagline { font-style: italic; color: var(--accent); font-weight: 300; margin-bottom: 8px; font-size: 1.1rem; }
        header p { color: var(--primary-dark); opacity: 0.8; font-size: 0.85rem; }

        /* Grid */
        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; transition: 0.3s; }
        .card { background: var(--white); border-radius: 20px; overflow: hidden; cursor: pointer; position: relative; height: 280px; transition: 0.3s; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .card:hover { transform: scale(1.02); }
        .card img { width: 100%; height: 100%; object-fit: cover; }
        .card-overlay { position: absolute; inset: 0; background: linear-gradient(transparent, var(--primary-dark)); display: flex; align-items: flex-end; padding: 25px; color: white; }

        /* Detail View */
        #detail-view { display: none; background: var(--white); border-radius: 20px; padding: 40px; border-top: 5px solid var(--primary); animation: slideIn 0.5s ease; }
        .detail-layout { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 40px; }

        .btn-back {
            display: inline-flex; align-items: center; gap: 10px; background-color: var(--white);
            color: var(--primary); border: 2px solid var(--primary); padding: 12px 25px;
            border-radius: 50px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-bottom: 30px; text-decoration: none;
        }
        .btn-back:hover { background-color: var(--primary); color: var(--white); transform: translateX(-5px); }

        /* Slider */
        .slider-container { position: relative; border-radius: 15px; overflow: hidden; height: 450px; background: #000; }
        .slider-img { width: 100%; height: 100%; object-fit: cover; display: none; }
        .slider-img.active { display: block; animation: fadeImg 0.5s; }
        .nav-btn { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.3); color: white; border: none; padding: 15px; cursor: pointer; border-radius: 50%; z-index: 10; }
        .nav-btn:hover { background: var(--primary); }

        /* Info & Scroll */
        .detail-info { height: 450px; display: flex; flex-direction: column; }
        .scroll-area { overflow-y: auto; flex-grow: 1; padding-right: 15px; white-space: pre-line; line-height: 1.8; }
        .scroll-area::-webkit-scrollbar { width: 5px; }
        .scroll-area::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        /* CTA */
        .cta-box { text-align: center; padding: 40px; background: var(--bg); border-radius: 20px; border: 2px dashed var(--primary); margin-top: 40px; }
        .btn-spmb { display: inline-block; background: var(--primary); color: white; padding: 18px 45px; border-radius: 50px; text-decoration: none; font-weight: 600; margin-top: 20px; transition: 0.3s; }

        /* Floating WA */
        .whatsapp-float { position: fixed; width: 60px; height: 60px; bottom: 40px; right: 40px; background-color: #25d366; color: #FFF; border-radius: 50px; text-align: center; font-size: 30px; box-shadow: 2px 2px 10px rgba(0,0,0,0.2); z-index: 100; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.3s; }

        footer { background-color: var(--white); text-align: center; padding: 30px 20px; margin-top: 50px; border-top: 1px solid #eee; font-size: 0.9rem; }

        @keyframes fadeImg { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideIn { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @media (max-width: 850px) { .gallery-grid, .detail-layout { grid-template-columns: 1fr; } .slider-container, .detail-info { height: auto; } }
    </style>
</head>
<body>
    <div class="container">
        <header id="main-header">
            @if(!empty($school['school_logo']))
                <div style="margin-bottom: 5px;">
                    <img src="{{ asset('storage/' . $school['school_logo']) }}" alt="Logo Sekolah" style="max-width: 150px; max-height: 100px; object-fit: contain;">
                </div>
            @endif
            <h1>{{ $school['school_name'] ?? 'Katalog Sekolah' }}</h1>
            <div class="tagline">{{ $school['school_tagline'] ?? '' }}</div>
            <p>{{ $school['address'] ?? '' }} | Telp: {{ $school['phone'] ?? '' }}</p>
            <small style="opacity: 0.6;">Email: {{ $school['email'] ?? '' }}</small>
        </header>

        <div class="gallery-grid" id="grid-container">
            @foreach(\App\Models\Category::all() as $cat)
            <div class="card" onclick="showDetail('{{ $cat->slug }}')">
                <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}">
                <div class="card-overlay"><h3>{{ $cat->name }}</h3></div>
            </div>
            @endforeach
        </div>

        <div id="detail-view">
            <button onclick="hideDetail()" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </button>
            
            <div class="detail-layout">
                <div class="slider-container" id="slider-content">
                    <button class="nav-btn" style="left:10px;" onclick="changeSlide(-1)">❮</button>
                    <button class="nav-btn" style="right:10px;" onclick="changeSlide(1)">❯</button>
                </div>
                <div class="detail-info">
                    <h2 id="detail-title" style="color:var(--primary); margin-bottom:15px; font-size: 2rem;"></h2>
                    <div class="scroll-area"><p id="detail-desc"></p></div>
                </div>
            </div>

            <div class="cta-box">
                <h3>{{ $school['cta_judul'] ?? 'Tertarik Bergabung?' }}</h3>
                <p>{{ $school['cta_text'] ?? 'Silakan klik tombol di bawah untuk pendaftaran.' }}</p>
                <a href="{{ $school['cta_url'] ?? '#' }}" class="btn-spmb" target="_blank">
                    <i class="fab fa-whatsapp"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>

    <a href="https://wa.me/{{ $school['whatsapp'] ?? '' }}" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <footer>
        <p>{{ $school['footer_text'] ?? '© 2026 Katalog Sekolah' }}</p>
    </footer>

    <script>
        // DATA DENGAN STRUKTUR BARU (SLIDES ARRAY)
        const schoolData = {
            @foreach(\App\Models\Category::with('galleries')->get() as $cat)
            "{{ $cat->slug }}": {
                slides: [
                    {
                        src: "{{ asset('storage/' . $cat->image) }}",
                        title: "{{ $cat->name }}",
                        desc: `{!! nl2br(e($cat->description)) !!}`
                    },
                    @foreach($cat->galleries as $gal)
                    {
                        src: "{{ asset('storage/' . $gal->image) }}",
                        title: "{{ $gal->title ?? $cat->name }}",
                        desc: `{!! nl2br(e($gal->description ?? '')) !!}`
                    },
                    @endforeach
                ]
            },
            @endforeach
        };

        let currentIdx = 0;
        let activeSlides = [];

        function showDetail(slug) {
            const data = schoolData[slug];
            if(!data) return;

            activeSlides = data.slides;
            currentIdx = 0;

            const s = document.getElementById('slider-content');
            s.querySelectorAll('.slider-img').forEach(i => i.remove());

            activeSlides.forEach((slide, i) => {
                const img = document.createElement('img');
                img.src = slide.src;
                img.className = `slider-img ${i === 0 ? 'active' : ''}`;
                s.appendChild(img);
            });

            updateContent();

            document.getElementById('grid-container').style.display = 'none';
            document.getElementById('main-header').style.display = 'none';
            document.getElementById('detail-view').style.display = 'block';
            window.scrollTo(0,0);
        }

        function updateContent() {
            const current = activeSlides[currentIdx];
            document.getElementById('detail-title').innerText = current.title;
            document.getElementById('detail-desc').innerHTML = current.desc;
        }

        function hideDetail() {
            document.getElementById('grid-container').style.display = 'grid';
            document.getElementById('main-header').style.display = 'block';
            document.getElementById('detail-view').style.display = 'none';
        }

        function changeSlide(n) {
            const imgs = document.querySelectorAll('.slider-img');
            if(imgs.length === 0) return;

            imgs[currentIdx].classList.remove('active');
            currentIdx = (currentIdx + n + imgs.length) % imgs.length;
            imgs[currentIdx].classList.add('active');

            updateContent(); // Update teks saat slide berubah
        }
    </script>
</body>
</html>