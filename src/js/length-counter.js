const inputs = document.querySelectorAll('.length-counter-input');

inputs.forEach((input) => {
    let label = document.querySelector(input.dataset.label);
  let maxLength = parseInt(input.getAttribute('maxlength'));
  label.innerText = `${input.value.length} / ${maxLength} حرف`;

  input.addEventListener('input', () => {
    label = document.querySelector(input.dataset.label);
    maxLength = parseInt(input.getAttribute('maxlength'));
    let length = input.value.length;

    label.innerText = `${length} / ${maxLength} حرف`;
  });
});
