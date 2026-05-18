function toggleTheme() {
  const html = document.documentElement;
  const cur = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
  html.setAttribute('data-bs-theme', cur);
  document.cookie = 'theme=' + cur + ';path=/;max-age=31536000';
}

// AJAX vote
document.addEventListener('click', function(e){
  const btn = e.target.closest('.vote-btn');
  if(!btn) return;
  e.preventDefault();
  const postId = btn.dataset.post;
  const type = btn.dataset.type;
  const csrf = document.querySelector('meta[name=csrf]')?.content || '';
  fetch((window.BASE_URL||'') + '/controllers/vote.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'post_id='+postId+'&vote='+type+'&csrf='+encodeURIComponent(csrf)
  }).then(r=>r.json()).then(d=>{
    if(d.score !== undefined){
      document.querySelector('#score-'+postId).textContent = d.score;
      document.querySelectorAll('[data-post="'+postId+'"]').forEach(b=>b.classList.remove('active'));
      if(d.user_vote==1) btn.parentElement.querySelector('[data-type="up"]').classList.add('active','up');
      if(d.user_vote==-1) btn.parentElement.querySelector('[data-type="down"]').classList.add('active','down');
    } else if(d.error){ alert(d.error); }
  });
});
