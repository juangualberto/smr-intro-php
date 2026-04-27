import { MinesweeperBoard } from './board.js';

const DIFFICULTIES = {
  easy: { rows: 8, columns: 8, mines: 5, label: 'Fácil' },
  medium: { rows: 12, columns: 12, mines: 24, label: 'Normal' },
  hard: { rows: 16, columns: 16, mines: 40, label: 'Difícil' },
};

const page = document.querySelector('[data-page="game"]');
const difficultyKey = page?.dataset.difficulty ?? 'easy';
const difficulty = DIFFICULTIES[difficultyKey] ?? DIFFICULTIES.easy;

const elements = {
  board: document.getElementById('tablero'),
  mines: document.getElementById('minas'),
  timer: document.getElementById('reloj'),
  face: document.getElementById('carita'),
  status: document.getElementById('estadoPartida'),
  title: document.getElementById('tituloPartida'),
  scoreDialog: document.getElementById('dialogoPuntuacion'),
  scoreForm: document.getElementById('formPuntuacion'),
  playerName: document.getElementById('nombreJugador'),
  inputPoints: document.getElementById('inputPuntos'),
  inputTime: document.getElementById('inputTiempo'),
  inputDifficulty: document.getElementById('inputDificultad'),
  cancelSave: document.getElementById('cancelarGuardar'),
};

const state = {
  board: null,
  timerId: null,
  seconds: 0,
  isGameOver: true,
  currentPoints: 0,
};

function calculatePoints({ rows, columns, mines, seconds }) {
  const safeSeconds = Math.max(1, seconds);
  return Math.round((rows * columns * mines * 100) / safeSeconds);
}

function updateTimerDisplay() {
  elements.timer.textContent = String(state.seconds);
}

function updateMinesDisplay() {
  const minesLeft = state.board ? state.board.mines - state.board.flaggedCount : 0;
  elements.mines.textContent = String(Math.max(0, minesLeft));
}

function startTimer() {
  stopTimer();
  state.timerId = window.setInterval(() => {
    state.seconds += 1;
    updateTimerDisplay();
  }, 1000);
}

function stopTimer() {
  if (state.timerId !== null) {
    window.clearInterval(state.timerId);
    state.timerId = null;
  }
}

function resetTimer() {
  state.seconds = 0;
  updateTimerDisplay();
}

function setFace(value) {
  elements.face.textContent = value;
}

function createCellButton(cell) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'cell';
  button.dataset.row = String(cell.row);
  button.dataset.column = String(cell.column);
  button.setAttribute('role', 'gridcell');
  button.setAttribute('aria-label', `Fila ${cell.row + 1}, columna ${cell.column + 1}`);
  paintCell(button, cell);
  return button;
}

function paintCell(button, cell) {
  button.className = 'cell';
  button.textContent = '';

  if (cell.isFlagged) {
    button.classList.add('cell--flagged');
    button.textContent = '🚩';
    return;
  }

  if (!cell.isRevealed) {
    return;
  }

  button.classList.add('cell--revealed');

  if (cell.isMine) {
    button.classList.add('cell--mine');
    button.textContent = '💣';
    return;
  }

  if (cell.neighborMines === 0) {
    button.classList.add('cell--empty');
    button.textContent = '·';
    return;
  }

  button.classList.add(`cell--n${cell.neighborMines}`);
  button.textContent = String(cell.neighborMines);
}

function renderBoard() {
  elements.board.innerHTML = '';
  elements.board.style.gridTemplateColumns = `repeat(${state.board.columns}, var(--cell-size))`;

  for (const row of state.board.grid) {
    for (const cell of row) {
      elements.board.append(createCellButton(cell));
    }
  }

  updateMinesDisplay();
}

function getButtonFromCell(cell) {
  return elements.board.querySelector(`[data-row="${cell.row}"][data-column="${cell.column}"]`);
}

function revealMines(mines, explodedCell = null) {
  for (const mine of mines) {
    const button = getButtonFromCell(mine);
    if (!button) {
      continue;
    }
    mine.isRevealed = true;
    paintCell(button, mine);
  }

  if (explodedCell) {
    const explodedButton = getButtonFromCell(explodedCell);
    if (explodedButton) {
      explodedButton.classList.add('cell--exploded');
    }
  }
}

function startGame() {
  state.board = new MinesweeperBoard(difficulty.rows, difficulty.columns, difficulty.mines);
  state.isGameOver = false;
  state.currentPoints = 0;
  elements.title.textContent = `Partida ${difficulty.label}`;
  elements.status.textContent = 'Partida en curso. ¡Suerte!';
  renderBoard();
  resetTimer();
  startTimer();
  setFace('🙂');
}

function handleReveal(row, column) {
  if (!state.board || state.isGameOver) {
    return;
  }

  const result = state.board.revealCell(row, column);

  if (result.type === 'ignored') {
    return;
  }

  if (result.revealedCells) {
    for (const cell of result.revealedCells) {
      const button = getButtonFromCell(cell);
      if (button) {
        paintCell(button, cell);
      }
    }
  }

  if (result.type === 'mine') {
    stopTimer();
    state.isGameOver = true;
    elements.status.textContent = 'Has perdido. Has pulsado una mina.';
    setFace('😵');
    revealMines(result.mines, result.explodedCell);
    return;
  }

  if (result.type === 'win') {
    stopTimer();
    state.isGameOver = true;
    setFace('😎');
    revealMines(result.mines);
    state.currentPoints = calculatePoints({
      rows: state.board.rows,
      columns: state.board.columns,
      mines: state.board.mines,
      seconds: state.seconds,
    });
    elements.status.textContent = `Has ganado. Puntuación: ${state.currentPoints}`;
    elements.playerName.value = '';
    elements.inputPoints.value = String(state.currentPoints);
    elements.inputTime.value = String(state.seconds);
    elements.inputDifficulty.value = difficultyKey;
    elements.scoreDialog.showModal();
  }
}

function handleFlag(row, column) {
  if (!state.board || state.isGameOver) {
    return;
  }

  const result = state.board.toggleFlag(row, column);
  if (!result) {
    return;
  }

  const button = getButtonFromCell(result.cell);
  if (button) {
    paintCell(button, result.cell);
  }

  updateMinesDisplay();
}

function bindBoardEvents() {
  elements.board.addEventListener('click', (event) => {
    const cellButton = event.target.closest('.cell');
    if (!cellButton) {
      return;
    }

    handleReveal(Number(cellButton.dataset.row), Number(cellButton.dataset.column));
  });

  elements.board.addEventListener('contextmenu', (event) => {
    const cellButton = event.target.closest('.cell');
    if (!cellButton) {
      return;
    }

    event.preventDefault();
    handleFlag(Number(cellButton.dataset.row), Number(cellButton.dataset.column));
  });
}

function bindFaceButton() {
  elements.face.addEventListener('click', () => {
    startGame();
  });
}

function bindDialogEvents() {
  elements.cancelSave.addEventListener('click', () => {
    elements.scoreDialog.close();
  });
}

function init() {
  if (!page) {
    return;
  }

  bindBoardEvents();
  bindFaceButton();
  bindDialogEvents();
  resetTimer();
  startGame();
}

init();
