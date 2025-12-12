// app.js — small helper for star rating & client validation
(function(){
  const starWrapper = document.getElementById('starWrapper');
  const ratingInput = document.getElementById('rating');

  // build 5 stars
  for(let i=1;i<=5;i++){
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'star-btn btn btn-sm';
    btn.innerHTML = `<i class="fa-regular fa-star"></i>`;
    btn.dataset.value = i;
    btn.setAttribute('aria-label', i + ' stars');
    btn.style.marginRight = '6px';
    starWrapper.appendChild(btn);
  }

  function setStars(val){
    ratingInput.value = val;
    Array.from(starWrapper.children).forEach(btn=>{
      const icon = btn.querySelector('i');
      if (+btn.dataset.value <= val) {
        icon.className = 'fa-solid fa-star';
      } else {
        icon.className = 'fa-regular fa-star';
      }
    });
  }

  starWrapper.addEventListener('click', function(e){
    const btn = e.target.closest('button');
    if (!btn) return;
    setStars(+btn.dataset.value);
  });

  // keyboard support
  starWrapper.addEventListener('keydown', function(e){
    const cur = parseInt(ratingInput.value || 0,10);
    if (e.key === 'ArrowRight' || e.key === 'ArrowUp') setStars(Math.min(5, cur + 1));
    if (e.key === 'ArrowLeft' || e.key === 'ArrowDown') setStars(Math.max(1, cur - 1));
  });

  // simple form validation
  document.getElementById('feedbackForm').addEventListener('submit', function(e){
    if (!ratingInput.value || +ratingInput.value < 1) {
      e.preventDefault();
      alert('Please select a rating (click the stars).');
      return false;
    }
  });

  // set default 5 stars visible (optional)
  setStars(5);
})();
