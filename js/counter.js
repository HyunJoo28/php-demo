function createCounter(initialValue) {
  var count = initialValue || 0;
  return {
    increment: function() { count += 1; return count; },
    decrement: function() { count -= 1; return count; },
    reset:     function() { count = 0;  return count; },
  };
}
