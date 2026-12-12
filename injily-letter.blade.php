<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $letterData['title'] }} — {{ $letterData['subtitle'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #121016;
            --card-bg: rgba(255, 250, 244, 0.94);
            --ink: #241d26;
            --muted: #6b5e6d;
            --accent: #c85a7c;
            --accent-soft: rgba(200, 90, 124, 0.14);
            --border: rgba(36, 29, 38, 0.12);
            --shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background-color: var(--bg-dark);
            overflow-x: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 34px 16px 60px;
        }

        .bg-photo {
            position: fixed;
            inset: -20px;
            background-size: cover;
            background-position: center;
            filter: blur(5px) brightness(0.75) saturate(1.06);
            transform: scale(1.05);
            z-index: -2;
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at top, rgba(24, 18, 28, 0.32), rgba(14, 11, 18, 0.68));
            z-index: -1;
        }

        .container {
            width: 100%;
            max-width: 760px;
            position: relative;
            z-index: 1;
        }

        .hero {
            text-align: center;
            margin-bottom: 24px;
            color: #fff8f2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.7);
        }

        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.4rem, 6vw, 3.8rem);
            font-weight: 700;
            line-height: 1.05;
        }

        .hero p {
            margin-top: 8px;
            font-size: clamp(0.95rem, 2.5vw, 1.15rem);
            letter-spacing: 0.08em;
            color: rgba(255, 243, 234, 0.92);
        }

        .panel {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 24px;
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .status-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.86rem;
        }

        .badge {
            background: var(--accent-soft);
            color: var(--ink);
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 600;
        }

        button {
            font-family: inherit;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.16s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        button:active {
            transform: scale(0.97);
        }

        .btn-secondary {
            background: rgba(36, 29, 38, 0.09);
            color: var(--ink);
            padding: 9px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
        }

        .btn-secondary:hover {
            background: rgba(36, 29, 38, 0.16);
        }

        .help-text {
            font-size: 0.86rem;
            color: var(--muted);
            margin-bottom: 16px;
            line-height: 1.5;
        }

        .puzzle-board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            max-width: 480px;
            margin: 0 auto;
            background: rgba(36, 29, 38, 0.08);
            padding: 10px;
            border-radius: 18px;
            border: 1px solid var(--border);
            transition: gap 0.35s ease, padding 0.35s ease, background-color 0.35s ease;
        }

        .puzzle-board.solved {
            gap: 0;
            padding: 0;
            background: transparent;
            border-color: transparent;
            box-shadow: 0 16px 36px rgba(36, 29, 38, 0.18);
        }

        .puzzle-tile {
            position: relative;
            aspect-ratio: 1 / 1;
            border-radius: 10px;
            overflow: hidden;
            background: #fffdf9;
            border: 2px solid transparent;
            user-select: none;
            cursor: grab;
            transition: transform 0.2s ease, border-color 0.2s ease, border-radius 0.35s ease;
        }

        .puzzle-tile:active {
            cursor: grabbing;
        }

        .puzzle-board.solved .puzzle-tile {
            border-radius: 0;
            border-color: transparent;
            cursor: default;
        }

        .puzzle-tile.selected {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 90, 124, 0.32);
            transform: scale(0.97);
            z-index: 2;
        }

        .puzzle-tile.drag-over {
            border-color: #2e9e6b;
            box-shadow: 0 0 0 3px rgba(46, 158, 107, 0.28);
        }

        .tile-rotator {
            width: 100%;
            height: 100%;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .tile-rotator img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        .rotate-btn {
            position: absolute;
            right: 6px;
            bottom: 6px;
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: rgba(36, 29, 38, 0.84);
            color: #fff;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
        }

        .rotate-btn:hover {
            background: var(--accent);
        }

        .puzzle-board.solved .rotate-btn {
            display: none;
        }

        .open-action {
            display: none;
            margin-top: 22px;
            text-align: center;
            animation: fadeUp 0.45s ease forwards;
        }

        .open-action.visible {
            display: block;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .open-trigger-btn {
            background: linear-gradient(135deg, #c85a7c, #9e3d5d);
            color: #fff;
            padding: 15px 32px;
            font-size: 1rem;
            letter-spacing: 0.03em;
            border-radius: 999px;
            box-shadow: 0 12px 28px rgba(158, 61, 93, 0.38);
        }

        .open-trigger-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(158, 61, 93, 0.48);
        }

        .lego-layer {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 50;
            overflow: hidden;
        }

        .lego-brick {
            position: absolute;
            width: 34px;
            height: 20px;
            border-radius: 4px;
            box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.25), 0 6px 14px rgba(0, 0, 0, 0.28);
            display: flex;
            justify-content: space-around;
            padding: 0 5px;
        }

        .lego-brick::before,
        .lego-brick::after {
            content: "";
            width: 7px;
            height: 5px;
            margin-top: -4px;
            border-radius: 2px 2px 0 0;
            background: inherit;
            filter: brightness(1.15);
        }

        .final-letter-card {
            display: none;
            margin-top: 22px;
            background: #fffcf7;
            border-radius: 22px;
            padding: 28px 26px;
            border: 1px solid rgba(200, 90, 124, 0.28);
            box-shadow: 0 18px 42px rgba(36, 29, 38, 0.16);
        }

        .final-letter-card.open {
            display: block;
            animation: popReveal 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes popReveal {
            from {
                opacity: 0;
                transform: scale(0.94) translateY(14px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .letter-header {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 12px;
        }

        .letter-body {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.3rem, 2.8vw, 1.65rem);
            line-height: 1.65;
            color: var(--ink);
        }

        .letter-sign {
            margin-top: 18px;
            text-align: right;
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 1.35rem;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <div class="bg-photo" id="bgPhoto" aria-hidden="true"></div>
    <div class="bg-overlay" aria-hidden="true"></div>
    <div class="lego-layer" id="legoLayer" aria-hidden="true"></div>

    <main class="container">
        <header class="hero">
            <h1>{{ $letterData['title'] }}</h1>
            <p>{{ $letterData['subtitle'] }}</p>
        </header>

        <section class="panel" aria-label="Puzzle Gambar Surat">
            <div class="status-bar">
                <div class="stats">
                    <span class="badge" id="progressBadge">Potongan Benar: 0 / 9</span>
                    <span class="badge" id="movesBadge">Langkah: 0</span>
                </div>
                <button type="button" class="btn-secondary" id="shuffleBtn">Acak Ulang</button>
            </div>

            <p class="help-text">
                Klik satu kepingan lalu klik kepingan lain (atau <strong>seret langsung</strong>) untuk <strong>menukar posisi</strong>, dan klik <strong>↻</strong> untuk <strong>memutar arah</strong> hingga gambar surat tersusun utuh.
            </p>

            <div class="puzzle-board" id="puzzleBoard" role="grid" aria-label="Puzzle Gambar Surat 3x3"></div>

            <div class="open-action" id="openAction">
                <button type="button" class="open-trigger-btn" id="openLetterBtn">
                    {{ $letterData['open_prompt'] }}
                </button>
            </div>

            <article class="final-letter-card" id="finalLetterCard" aria-live="polite">
                <div class="letter-header">{{ $letterData['subtitle'] }}</div>
                <div class="letter-body" id="typedMessage"></div>
                <div class="letter-sign">{{ $letterData['signature'] }}</div>
            </article>
        </section>
    </main>

    <script>
        const FINAL_MESSAGE = @json($letterData['message']);
        const LARAVEL_BG_URL = @json($letterData['background_image']);

        function initBackgroundPhoto() {
            const bgEl = document.getElementById('bgPhoto');
            const testImg = new Image();
            testImg.onload = () => {
                bgEl.style.backgroundImage = `url("${LARAVEL_BG_URL}")`;
            };
            testImg.onerror = () => {
                const c = document.createElement('canvas');
                c.width = 480;
                c.height = 640;
                const ctx = c.getContext('2d');
                const grad = ctx.createLinearGradient(0, 0, 480, 640);
                grad.addColorStop(0, '#2c2233');
                grad.addColorStop(0.5, '#473347');
                grad.addColorStop(1, '#1c1622');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, 480, 640);
                bgEl.style.backgroundImage = `url("${c.toDataURL('image/jpeg', 0.85)}")`;
            };
            testImg.src = LARAVEL_BG_URL;
        }

        function buildLetterTileImages() {
            const size = 900;
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');

            const paperGrad = ctx.createLinearGradient(0, 0, size, size);
            paperGrad.addColorStop(0, '#fffdf8');
            paperGrad.addColorStop(1, '#f4e5d3');
            ctx.fillStyle = paperGrad;
            ctx.fillRect(0, 0, size, size);

            ctx.strokeStyle = '#c85a7c';
            ctx.lineWidth = 10;
            ctx.strokeRect(46, 46, size - 92, size - 92);

            ctx.strokeStyle = 'rgba(200, 90, 124, 0.35)';
            ctx.lineWidth = 3;
            ctx.strokeRect(64, 64, size - 128, size - 128);

            ctx.fillStyle = '#efe0cd';
            ctx.beginPath();
            ctx.moveTo(64, size - 64);
            ctx.lineTo(size / 2, size * 0.56);
            ctx.lineTo(size - 64, size - 64);
            ctx.closePath();
            ctx.fill();
            ctx.strokeStyle = 'rgba(158, 61, 93, 0.28)';
            ctx.lineWidth = 4;
            ctx.stroke();

            ctx.fillStyle = '#f8ecdd';
            ctx.beginPath();
            ctx.moveTo(64, 64);
            ctx.lineTo(size / 2, size * 0.46);
            ctx.lineTo(size - 64, 64);
            ctx.closePath();
            ctx.fill();
            ctx.stroke();

            ctx.fillStyle = '#38293a';
            ctx.textAlign = 'center';
            ctx.font = 'italic 600 44px "Cormorant Garamond", Georgia, serif';
            ctx.fillText('A Letter For You', size / 2, 165);

            ctx.fillStyle = '#7d687b';
            ctx.font = '600 22px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('from imanuel too injily', size / 2, 205);

            const cx = size / 2;
            const cy = size * 0.51;

            ctx.beginPath();
            ctx.arc(cx, cy, 78, 0, Math.PI * 2);
            ctx.fillStyle = '#b84368';
            ctx.fill();
            ctx.lineWidth = 6;
            ctx.strokeStyle = '#8d2b4a';
            ctx.stroke();

            ctx.fillStyle = '#fff5f8';
            ctx.beginPath();
            ctx.moveTo(cx, cy + 24);
            ctx.bezierCurveTo(cx - 42, cy - 6, cx - 22, cy - 38, cx, cy - 14);
            ctx.bezierCurveTo(cx + 22, cy - 38, cx + 42, cy - 6, cx, cy + 24);
            ctx.fill();

            const tilePx = size / 3;
            const tileDataUrls = [];

            for (let row = 0; row < 3; row++) {
                for (let col = 0; col < 3; col++) {
                    const pieceCanvas = document.createElement('canvas');
                    pieceCanvas.width = tilePx;
                    pieceCanvas.height = tilePx;
                    const pCtx = pieceCanvas.getContext('2d');
                    pCtx.drawImage(
                        canvas,
                        col * tilePx,
                        row * tilePx,
                        tilePx,
                        tilePx,
                        0,
                        0,
                        tilePx,
                        tilePx
                    );
                    tileDataUrls.push(pieceCanvas.toDataURL('image/png'));
                }
            }

            return tileDataUrls;
        }

        const tileImages = buildLetterTileImages();

        let boardState = [];
        let selectedIndex = null;
        let draggedIndex = null;
        let moves = 0;
        let isSolved = false;
        let isLetterOpened = false;

        const puzzleBoard = document.getElementById('puzzleBoard');
        const progressBadge = document.getElementById('progressBadge');
        const movesBadge = document.getElementById('movesBadge');
        const shuffleBtn = document.getElementById('shuffleBtn');
        const openAction = document.getElementById('openAction');
        const openLetterBtn = document.getElementById('openLetterBtn');
        const finalLetterCard = document.getElementById('finalLetterCard');
        const typedMessage = document.getElementById('typedMessage');
        const legoLayer = document.getElementById('legoLayer');

        function isPieceCorrect(item, idx) {
            return item.id === idx && ((item.rotation % 360) + 360) % 360 === 0;
        }

        function swapPieces(indexA, indexB) {
            if (isSolved || indexA === indexB) return;
            if (
                indexA < 0 || indexA >= boardState.length ||
                indexB < 0 || indexB >= boardState.length
            ) {
                return;
            }

            const temp = boardState[indexA];
            boardState[indexA] = boardState[indexB];
            boardState[indexB] = temp;

            selectedIndex = null;
            draggedIndex = null;
            moves += 1;
            renderBoard();
        }

        function shuffleBoard() {
            const rotations = [0, 90, 180, 270];
            let items = tileImages.map((src, idx) => ({
                id: idx,
                src,
                rotation: rotations[Math.floor(Math.random() * rotations.length)],
            }));

            for (let i = items.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [items[i], items[j]] = [items[j], items[i]];
            }

            if (items.every((item, idx) => isPieceCorrect(item, idx))) {
                [items[0], items[1]] = [items[1], items[0]];
                items[0].rotation = 90;
            }

            boardState = items;
            selectedIndex = null;
            draggedIndex = null;
            moves = 0;
            isSolved = false;
            isLetterOpened = false;

            puzzleBoard.classList.remove('solved');
            openAction.classList.remove('visible');
            finalLetterCard.classList.remove('open');
            typedMessage.textContent = '';
            renderBoard();
        }

        function updateStatus() {
            const correct = boardState.filter((item, idx) => isPieceCorrect(item, idx)).length;
            progressBadge.textContent = `Potongan Benar: ${correct} / 9`;
            movesBadge.textContent = `Langkah: ${moves}`;

            if (correct === 9 && !isSolved) {
                isSolved = true;
                selectedIndex = null;
                draggedIndex = null;
                puzzleBoard.classList.add('solved');
                openAction.classList.add('visible');
                renderBoard();
            }
        }

        function renderBoard() {
            puzzleBoard.innerHTML = '';

            boardState.forEach((item, idx) => {
                const tile = document.createElement('div');
                tile.className = 'puzzle-tile';
                tile.setAttribute('role', 'gridcell');
                tile.draggable = !isSolved;

                if (selectedIndex === idx) {
                    tile.classList.add('selected');
                }

                const rotator = document.createElement('div');
                rotator.className = 'tile-rotator';
                rotator.style.transform = `rotate(${item.rotation}deg)`;

                const img = document.createElement('img');
                img.src = item.src;
                img.alt = `Potongan gambar surat bagian ${item.id + 1}`;
                img.draggable = false;
                rotator.appendChild(img);

                const rotateBtn = document.createElement('button');
                rotateBtn.type = 'button';
                rotateBtn.className = 'rotate-btn';
                rotateBtn.title = 'Putar 90°';
                rotateBtn.textContent = '↻';

                rotateBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (isSolved) return;
                    item.rotation = (item.rotation + 90) % 360;
                    selectedIndex = null;
                    moves += 1;
                    renderBoard();
                });

                tile.addEventListener('click', () => {
                    if (isSolved) return;

                    if (selectedIndex === null) {
                        selectedIndex = idx;
                        renderBoard();
                    } else if (selectedIndex === idx) {
                        selectedIndex = null;
                        renderBoard();
                    } else {
                        swapPieces(selectedIndex, idx);
                    }
                });

                tile.addEventListener('dragstart', (e) => {
                    if (isSolved) return;
                    draggedIndex = idx;
                    selectedIndex = null;
                    if (e.dataTransfer) {
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', String(idx));
                    }
                });

                tile.addEventListener('dragover', (e) => {
                    if (isSolved) return;
                    e.preventDefault();
                    if (draggedIndex !== null && draggedIndex !== idx) {
                        tile.classList.add('drag-over');
                    }
                });

                tile.addEventListener('dragleave', () => {
                    tile.classList.remove('drag-over');
                });

                tile.addEventListener('drop', (e) => {
                    e.preventDefault();
                    tile.classList.remove('drag-over');
                    if (isSolved) return;

                    const fromData = e.dataTransfer ? parseInt(e.dataTransfer.getData('text/plain'), 10) : NaN;
                    const sourceIdx = draggedIndex !== null ? draggedIndex : fromData;

                    if (!Number.isNaN(sourceIdx) && sourceIdx !== idx) {
                        swapPieces(sourceIdx, idx);
                    }
                    draggedIndex = null;
                });

                tile.addEventListener('dragend', () => {
                    draggedIndex = null;
                    document.querySelectorAll('.puzzle-tile.drag-over').forEach((el) => {
                        el.classList.remove('drag-over');
                    });
                });

                tile.appendChild(rotator);
                tile.appendChild(rotateBtn);
                puzzleBoard.appendChild(tile);
            });

            updateStatus();
        }

        function spawnLegoBricks(originX, originY) {
            const colors = ['#e53935', '#fdd835', '#1e88e5', '#43a047', '#fb8c00', '#ec407a'];
            const count = 34;

            for (let i = 0; i < count; i++) {
                const brick = document.createElement('div');
                brick.className = 'lego-brick';
                brick.style.backgroundColor = colors[i % colors.length];
                brick.style.left = `${originX}px`;
                brick.style.top = `${originY}px`;
                legoLayer.appendChild(brick);

                const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.4;
                const speed = 140 + Math.random() * 250;
                const dx = Math.cos(angle) * speed;
                const dy = Math.sin(angle) * speed - 120;
                const startRot = Math.random() * 180 - 90;
                const endRot = startRot + (Math.random() * 540 - 270);

                const anim = brick.animate([
                    {
                        transform: `translate(-50%, -50%) rotate(${startRot}deg) scale(0.65)`,
                        opacity: 1,
                    },
                    {
                        transform: `translate(calc(-50% + ${dx * 0.65}px), calc(-50% + ${dy * 0.65}px)) rotate(${(startRot + endRot) * 0.5}deg) scale(1.05)`,
                        opacity: 1,
                        offset: 0.65,
                    },
                    {
                        transform: `translate(calc(-50% + ${dx}px), calc(-50% + ${dy + 190}px)) rotate(${endRot}deg) scale(0.8)`,
                        opacity: 0,
                    }
                ], {
                    duration: 1100 + Math.random() * 450,
                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                    fill: 'forwards',
                });

                anim.onfinish = () => brick.remove();
            }
        }

        function typeMessage(text) {
            typedMessage.textContent = '';
            let i = 0;
            const timer = setInterval(() => {
                typedMessage.textContent += text.charAt(i);
                i++;
                if (i >= text.length) {
                    clearInterval(timer);
                }
            }, 22);
        }

        openLetterBtn.addEventListener('click', (e) => {
            const rect = openLetterBtn.getBoundingClientRect();
            const x = e.clientX || rect.left + rect.width / 2;
            const y = e.clientY || rect.top + rect.height / 2;

            spawnLegoBricks(x, y);

            if (!isLetterOpened) {
                isLetterOpened = true;
                finalLetterCard.classList.add('open');
                typeMessage(FINAL_MESSAGE);
                setTimeout(() => {
                    finalLetterCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 140);
            }
        });

        shuffleBtn.addEventListener('click', shuffleBoard);

        initBackgroundPhoto();
        shuffleBoard();
    </script>
</body>
</html>