// simple gallery switcher for instrument details
document.addEventListener("click", (e) => {
  const t = e.target;
  if (t && t.matches("[data-thumb]")) {
    const main = document.querySelector("#mainImage");
    if (!main) return;

    const src = t.getAttribute("data-src");
    if (src) main.setAttribute("src", src);

    document.querySelectorAll("[data-thumb]").forEach(x => x.classList.remove("active"));
    t.classList.add("active");
  }
});
