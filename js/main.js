var counter = createCounter(0);
var countEl = document.getElementById('count');

function render(value) {
  countEl.textContent = value;
  countEl.classList.toggle('negative', value < 0);
}

document.getElementById('increase').addEventListener('click', function() {
  render(counter.increment());
});
document.getElementById('decrease').addEventListener('click', function() {
  render(counter.decrement());
});
document.getElementById('reset').addEventListener('click', function() {
  render(counter.reset());
});
