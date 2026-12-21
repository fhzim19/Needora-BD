</main>
<footer class="site-footer">
  <div><strong>needora BD</strong><p>Useful choices. Clear prices. Smarter budgets.</p></div>
  <small>Academic project · CSE 3210 · Varendra University</small>
</footer>
<script>
// Small interaction: smoothly move to the product catalogue when Explore is clicked.
document.querySelectorAll('a[href="#catalogue"]').forEach(function(link){
  link.addEventListener('click',function(event){
    var target=document.getElementById('catalogue');
    if(target){event.preventDefault();target.scrollIntoView({behavior:'smooth',block:'start'});}
  });
});
  // Reveal catalogue cards smoothly as they enter the screen.
  var revealItems=document.querySelectorAll('.product-card,.filter-panel,.benefit-strip');
  revealItems.forEach(function(item){item.classList.add('reveal');});
  if('IntersectionObserver' in window){
    var observer=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}});},{threshold:.12});
    revealItems.forEach(function(item){observer.observe(item);});
  }else{revealItems.forEach(function(item){item.classList.add('is-visible');});}
</script>
</body>
</html>