@extends('frontend.layouts.master')

@section('content')
<div class="page-title dark-background" style="background-image: url({{ asset('theme/img/page-title-bg.jpg') }});">
  <div class="container d-lg-flex justify-content-between align-items-center">
    <h1 class="mb-2 mb-lg-0">Mini Games</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ route('frontend.home') }}">Home</a></li>
        <li class="current">Games</li>
      </ol>
    </nav>
  </div>
</div>

<section id="games" class="games section" style="min-height: 100vh; padding: 60px 0;">
  <div class="container">
    
    <!-- Game Selection Menu -->
    <div id="game-menu" class="game-selection">
      <div class="section-title text-center" data-aos="fade-up">
        <h2>Select a Game</h2>
        <p>Choose one of our fun mini games to play!</p>
      </div>

      <div class="row gy-4 mt-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="game-card" onclick="loadGame('snake')">
            <div class="game-icon">
              <i class="bi bi-triangle" style="font-size: 3rem; color: #0ea5e9;"></i>
            </div>
            <h3>Snake Game</h3>
            <p>Classic snake game. Eat the food and grow longer!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="game-card" onclick="loadGame('memory')">
            <div class="game-icon">
              <i class="bi bi-grid-3x3" style="font-size: 3rem; color: #8b5cf6;"></i>
            </div>
            <h3>Memory Game</h3>
            <p>Match pairs of cards and test your memory!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="game-card" onclick="loadGame('tictactoe')">
            <div class="game-icon">
              <i class="bi bi-x-circle" style="font-size: 3rem; color: #ec4899;"></i>
            </div>
            <h3>Tic Tac Toe</h3>
            <p>Play against the computer in this classic game!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="game-card" onclick="loadGame('2048')">
            <div class="game-icon">
              <i class="bi bi-app" style="font-size: 3rem; color: #f59e0b;"></i>
            </div>
            <h3>2048 Game</h3>
            <p>Combine tiles to reach 2048!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
          <div class="game-card" onclick="loadGame('color')">
            <div class="game-icon">
              <i class="bi bi-palette" style="font-size: 3rem; color: #10b981;"></i>
            </div>
            <h3>Color Match</h3>
            <p>Click on the matching color as fast as you can!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
          <div class="game-card" onclick="loadGame('flappy')">
            <div class="game-icon">
              <i class="bi bi-circle" style="font-size: 3rem; color: #ef4444;"></i>
            </div>
            <h3>Flappy Bird</h3>
            <p>Navigate through pipes and score points!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Game Container (Hidden initially) -->
    <div id="game-container" style="display: none;">
      <div class="text-center mb-4">
        <button class="btn btn-secondary" onclick="backToMenu()">
          <i class="bi bi-arrow-left"></i> Back to Games
        </button>
      </div>
      
      <div id="game-area"></div>
    </div>

  </div>
</section>
@endsection

@section('styles')
<style>
  .game-card {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    height: 100%;
  }

  .game-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
  }

  .game-icon {
    margin-bottom: 20px;
  }

  .game-card h3 {
    margin-bottom: 15px;
    color: #333;
  }

  .game-card p {
    color: #666;
    margin-bottom: 20px;
  }

  .game-card .btn {
    width: 100%;
  }

  /* Game Canvas Styles */
  canvas {
    border: 2px solid #333;
    display: block;
    margin: 20px auto;
    background: #f8f9fa;
  }

  .game-info {
    text-align: center;
    font-size: 1.2rem;
    margin: 20px 0;
    font-weight: bold;
  }

  /* Memory Game Cards */
  .memory-grid {
    display: grid;
    grid-template-columns: repeat(4, 100px);
    gap: 10px;
    justify-content: center;
    margin: 20px auto;
  }

  .memory-card {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: transparent;
    transition: all 0.3s;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .memory-card.flipped {
    background: #fff;
    color: #333;
    transform: rotateY(180deg);
  }

  .memory-card.matched {
    background: #10b981;
    color: #fff;
  }

  /* Tic Tac Toe */
  .tictactoe-grid {
    display: grid;
    grid-template-columns: repeat(3, 100px);
    gap: 10px;
    justify-content: center;
    margin: 20px auto;
  }

  .tictactoe-cell {
    width: 100px;
    height: 100px;
    background: #fff;
    border: 2px solid #333;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    transition: all 0.3s;
  }

  .tictactoe-cell:hover {
    background: #f0f0f0;
  }

  .tictactoe-cell.x {
    color: #0ea5e9;
  }

  .tictactoe-cell.o {
    color: #ec4899;
  }

  /* 2048 Game */
  .game-2048-grid {
    display: grid;
    grid-template-columns: repeat(4, 100px);
    gap: 10px;
    justify-content: center;
    margin: 20px auto;
    background: #bbada0;
    padding: 10px;
    border-radius: 10px;
  }

  .tile-2048 {
    width: 100px;
    height: 100px;
    background: #cdc1b4;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: #776e65;
  }

  .tile-2048[data-value="2"] { background: #eee4da; }
  .tile-2048[data-value="4"] { background: #ede0c8; }
  .tile-2048[data-value="8"] { background: #f2b179; color: #f9f6f2; }
  .tile-2048[data-value="16"] { background: #f59563; color: #f9f6f2; }
  .tile-2048[data-value="32"] { background: #f67c5f; color: #f9f6f2; }
  .tile-2048[data-value="64"] { background: #f65e3b; color: #f9f6f2; }
  .tile-2048[data-value="128"] { background: #edcf72; color: #f9f6f2; }
  .tile-2048[data-value="256"] { background: #edcc61; color: #f9f6f2; }
  .tile-2048[data-value="512"] { background: #edc850; color: #f9f6f2; }
  .tile-2048[data-value="1024"] { background: #edc53f; color: #f9f6f2; }
  .tile-2048[data-value="2048"] { background: #edc22e; color: #f9f6f2; }

  /* Color Match Game */
  .color-options {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px 0;
  }

  .color-box {
    width: 100px;
    height: 100px;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.2s;
    border: 3px solid transparent;
  }

  .color-box:hover {
    transform: scale(1.1);
  }

  .color-box.correct {
    border-color: #10b981;
  }

  .color-box.wrong {
    border-color: #ef4444;
  }
</style>
@endsection

@section('scripts')
<script>
  let currentGame = null;

  function loadGame(gameName) {
    document.getElementById('game-menu').style.display = 'none';
    document.getElementById('game-container').style.display = 'block';
    currentGame = gameName;

    const gameArea = document.getElementById('game-area');
    gameArea.innerHTML = '';

    switch(gameName) {
      case 'snake':
        initSnakeGame(gameArea);
        break;
      case 'memory':
        initMemoryGame(gameArea);
        break;
      case 'tictactoe':
        initTicTacToe(gameArea);
        break;
      case '2048':
        init2048Game(gameArea);
        break;
      case 'color':
        initColorMatch(gameArea);
        break;
      case 'flappy':
        initFlappyBird(gameArea);
        break;
    }
  }

  function backToMenu() {
    document.getElementById('game-menu').style.display = 'block';
    document.getElementById('game-container').style.display = 'none';
    currentGame = null;
  }

  // Snake Game
  function initSnakeGame(container) {
    container.innerHTML = '<div class="game-info">Score: <span id="snake-score">0</span></div><canvas id="snakeCanvas" width="400" height="400"></canvas><div class="text-center mt-3"><p>Use Arrow Keys to move</p></div>';
    
    const canvas = document.getElementById('snakeCanvas');
    const ctx = canvas.getContext('2d');
    const gridSize = 20;
    const tileCount = 20;
    
    let snake = [{x: 10, y: 10}];
    let food = {x: 15, y: 15};
    let dx = 0, dy = 0;
    let score = 0;
    let gameLoop;

    document.addEventListener('keydown', changeDirection);

    function changeDirection(e) {
      const key = e.key;
      if (key === 'ArrowUp' && dy === 0) { dx = 0; dy = -1; }
      if (key === 'ArrowDown' && dy === 0) { dx = 0; dy = 1; }
      if (key === 'ArrowLeft' && dx === 0) { dx = -1; dy = 0; }
      if (key === 'ArrowRight' && dx === 0) { dx = 1; dy = 0; }
    }

    function drawGame() {
      // Clear canvas
      ctx.fillStyle = '#f8f9fa';
      ctx.fillRect(0, 0, canvas.width, canvas.height);

      // Move snake
      if (dx !== 0 || dy !== 0) {
        const head = {x: snake[0].x + dx, y: snake[0].y + dy};
        
        // Check collision with walls
        if (head.x < 0 || head.x >= tileCount || head.y < 0 || head.y >= tileCount) {
          gameOver();
          return;
        }
        
        // Check collision with self
        if (snake.some(segment => segment.x === head.x && segment.y === head.y)) {
          gameOver();
          return;
        }
        
        snake.unshift(head);
        
        // Check if food eaten
        if (head.x === food.x && head.y === food.y) {
          score++;
          document.getElementById('snake-score').textContent = score;
          food = {
            x: Math.floor(Math.random() * tileCount),
            y: Math.floor(Math.random() * tileCount)
          };
        } else {
          snake.pop();
        }
      }

      // Draw snake
      ctx.fillStyle = '#0ea5e9';
      snake.forEach((segment, index) => {
        ctx.fillRect(segment.x * gridSize, segment.y * gridSize, gridSize - 2, gridSize - 2);
      });

      // Draw food
      ctx.fillStyle = '#ef4444';
      ctx.fillRect(food.x * gridSize, food.y * gridSize, gridSize - 2, gridSize - 2);
    }

    function gameOver() {
      clearInterval(gameLoop);
      alert('Game Over! Score: ' + score);
      backToMenu();
    }

    gameLoop = setInterval(drawGame, 150);
  }

  // Memory Game
  function initMemoryGame(container) {
    const symbols = ['🎮', '🎯', '🎲', '🎪', '🎨', '🎭', '🎬', '🎸'];
    const cards = [...symbols, ...symbols].sort(() => Math.random() - 0.5);
    let flippedCards = [];
    let matchedPairs = 0;
    let moves = 0;

    container.innerHTML = `
      <div class="game-info">Moves: <span id="memory-moves">0</span> | Matches: <span id="memory-matches">0</span>/8</div>
      <div class="memory-grid" id="memory-grid"></div>
    `;

    const grid = document.getElementById('memory-grid');
    
    cards.forEach((symbol, index) => {
      const card = document.createElement('div');
      card.className = 'memory-card';
      card.dataset.symbol = symbol;
      card.dataset.index = index;
      card.textContent = symbol;
      card.addEventListener('click', flipCard);
      grid.appendChild(card);
    });

    function flipCard() {
      if (flippedCards.length >= 2 || this.classList.contains('flipped') || this.classList.contains('matched')) return;
      
      this.classList.add('flipped');
      flippedCards.push(this);

      if (flippedCards.length === 2) {
        moves++;
        document.getElementById('memory-moves').textContent = moves;
        
        setTimeout(() => {
          if (flippedCards[0].dataset.symbol === flippedCards[1].dataset.symbol) {
            flippedCards.forEach(card => card.classList.add('matched'));
            matchedPairs++;
            document.getElementById('memory-matches').textContent = matchedPairs;
            
            if (matchedPairs === 8) {
              setTimeout(() => {
                alert('Congratulations! You won in ' + moves + ' moves!');
                backToMenu();
              }, 500);
            }
          } else {
            flippedCards.forEach(card => card.classList.remove('flipped'));
          }
          flippedCards = [];
        }, 1000);
      }
    }
  }

  // Tic Tac Toe
  function initTicTacToe(container) {
    let board = ['', '', '', '', '', '', '', '', ''];
    let currentPlayer = 'X';
    let gameActive = true;

    container.innerHTML = `
      <div class="game-info" id="ttt-status">Your turn (X)</div>
      <div class="tictactoe-grid" id="ttt-grid"></div>
      <div class="text-center mt-3">
        <button class="btn btn-primary" onclick="initTicTacToe(document.getElementById('game-area'))">New Game</button>
      </div>
    `;

    const grid = document.getElementById('ttt-grid');
    
    for (let i = 0; i < 9; i++) {
      const cell = document.createElement('div');
      cell.className = 'tictactoe-cell';
      cell.dataset.index = i;
      cell.addEventListener('click', () => makeMove(i));
      grid.appendChild(cell);
    }

    const winPatterns = [
      [0, 1, 2], [3, 4, 5], [6, 7, 8],
      [0, 3, 6], [1, 4, 7], [2, 5, 8],
      [0, 4, 8], [2, 4, 6]
    ];

    function makeMove(index) {
      if (board[index] !== '' || !gameActive || currentPlayer !== 'X') return;
      
      board[index] = currentPlayer;
      updateBoard();
      
      if (checkWin()) {
        document.getElementById('ttt-status').textContent = 'You win!';
        gameActive = false;
        return;
      }
      
      if (board.every(cell => cell !== '')) {
        document.getElementById('ttt-status').textContent = 'Draw!';
        gameActive = false;
        return;
      }
      
      currentPlayer = 'O';
      document.getElementById('ttt-status').textContent = 'Computer\'s turn (O)';
      
      setTimeout(() => {
        computerMove();
      }, 500);
    }

    function computerMove() {
      const availableMoves = board.map((cell, index) => cell === '' ? index : null).filter(val => val !== null);
      const randomMove = availableMoves[Math.floor(Math.random() * availableMoves.length)];
      
      board[randomMove] = 'O';
      updateBoard();
      
      if (checkWin()) {
        document.getElementById('ttt-status').textContent = 'Computer wins!';
        gameActive = false;
        return;
      }
      
      if (board.every(cell => cell !== '')) {
        document.getElementById('ttt-status').textContent = 'Draw!';
        gameActive = false;
        return;
      }
      
      currentPlayer = 'X';
      document.getElementById('ttt-status').textContent = 'Your turn (X)';
    }

    function updateBoard() {
      const cells = grid.querySelectorAll('.tictactoe-cell');
      cells.forEach((cell, index) => {
        cell.textContent = board[index];
        cell.className = 'tictactoe-cell ' + board[index].toLowerCase();
      });
    }

    function checkWin() {
      return winPatterns.some(pattern => {
        const [a, b, c] = pattern;
        return board[a] !== '' && board[a] === board[b] && board[a] === board[c];
      });
    }
  }

  // 2048 Game
  function init2048Game(container) {
    let grid = Array(4).fill().map(() => Array(4).fill(0));
    let score = 0;

    container.innerHTML = `
      <div class="game-info">Score: <span id="game-2048-score">0</span></div>
      <div class="game-2048-grid" id="game-2048-grid"></div>
      <div class="text-center mt-3">
        <p>Use Arrow Keys to move tiles</p>
        <button class="btn btn-primary" onclick="init2048Game(document.getElementById('game-area'))">New Game</button>
      </div>
    `;

    addNewTile();
    addNewTile();
    updateGrid();

    document.addEventListener('keydown', handleKeyPress);

    function handleKeyPress(e) {
      const key = e.key;
      let moved = false;

      if (key === 'ArrowUp') moved = moveUp();
      else if (key === 'ArrowDown') moved = moveDown();
      else if (key === 'ArrowLeft') moved = moveLeft();
      else if (key === 'ArrowRight') moved = moveRight();

      if (moved) {
        addNewTile();
        updateGrid();
        if (isGameOver()) {
          alert('Game Over! Score: ' + score);
          backToMenu();
        }
      }
    }

    function addNewTile() {
      const emptyCells = [];
      for (let i = 0; i < 4; i++) {
        for (let j = 0; j < 4; j++) {
          if (grid[i][j] === 0) emptyCells.push({i, j});
        }
      }
      if (emptyCells.length > 0) {
        const {i, j} = emptyCells[Math.floor(Math.random() * emptyCells.length)];
        grid[i][j] = Math.random() < 0.9 ? 2 : 4;
      }
    }

    function updateGrid() {
      const gridElement = document.getElementById('game-2048-grid');
      gridElement.innerHTML = '';
      for (let i = 0; i < 4; i++) {
        for (let j = 0; j < 4; j++) {
          const tile = document.createElement('div');
          tile.className = 'tile-2048';
          if (grid[i][j] !== 0) {
            tile.textContent = grid[i][j];
            tile.setAttribute('data-value', grid[i][j]);
          }
          gridElement.appendChild(tile);
        }
      }
      document.getElementById('game-2048-score').textContent = score;
    }

    function moveLeft() {
      let moved = false;
      for (let i = 0; i < 4; i++) {
        let newRow = grid[i].filter(val => val !== 0);
        for (let j = 0; j < newRow.length - 1; j++) {
          if (newRow[j] === newRow[j + 1]) {
            newRow[j] *= 2;
            score += newRow[j];
            newRow.splice(j + 1, 1);
          }
        }
        while (newRow.length < 4) newRow.push(0);
        if (JSON.stringify(grid[i]) !== JSON.stringify(newRow)) moved = true;
        grid[i] = newRow;
      }
      return moved;
    }

    function moveRight() {
      let moved = false;
      for (let i = 0; i < 4; i++) {
        let newRow = grid[i].filter(val => val !== 0);
        for (let j = newRow.length - 1; j > 0; j--) {
          if (newRow[j] === newRow[j - 1]) {
            newRow[j] *= 2;
            score += newRow[j];
            newRow.splice(j - 1, 1);
          }
        }
        while (newRow.length < 4) newRow.unshift(0);
        if (JSON.stringify(grid[i]) !== JSON.stringify(newRow)) moved = true;
        grid[i] = newRow;
      }
      return moved;
    }

    function moveUp() {
      let moved = false;
      for (let j = 0; j < 4; j++) {
        let newCol = [];
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== 0) newCol.push(grid[i][j]);
        }
        for (let i = 0; i < newCol.length - 1; i++) {
          if (newCol[i] === newCol[i + 1]) {
            newCol[i] *= 2;
            score += newCol[i];
            newCol.splice(i + 1, 1);
          }
        }
        while (newCol.length < 4) newCol.push(0);
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== newCol[i]) moved = true;
          grid[i][j] = newCol[i];
        }
      }
      return moved;
    }

    function moveDown() {
      let moved = false;
      for (let j = 0; j < 4; j++) {
        let newCol = [];
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== 0) newCol.push(grid[i][j]);
        }
        for (let i = newCol.length - 1; i > 0; i--) {
          if (newCol[i] === newCol[i - 1]) {
            newCol[i] *= 2;
            score += newCol[i];
            newCol.splice(i - 1, 1);
          }
        }
        while (newCol.length < 4) newCol.unshift(0);
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== newCol[i]) moved = true;
          grid[i][j] = newCol[i];
        }
      }
      return moved;
    }

    function isGameOver() {
      for (let i = 0; i < 4; i++) {
        for (let j = 0; j < 4; j++) {
          if (grid[i][j] === 0) return false;
          if (j < 3 && grid[i][j] === grid[i][j + 1]) return false;
          if (i < 3 && grid[i][j] === grid[i + 1][j]) return false;
        }
      }
      return true;
    }
  }

  // Color Match Game
  function initColorMatch(container) {
    const colors = ['#ef4444', '#f59e0b', '#10b981', '#0ea5e9', '#8b5cf6', '#ec4899'];
    let score = 0;
    let timeLeft = 30;
    let currentColor = '';
    let timer;

    container.innerHTML = `
      <div class="game-info">Score: <span id="color-score">0</span> | Time: <span id="color-time">30</span>s</div>
      <div class="text-center my-4">
        <h3>Click the color: <span id="target-color-name" style="font-size: 2rem;"></span></h3>
      </div>
      <div class="color-options" id="color-options"></div>
    `;

    startGame();

    function startGame() {
      score = 0;
      timeLeft = 30;
      nextRound();
      
      timer = setInterval(() => {
        timeLeft--;
        document.getElementById('color-time').textContent = timeLeft;
        if (timeLeft <= 0) {
          endGame();
        }
      }, 1000);
    }

    function nextRound() {
      const shuffled = [...colors].sort(() => Math.random() - 0.5);
      const targetIndex = Math.floor(Math.random() * shuffled.length);
      currentColor = shuffled[targetIndex];
      
      const colorNames = ['Red', 'Orange', 'Green', 'Blue', 'Purple', 'Pink'];
      const targetName = colorNames[colors.indexOf(currentColor)];
      
      document.getElementById('target-color-name').textContent = targetName;
      document.getElementById('target-color-name').style.color = currentColor;
      
      const optionsContainer = document.getElementById('color-options');
      optionsContainer.innerHTML = '';
      
      shuffled.forEach(color => {
        const box = document.createElement('div');
        box.className = 'color-box';
        box.style.backgroundColor = color;
        box.addEventListener('click', () => checkAnswer(color));
        optionsContainer.appendChild(box);
      });
    }

    function checkAnswer(selectedColor) {
      if (selectedColor === currentColor) {
        score++;
        document.getElementById('color-score').textContent = score;
        nextRound();
      }
    }

    function endGame() {
      clearInterval(timer);
      alert('Time\'s up! Your score: ' + score);
      backToMenu();
    }
  }

  // Flappy Bird Game
  function initFlappyBird(container) {
    container.innerHTML = '<div class="game-info">Score: <span id="flappy-score">0</span></div><canvas id="flappyCanvas" width="400" height="600"></canvas><div class="text-center mt-3"><p>Press SPACE or Click to Jump</p></div>';
    
    const canvas = document.getElementById('flappyCanvas');
    const ctx = canvas.getContext('2d');
    
    let bird = {x: 50, y: 250, velocity: 0, radius: 15};
    let pipes = [];
    let score = 0;
    let gameActive = true;
    let frame = 0;

    document.addEventListener('keydown', jump);
    canvas.addEventListener('click', jump);

    function jump(e) {
      if (e.type === 'keydown' && e.code !== 'Space') return;
      if (gameActive) bird.velocity = -6;
    }

    function drawGame() {
      if (!gameActive) return;

      // Clear canvas
      ctx.fillStyle = '#87CEEB';
      ctx.fillRect(0, 0, canvas.width, canvas.height);

      // Update bird
      bird.velocity += 0.4;
      bird.y += bird.velocity;

      // Draw bird
      ctx.fillStyle = '#f59e0b';
      ctx.beginPath();
      ctx.arc(bird.x, bird.y, bird.radius, 0, Math.PI * 2);
      ctx.fill();

      // Add pipes
      if (frame % 90 === 0) {
        const gap = 150;
        const pipeHeight = Math.random() * (canvas.height - gap - 100) + 50;
        pipes.push({
          x: canvas.width,
          top: pipeHeight,
          bottom: pipeHeight + gap
        });
      }

      // Update and draw pipes
      pipes.forEach((pipe, index) => {
        pipe.x -= 2;

        // Draw pipes
        ctx.fillStyle = '#10b981';
        ctx.fillRect(pipe.x, 0, 50, pipe.top);
        ctx.fillRect(pipe.x, pipe.bottom, 50, canvas.height - pipe.bottom);

        // Check collision
        if (bird.x + bird.radius > pipe.x && bird.x - bird.radius < pipe.x + 50) {
          if (bird.y - bird.radius < pipe.top || bird.y + bird.radius > pipe.bottom) {
            gameOver();
          }
        }

        // Score
        if (pipe.x + 50 < bird.x && !pipe.scored) {
          score++;
          pipe.scored = true;
          document.getElementById('flappy-score').textContent = score;
        }

        // Remove off-screen pipes
        if (pipe.x + 50 < 0) {
          pipes.splice(index, 1);
        }
      });

      // Check bounds
      if (bird.y + bird.radius > canvas.height || bird.y - bird.radius < 0) {
        gameOver();
      }

      frame++;
      if (gameActive) requestAnimationFrame(drawGame);
    }

    function gameOver() {
      gameActive = false;
      alert('Game Over! Score: ' + score);
      backToMenu();
    }

    drawGame();
  }
</script>
@endsection

