<footer class="ld-ft"><div class="ld-wrap">
<div class="ld-ft-grid">
<div class="ld-ft-brand">
<h3 class="ld-ft-title">Shrey Properties</h3>
<p class="ld-ft-sub">Your Trusted Land &amp; Property Partner</p>
<p class="ld-ft-desc">Discover the right land for your future. Explore our projects and find a property that matches your needs.</p>
</div>
<div class="ld-ft-col">
<h4>Quick Links</h4>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
<li><a href="<?php echo esc_url(home_url('/about-us')); ?>">About Us</a></li>
<li><a href="<?php echo esc_url(home_url('/our-projects')); ?>">Our Projects</a></li>
<li><a href="<?php echo esc_url(home_url('/available-plots')); ?>">Available Plots</a></li>
<li><a href="<?php echo esc_url(home_url('/contact-us')); ?>">Contact Us</a></li>
</ul>
</div>
<div class="ld-ft-col">
<h4>Our Services</h4>
<ul>
<li>Land Sales</li>
<li>Residential Plots</li>
<li>Commercial Land</li>
<li>Site Visit Assistance</li>
</ul>
</div>
<div class="ld-ft-col">
<h4>Contact Information</h4>
<ul>
<li><strong>Email:</strong> info@shreyproperties.com</li>
<li><strong>Phone:</strong> 094775 11642</li>
<li><strong>Address:</strong> P.O, police station, 871/1, Diamond Harbour Rd, State Bank Park, Thakurpukur, Kolkata, West Bengal 700063</li>
</ul>
<div class="ld-ft-social">
<a href="<?php echo esc_url(home_url('/our-projects/#')); ?>" aria-label="Facebook">
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 3.5h-2.1c-2.3 0-3.8 1.5-3.8 3.9v1.8H7.5v3h2.1v8.3H13v-8.3h2.4l.4-3H13V7.7c0-.9.2-1.4 1.4-1.4h1.1V3.5z"/></svg><span>Facebook</span>
</a>
<a href="<?php echo esc_url(home_url('/our-projects/#')); ?>" aria-label="Instagram">
<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.1" y="3.1" width="17.8" height="17.8" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.8" cy="6.5" r="1.1"/></svg><span>Instagram</span>
</a>
<a href="<?php echo esc_url(home_url('/our-projects/#')); ?>" aria-label="YouTube">
<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.2" y="5.2" width="19.6" height="13.6" rx="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M10 8.5v7l5.8-3.5z"/></svg><span>YouTube</span>
</a>
<a href="<?php echo esc_url(home_url('/our-projects/#')); ?>" aria-label="WhatsApp">
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.1 11.8a8.1 8.1 0 0 1-12.1 7L4 20l1.2-3.8a8.1 8.1 0 1 1 14.9-4.4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8.3c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.8 1.8c.1.2.1.4-.1.6l-.6.7c-.2.2-.2.4 0 .6.5.9 1.2 1.6 2.1 2.1.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.4.5 0 .3-.2 1.1-.7 1.5-.5.5-1.2.7-2 .5-1-.2-2.4-.8-3.8-2.1-1.2-1.1-2-2.5-2.2-3.5-.2-.9.1-1.7.8-2.4z" fill="currentColor"/></svg><span>WhatsApp</span>
</a>
</div>
</div>
</div>
<div class="ld-ft-bottom">
&copy; <?php echo date('Y'); ?> Shrey Properties. All rights reserved.
</div>
</div></footer>
<button class="ld-top-btn" id="ldTopBtn" type="button" aria-label="Scroll to top">
  <svg viewBox="0 0 44 44" aria-hidden="true">
    <circle class="ld-top-ring-bg" cx="22" cy="22" r="19"/>
    <circle class="ld-top-ring" id="ldTopRing" cx="22" cy="22" r="19"/>
  </svg>
  <span class="ld-top-ico" aria-hidden="true">&uarr;</span>
</button>
<script>
(function(){
  var bar=document.getElementById('ldScrollBar'),btn=document.getElementById('ldTopBtn'),ring=document.getElementById('ldTopRing');
  if(!bar&&!btn)return;
  var len=ring?2*Math.PI*19:0,tick=false;
  if(ring){ring.style.strokeDasharray=len;ring.style.strokeDashoffset=len;}
  function update(){
    tick=false;
    var y=window.scrollY||document.documentElement.scrollTop||0;
    var max=Math.max(1,document.documentElement.scrollHeight-window.innerHeight);
    var p=Math.min(1,Math.max(0,y/max));
    if(bar)bar.style.width=(p*100).toFixed(2)+'%';
    if(ring)ring.style.strokeDashoffset=(len*(1-p)).toFixed(2);
    if(btn)btn.classList.toggle('show',y>220);
  }
  window.addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(update);}},{passive:true});
  window.addEventListener('resize',update,{passive:true});
  if(btn)btn.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});

  var menuToggle=document.getElementById('ldMenuToggle'),primaryNav=document.getElementById('ldPrimaryNav');
  if(menuToggle&&primaryNav){
    function setMenu(open){
      menuToggle.setAttribute('aria-expanded',open?'true':'false');
      menuToggle.setAttribute('aria-label',open?'Close navigation menu':'Open navigation menu');
      primaryNav.classList.toggle('is-open',open);
    }
    menuToggle.addEventListener('click',function(){
      setMenu(menuToggle.getAttribute('aria-expanded')!=='true');
    });
    primaryNav.querySelectorAll('a').forEach(function(link){
      link.addEventListener('click',function(){setMenu(false);});
    });
    document.addEventListener('keydown',function(event){
      if(event.key==='Escape')setMenu(false);
    });
    document.addEventListener('click',function(event){
      if(!primaryNav.contains(event.target)&&!menuToggle.contains(event.target))setMenu(false);
    });
    window.addEventListener('resize',function(){
      if(window.innerWidth>760)setMenu(false);
    });
  }

  var typewriter=document.querySelector('.ld-typewriter');
  if(!typewriter){
    var heroHeading=document.querySelector('.ld-hero h1');
    if(heroHeading){
      var textWalker=document.createTreeWalker(heroHeading,NodeFilter.SHOW_TEXT),textNode;
      while((textNode=textWalker.nextNode())){
        var oldPhrase='Fast-Growing Location',phraseStart=textNode.nodeValue.indexOf(oldPhrase);
        if(phraseStart<0)continue;
        var beforePhrase=textNode.nodeValue.slice(0,phraseStart)+'Fast-';
        var afterPhrase=textNode.nodeValue.slice(phraseStart+oldPhrase.length);
        typewriter=document.createElement('span');
        typewriter.className='ld-typewriter';
        typewriter.setAttribute('data-words','Growing Location|Prime Location');
        typewriter.setAttribute('aria-live','off');
        typewriter.textContent='Growing Location';
        textNode.nodeValue=beforePhrase;
        heroHeading.insertBefore(typewriter,textNode.nextSibling);
        if(afterPhrase){
          heroHeading.insertBefore(document.createTextNode(afterPhrase),typewriter.nextSibling);
        }
        break;
      }
    }
  }
  if(typewriter&&!(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches)){
    var phrases=(typewriter.getAttribute('data-words')||'').split('|').filter(Boolean);
    if(phrases.length>1){
      var phraseIndex=0,characterIndex=phrases[0].length,deleting=true;
      function typeNextCharacter(){
        var phrase=phrases[phraseIndex];
        if(deleting){
          characterIndex--;
          typewriter.textContent=phrase.slice(0,characterIndex);
          if(characterIndex===0){
            deleting=false;
            phraseIndex=(phraseIndex+1)%phrases.length;
            window.setTimeout(typeNextCharacter,350);
            return;
          }
          window.setTimeout(typeNextCharacter,55);
          return;
        }

        characterIndex++;
        typewriter.textContent=phrase.slice(0,characterIndex);
        if(characterIndex===phrase.length){
          deleting=true;
          window.setTimeout(typeNextCharacter,1500);
          return;
        }
        window.setTimeout(typeNextCharacter,95);
      }
      window.setTimeout(typeNextCharacter,700);
    }
  }

  var projectFilters=document.querySelectorAll('[data-project-filter]'),projectCards=document.querySelectorAll('.ld-project-card');
  function getProjectCategory(card){
    var label=card.querySelector('.ld-project-category');
    if(label){
      var labelText=label.textContent.trim().toLowerCase();
      if(labelText==='farm land') return 'farm';
      return labelText.replace(/\s+/g,'-');
    }
    var category=card.getAttribute('data-project-category');
    if(category) return category;
    var classes=card.className.split(/\s+/);
    for(var i=0;i<classes.length;i++){
      if(classes[i].indexOf('ld-project-category-')===0) return classes[i].replace('ld-project-category-','');
    }
    return '';
  }
  function updateProjectFilterCounts(){
    var cards=document.querySelectorAll('.ld-project-card');
    projectFilters.forEach(function(filter){
      var category=filter.getAttribute('data-project-filter'),count=0;
      cards.forEach(function(card){
        if(category==='all'||getProjectCategory(card)===category) count++;
      });
      var countElement=filter.querySelector('.ld-project-filter-count');
      if(countElement) countElement.textContent=' ('+count+')';
    });
  }
  if(projectFilters.length&&projectCards.length){
    updateProjectFilterCounts();
    projectFilters.forEach(function(filter){
      filter.addEventListener('click',function(){
        var category=filter.getAttribute('data-project-filter');
        updateProjectFilterCounts();
        projectFilters.forEach(function(button){
          var selected=button===filter;
          button.classList.toggle('is-active',selected);
          button.setAttribute('aria-pressed',selected?'true':'false');
        });
        document.querySelectorAll('.ld-project-card').forEach(function(card){
          card.hidden=category!=='all'&&getProjectCategory(card)!==category;
        });
      });
    });
  }

  update();
})();
</script>
<?php wp_footer(); ?></body></html>