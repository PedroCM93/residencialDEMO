  document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("userToggle");
    const dropdown = document.getElementById("userDropdown");

    toggle.addEventListener("click", () => {
      dropdown.classList.toggle("show");
    });

    document.addEventListener("click", (e) => {
      if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove("show");
      }
    });
  });