const quantity = document.querySelector('[data-quantity-value]');
if (quantity) {
  const maximum = Math.max(1, Number(quantity.max) || 10);
  document.querySelectorAll('[data-quantity-step]').forEach((button) => {
    button.addEventListener('click', () => {
      const step = Number(button.dataset.quantityStep);
      quantity.value = String(Math.min(maximum, Math.max(1, (Number(quantity.value) || 1) + step)));
    });
  });
  quantity.addEventListener('change', () => {
    quantity.value = String(Math.min(maximum, Math.max(1, Math.floor(Number(quantity.value) || 1))));
  });
}

const mainImage = document.querySelector('#gallery-main-image');
document.querySelectorAll('[data-gallery-image]').forEach((button) => {
  button.addEventListener('click', () => {
    if (!mainImage) return;
    const image = button.querySelector('img');
    mainImage.src = image.src;
    mainImage.alt = image.alt;
    document.querySelectorAll('[data-gallery-image]').forEach((thumb) => thumb.setAttribute('aria-pressed', String(thumb === button)));
  });
});
