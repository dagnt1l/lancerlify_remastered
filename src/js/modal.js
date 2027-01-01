const modalButtons = document.querySelectorAll(".modal-popup-button");

modalButtons.forEach((button) => {
  button.addEventListener("click", () => {
    const target = document.querySelector(button.dataset.target);

    target.classList.add("show");
  });
});
