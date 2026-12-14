// Main Star Catcher game logic. Settings are loaded from funhouse11.json.
const canvas = document.getElementById("gameCanvas");
const ctx = canvas.getContext("2d");
const scoreDisplay = document.getElementById("score");
const timerDisplay = document.getElementById("timer");
const missesDisplay = document.getElementById("misses");
const startButton = document.getElementById("startButton");
const gameOverSection = document.getElementById("gameOver");
const finalScoreDisplay = document.getElementById("finalScore");
const saveMessage = document.getElementById("saveMessage");
const gameStatus = document.getElementById("gameStatus");

let settings = {
    duration: 45,
    starPoints: 10,
    bombPenalty: 20,
    objectSpeed: 2.5,
    spawnRate: 35
};
let score = 0;
let timeLeft = 45;
let misses = 0;
let basketX = canvas.width / 2 - 40;
const basketWidth = 80;
const basketHeight = 22;
let objects = [];
let gameRunning = false;
let timerInterval = null;
let animationFrame = null;
let frameCount = 0;

// Load the JSON configuration file, then draw the ready screen.
async function loadSettings() {
    try {
        const response = await fetch("data/funhouse11.json");
        if (!response.ok) throw new Error("Settings file was not found.");
        settings = await response.json();
    } catch (error) {
        console.warn("Using built-in game settings.", error);
    }
    timeLeft = settings.duration;
    timerDisplay.textContent = timeLeft;
    drawGame();
}
loadSettings();

// Draw a basket near the bottom of the canvas.
function drawBasket() {
    const basketY = canvas.height - basketHeight - 10;
    ctx.fillStyle = "#cf3182";
    ctx.fillRect(basketX, basketY, basketWidth, basketHeight);
    ctx.fillStyle = "#f7a8d5";
    ctx.fillRect(basketX + 6, basketY + 4, basketWidth - 12, 5);
}

// Draw stars and bombs as emoji.
function drawObjects() {
    objects.forEach(object => {
        ctx.font = "28px Arial";
        ctx.fillText(object.type === "star" ? "⭐" : "💣", object.x, object.y);
    });
}

// Add a falling item at a random horizontal location.
function createObject() {
    const type = Math.random() < 0.8 ? "star" : "bomb";
    objects.push({
        x: Math.random() * (canvas.width - 30),
        y: -10,
        speed: settings.objectSpeed + Math.random(),
        type: type,
        caught: false
    });
}

// Move objects down the screen.
function moveObjects() {
    objects.forEach(object => object.y += object.speed);
}

// Check if an object touches the basket or falls past the screen.
function checkCollisions() {
    const basketY = canvas.height - basketHeight - 10;

    objects.forEach(object => {
        const objectSize = 25;
        const touchesBasket =
            object.y >= basketY &&
            object.y <= basketY + basketHeight + objectSize &&
            object.x + objectSize >= basketX &&
            object.x <= basketX + basketWidth;

        if (touchesBasket && !object.caught) {
            if (object.type === "star") {
                score += settings.starPoints;
            } else {
                score = Math.max(0, score - settings.bombPenalty);
            }
            object.caught = true;
            scoreDisplay.textContent = score;
        } else if (object.y > canvas.height && !object.caught) {
            if (object.type === "star") {
                misses++;
                missesDisplay.textContent = misses;
            }
            object.caught = true;
        }
    });

    objects = objects.filter(object => !object.caught);
}

// Clear and redraw the canvas.
function drawGame() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    drawObjects();
    drawBasket();
}

// The animation loop runs while the game is active.
function gameLoop() {
    if (!gameRunning) return;

    frameCount++;
    if (frameCount % settings.spawnRate === 0) createObject();

    moveObjects();
    checkCollisions();
    drawGame();

    animationFrame = requestAnimationFrame(gameLoop);
}

// Keyboard controls move the basket left and right.
document.addEventListener("keydown", function(event) {
    if (!gameRunning) return;

    if (event.key === "ArrowLeft" || event.key === "ArrowRight") {
        event.preventDefault();
    }
    if (event.key === "ArrowLeft") basketX -= 22;
    if (event.key === "ArrowRight") basketX += 22;

    basketX = Math.max(0, Math.min(canvas.width - basketWidth, basketX));
});

// Start or restart the 45-second game.
function startGame() {
    if (gameRunning) return;

    score = 0;
    misses = 0;
    timeLeft = settings.duration;
    basketX = canvas.width / 2 - basketWidth / 2;
    objects = [];
    frameCount = 0;

    scoreDisplay.textContent = score;
    missesDisplay.textContent = misses;
    timerDisplay.textContent = timeLeft;
    gameOverSection.classList.add("hidden");
    saveMessage.textContent = "";
    gameStatus.textContent = "Game is running! Catch the stars!";
    startButton.disabled = true;

    gameRunning = true;
    gameLoop();

    timerInterval = setInterval(function() {
        timeLeft--;
        timerDisplay.textContent = timeLeft;

        if (timeLeft <= 0) endGame();
    }, 1000);
}

// Stop the game and send its final score to PHP as JSON.
async function endGame() {
    if (!gameRunning) return;

    gameRunning = false;
    clearInterval(timerInterval);
    cancelAnimationFrame(animationFrame);
    startButton.disabled = false;
    gameStatus.textContent = "Round complete!";
    finalScoreDisplay.textContent = score;
    gameOverSection.classList.remove("hidden");
    saveMessage.textContent = "Saving your score...";

    try {
        const response = await fetch("funhouse5.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ score: score })
        });
        const result = await response.json();
        saveMessage.textContent = result.message;
    } catch (error) {
        saveMessage.textContent = "Could not save the score. Check your connection and try again.";
    }
}

startButton.addEventListener("click", startGame);
