document.addEventListener("DOMContentLoaded", () => {
  const bgPicker = document.getElementById("bgColor");
  const patternMask = document.getElementById("patternMask");
  const picker = document.getElementById("stickerPicker");
  const colorFull = document.querySelector(".color-full");

  // --- Car base color picker ---
  if (bgPicker && colorFull) {
    bgPicker.addEventListener("input", () => {
      colorFull.style.backgroundColor = bgPicker.value;
    });
  }

  // --- Sticker picker ---
  if (picker && window.OcsStickers) {
    window.OcsStickers.forEach((sticker, index) => {
      const img = document.createElement("img");
      img.src = sticker.img;
      img.alt = sticker.name;

      img.addEventListener("click", () => {
        patternMask.style.backgroundImage = `url(${sticker.img})`;

        picker.querySelectorAll("img").forEach(i => i.classList.remove("active"));
        img.classList.add("active");
      });

      // set default first sticker
      if (index === 0) {
        patternMask.style.backgroundImage = `url(${sticker.img})`;
        img.classList.add("active");
      }

      picker.appendChild(img);
    });
  }
});
