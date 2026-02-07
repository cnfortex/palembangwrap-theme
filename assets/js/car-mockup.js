document.addEventListener("DOMContentLoaded", () => {
  const bgPicker = document.getElementById("bgColor");
  const patternMask = document.getElementById("patternMask");
  const picker = document.getElementById("stickerPicker");

  if (bgPicker) {
    bgPicker.addEventListener("input", () => {
      document.body.style.background = bgPicker.value;
    });
  }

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

      if (index === 0) {
        patternMask.style.backgroundImage = `url(${sticker.img})`;
        img.classList.add("active");
      }

      picker.appendChild(img);
    });
  }
});
