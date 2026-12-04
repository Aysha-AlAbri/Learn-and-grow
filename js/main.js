// Example: play/pause on click (just in case you want it)
const video = document.getElementById('intro-video');
if (video) {
  video.addEventListener('click', () => {
    if (video.paused) {
      video.play();
    } else {
      video.pause();
    }
  });
}
