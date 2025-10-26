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

    const mainPreview = document.getElementById("main-preview");
    const mainVideo = document.getElementById("mainVideo");
    const mainImage = document.getElementById("mainImage");
    const thumbs = document.querySelectorAll(".preview-thumbs .thumb");

    // Helper to update main preview
    const updatePreview = (thumb) => {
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
                iframe.allow =
                    "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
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
    };

    thumbs.forEach((thumb) => {
        thumb.addEventListener("click", () => updatePreview(thumb));
        thumb.addEventListener("mouseenter", () => updatePreview(thumb)); 
    });
});