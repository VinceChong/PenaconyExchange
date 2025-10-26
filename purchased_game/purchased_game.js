document.addEventListener("DOMContentLoaded", () => {
    const dropdownToggle = document.querySelector(".wishlist-dropdown-toggle");
    const dropdownMenu = document.querySelector(".wishlist-dropdown");

    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener("click", (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle("show");
        });

        // Close dropdown when clicking outside
        document.addEventListener("click", () => {
            dropdownMenu.classList.remove("show");
        });
    }
});

const mainPreview = document.getElementById("main-preview");
const mainVideo = document.getElementById("mainVideo");
const mainImage = document.getElementById("mainImage");
const thumbs = document.querySelectorAll(".preview-thumbs .thumb");

thumbs.forEach(thumb => {thumb.addEventListener("click", () => {
        const type = thumb.dataset.type;
        const src = thumb.dataset.src;
        const isYt = thumb.dataset.yt === "1";
        
        mainPreview.innerHTML = "";

        if (type === "video") {
            if (isYt) {
                const iframe = document.createElement("iframe");
                iframe.width = "100%";
                iframe.height = "100%";
                iframe.src = src;
                iframe.title = "YouTube video player";
                iframe.frameBorder = "0";
                iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
                iframe.allowFullscreen = true;
                mainPreview.appendChild(iframe);
            } else {
                const video = document.createElement("video");
                video.controls = true;
                video.id = "mainVideo";
                video.classList.add("active");
                const source = document.createElement("source");
                source.src = src;
                source.type = "video/mp4";
                video.appendChild(source);
                mainPreview.appendChild(video);

                if (mainImage) mainImage.classList.add("hidden");
            }
        } else if (type === "image") {
            const img = document.createElement("img");
            img.src = src;
            img.alt = "Main Preview";
            img.classList.add("active");
            mainPreview.appendChild(img);
        }
    });
});

function installGame(title) {
    alert("Install " + title + " successfully");
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form.comment');
    if (!form) return;

    const ratingGroup = form.querySelector('.star-rating');
    const ratingInputs = Array.from(form.querySelectorAll('input[name="rating"]'));
    const message = form.querySelector('textarea[name="commentDesc"]');
    const live = form.querySelector('.comment-actions span[aria-live]');
    const submitBtn = form.querySelector('.comment-actions button[type="submit"]');

    // Small helpers to show/clear error text
    function ensureErrEl(afterEl, id) {
        let el = form.querySelector('#' + id);
        if (!el) {
            el = document.createElement('div');
            el.className = 'err';
            el.id = id;
            afterEl.insertAdjacentElement('afterend', el);
        }
        return el;
    }

    function showError(targetEl, id, msg) {
        const el = ensureErrEl(targetEl, id);
        el.textContent = msg;
        targetEl.classList.add('invalid');
    }

    function clearError(id, targetEl) {
        const el = form.querySelector('#' + id);
        if (el) el.textContent = '';
        if (targetEl) targetEl.classList.remove('invalid');
    }

    function selectedRating() {
        const r = ratingInputs.find(i => i.checked);
        return r ? parseInt(r.value, 10) : 0;
    }

    // Live clear on change/input
    ratingInputs.forEach(i => i.addEventListener('change', () => {
        clearError('ratingErr', ratingGroup);
        if (live) 
            live.textContent = '';
    }));
    message.addEventListener('input', () => {
        clearError('messageErr', message);
        if (live) 
            live.textContent = '';
    });

    form.addEventListener('submit', (e) => {
        let ok = true;
        // Clear old errors
        clearError('ratingErr', ratingGroup);
        clearError('messageErr', message);
        if (live) 
            live.textContent = '';

        // Validate rating
        const r = selectedRating();
        if (!r || r < 1 || r > 5) {
            ok = false;
            showError(ratingGroup, 'ratingErr', 'Please select a star rating.');
        }

        // Validate message
        const text = (message.value || '').trim();
        if (!text) {
            ok = false;
            showError(message, 'messageErr', 'Please write a short comment.');
        }

        if (!ok) {
            e.preventDefault();
            return;
        }

        // Prevent double submits
        if (submitBtn) 
            submitBtn.disabled = true;
    });
});