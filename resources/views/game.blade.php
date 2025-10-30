<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🎮 MathPlay - Fun Math Game for Kids</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #a2c2e2, #f5c6ec, #f9f871);
            transition: background 1s ease-in-out;
            overflow: hidden;
        }
        .emoji {
            position: absolute;
            font-size: 40px;
            animation: bounce 1.2s ease-in-out infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-25px); }
        }
    </style>
</head>
<body class="text-center min-h-screen flex flex-col items-center justify-center">

    <!-- 🟢 Start Screen -->
    <div id="start-screen" class="mt-10">
        <h1 class="text-4xl font-bold mb-4">🎲 Welcome to <span class="text-indigo-700">MathPlay!</span></h1>
        <p class="text-lg text-gray-700 mb-6">Are you ready to have fun while learning math? 🧮✨</p>
        <button onclick="startGame()" class="bg-green-600 text-white px-6 py-3 rounded-xl text-lg font-semibold hover:bg-green-700 transform hover:scale-105 transition">
            Start Game 🎮
        </button>
    </div>

    <!-- 🟣 Game Screen -->
    <div id="game-box" class="hidden bg-white rounded-3xl shadow-2xl p-8 w-[90%] max-w-md mt-8">
        <h2 class="text-2xl font-bold text-indigo-700 mb-4">🎮 MathPlay - Kids’ Fun Game</h2>
        <div id="question-box" class="text-lg font-semibold mb-4 text-gray-800"></div>
        <input type="text" id="answer" placeholder="Your answer"
               class="border-2 border-gray-300 rounded-lg p-2 w-3/4 text-center text-lg focus:border-indigo-500 focus:ring focus:ring-indigo-200 outline-none mb-3">
        <br>
        <button onclick="checkAnswer()" class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-lg font-semibold hover:bg-indigo-700 transform hover:scale-105 transition">
            Submit Answer ✅
        </button>

        <p id="feedback" class="mt-4 text-lg font-medium"></p>
        <p class="mt-3 text-lg font-semibold text-gray-800">🏅 Score: <span id="score">0</span></p>
    </div>

    <!-- 🔊 Online Sound Files -->
    <audio id="bg-music" loop preload="auto">
        <source src="https://cdn.pixabay.com/download/audio/2023/04/05/audio_3b0bb3f96a.mp3?filename=happy-kids-141566.mp3" type="audio/mpeg">
    </audio>

    <audio id="clap-sound" preload="auto">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-cartoon-positive-tone-2861.mp3" type="audio/mpeg">
    </audio>

    <audio id="oops-sound" preload="auto">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-funny-fail-low-tone-2876.mp3" type="audio/mpeg">
    </audio>

    <script>
        let correctAnswer = 0;
        let score = 0;

        const bgMusic = document.getElementById('bg-music');
        const clapSound = document.getElementById('clap-sound');
        const oopsSound = document.getElementById('oops-sound');
        const startScreen = document.getElementById('start-screen');
        const gameBox = document.getElementById('game-box');

        function startGame() {
            startScreen.classList.add('hidden');
            gameBox.classList.remove('hidden');

            // 🎵 Start background music
            bgMusic.volume = 0.5;
            bgMusic.play().then(() => {
                console.log("✅ Background music playing");
            }).catch(err => console.warn("🎧 Music autoplay blocked:", err));

            fetchQuestion();
        }

        function fetchQuestion() {
            fetch('/question')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('question-box').innerHTML = `<h3>${data.question}</h3>`;
                    correctAnswer = data.answer;
                })
                .catch(() => {
                    document.getElementById('question-box').innerHTML = "<h3>Loading question...</h3>";
                });
        }

        function checkAnswer() {
            const userAns = parseFloat(document.getElementById('answer').value);
            const feedback = document.getElementById('feedback');

            if (isNaN(userAns)) {
                feedback.innerHTML = "🤔 Please enter a valid number!";
                feedback.className = "mt-4 text-yellow-600 font-semibold";
                return;
            }

            if (userAns === correctAnswer) {
                score += 10;
                feedback.innerHTML = "🎉 Correct! Great Job!";
                feedback.className = "mt-4 text-green-600 font-bold";
                playSound(clapSound);
                createEmoji("👏");
                triggerCongratsBackground();
            } else {
                feedback.innerHTML = `😢 Oops! The correct answer was ${correctAnswer}`;
                feedback.className = "mt-4 text-red-600 font-bold";
                playSound(oopsSound);
                createEmoji("😞");
                triggerSadBackground();
            }

            document.getElementById('score').innerText = score;
            document.getElementById('answer').value = '';
            setTimeout(fetchQuestion, 1500);
        }

        function playSound(sound) {
            sound.currentTime = 0;
            sound.play().catch(err => console.warn('🔇 Sound blocked until user interacts:', err));
        }

        function triggerCongratsBackground() {
            document.body.style.background = 'linear-gradient(135deg, #ffecd2, #fcb69f, #f6d365, #fda085)';
            setTimeout(() => {
                document.body.style.background = 'linear-gradient(135deg, #a2c2e2, #f5c6ec, #f9f871)';
            }, 1500);
        }

        function triggerSadBackground() {
            document.body.style.background = 'linear-gradient(135deg, #ff9a9e, #fecfef)';
            setTimeout(() => {
                document.body.style.background = 'linear-gradient(135deg, #a2c2e2, #f5c6ec, #f9f871)';
            }, 1500);
        }

        function createEmoji(symbol) {
            const emoji = document.createElement('div');
            emoji.classList.add('emoji');
            emoji.innerHTML = symbol;
            emoji.style.left = Math.random() * window.innerWidth + 'px';
            emoji.style.top = '100px';
            document.body.appendChild(emoji);
            setTimeout(() => emoji.remove(), 1500);
        }
    </script>
</body>
</html>
