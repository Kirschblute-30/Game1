// Background animation with smooth fade
const bgFrames = [
  "assets/bg-1.png",
  "assets/bg.png"
];

let currentFrame = 0;
let frameChangeTime = 0;
const frameDuration = 1000; // 1 second per frame

// Add CSS animation for smooth background transitions
const style = document.createElement('style');
style.textContent = `
  body {
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    transition: background-image 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }
`;
document.head.appendChild(style);

function animateBackground(timestamp) {
  if (timestamp - frameChangeTime >= frameDuration) {
    document.body.style.backgroundImage = `url('${bgFrames[currentFrame]}')`;
    currentFrame = (currentFrame + 1) % bgFrames.length;
    frameChangeTime = timestamp;
  }
  requestAnimationFrame(animateBackground);
}

// Start the smooth animation loop
requestAnimationFrame(animateBackground);

// Track which slot is being used
let pendingSlot = null;

function startNewGame(slot) {
  pendingSlot = slot;
  
  // Get the button text to check if slot is occupied
  const buttons = document.querySelectorAll('#newGameModal .btn');
  const button = buttons[slot - 1]; // slot 1 = index 0
  const slotText = button.textContent;
  const isOccupied = !slotText.includes("Empty");

  // If slot is occupied, show overwrite modal first
  if (isOccupied) {
    const overwriteModal = new bootstrap.Modal(document.getElementById('overwriteModal'));
    overwriteModal.show();
  } else {
    showPlayerNameModal();
  }
}

// Overwrite confirmed → show name modal
document.getElementById('confirmOverwrite').addEventListener('click', function() {
  const overwriteModalEl = document.getElementById('overwriteModal');
  const overwriteModal = bootstrap.Modal.getInstance(overwriteModalEl);
  overwriteModal.hide();
  showPlayerNameModal();
});

// Function to show player name modal
function showPlayerNameModal() {
  const nameModal = new bootstrap.Modal(document.getElementById('playerNameModal'));
  document.getElementById('playerNameInput').value = ''; // Clear previous input
  nameModal.show();
}

// Start game after entering name
document.getElementById('confirmPlayerName').addEventListener('click', function() {
  const name = document.getElementById('playerNameInput').value.trim() || "Hero";
  const playerNameModalEl = document.getElementById('playerNameModal');
  const nameModal = bootstrap.Modal.getInstance(playerNameModalEl);
  nameModal.hide();

  // Redirect to PHP newgame script
  window.location.href = `newgame.php?slot=${pendingSlot}&name=${encodeURIComponent(name)}`;
});

function continueGame() {
  alert('Continue game functionality coming soon!');
}

function openSettings() {
  alert('Settings functionality coming soon!');
}