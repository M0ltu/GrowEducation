const MAZE_SIZE = 25; // Mengubah dari 25 menjadi 30
const CELL_SIZE = 30;
const BASE_VISION = 3;

const MIN_CELL_SIZE = 12;
const MAX_CELL_SIZE = 30;
const QUESTIONS_KEY = 'customMazeQuestions';

let gameState = 'menu';
let player = { x: 1, y: 1 };
let maze = [];
let revealed = {};
let torches = 3;
let torchActive = false;
let keys = 0;
let coins = 0;
let score = 0;
let level = 1;
let items = [];
let enemies = [];
let lives = 3;
let showQuestion = false;
let currentQuestion = null;
let selectedAnswer = '';
let visitedCells = new Set();
let showLevelUpPrompt = false;
let torchTimeout = null;
let hasChosenToStay = false;
let selectedCharacter = null;
let chestItem = null;
let chestAnimationTimeout = null;
let feedbackMessage = null;
let feedbackTimeout = null;
let showShop = false;
let notification = null;
let notificationTimeout = null;
let showRulesModal = false;
let showExitPrompt = false;
let isRefreshAttempt = false;

let isMobile = false;
let touchStartX = 0;
let touchStartY = 0;
let touchEndX = 0;
let touchEndY = 0;
let responsiveCellSize = CELL_SIZE;

let resizeTimeout = null;

let leaderboardData = [];

const characters = [
    { name: 'Wizard', icon: '🧙‍♂️' },
    { name: 'Knight', icon: '⚔️' },
    { name: 'Archer', icon: '🏹' },
    { name: 'Rogue', icon: '🗡️' }
];

const shopItems = [
    { type: 'torch', icon: '🔥', name: 'Obor', price: 8, desc: 'Tingkatkan jarak pandang menjadi 4 kotak selama 10 detik.' },
    { type: 'potion', icon: '🧪', name: 'Ramuan', price: 12, desc: 'Tambah 1 nyawa (maksimal 5 nyawa).', max: 5, check: () => lives < 5 },
    { type: 'gem', icon: '💎', name: 'Permata', price: 5, desc: 'Tambah 50 poin ke skor.' }
];

function hexToRgb(hex) {
    const cleanHex = hex.replace('#', '');
    const result = /^([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(cleanHex);
    return result ? {
        r: parseInt(result[1], 16),
        g: parseInt(result[2], 16),
        b: parseInt(result[3], 16)
    } : null;
}

function detectMobile() {
    isMobile = window.innerWidth <= 768 || 'ontouchstart' in window;
    return isMobile;
}

// Perbaikan: Fungsi calculateResponsiveCellSize yang diperbaiki
function calculateResponsiveCellSize() {
    // Perkirakan tinggi elemen lain (header, info panel, notifikasi, dll)
    const headerHeight = 100; // Perkiraan tinggi header
    const infoPanelHeight = 80; // Perkiraan tinggi info panel
    const notificationHeight = notification ? 60 : 0; // Tinggi notifikasi jika ada
    const marginsAndPadding = 120; // Margin dan padding tambahan
    
    // Hitung area tersedia untuk labirin
    const availableHeight = window.innerHeight - headerHeight - infoPanelHeight - notificationHeight - marginsAndPadding;
    const availableWidth = window.innerWidth * 0.9; // Gunakan 90% lebar window untuk memberikan margin
    
    // Hitung ukuran sel maksimum berdasarkan area tersedia
    const maxCellWidth = Math.floor(availableWidth / MAZE_SIZE);
    const maxCellHeight = Math.floor(availableHeight / MAZE_SIZE);
    
    // Gunakan ukuran yang lebih kecil untuk memastikan labirin muat dalam kedua dimensi
    let newSize = Math.min(maxCellWidth, maxCellHeight);
    
    // Terapkan batasan minimum dan maksimum
    newSize = Math.max(newSize, MIN_CELL_SIZE);
    newSize = Math.min(newSize, MAX_CELL_SIZE);
    
    responsiveCellSize = newSize;
}

function handleTouchStart(e) {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
}

function handleTouchEnd(e) {
    touchEndX = e.changedTouches[0].clientX;
    touchEndY = e.changedTouches[0].clientY;
    handleSwipe();
}

function handleSwipe() {
    const diffX = touchEndX - touchStartX;
    const diffY = touchEndY - touchStartY;
    const minSwipeDistance = 30;
    
    if (Math.abs(diffX) > Math.abs(diffY)) {
        if (Math.abs(diffX) > minSwipeDistance) {
            if (diffX > 0) {
                movePlayer(1, 0);
            } else {
                movePlayer(-1, 0);
            }
        }
    } else {
        if (Math.abs(diffY) > minSwipeDistance) {
            if (diffY > 0) {
                movePlayer(0, 1);
            } else {
                movePlayer(0, -1);
            }
        }
    }
}

function addMobileControls() {
    // Hapus kontrol lama jika ada (sebagai pengamanan)
    const oldControls = document.querySelector('.mobile-controls-container');
    if (oldControls) {
        oldControls.remove();
    }

    // Buat container untuk kontrol mobile
    const controlsContainer = document.createElement('div');
    controlsContainer.className = 'mobile-controls-container';
    
    // Tambahkan class show-controls untuk animasi
    setTimeout(() => {
        controlsContainer.classList.add('show-controls');
    }, 50);
    
    // Buat D-pad untuk pergerakan
    const dPadContainer = document.createElement('div');
    dPadContainer.className = 'd-pad-container';
    
    // Buat tombol arah
    const dPadButtons = document.createElement('div');
    dPadButtons.className = 'd-pad-buttons';
    dPadButtons.innerHTML = `
        <button class="d-pad-btn up" data-direction="up">↑</button>
        <button class="d-pad-btn down" data-direction="down">↓</button>
        <button class="d-pad-btn left" data-direction="left">←</button>
        <button class="d-pad-btn right" data-direction="right">→</button>
    `;
    
    // Tambahkan ke container
    dPadContainer.appendChild(dPadButtons);
    controlsContainer.appendChild(dPadContainer);
    
    // Buat tombol aksi
    const actionButtons = document.createElement('div');
    actionButtons.className = 'action-buttons';
    actionButtons.innerHTML = `
        <button class="action-btn torch-btn" id="mobile-torch-btn" title="Gunakan Obor">🔥</button>
        <button class="action-btn shop-btn" id="mobile-shop-btn" title="buka Toko">🏪</button>
    `;
    
    controlsContainer.appendChild(actionButtons);
    
    // Tambahkan ke document.body
    document.body.appendChild(controlsContainer);

    // Event listener untuk tombol arah
    const dPadBtns = dPadButtons.querySelectorAll('.d-pad-btn');
    dPadBtns.forEach(btn => {
        btn.addEventListener('touchstart', (e) => {
            e.preventDefault();
            const direction = btn.dataset.direction;
            handleMobileMove(direction);
        });
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const direction = btn.dataset.direction;
            handleMobileMove(direction);
        });
    });
    
    // Event listener untuk tombol aksi
    document.getElementById('mobile-torch-btn').addEventListener('click', (e) => {
        e.preventDefault();
        toggleTorch();
    });
    
    document.getElementById('mobile-shop-btn').addEventListener('click', (e) => {
        e.preventDefault();
        toggleShop();
    });
}

function handleMobileMove(direction) {
    if (gameState !== 'playing' || showQuestion || showLevelUpPrompt || showShop || showExitPrompt) return;
    
    switch(direction) {
        case 'up':
            movePlayer(0, -1);
            break;
        case 'down':
            movePlayer(0, 1);
            break;
        case 'left':
            movePlayer(-1, 0);
            break;
        case 'right':
            movePlayer(1, 0);
            break;
    }
}

function manageMobileControls() {
    const existingControls = document.querySelector('.mobile-controls-container');
    const isTabletOrMobile = window.innerWidth <= 1024 || 'ontouchstart' in window;

    // Hanya tampilkan kontrol saat game sedang dimainkan
    const shouldShowControls = isTabletOrMobile && gameState === 'playing';

    if (shouldShowControls) {
        // Jika perangkat tablet/mobile DAN sedang bermain, tambahkan kontrol
        if (!existingControls) {
            console.log("manageMobileControls: Adding controls for gameplay");
            addMobileControls();
        }
    } else {
        // Jika bukan perangkat tablet/mobile ATAU tidak sedang bermain, hapus kontrol
        if (existingControls) {
            console.log("manageMobileControls: Removing controls - not in gameplay");
            existingControls.remove();
        }
    }
}

function addTouchControls() {
    const mazeContainer = document.querySelector('.maze-container');
    if (mazeContainer) {
        mazeContainer.addEventListener('touchstart', handleTouchStart, { passive: true });
        mazeContainer.addEventListener('touchend', handleTouchEnd, { passive: true });
    }
}

function showNotification(text, icon, color) {
    if (notificationTimeout) clearTimeout(notificationTimeout);
    notification = { text, icon, color };
    notificationTimeout = setTimeout(() => {
        notification = null;
        render();
    }, 2000);
    render();
}

function generateQuestion() {
    const customQuestionsJSON = localStorage.getItem(QUESTIONS_KEY);
    const customQuestions = customQuestionsJSON ? JSON.parse(customQuestionsJSON) : [];
    const validCustomQuestions = customQuestions.filter(q => q.levelRequirement <= level);
    const allQuestions = [...defaultQuestions, ...validCustomQuestions];

    let levelQuestions = allQuestions.filter(q => {
        if (q.level) {
            return q.level === level;
        }
        return q.levelRequirement <= level;
    });

    if (levelQuestions.length === 0) {
        levelQuestions = allQuestions.filter(q => (q.level && q.level <= level) || (q.levelRequirement && q.levelRequirement <= level));
    }

    if (levelQuestions.length > 0) {
        const question = levelQuestions[Math.floor(Math.random() * levelQuestions.length)];

        if (question.correctAnswerIndex !== undefined) {
            const shuffledOptions = [...question.options].sort(() => Math.random() - 0.5);
            const newCorrectAnswerIndex = shuffledOptions.indexOf(question.options[question.correctAnswerIndex]);
            return {
                question: question.question,
                answer: shuffledOptions[newCorrectAnswerIndex],
                options: shuffledOptions,
                type: question.type || 'custom',
                image: question.image || null
            };
        } else {
            const shuffled = [...question.options].sort(() => Math.random() - 0.5);
            return {
                question: question.question,
                answer: question.answer,
                options: shuffled,
                type: question.type,
                image: null
            };
        }
    }

    return {
        question: "Tidak ada pertanyaan yang tersedia.",
        answer: "Error",
        options: ["Error", "Error", "Error", "Error"],
        type: "error",
        image: null
    };
}

function generateMaze() {
    const newMaze = Array(MAZE_SIZE).fill(null).map(() => Array(MAZE_SIZE).fill(1));
    function carve(x, y) {
        const directions = [[0, -2], [2, 0], [0, 2], [-2, 0]].sort(() => Math.random() - 0.5);
        directions.forEach(([dx, dy]) => {
            const nx = x + dx; const ny = y + dy;
            if (nx > 0 && nx < MAZE_SIZE - 1 && ny > 0 && ny < MAZE_SIZE - 1 && newMaze[ny][nx] === 1) {
                newMaze[y + dy / 2][x + dx / 2] = 0; newMaze[ny][nx] = 0; carve(nx, ny);
            }
        });
    }
    for (let i = 0; i < MAZE_SIZE; i++) { newMaze[0][i] = 1; newMaze[MAZE_SIZE - 1][i] = 1; newMaze[i][0] = 1; newMaze[i][MAZE_SIZE - 1] = 1; }
    newMaze[1][1] = 0; carve(1, 1); newMaze[MAZE_SIZE - 2][MAZE_SIZE - 2] = 2;
    return newMaze;
}

function generateItems(mazeData) {
    const newItems = [];
    const itemTypes = [{ type: 'torch', icon: '🔥', chance: 0.15 }, { type: 'coin', icon: '💰', chance: 0.25 }, { type: 'gem', icon: '💎', chance: 0.08 }, { type: 'potion', icon: '🧪', chance: 0.1 }];
    for (let y = 2; y < MAZE_SIZE - 2; y++) {
        for (let x = 2; x < MAZE_SIZE - 2; x++) {
            if (mazeData[y][x] === 0 && Math.random() < 0.15) {
                const roll = Math.random(); let cumulative = 0;
                for (let item of itemTypes) { cumulative += item.chance; if (roll < cumulative) { newItems.push({ x, y, ...item }); break; } }
            }
        }
    }
    let chestX, chestY;
    do { chestX = Math.floor(Math.random() * (MAZE_SIZE - 4)) + 2; chestY = Math.floor(Math.random() * (MAZE_SIZE - 4)) + 2; } while (mazeData[chestY][chestX] !== 0 || (chestX < 5 && chestY < 5) || newItems.some(item => item.x === chestX && item.y === chestY));
    newItems.push({ x: chestX, y: chestY, type: 'chest', icon: '📦' });
    return newItems;
}

function generateEnemies(mazeData) {
    const newEnemies = []; const enemyCount = 3 + level * 2;
    for (let i = 0; i < enemyCount; i++) {
        let x, y;
        do { x = Math.floor(Math.random() * (MAZE_SIZE - 4)) + 2; y = Math.floor(Math.random() * (MAZE_SIZE - 4)) + 2; } while (mazeData[y][x] !== 0 || (x < 5 && y < 5));
        newEnemies.push({ id: i, x, y, hp: 30 + level * 10, currentHp: 30 + level * 10, icon: ['👻', '👹', '💀', '🧟'][Math.floor(Math.random() * 4)] });
    }
    return newEnemies;
}

function startMenu() {
    gameState = 'menu';
    selectedCharacter = null;
    chestItem = null;
    notification = null;
    showRulesModal = false;
    showExitPrompt = false;
    isRefreshAttempt = false;
    player = { x: 1, y: 1 };
    maze = [];
    revealed = {};
    torches = 3;
    torchActive = false;
    keys = 0;
    coins = 0;
    score = 0;
    level = 1;
    items = [];
    enemies = [];
    lives = 3;
    showQuestion = false;
    currentQuestion = null;
    selectedAnswer = '';
    visitedCells = new Set();
    showLevelUpPrompt = false;
    hasChosenToStay = false;
    showShop = false;
    if (torchTimeout) clearTimeout(torchTimeout);
    if (chestAnimationTimeout) clearTimeout(chestAnimationTimeout);
    if (notificationTimeout) clearTimeout(notificationTimeout);
    if (feedbackTimeout) clearTimeout(feedbackTimeout);
    
    detectMobile();
    manageMobileControls(); // Ini akan menghapus kontrol karena gameState = 'menu'
    
    render();
}

function startGame() {
    gameState = 'characterSelect';
    selectedCharacter = null;
    chestItem = null;
    notification = null;
    showRulesModal = false;
    showExitPrompt = false;
    isRefreshAttempt = false;
    if (chestAnimationTimeout) clearTimeout(chestAnimationTimeout);
    if (notificationTimeout) clearTimeout(notificationTimeout);
    
    manageMobileControls(); // Ini akan menghapus kontrol karena gameState = 'characterSelect'
    
    render();
}

function startPlaying() {
    if (!selectedCharacter) { showNotification('Pilih karakter terlebih dahulu!', '⚠️', '#facc15'); return; }
    gameState = 'playing';
    maze = generateMaze();
    player = { x: 1, y: 1 };
    revealed = {};
    torches = 3;
    torchActive = false;
    keys = 0;
    coins = 0;
    score = 0;
    level = 1;
    items = generateItems(maze);
    enemies = generateEnemies(maze);
    lives = 3;
    visitedCells = new Set();
    hasChosenToStay = false;
    chestItem = null;
    showShop = false;
    notification = null;
    showRulesModal = false;
    showExitPrompt = false;
    isRefreshAttempt = false;
    if (torchTimeout) clearTimeout(torchTimeout);
    if (chestAnimationTimeout) clearTimeout(chestAnimationTimeout);
    if (notificationTimeout) clearTimeout(notificationTimeout);
    
    calculateResponsiveCellSize();
    updateVision(1, 1, BASE_VISION);
    
    addTouchControls();
    manageMobileControls(); // Ini akan menambahkan kontrol karena gameState = 'playing'
    
    render();
}

function nextLevel() {
    level++;
    maze = generateMaze();
    player = { x: 1, y: 1 };
    revealed = {};
    torchActive = false;
    items = generateItems(maze);
    enemies = generateEnemies(maze);
    visitedCells = new Set();
    hasChosenToStay = false;
    chestItem = null;
    showShop = false;
    notification = null;
    showRulesModal = false;
    showExitPrompt = false;
    isRefreshAttempt = false;
    if (torchTimeout) clearTimeout(torchTimeout);
    if (chestAnimationTimeout) clearTimeout(chestAnimationTimeout);
    if (notificationTimeout) clearTimeout(notificationTimeout);
    
    calculateResponsiveCellSize();
    updateVision(1, 1, BASE_VISION);
    
    addTouchControls();
    manageMobileControls(); // Ini akan menjaga kontrol karena gameState = 'playing'
    
    render();
}

function updateVision(px, py, radius) {
    for (let y = py - radius; y <= py + radius; y++) { 
        for (let x = px - radius; x <= px + radius; x++) { 
            if (x >= 0 && x < MAZE_SIZE && y >= 0 && y < MAZE_SIZE) { 
                const distance = Math.sqrt((x - px) ** 2 + (y - py) ** 2); 
                if (distance <= radius) { 
                    revealed[`${x},${y}`] = true; 
                } 
            } 
        } 
    }
}

function isVisible(x, y) {
    const visionRadius = torchActive ? 4 : BASE_VISION;
    const distance = Math.sqrt((x - player.x) ** 2 + (y - player.y) ** 2);
    return distance <= visionRadius;
}

function collectItem(item) {
    switch (item.type) {
        case 'torch': torches++; score += 20; showNotification('Kamu mendapatkan obor!', '🔥', '#fb923c'); break;
        case 'chest': notification = { text: 'Kamu menemukan peti!', icon: '📦', color: '#eab308' }; gameState = 'chestOpening'; chestItem = item; if (chestAnimationTimeout) clearTimeout(chestAnimationTimeout); chestAnimationTimeout = setTimeout(() => { completeChestOpening(); }, 5000); break;
        case 'coin': coins++; score += 10; showNotification('Kamu mendapatkan koin!', '💰', '#facc15'); break;
        case 'gem': score += 50; showNotification('Kamu mendapatkan permata!', '💎', '#3b82f6'); break;
        case 'potion': lives = Math.min(lives + 1, 5); score += 40; showNotification('Kamu mendapatkan ramuan!', '🧪', '#a855f7'); break;
    }
    if (item.type !== 'chest') { items = items.filter(i => i !== item); }
    render();
}

function completeChestOpening() {
    if (gameState !== 'chestOpening' || !chestItem) { return; }
    keys = Math.min(keys + 1, 1);
    score += 100;
    items = items.filter(i => i !== chestItem);
    chestItem = null;
    gameState = 'playing';
    notification = null;
    if (chestAnimationTimeout) clearTimeout(chestAnimationTimeout);
    if (notificationTimeout) clearTimeout(notificationTimeout);
    render();
}

function buyItem(item) {
    if (coins < item.price) return;
    if (item.check && !item.check()) return;
    coins -= item.price;
    switch (item.type) {
        case 'gem': score += 50; showNotification('Kamu membeli permata!', '💎', '#3b82f6'); break;
        case 'torch': torches++; score += 20; showNotification('Kamu membeli obor!', '🔥', '#fb923c'); break;
        case 'potion': lives = Math.min(lives + 1, 5); score += 40; showNotification('Kamu membeli ramuan!', '🧪', '#a855f7'); break;
    }
    render();
}

function toggleShop() {
    if (gameState === 'playing' && !showQuestion && !showLevelUpPrompt) { 
        showShop = !showShop; 
        showExitPrompt = false; 
        isRefreshAttempt = false; 
        render(); 
    }
}

function toggleRulesModal() {
    if (gameState === 'menu') { 
        showRulesModal = !showRulesModal; 
        showExitPrompt = false; 
        isRefreshAttempt = false; 
        render(); 
    }
}

function toggleExitPrompt(isRefresh = false) {
    if (gameState === 'playing' && !showQuestion && !showLevelUpPrompt && !showShop) { 
        showExitPrompt = !showExitPrompt; 
        isRefreshAttempt = isRefresh; 
        render(); 
    }
}

function movePlayer(dx, dy) {
    if (gameState === 'chestOpening') { return; }
    if (gameState !== 'playing' || showQuestion || showLevelUpPrompt || showShop || showExitPrompt) return;
    if (notification) { clearTimeout(notificationTimeout); notification = null; }
    const newX = player.x + dx; 
    const newY = player.y + dy;
    if (newX < 0 || newX >= MAZE_SIZE || newY < 0 || newY >= MAZE_SIZE) return;
    if (maze[newY][newX] === 1) return;
    if (maze[newY][newX] === 2) { 
        if (keys >= 1 && !hasChosenToStay) { 
            showLevelUpPrompt = true; 
            render(); 
            return; 
        } 
    }
    const enemy = enemies.find(e => e.x === newX && e.y === newY);
    if (enemy) {
        showQuestion = true;
        currentQuestion = { ...generateQuestion(), enemy };
        selectedAnswer = '';
        feedbackMessage = null;
        if (feedbackTimeout) clearTimeout(feedbackTimeout);
        render();
        return;
    }
    const item = items.find(i => i.x === newX && i.y === newY);
    if (item) { collectItem(item); }
    player = { x: newX, y: newY };
    const cellKey = `${newX},${newY}`;
    if (!visitedCells.has(cellKey)) { visitedCells.add(cellKey); score += 5; }
    if (maze[newY][newX] === 2) { hasChosenToStay = false; }
    const visionRadius = torchActive ? 4 : BASE_VISION;
    updateVision(newX, newY, visionRadius);
    render();
}

function toggleTorch() {
    if (torches > 0 && !torchActive) {
        torchActive = true; 
        torches--;
        updateVision(player.x, player.y, 4);
        render();
        if (torchTimeout) clearTimeout(torchTimeout);
        torchTimeout = setTimeout(() => { 
            torchActive = false; 
            updateVision(player.x, player.y, BASE_VISION); 
            render(); 
        }, 10000);
    }
}

function handleAnswer() {
    if (!currentQuestion || selectedAnswer === '') return;
    if (selectedAnswer === currentQuestion.answer) {
        enemies = enemies.filter(e => e.id !== currentQuestion.enemy.id);
        score += 100;
        feedbackMessage = { text: '✅ Benar! Musuh dikalahkan!', color: '#22c55e' };
        const roll = Math.random();
        if (roll < 0.5) { 
            const coinAmount = Math.floor(Math.random() * 3) + 2; 
            coins += coinAmount; 
            showNotification(`Kamu mendapatkan ${coinAmount} koin!`, '💰', '#facc15'); 
        } else if (roll < 0.8) { 
            torches++; 
            showNotification('Kamu mendapatkan obor!', '🔥', '#fb923c'); 
        } else { 
            lives = Math.min(lives + 1, 5); 
            showNotification('Kamu mendapatkan nyawa!', '❤️', '#ef4444'); 
        }
    } else {
        lives--;
        feedbackMessage = { text: '❌ Salah! Kehilangan 1 nyawa!', color: '#ef4444' };
        if (lives <= 0) {
            submitScoreToAPI(score);
            gameState = 'gameover';
        }
    }
    render();
    if (gameState !== 'gameover') {
        feedbackTimeout = setTimeout(() => {
            feedbackMessage = null; 
            showQuestion = false; 
            currentQuestion = null; 
            selectedAnswer = '';
            if (notification) { 
                notificationTimeout = setTimeout(() => { 
                    notification = null; 
                    render(); 
                }, 1000); 
            }
            render();
        }, 1000);
    }
}

function handleLevelUp() {
    score += 500 * level;
    keys = 0;
    showLevelUpPrompt = false;
    showExitPrompt = false;
    isRefreshAttempt = false;
    nextLevel();
}

function handleStayInLevel() {
    showLevelUpPrompt = false;
    hasChosenToStay = true;
    showExitPrompt = false;
    isRefreshAttempt = false;
    render();
}

function selectCharacter(character) {
    selectedCharacter = character;
    showExitPrompt = false;
    isRefreshAttempt = false;
    render();
}

function handleKeyPress(e) {
    if (gameState === 'chestOpening') { return; }
    if (showExitPrompt) { 
        if (e.key === 'Enter') { 
            handleConfirmedExit(); 
        } else if (e.key === 'Escape') { 
            showExitPrompt = false; 
            isRefreshAttempt = false; 
            render(); 
        } 
        return; 
    }
    if (gameState !== 'playing' || showLevelUpPrompt || showShop) return;
    if (showQuestion && currentQuestion) {
        const key = e.key.toLowerCase();
        if (key >= '1' && key <= '4') {
            const index = parseInt(key) - 1;
            if (index < currentQuestion.options.length) { 
                selectedAnswer = currentQuestion.options[index]; 
                render(); 
            }
        } else if (key === 'enter' && selectedAnswer !== '') { 
            handleAnswer(); 
        }
        return;
    }
    switch (e.key) {
        case 'ArrowUp': 
        case 'w': 
        case 'W': 
            e.preventDefault(); 
            movePlayer(0, -1); 
            break;
        case 'ArrowDown': 
        case 's': 
        case 'S': 
            e.preventDefault(); 
            movePlayer(0, 1); 
            break;
        case 'ArrowLeft': 
        case 'a': 
        case 'A': 
            e.preventDefault(); 
            movePlayer(-1, 0); 
            break;
        case 'ArrowRight': 
        case 'd': 
        case 'D': 
            e.preventDefault(); 
            movePlayer(1, 0); 
            break;
        case 't': 
        case 'T': 
            toggleTorch(); 
            break;
        case 'p': 
        case 'P': 
            toggleShop(); 
            break;
        case 'Escape': 
            toggleExitPrompt(); 
            break;
        case 'F5': 
        case 'r': 
        case 'R': 
            if (e.ctrlKey || e.key === 'F5') { 
                e.preventDefault(); 
                toggleExitPrompt(true); 
            } 
            break;
    }
}

window.addEventListener('beforeunload', (e) => {
    if (gameState === 'playing' && !showExitPrompt) { 
        e.preventDefault(); 
        e.returnValue = 'Kamu yakin ingin refresh? Semua progres akan hilang!'; 
        toggleExitPrompt(true); 
    }
});

window.addEventListener('resize', () => {
    // Jalankan manageMobileControls untuk semua gameState
    // Ini akan menampilkan/menyembunyikan kontrol sesuai gameState saat ini
    
    // Hapus timeout sebelumnya jika ada
    if (resizeTimeout) {
        clearTimeout(resizeTimeout);
    }

    // Set timeout baru (debounce)
    resizeTimeout = setTimeout(() => {
        // 1. Kelola tampilan kontrol mobile (termasuk pengecekan gameState)
        manageMobileControls();

        // 2. Hanya hitung ulang ukuran sel responsif jika sedang bermain
        if (gameState === 'playing') {
            calculateResponsiveCellSize();
        }
        
        // 3. Render ulang seluruh tampilan game
        render();
    }, 250); // Tunggu 250ms setelah zoom selesai
});

async function handleLogin() {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    if (!username || !password) {
        showNotification('Username dan password harus diisi!', '⚠️', '#facc15');
        return;
    }

    try {
        const response = await fetch('http://localhost:3000/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        });

        const data = await response.json();

        if (response.ok) {
            localStorage.setItem('jwt_token', data.accessToken);
            startGame();
        } else {
            showNotification(data.message || 'Login gagal!', '❌', '#ef4444');
        }
    } catch (error) {
        showNotification('Tidak dapat terhubung ke server. Pastikan server backend berjalan.', '🔌', '#ef4444');
    }
}

async function submitScoreToAPI(finalScore) {
    const token = localStorage.getItem('jwt_token');
    if (!token) return;
    if (finalScore <= 0) return;

    try {
        const response = await fetch('http://localhost:3000/submit-score', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify({ score: finalScore })
        });

        const result = await response.json();
        if (result.success) {
            console.log('Skor berhasil disimpan ke leaderboard!');
        } else {
            console.error('Gagal menyimpan skor:', result.message);
        }
    } catch (error) {
        console.error('Terjadi kesalahan jaringan saat menyimpan skor:', error);
    }
}

function handleConfirmedExit() {
    submitScoreToAPI(score);
    localStorage.removeItem('jwt_token');
    
    manageMobileControls(); // Ini akan menghapus kontrol karena gameState akan berubah
    
    startMenu();
}

async function showLeaderboard() {
    gameState = 'leaderboard';
    
    manageMobileControls(); // Ini akan menghapus kontrol karena gameState = 'leaderboard'
    
    render();
    try {
        const response = await fetch('http://localhost:3000/leaderboard');
        leaderboardData = await response.json();
        render();
    } catch (error) {
        console.error('Gagal mengambil leaderboard:', error);
        leaderboardData = [];
        render();
    }
}

function render() {
    const app = document.getElementById('app');
    if (!app) { console.error('Element #app not found'); return; }

    const scaleFactor = window.innerWidth > 1400 ? 1.2 : window.innerWidth > 1200 ? 1.1 : 1;
    const baseFontSize = 16;

    document.body.style.fontSize = `${baseFontSize * scaleFactor}px`;

       if (gameState === 'leaderboard') {
        // Deteksi ukuran layar untuk responsivitas
        const isMobile = window.innerWidth <= 768;
        const isTablet = window.innerWidth > 768 && window.innerWidth <= 1024;
        
        // Tentukan ukuran font dan elemen berdasarkan layar
        const scaleFactor = window.innerWidth > 1400 ? 1.2 : window.innerWidth > 1200 ? 1.1 : 1;
        const titleFontSize = isMobile ? '1.5rem' : isTablet ? '1.8rem' : `${2 * scaleFactor}rem`;
        const tableFontSize = isMobile ? '0.9rem' : isTablet ? '1rem' : `${1.1 * scaleFactor}rem`;
        const buttonFontSize = isMobile ? '1rem' : isTablet ? '1.1rem' : `${1.2 * scaleFactor}rem`;
        const buttonPadding = isMobile ? '12px 20px' : isTablet ? '14px 24px' : `${15 * scaleFactor}px ${30 * scaleFactor}px`;
        
        let leaderboardHTML = '';

        // Jika layar mobile, gunakan tampilan kartu
        if (isMobile) {
            const leaderboardCards = leaderboardData.map((entry, index) => {
                const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : `${index + 1}.`;
                return `
                    <div class="leaderboard-card">
                        <div class="leaderboard-rank">${medal}</div>
                        <div class="leaderboard-info">
                            <div class="leaderboard-username">${entry.username}</div>
                            <div class="leaderboard-score">Skor: ${entry.score}</div>
                        </div>
                    </div>
                `;
            }).join('');

            leaderboardHTML = `
                <div class="leaderboard-cards-container">
                    ${leaderboardCards}
                </div>
            `;
        } else {
            // Untuk tablet dan desktop, gunakan tabel yang bisa di-scroll
            const leaderboardRows = leaderboardData.map((entry, index) => {
                const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : `${index + 1}.`;
                return `
                    <tr>
                        <td>${medal}</td>
                        <td>${entry.username}</td>
                        <td>${entry.score}</td>
                    </tr>
                `;
            }).join('');

            leaderboardHTML = `
                <div class="leaderboard-table-container">
                    <div class="table-wrapper">
                        <table class="leaderboard-table" style="font-size: ${tableFontSize};">
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Pemain</th>
                                    <th>Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${leaderboardRows}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        app.innerHTML = `
            <div class="leaderboard-screen">
                <div class="leaderboard-container">
                    <h1 class="leaderboard-title" style="font-size: ${titleFontSize};">🏆 Papan Peringkat</h1>
                    ${leaderboardHTML}
                    <button class="btn btn-back-to-menu" style="font-size: ${buttonFontSize}; padding: ${buttonPadding};" onclick="startMenu()">🏠 Kembali ke Menu</button>
                </div>
            </div>
        `;
        
        // Pastikan kontrol konsisten dengan gameState setelah render
        setTimeout(() => {
            manageMobileControls();
        }, 100);
        return;
    }

    if (gameState === 'chestOpening' && chestItem) {
        app.innerHTML = `
            <div class="modal-overlay">
                <div class="modal-content modal-chest">
                    <div class="modal-icon">
                        <div class="chest-animation">
                            <div class="chest-part">📦</div>
                            <div class="key-part">🔑</div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                            <div class="confetti-particle"></div>
                        </div>
                    </div>
                    <h2 class="modal-title modal-title-anim">Peti Terbuka!</h2>
                    <p class="modal-text modal-text-anim">Kamu mendapatkan kunci!</p>
                </div>
            </div>
        `;
        
        setTimeout(() => {
            manageMobileControls();
        }, 100);
        return;
    }

    if (gameState === 'menu') {
        app.innerHTML = `
            <div class="menu-screen text-center">
                <div class="menu-icon">🔦</div>
                <h1 class="title">DARK MAZE EXPLORER</h1>
                <p class="subtitle">Jelajahi labirin gelap dengan vision terbatas!</p>
                <div class="login-form">
                    <h2 class="login-title">Username</h2>
                    <input type="text" id="username" placeholder="Username...." required>
                    <h2 class="login-title">Password</h2>
                    <input type="password" id="password" placeholder="Password...." required>
                    <div class="login-button-container">
                        <button class="btn-start" onclick="handleLogin()">🔑 Login</button>
                    </div>
                </div>
                <div class="button-container">
                    <button class="btn-rules" onclick="toggleRulesModal()">📜 Peraturan Permainan</button>
                    <div class="button-row">
                        <button class="btn-back-to-menu" onclick="showLeaderboard()">🏆 Lihat Leaderboard</button>
                        <button class="btn-admin" onclick="window.location.href='admin.html'">🛠️ Admin Panel</button>
                    </div>
                </div>
            </div>
        `;
        if (showRulesModal) {
            app.innerHTML += `
                <div class="modal-overlay">
                    <div class="modal-content modal-rules">
                        <div class="modal-icon pulse">📜</div>
                        <h2 class="modal-title modal-title-anim">Peraturan Lengkap</h2>
                        <div class="modal-info-box">
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">🧙‍♂️ <strong>Pilih karakter</strong> - Pilih pahlawanmu (Wizard, Knight, Archer, atau Rogue) untuk memulai petualangan di labirin gelap!</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">🕹️ <strong>WASD / Arrow Keys</strong> - Gunakan tombol WASD atau panah untuk bergerak ke atas, bawah, kiri, atau kanan satu kotak per langkah.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">👁️ <strong>Penglihatan terbatas</strong> - Kamu hanya bisa melihat radius 2 kotak di sekitarmu (bentuk lingkaran). Kotak yang sudah dilihat tetap terbuka.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">🔥 <strong>Obor (T)</strong> - Tekan T untuk menyalakan obor (4 kotak penglihatan, 10 detik). Membutuhkan 1 obor per penggunaan, awal mula 3 obor.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">🏪 <strong>Toko (P)</strong> - Tekan P untuk membuka toko. Beli obor (10 koin), ramuan (+1 nyawa, 20 koin), atau permata (+50 poin, 5 koin). Item hanya bisa dibeli jika koin cukup dan syarat terpenuhi (misal: nyawa < 5 untuk ramuan).</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">💰 <strong>Kumpulkan item</strong> - Temukan item di labirin:</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- 💰 <strong>Koin</strong>: +10 poin, digunakan di toko.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- 💎 <strong>Permata</strong>: +50 poin.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- 🔥 <strong>Obor</strong>: Tambah 1 obor untuk penglihatan lebih jauh.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- 🧪 <strong>Ramuan</strong>: Tambah 1 nyawa (maksimal 5 nyawa).</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- 📦 <strong>Peti</strong>: Berisi kunci, dibuka dengan animasi (4 detik), +100 poin.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">📦 <strong>Peti dan kunci</strong> - Cari peti untuk mendapatkan 1 kunci (maksimal 1 kunci). Kunci diperlukan untuk membuka pintu keluar (🏁). Setelah membuka pintu, pilih lanjut ke level berikutnya (+500 poin × level) atau tetap eksplorasi (kunci hilang saat pindah level).</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">👻 <strong>Lawan monster</strong> - Hadapi monster dengan menjawab kuis Bahasa Inggris (kosa kata, tata bahasa, atau bacaan). Tekan 1-4 untuk pilih jawaban, Enter untuk serang:</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- ✅ <strong>Benar</strong>: +100 poin, monster hilang, dapat hadiah (50% koin 2-4, 30% obor, 20% nyawa).</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;margin-left:1.5rem;">- ❌ <strong>Salah</strong>: -1 nyawa. Jika nyawa habis (0), permainan berakhir.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">📊 <strong>Skor dan eksplorasi</strong> - Dapatkan poin: +5 per kotak baru, +10 koin, +50 permata, +20 obor, +40 ramuan, +100 peti, +100 kalahkan monster, +500 × level saat naik level.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">🏁 <strong>Level dan progres</strong> - Capai pintu keluar (🏁) dengan kunci untuk naik level. Level baru: labirin baru, musuh lebih banyak (3 + 2 × level), nyawa dan item tetap, kunci direset ke 0.</p>
                            <p class="modal-text-anim" style="font-size:1.125rem;margin-bottom:0.75rem;">💀 <strong>Game over</strong> - Jika nyawa habis, permainan berakhir. Lihat skor akhir, level tercapai, koin terkumpul, dan kotak yang dieksplorasi. Tekan "Main Lagi" untuk ulang dari karakter.</p>
                        </div>
                        <button class="btn-close-rules" onclick="toggleRulesModal()">Tutup</button>
                    </div>
                </div>
            `;
        }
        
        setTimeout(() => {
            manageMobileControls();
        }, 100);
        return;
    }

    if (gameState === 'characterSelect') {
        const isLargeScreen = window.innerWidth > 1200;
        const isMediumScreen = window.innerWidth > 768 && window.innerWidth <= 1200;
        const isSmallScreen = window.innerWidth <= 768;
        
        let gridColumns = 4;
        let characterSize = '150px';
        let iconSize = '60px';
        let nameSize = '18px';
        let buttonPadding = '15px 30px';
        let buttonFontSize = '18px';
        
        if (isMediumScreen) {
            gridColumns = 2;
            characterSize = '140px';
            iconSize = '50px';
            nameSize = '16px';
            buttonPadding = '14px 28px';
            buttonFontSize = '17px';
        }
        
        if (isSmallScreen) {
            gridColumns = 2;
            characterSize = '120px';
            iconSize = '40px';
            nameSize = '14px';
            buttonPadding = '12px 24px';
            buttonFontSize = '16px';
        }

        const characterHTML = characters.map((character, index) => `
            <div class="character-option ${selectedCharacter && selectedCharacter.name === character.name ? 'selected' : ''}" 
                 data-character-index="${index}"
                 style="width: ${characterSize}; height: ${characterSize};">
                <div class="character-icon" style="font-size: ${iconSize};">${character.icon}</div>
                <div class="character-name" style="font-size: ${nameSize};">${character.name}</div>
            </div>
        `).join('');

        app.innerHTML = `
            <div class="character-select-screen text-center">
                <h1 class="title">Pilih Karakter</h1>
                <p class="subtitle">Pilih pahlawanmu untuk menjelajahi labirin!</p>
                <div class="character-grid" style="grid-template-columns: repeat(${gridColumns}, 1fr);">
                    ${characterHTML}
                </div>
                <div class="character-button-container">
                    <button class="btn-character ${selectedCharacter ? '' : 'disabled'}" 
                            onclick="startPlaying()"
                            style="padding: ${buttonPadding}; font-size: ${buttonFontSize};">
                        🚀 MULAI BERMAIN
                    </button>
                </div>
            </div>
        `;
        
        document.querySelectorAll('.character-option').forEach((element, index) => {
            element.addEventListener('click', () => {
                selectCharacter(characters[index]);
            });
        });
        
        setTimeout(() => {
            manageMobileControls();
        }, 100);
        return;
    }

    if (gameState === 'gameover') {
        app.innerHTML = `
            <div class="gameover-screen text-center">
                <div class="gameover-icon">💀</div>
                <h1 class="gameover-title">Game Over!</h1>
                <div class="gameover-stats">
                    <p>Skor Akhir: ⭐ ${score}</p>
                    <p>Level Tercapai: 🗺️ ${level}</p>
                    <p>Koin Terkumpul: 💰 ${coins}</p>
                    <p>Block Dieksplorasi: 🔲 ${visitedCells.size}</p>
                </div>
                <button class="btn-retry" onclick="startMenu()">🔄 Main Lagi</button>
                <button class="btn-retry" onclick="showLeaderboard()" style="text-decoration: none; margin-top: 0.5rem; background: linear-gradient(to right, #3b82f6, #1d4ed8);">🏆 Lihat Leaderboard</button>
            </div>
        `;
        
        setTimeout(() => {
            manageMobileControls();
        }, 100);
        return;
    }

    if (gameState === 'playing') {
        const mazeHTML = maze.map((row, y) =>
            row.map((cell, x) => {
                const visible = isVisible(x, y);
                const isPlayerPos = player.x === x && player.y === y;
                const item = items.find(i => i.x === x && i.y === y);
                const enemy = enemies.find(e => e.x === x && e.y === y);
                let bgColor = '#000';
                if (visible) {
                    if (cell === 1) bgColor = '#1f2937';
                    else if (cell === 2) bgColor = '#16a34a';
                    else bgColor = '#374151';
                }
                let shadow = 'none';
                if (isPlayerPos && visible) {
                    const shadowSize = torchActive ? 80 * scaleFactor : 40 * scaleFactor;
                    shadow = torchActive ? `0 0 ${shadowSize}px #ff6600` : `0 0 ${shadowSize}px #ffff00`;
                }
                let content = '';
                const iconSize = Math.max(responsiveCellSize * 0.7, 14) * scaleFactor;
                if (visible && isPlayerPos) {
                    content = `<div class="pulse" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:${iconSize}px;">${selectedCharacter.icon}</div>`;
                } else if (visible && item && !isPlayerPos) {
                    content = `<div class="bounce" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:${iconSize * 0.9}px;">${item.icon}</div>`;
                } else if (visible && enemy && !isPlayerPos) {
                    content = `<div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:${iconSize}px;">${enemy.icon}</div>`;
                } else if (visible && cell === 2 && !isPlayerPos) {
                    content = `<div class="pulse" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:${iconSize}px;">🏁</div>`;
                }
                return `<div class="maze-cell" style="left:${x * responsiveCellSize}px;top:${y * responsiveCellSize}px;width:${responsiveCellSize}px;height:${responsiveCellSize}px;background:${bgColor};border:${visible ? '1px solid #374151' : 'none'};box-shadow:${shadow};">${content}</div>`;
            }).join('')
        ).join('');

        const isTablet = window.innerWidth <= 768 && window.innerWidth > 600;
        const isMobile = window.innerWidth <= 600;
        
        let headerStatsLayout;
        
        if (isTablet) {
            headerStatsLayout = `
                <div class="game-header" style="padding: ${12 * scaleFactor}px ${16 * scaleFactor}px;">
                    <div class="header-character" style="font-size: ${1.3 * scaleFactor}rem;">
                        ${selectedCharacter.icon} ${selectedCharacter.name}
                    </div>
                    <div class="header-stats" style="gap: ${15 * scaleFactor}px;">
                        <div class="header-stat ${torchActive ? 'pulse' : ''}" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">🔥</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${torches}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">❤️</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${lives}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">💰</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${coins}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">🔑</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${keys}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">⭐</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${score}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">🗺️</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${level}</span>
                        </div>
                    </div>
                    <div class="header-actions" style="gap: ${20 * scaleFactor}px;">
                        <button class="header-btn" onclick="toggleShop()" title="Toko (P)" style="width: ${45 * scaleFactor}px; height: ${45 * scaleFactor}px; font-size: ${1.4 * scaleFactor}rem;">🏪</button>
                        <button class="header-btn" onclick="toggleExitPrompt()" title="Keluar" style="width: ${45 * scaleFactor}px; height: ${45 * scaleFactor}px; font-size: ${1.4 * scaleFactor}rem;">🚪</button>
                    </div>
                </div>
            `;
        } else if (isMobile) {
            headerStatsLayout = `
                <div class="game-header" style="padding: ${12 * scaleFactor}px ${16 * scaleFactor}px;">
                    <div class="header-character" style="font-size: ${1.3 * scaleFactor}rem;">
                        ${selectedCharacter.icon} ${selectedCharacter.name}
                    </div>
                    <div class="header-stats" style="gap: ${15 * scaleFactor}px;">
                        <div class="header-stat ${torchActive ? 'pulse' : ''}" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">🔥</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${torches}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">❤️</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${lives}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">💰</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${coins}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">🔑</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${keys}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">⭐</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${score}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${60 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.4 * scaleFactor}rem;">🗺️</span>
                            <span class="stat-value" style="font-size: ${1 * scaleFactor}rem;">${level}</span>
                        </div>
                    </div>
                    <div class="header-actions" style="gap: ${20 * scaleFactor}px;">
                        <button class="header-btn" onclick="toggleShop()" title="Toko (P)" style="width: ${45 * scaleFactor}px; height: ${45 * scaleFactor}px; font-size: ${1.4 * scaleFactor}rem;">🏪</button>
                        <button class="header-btn" onclick="toggleExitPrompt()" title="Keluar" style="width: ${45 * scaleFactor}px; height: ${45 * scaleFactor}px; font-size: ${1.4 * scaleFactor}rem;">🚪</button>
                    </div>
                </div>
            `;
        } else {
            headerStatsLayout = `
                <div class="game-header" style="padding: ${10 * scaleFactor}px ${16 * scaleFactor}px;">
                    <div class="header-character" style="font-size: ${1.2 * scaleFactor}rem;">
                        ${selectedCharacter.icon} ${selectedCharacter.name}
                    </div>
                    <div class="header-stats" style="gap: ${12 * scaleFactor}px;">
                        <div class="header-stat ${torchActive ? 'pulse' : ''}" style="min-width: ${40 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.2 * scaleFactor}rem;">🔥</span>
                            <span class="stat-value" style="font-size: ${0.9 * scaleFactor}rem;">${torches}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${40 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.2 * scaleFactor}rem;">❤️</span>
                            <span class="stat-value" style="font-size: ${0.9 * scaleFactor}rem;">${lives}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${40 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.2 * scaleFactor}rem;">💰</span>
                            <span class="stat-value" style="font-size: ${0.9 * scaleFactor}rem;">${coins}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${40 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.2 * scaleFactor}rem;">🔑</span>
                            <span class="stat-value" style="font-size: ${0.9 * scaleFactor}rem;">${keys}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${40 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.2 * scaleFactor}rem;">⭐</span>
                            <span class="stat-value" style="font-size: ${0.9 * scaleFactor}rem;">${score}</span>
                        </div>
                        <div class="header-stat" style="min-width: ${40 * scaleFactor}px;">
                            <span class="stat-icon" style="font-size: ${1.2 * scaleFactor}rem;">🗺️</span>
                            <span class="stat-value" style="font-size: ${0.9 * scaleFactor}rem;">${level}</span>
                        </div>
                    </div>
                    <div class="header-actions" style="gap: ${8 * scaleFactor}px;">
                        <button class="header-btn" onclick="toggleShop()" title="Toko (P)" style="width: ${36 * scaleFactor}px; height: ${36 * scaleFactor}px; font-size: ${1.2 * scaleFactor}rem;">🏪</button>
                        <button class="header-btn" onclick="toggleExitPrompt()" title="Keluar" style="width: ${36 * scaleFactor}px; height: ${36 * scaleFactor}px; font-size: ${1.2 * scaleFactor}rem;">🚪</button>
                    </div>
                </div>
            `;
        }

        // Perbaikan: Memindahkan header ke dalam game-container dan mengatur tata letak vertikal
        // serta menambahkan container dengan overflow handling
        app.innerHTML = `
            <div class="game-wrapper" style="display: flex; flex-direction: column; align-items: center; width: 100%; height: 100vh; overflow: hidden;">
                ${notification && !showQuestion && !showShop && !showLevelUpPrompt && !showExitPrompt ? (() => {
                const rgb = hexToRgb(notification.color);
                const bgColor = rgb ? `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.3)` : 'rgba(17, 24, 39, 0.9)';
                return `
                    <div class="notification slide-in" style="--notification-bg: ${bgColor}; color: ${notification.color}; padding: ${1 * scaleFactor}rem ${1.5 * scaleFactor}rem; font-size: ${1.25 * scaleFactor}rem; margin-bottom: ${1 * scaleFactor}rem; z-index: 10;">
                        <span>${notification.icon}</span>
                        <span>${notification.text}</span>
                    </div>
                `;
                })() : ''}
                <div class="game-container" style="display: flex; flex-direction: column; align-items: center; gap: ${10 * scaleFactor}px; width: 100%; flex: 1; overflow: hidden;">
                    ${headerStatsLayout}
                    <div class="maze-container" style="margin-bottom: ${1 * scaleFactor}rem; max-width: 100%; max-height: calc(100% - 200px); overflow: auto; display: flex; justify-content: center; align-items: center;">
                        <div class="maze" style="width:${MAZE_SIZE * responsiveCellSize}px;height:${MAZE_SIZE * responsiveCellSize}px; border-width: ${4 * scaleFactor}px; position: relative;">
                            ${mazeHTML}
                        </div>
                    </div>
                    <div class="info-panel" style="padding: ${10 * scaleFactor}px; width: 100%; flex-shrink: 0;">
                        <div class="info-text" style="font-size: ${0.875 * scaleFactor}rem;">
                            <p>Explored: ${visitedCells.size} Block | Items: ${items.length} | Enemies: ${enemies.length}</p>
                            ${keys === 0 ? `<p style="color:#facc15;" class="pulse">📦 Cari peti untuk dapat kunci!</p>` : ''}
                            ${keys === 1 ? `<p style="color:#22c55e;" class="pulse">✅ Kunci sudah didapat! Menuju exit 🏁</p>` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;

        if (showLevelUpPrompt) {
            app.innerHTML += `
                <div class="modal-overlay">
                    <div class="modal-content modal-levelup">
                        <div class="modal-icon">🏁</div>
                        <h2 class="modal-title modal-title-anim">Level Complete!</h2>
                        <p class="modal-text modal-text-anim">Kamu sudah punya kunci! Mau lanjut ke level berikutnya?</p>
                        <div class="modal-info-box">
                            <p style="font-size:1.125rem;text-align:center;margin-bottom:0.5rem;">
                                <strong>Bonus Level:</strong> +${500 * level} points
                            </p>
                            <p style="font-size:1.125rem;text-align:center;">
                                <strong>Next Level:</strong> ${level + 1}
                            </p>
                        </div>
                        <div class="btn-grid">
                            <button class="btn btn-yellow" onclick="handleStayInLevel()">🔍 Eksplorasi Lagi</button>
                            <button class="btn btn-green" onclick="handleLevelUp()">➡️ Next Level</button>
                        </div>
                        <p class="warning-text" style="color:#e5e7eb;">
                            Kunci akan hilang jika pindah level!
                        </p>
                    </div>
                </div>
            `;
        }

        if (showQuestion && currentQuestion) {
            const optionsHTML = currentQuestion.options ? currentQuestion.options.map((option, index) => `
                <button 
                    class="btn btn-option ${selectedAnswer === option ? 'selected' : ''}" 
                    onclick="selectedAnswer='${option}';render();">
                    ${String.fromCharCode(65 + index)}. ${option}
                </button>
            `).join('') : '<p>Loading question...</p>';

            const questionImageHTML = currentQuestion.image ? `<img src="${currentQuestion.image}" alt="Question Image" style="max-width: 100%; border-radius: 0.5rem; margin-bottom: 1rem;">` : '';

            app.innerHTML += `
                <div class="modal-overlay">
                    <div class="modal-content modal-question">
                        <div class="modal-icon">${currentQuestion.enemy.icon}</div>
                        <h2 class="modal-title">Hadapi Monster!</h2>
                        <p class="modal-text">Jawab pertanyaan untuk mengalahkan monster! (Gunakan 1-4 untuk memilih)</p>
                        ${feedbackMessage ? `<p class="feedback-message" style="color:${feedbackMessage.color};">${feedbackMessage.text}</p>` : ''}
                        <div class="modal-info-box">
                            ${questionImageHTML}
                            <p class="question-text">${currentQuestion.question || 'Loading...'}</p>
                        </div>
                        <div class="option-grid">
                            ${optionsHTML}
                        </div>
                        <button 
                            class="btn-attack" 
                            ${selectedAnswer === '' || !currentQuestion.options ? 'disabled' : ''} 
                            onclick="handleAnswer()">
                            ⚔️ SERANG!
                        </button>
                        <p class="warning-text">Jawaban salah = -1 nyawa!</p>
                    </div>
                </div>
            `;
        }

        if (showShop) {
            const shopItemsHTML = shopItems.map(item => `
                <div class="shop-item">
                    <div class="shop-item-icon">${item.icon}</div>
                    <div class="shop-item-name">${item.name}</div>
                    <div class="shop-item-price">${item.price} Koin</div>
                    <div class="shop-item-desc">${item.desc}</div>
                    <button 
                        class="btn-buy" 
                        ${coins < item.price || (item.check && !item.check()) ? 'disabled' : ''} 
                        onclick="buyItem(shopItems[${shopItems.indexOf(item)}])">
                        Beli
                    </button>
                </div>
            `).join('');
            app.innerHTML += `
                <div class="modal-overlay">
                    <div class="modal-content modal-shop">
                        <div class="modal-icon">🏪</div>
                        <h2 class="modal-title modal-title-anim">Toko</h2>
                        <p class="modal-text modal-text-anim">Gunakan koin untuk membeli item!</p>
                        <div class="coin-counter">Koin: 💰 ${coins}</div>
                        <div class="shop-grid">
                            ${shopItemsHTML}
                        </div>
                        <button class="btn-close-shop" onclick="toggleShop()">Tutup</button>
                    </div>
                </div>
            `;
        }

        if (showExitPrompt) {
            app.innerHTML += `
                <div class="modal-overlay">
                    <div class="modal-content modal-exit">
                        <div class="modal-icon">🚪</div>
                        <h2 class="modal-title modal-title-anim">${isRefreshAttempt ? 'Ingin Refresh Permainan?' : 'Keluar dari Permainan?'}</h2>
                        <p class="modal-text modal-text-anim">${isRefreshAttempt ? 'Kamu yakin ingin refresh? Semua progres akan hilang dan kembali ke menu utama!' : 'Kamu yakin ingin keluar? Semua progres akan hilang!'}</p>
                        <div class="btn-grid">
                            <button class="btn btn-green" onclick="handleConfirmedExit()">✅ ${isRefreshAttempt ? 'Refresh' : 'Keluar'}</button>
                            <button class="btn btn-yellow" onclick="toggleExitPrompt()">❌ Tetap Bermain</button>
                        </div>
                        <p class="warning-text">Tekan Enter untuk ${isRefreshAttempt ? 'refresh' : 'keluar'} atau Escape untuk tetap bermain.</p>
                    </div>
                </div>
            `;
        }
        
        // Pastikan kontrol konsisten dengan gameState setelah render
        setTimeout(() => {
            manageMobileControls();
        }, 100);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.addEventListener('keydown', handleKeyPress);
    document.addEventListener('touchstart', handleTouchStart, { passive: true });
    document.addEventListener('touchend', handleTouchEnd, { passive: true });
    detectMobile();
    
    // Pastikan kontrol tidak muncul saat halaman dimuat
    manageMobileControls(); // Ini akan menghapus kontrol karena gameState = 'menu'
    
    startMenu();
});