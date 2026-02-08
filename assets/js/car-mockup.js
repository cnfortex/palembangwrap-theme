document.addEventListener("DOMContentLoaded", () => {
  const bgPicker = document.getElementById("bgColor");
  const patternMask = document.getElementById("patternMask");

  const picker = document.getElementById("stickerPicker");
  const searchInput = document.getElementById("stickerSearch");
  const prevBtn = document.getElementById("stickerPrev");
  const nextBtn = document.getElementById("stickerNext");
  const pageInfo = document.getElementById("stickerPageInfo");

  const colorFull = document.querySelector(".color-full");
  const stickerName = document.getElementById("stickerName");

  let currentPage = 1;
  let maxPage = 1;
  let currentSearch = "";

  // color picker
  if (bgPicker && colorFull) {
    bgPicker.addEventListener("input", () => {
      colorFull.style.backgroundColor = bgPicker.value;
    });
  }

  function loadStickers(page = 1, search = "") {
    fetch(`${OcsAjax.url}?action=ocs_get_stickers&page=${page}&search=${encodeURIComponent(search)}`)
      .then(res => res.json())
      .then(data => {
        picker.innerHTML = "";
        maxPage = data.max;
        currentPage = page;

        data.items.forEach((sticker, index) => {

          // Buat elemen wrapper karena thumbnail bisa berupa <img> atau <div>
          const thumb = document.createElement("div");
          thumb.classList.add("sticker-thumb");
          thumb.style.width = "80px";
          thumb.style.height = "80px";
          thumb.style.borderRadius = "2px";
          thumb.style.cursor = "pointer";
          thumb.style.boxSizing = "border-box";
          thumb.style.padding = "4px";
          thumb.style.backgroundColor = "#ffffff";

          const mode = sticker.mode || "auto";

          // Tentukan apakah thumbnail berupa GAMBAR atau WARNA
          let useHex = false;

          if (mode === "hex" && sticker.hex) {
            useHex = true;
          } else if (mode === "auto" && !sticker.img && sticker.hex) {
            useHex = true;
          }

          if (useHex) {
            // Thumbnail warna
            const box = document.createElement("div");
            box.style.width = "100%";
            box.style.height = "100%";
            box.style.backgroundColor = sticker.hex;
            box.style.borderRadius = "2px";

            thumb.appendChild(box);

          } else {
            // Thumbnail gambar
            const image = document.createElement("img");
            image.src = sticker.img;
            image.alt = sticker.name;
            image.loading = "lazy";
            image.style.width = "100%";
            image.style.height = "100%";
            image.style.objectFit = "cover";
            image.style.borderRadius = "2px";

            thumb.appendChild(image);
          }

          // Klik thumbnail
          thumb.addEventListener("click", () => {
            picker.querySelectorAll(".sticker-thumb").forEach(i => i.classList.remove("active"));
            thumb.classList.add("active");

            // reset display
            patternMask.style.backgroundColor = "transparent";
            patternOverlay.style.backgroundColor = "transparent";

            if (mode === "hex" && sticker.hex) {
              patternMask.style.backgroundImage = "none";
              patternOverlay.style.backgroundImage = "none";
              patternMask.style.backgroundColor = sticker.hex;
              patternOverlay.style.backgroundColor = sticker.hex;

            } else if (mode === "image" && sticker.img) {
              patternMask.style.backgroundImage = `url(${sticker.img})`;
              patternOverlay.style.backgroundImage = `url(${sticker.img})`;

            } else {
              // AUTO
              if (sticker.img) {
                patternMask.style.backgroundImage = `url(${sticker.img})`;
                patternOverlay.style.backgroundImage = `url(${sticker.img})`;
              } else {
                patternMask.style.backgroundImage = "none";
                patternOverlay.style.backgroundImage = "none";
                patternMask.style.backgroundColor = sticker.hex;
                patternOverlay.style.backgroundColor = sticker.hex;
              }
            }

            stickerName.textContent = sticker.name;
          });

          picker.appendChild(thumb);
        });

        pageInfo.textContent = `Page ${currentPage} / ${maxPage}`;
      });
  }

  // search
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      currentSearch = searchInput.value;
      loadStickers(1, currentSearch);
    });
  }

  // pagination
  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      if (currentPage > 1) {
        loadStickers(currentPage - 1, currentSearch);
      }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      if (currentPage < maxPage) {
        loadStickers(currentPage + 1, currentSearch);
      }
    });
  }

  // initial load
  loadStickers();
});
