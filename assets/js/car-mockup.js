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
          const img = document.createElement("img");
          img.src = sticker.img;
          img.alt = sticker.name;
          img.loading = "lazy";

          img.addEventListener("click", () => {
            patternMask.style.backgroundImage = `url(${sticker.img})`;
            picker.querySelectorAll("img").forEach(i => i.classList.remove("active"));
            img.classList.add("active");

            if (stickerName) {
              stickerName.textContent = sticker.name;
            }
          });

          picker.appendChild(img);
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
