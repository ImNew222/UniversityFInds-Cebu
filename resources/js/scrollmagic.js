// Import Lenis (as shown above)
import Lenis from 'lenis';

// Initialize Lenis
const lenis = new Lenis();

// Optional: Listen for scroll events if needed
lenis.on('scroll', (e) => {
  // console.log(e); // Log scroll data if you need it
});

// Animation loop function
function raf(time) {
  lenis.raf(time); // Update Lenis scroll calculation
  requestAnimationFrame(raf); // Request the next frame
}

// Start the animation loop
requestAnimationFrame(raf);

// Your other app.js code (e.g., importing Alpine, etc.) might go here or above
// import './bootstrap'; // Example if you have this