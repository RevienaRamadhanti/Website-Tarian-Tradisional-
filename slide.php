<?php
$images = [
    'images/didik1.png',
    'images/didik2.png',
    'images/didik3.png',
    'images/didik4.png',
];
$labels = ['Slide 1', 'Slide 2', 'Slide 3', 'Slide 4'];
$total = count($images);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Image Slider</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fff;
            font-family: sans-serif;
            overflow-x: hidden;
        }

        .slider-section {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .slider-track-wrap {
            display: flex;
            align-items: center;
            height: 404px;
        }

        .slide {
            width: 718px;
            height: 404px;
            flex-shrink: 0;
            overflow: hidden;
            margin: 0 10px;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .slide-placeholder {
            width: 100%;
            height: 100%;
            background: #e0e0e0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            gap: 10px;
            border: 2px dashed #ccc;
        }

        .slide-placeholder span {
            font-size: 40px;
            opacity: 0.5;
        }

        .slider-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 80px 0;
        }

        .btn-prev,
        .btn-next {
            width: 58px;
            height: 55px;
            border-radius: 50%;
            border: 1.5px solid #aaa;
            background: transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.2s, background 0.2s;
        }

        .btn-prev:hover,
        .btn-next:hover {
            border-color: #333;
            background: rgba(0, 0, 0, 0.05);
        }

        .btn-prev svg,
        .btn-next svg {
            width: 18px;
            height: 18px;
            stroke: #333;
            stroke-width: 2;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
    </style>
</head>

<body>

    <div class="slider-section" id="sliderSection">
        <div class="slider-track-wrap" id="sliderTrack">
            <?php foreach ($images as $i => $src): ?>
                <div class="slide" data-index="<?= $i ?>">
                    <?php if (!empty($src)): ?>
                        <img src="<?= htmlspecialchars($src) ?>" alt="<?= $labels[$i] ?>">
                    <?php else: ?>
                        <div class="slide-placeholder">
                            <span>🖼️</span>
                            <p><?= $labels[$i] ?> — 718×404</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="slider-controls">
        <button class="btn-prev" id="btnPrev" aria-label="Sebelumnya">
            <svg viewBox="0 0 24 24">
                <polyline points="15 18 9 12 15 6" />
            </svg>
        </button>
        <button class="btn-next" id="btnNext" aria-label="Berikutnya">
            <svg viewBox="0 0 24 24">
                <polyline points="9 6 15 12 9 18" />
            </svg>
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const TOTAL = <?= $total ?>;
            const SLIDE_W = 718;
            const GAP = 20;
            const STEP = SLIDE_W + GAP;

            const track = document.getElementById('sliderTrack');
            const section = document.getElementById('sliderSection');

            // Clone slide terakhir → depan, clone slide pertama → belakang
            // Urutan: [clone4, slide1, slide2, slide3, slide4, clone1]
            const origSlides = Array.from(track.children);
            track.insertBefore(origSlides[TOTAL - 1].cloneNode(true), origSlides[0]);
            track.appendChild(origSlides[0].cloneNode(true));

            let current = 1; // mulai di slide1 (index DOM 1)

            function getOffset(idx) {
                const vw = section.offsetWidth;
                return (vw / 2) - (idx * STEP) - (SLIDE_W / 2) - (GAP / 2);
            }

            function moveTo(idx, animate) {
                track.style.transition = animate ? 'transform 0.55s cubic-bezier(0.77, 0, 0.175, 1)' : 'none';
                track.style.transform = `translateX(${getOffset(idx)}px)`;
            }

            // Posisi awal tanpa animasi
            moveTo(current, false);

            // Setelah animasi: kalau di clone, lompat diam-diam ke slide asli
            track.addEventListener('transitionend', () => {
                if (current === 0) {
                    current = TOTAL;
                    moveTo(current, false);
                } else if (current === TOTAL + 1) {
                    current = 1;
                    moveTo(current, false);
                }
            });

            function prev() { moveTo(--current, true); }
            function next() { moveTo(++current, true); }

            document.getElementById('btnPrev').addEventListener('click', prev);
            document.getElementById('btnNext').addEventListener('click', next);

            document.addEventListener('keydown', e => {
                if (e.key === 'ArrowLeft') prev();
                if (e.key === 'ArrowRight') next();
            });

            window.addEventListener('resize', () => moveTo(current, false));
        });
    </script>

</body>

</html>