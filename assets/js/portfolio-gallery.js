document.addEventListener('DOMContentLoaded', function () {

    // Check if the portfolio grid exists on the page
    const gridContainer = document.getElementById('pw-portfolio-grid');
    if (!gridContainer) return;

    const sidebar = document.querySelector('.pw-portfolio-sidebar');
    const searchInput = document.getElementById('pw-search');
    const sortSelect = document.getElementById('pw-sort');
    const checkboxes = sidebar.querySelectorAll('input[type="checkbox"]');

    // Lightbox Elements
    const lightbox = document.getElementById('pw-portfolio-lightbox');
    const lbClose = document.querySelector('.pw-lightbox-close');
    const lbMedia = document.getElementById('pw-lightbox-media');
    const lbTitle = document.getElementById('pw-lightbox-title');
    const btnMaterial = document.getElementById('pw-btn-material');
    const btnVideo = document.getElementById('pw-btn-video');

    let currentVideoUrl = '';

    // AJAX Fetch Function
    function fetchPortfolio() {
        gridContainer.innerHTML = '<div class="pw-no-results">Memuat data...</div>';

        // Gather checked values
        const categories = Array.from(sidebar.querySelectorAll('input[name="project_category[]"]:checked')).map(cb => cb.value);
        const brands = Array.from(sidebar.querySelectorAll('input[name="project_brand[]"]:checked')).map(cb => cb.value);
        const colors = Array.from(sidebar.querySelectorAll('input[name="project_color[]"]:checked')).map(cb => cb.value);

        const formData = new URLSearchParams();
        formData.append('action', 'filter_portfolio');
        formData.append('search', searchInput.value);
        formData.append('sort', sortSelect.value);

        categories.forEach(c => formData.append('project_category[]', c));
        brands.forEach(b => formData.append('project_brand[]', b));
        colors.forEach(c => formData.append('project_color[]', c));
        formData.append('paged', 1);

        fetch(pwPortfolioAjax.ajaxurl, {
            method: 'POST',
            body: formData
        })
            .then(res => res.text())
            .then(html => {
                gridContainer.innerHTML = html;
                attachLightboxEvents();
            })
            .catch(err => {
                console.error('AJAX Error:', err);
                gridContainer.innerHTML = '<div class="pw-no-results">Terjadi kesalahan.</div>';
            });
    }

    // Event Listeners for Filters
    let typingTimer;
    searchInput.addEventListener('input', function () {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(fetchPortfolio, 500);
    });

    sortSelect.addEventListener('change', fetchPortfolio);

    checkboxes.forEach(cb => {
        cb.addEventListener('change', fetchPortfolio);
    });

    // Initial Load
    fetchPortfolio();


    /* ====================================
       LIGHTBOX LOGIC
    ==================================== */
    function attachLightboxEvents() {
        const items = document.querySelectorAll('.pw-portfolio-item');

        items.forEach(item => {
            item.addEventListener('click', function () {
                const imgUrl = this.getAttribute('data-image');
                const title = this.getAttribute('data-title');
                const materialUrl = this.getAttribute('data-material-url');
                currentVideoUrl = this.getAttribute('data-video-url');

                // Set initial content (Image)
                lbMedia.innerHTML = `<img src="${imgUrl}" alt="${title}">`;
                lbTitle.innerText = title;

                // Configure Material Button
                if (materialUrl) {
                    btnMaterial.href = materialUrl;
                    btnMaterial.style.display = 'inline-block';
                } else {
                    btnMaterial.style.display = 'none';
                }

                // Configure Video Button
                if (currentVideoUrl) {
                    // Reset to initial text in case it changed
                    btnVideo.innerText = "Tonton Video Hasil";
                    btnVideo.style.display = 'inline-block';
                } else {
                    btnVideo.style.display = 'none';
                }

                lightbox.classList.add('active');
            });
        });
    }

    // Video Iframe Swap Logic
    btnVideo.addEventListener('click', function () {
        if (!currentVideoUrl) return;

        // Extract YouTube ID assuming standard URL formats (youtube.com/watch?v=ID or youtu.be/ID)
        let videoId = '';
        if (currentVideoUrl.includes('youtube.com/watch?v=')) {
            videoId = currentVideoUrl.split('v=')[1].split('&')[0];
        } else if (currentVideoUrl.includes('youtu.be/')) {
            videoId = currentVideoUrl.split('youtu.be/')[1].split('?')[0];
        } else {
            // Fallback: just put it in an iframe
            lbMedia.innerHTML = `<iframe src="${currentVideoUrl}" allowfullscreen></iframe>`;
            this.style.display = 'none';
            return;
        }

        // Output optimized YouTube embed
        lbMedia.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" allowfullscreen allow="autoplay"></iframe>`;
        this.style.display = 'none'; // Hide button after clicking
    });

    // Close Lightbox
    function closeLightbox() {
        lightbox.classList.remove('active');
        lbMedia.innerHTML = ''; // Clear iframe to stop audio
    }

    lbClose.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });

});
