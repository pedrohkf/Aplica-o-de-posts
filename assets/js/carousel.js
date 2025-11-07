// carousel.js - múltiplos carousels na página
document.querySelectorAll('.carousel').forEach(function(car){
  const track = car.querySelector('.carousel-track');
  const items = car.querySelectorAll('.carousel-item');
  const prev = car.querySelector('.carousel-prev');
  const next = car.querySelector('.carousel-next');
  let index = 0;

  function update() {
    const w = car.clientWidth;
    track.style.transform = 'translateX(' + (-index * w) + 'px)';
  }

  prev.addEventListener('click', function(){
    index = Math.max(0, index - 1);
    update();
  });

  next.addEventListener('click', function(){
    index = Math.min(items.length - 1, index + 1);
    update();
  });

  // ajuste on resize
  window.addEventListener('resize', update);
});
