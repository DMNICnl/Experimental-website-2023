const header = document.querySelector("#w");
const startColor = [25, 25, 25];
const endColor = [147, 101, 255];

window.addEventListener("scroll", function() {
  const distance = window.scrollY;
  const r = Math.round(startColor[0] + (endColor[0] - startColor[0]) * distance / window.innerHeight);
  const g = Math.round(startColor[1] + (endColor[1] - startColor[1]) * distance / window.innerHeight);
  const b = Math.round(startColor[2] + (endColor[2] - startColor[2]) * distance / window.innerHeight);
  header.style.color = `rgb(${r}, ${g}, ${b})`;
});
 
