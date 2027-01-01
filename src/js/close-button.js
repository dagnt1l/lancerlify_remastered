const closeButtons = document.querySelectorAll(".close");

closeButtons.forEach((button) => {
  button.addEventListener("click", () => {
    const target = document.querySelector(button.dataset.target);

    if (target.classList.contains("show")) {
      target.classList.remove("show");
    }
  });
});
