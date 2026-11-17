
// Mobile navigation toggle.
const menuToggle = document.querySelector(".menu-toggle");
const navigation = document.querySelector(".main-navigation");

if (menuToggle && navigation) {
  menuToggle.addEventListener("click", () => {
    const isOpen = navigation.classList.toggle("open");
    menuToggle.setAttribute("aria-expanded", String(isOpen));
  });

  // Close the mobile menu after a visitor selects a link.
  navigation.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      navigation.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
    });
  });
}

// Automatically update the footer year.
const yearElement = document.querySelector("#current-year");

if (yearElement) {
  yearElement.textContent = new Date().getFullYear();
}


/* SERVICES TABS */

const serviceTabs = document.querySelectorAll(".service-tab");

serviceTabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    const selectedPanelId = tab.getAttribute("aria-controls");

    serviceTabs.forEach((otherTab) => {
      const isSelected = otherTab === tab;

      otherTab.classList.toggle("active", isSelected);
      otherTab.setAttribute("aria-selected", String(isSelected));
      otherTab.tabIndex = isSelected ? 0 : -1;

      const panelId = otherTab.getAttribute("aria-controls");
      const panel = document.getElementById(panelId);

      if (panel) {
        panel.hidden = !isSelected;
      }
    });

    const selectedPanel = document.getElementById(selectedPanelId);

    if (selectedPanel) {
      selectedPanel.hidden = false;
    }
  });

  // Allow keyboard users to switch tabs with arrow keys.
  tab.addEventListener("keydown", (event) => {
    if (event.key === "ArrowRight" || event.key === "ArrowLeft") {
      event.preventDefault();

      const tabs = Array.from(serviceTabs);
      const currentIndex = tabs.indexOf(tab);
      const direction = event.key === "ArrowRight" ? 1 : -1;

      const nextIndex =
        (currentIndex + direction + tabs.length) % tabs.length;

      tabs[nextIndex].focus();
      tabs[nextIndex].click();
    }
  });
});


/* AUTOMATIC GALLERY */

const galleryGrid = document.querySelector("#gallery-grid");
const galleryTabs = document.querySelectorAll(".gallery-tab");

// Only run the gallery code on a page containing the gallery.
if (galleryGrid) {

  // Give each category a readable name.
  const categoryLabels = {
    buildings: "Building",
    custom: "Custom Work",
    fabrication: "Fabrication",
    handrails: "Handrail",
    repair: "Repair"
  };

  // Filter images using the selected category.
  function filterGallery(selectedCategory) {
    const galleryCards = galleryGrid.querySelectorAll(".gallery-card");

    galleryCards.forEach((card) => {
      const matchesCategory =
        selectedCategory === "all" ||
        card.dataset.category === selectedCategory;

      card.hidden = !matchesCategory;
    });
  }

  // Connect the gallery filter buttons.
  galleryTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      const selectedCategory = tab.dataset.filter;

      galleryTabs.forEach((otherTab) => {
        const isSelected = otherTab === tab;

        otherTab.classList.toggle("active", isSelected);
        otherTab.setAttribute("aria-pressed", String(isSelected));
      });

      filterGallery(selectedCategory);
    });
  });

  // Load images automatically from the PHP image list.
  async function loadGallery() {
    try {
      const response = await fetch("gallery-images.php");

      if (!response.ok) {
        throw new Error("Unable to load gallery images.");
      }

      const galleryImages = await response.json();

      if (!Array.isArray(galleryImages)) {
        throw new Error("The gallery image list is invalid.");
      }

      // Start with an empty gallery.
      galleryGrid.innerHTML = "";

      const galleryFragment = document.createDocumentFragment();

      galleryImages.forEach((photo) => {
        const card = document.createElement("article");

        card.className = "gallery-card";
        card.dataset.category = photo.category;

        const image = document.createElement("img");

        image.className = "gallery-image";
        image.src = photo.src;
        image.alt = photo.alt || "Boettcher & Sons project";
        image.loading = "lazy";
        image.decoding = "async";

        // Remove cards if their image files cannot load.
        image.addEventListener("error", () => {
          card.remove();
        }, { once: true });

        const content = document.createElement("div");
        content.className = "gallery-card-content";

        const heading = document.createElement("h3");

        const categoryName =
          categoryLabels[photo.category] || "Project";

        const fileName = photo.src
          .split("/")
          .pop()
          .replace(/\.[^.]+$/, "")
          .replace(/[-_]+/g, " ");

        heading.textContent = `${categoryName} - ${fileName}`;

        content.appendChild(heading);
        card.appendChild(image);
        card.appendChild(content);

        galleryFragment.appendChild(card);
      });

      galleryGrid.appendChild(galleryFragment);

      // Apply the currently selected filter.
      const activeTab = document.querySelector(
        ".gallery-tab.active"
      );

      filterGallery(activeTab ? activeTab.dataset.filter : "all");

    } catch (error) {
      console.error("Gallery loading error:", error);

      galleryGrid.innerHTML =
        "<p>Sorry, the gallery could not be loaded. Please try again later.</p>";
    }
  }

  // Start loading the gallery.
  loadGallery();
}
