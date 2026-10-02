$(function() {
  const el = document.getElementById('input');
  if (el) {
    rome(el, { time: false }).on('data', function (value) {
      // Beritahu Livewire bahwa nilai input telah berubah
      el.dispatchEvent(new Event('input', { bubbles: true }));
    });
  }
});
