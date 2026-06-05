<?php
$slides = [
    ['img' => 'images/reogponorogocarousel.png', 'pos' => 'center center'],
    ['img' => 'images/carousel2.png', 'pos' => 'center top'],
    ['img' => 'images/carousel3.png', 'pos' => 'center center'],
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carousel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #111;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .carousel {
            position: relative;
            width: 808.85px;
            height: 400px;
            overflow: hidden;
            background: #000;
            flex-shrink: 0;
        }

        .carousel-track {
            display: flex;
            height: 100%;
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.18, 1);
        }

        .slide {
            flex: 0 0 808.85px;
            height: 400px;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>
</head>

<body>

    <div class="carousel">
        <div class="carousel-track" id="track">
            <?php foreach ($slides as $i => $slide): ?>
                <div class="slide">
                    <img src="<?= htmlspecialchars($slide['img']) ?>" alt="Slide <?= $i + 1 ?>"
                        style="object-position: <?= htmlspecialchars($slide['pos']) ?>;"
                        loading="<?= $i === 0 ? 'eager' : 'lazy' ?>">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        const track = document.getElementById('track');
        const total = <?= count($slides) ?>;
        let current = 0;

        setInterval(() => {
            current = (current + 1) % total;
            track.style.transform = `translateX(-${current * 100}%)`;
        }, 3000);
    </script>

</body>

</html>