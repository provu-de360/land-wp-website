<?php
function ld_hero_parts(){
  $img_url = esc_url(get_template_directory_uri().'/assets/hero-enclave.svg');

  $left = '<div class="ld-pill"><span class="ld-dot"></span>RERA &amp; Govt. Approved &bull; Prime Growth Corridor</div>'
    .'<h1>Own Your <span>Dream Land</span> in a Fast-<span class="ld-typewriter" data-words="Growing Location|Prime Location" aria-live="off">Growing Location</span></h1>'
    .'<p class="ld-hero-lead">Clear-title, ready-to-build plots with wide paved roads, underground utilities, and flexible payment plans designed for safe long-term appreciation.</p>'
    .'<div class="ld-hero-actions">'
    .'<a class="ld-btn" href="#plots">Explore Plots &rarr;</a>'
    .'<a class="ld-btn glass" href="#contact">Book Free Site Visit</a>'
    .'</div>'
    .'<div class="ld-trust"><span>&#10003; Zero Brokerage</span><span>&#10003; 100% Clear Title</span><span>&#10003; Multiple Plot Options</span></div>';

  $stats = '<div class="ld-wrap"><div class="ld-stats">'
    .'<div class="ld-stat"><b>250+</b><span>Approved Plots Sold</span></div>'
    .'<div class="ld-stat"><b>100%</b><span>Verified Clear Title</span></div>'
    .'<div class="ld-stat"><b>15 yrs</b><span>Real Estate Legacy</span></div>'
    .'<div class="ld-stat"><b>1200+</b><span>Happy Land Owners</span></div>'
    .'</div></div>';

  return [
    'left' => $left,
    'image_url' => $img_url,
    'stats' => $stats,
  ];
}

function ld_plots_parts(){
  $base = get_template_directory_uri().'/assets/';
  return [
    'head' => '<div class="ld-wrap"><h2>Available Plots</h2><p class="ld-sub">Choose the plot size and location that fits your budget.</p></div>',
    'cards' => [
      [
        'image_url' => esc_url($base.'plot-residential.svg'),
        'alt' => 'Green Valley Plots',
        'body' => '<div class="ld-body"><span class="ld-tag">Residential</span><h3>Green Valley Plots</h3><p>3 Katha &bull; East facing &bull; Near main road</p><div class="ld-price">From &#8377;8.5 Lakh</div></div>',
      ],
      [
        'image_url' => esc_url($base.'plot-commercial.svg'),
        'alt' => 'City Edge Commercial',
        'body' => '<div class="ld-body"><span class="ld-tag">Commercial</span><h3>City Edge Commercial</h3><p>5 Katha &bull; Corner plot &bull; High footfall</p><div class="ld-price">From &#8377;22 Lakh</div></div>',
      ],
      [
        'image_url' => esc_url($base.'plot-farm.svg'),
        'alt' => 'Riverside Farm Plots',
        'body' => '<div class="ld-body"><span class="ld-tag">Farm Land</span><h3>Riverside Farm Plots</h3><p>1 Acre &bull; Fenced &bull; Water access</p><div class="ld-price">From &#8377;15 Lakh</div></div>',
      ],
    ],
  ];
}

function ld_videos_parts(){
  $base = get_template_directory_uri().'/assets/';
  $contact_url = esc_url(home_url('/contact-us/'));
  return [
    'kicker' => 'Project Video Tours',
    'heading' => 'Explore Our Projects in Motion',
    'sub' => 'Browse walkthrough videos across our residential, commercial, and farmland enclaves before booking your visit.',
    'head' => '<div class="ld-wrap"><span class="ld-glass-kicker">Project Video Tours</span><h2>Explore Our Projects in Motion</h2><p class="ld-sub">Browse walkthrough videos across our residential, commercial, and farmland enclaves before booking your visit.</p></div>',
    'cards' => [
      [
        'tag' => 'Residential',
        'badge' => 'Site Walkthrough',
        'name' => 'Green Valley Plots',
        'title' => '40 ft Paved Avenues &amp; East-Facing Enclave Walkthrough',
        'location' => 'Kolkata &bull; 3 Katha Plots',
        'layout_map_url' => esc_url($base.'cad-green-valley.svg'),
        'poster_url' => esc_url($base.'project-green-valley.png'),
        'video_url' => esc_url($base.'project-preview.mp4'),
        'cta_url' => $contact_url,
      ],
      [
        'tag' => 'Commercial',
        'badge' => 'Corridor Preview',
        'name' => 'City Edge Commercial',
        'title' => '6-Lane Arterial Frontage &amp; Corner Showroom Zone Tour',
        'location' => 'Kolkata &bull; 5 Katha Corner',
        'layout_map_url' => esc_url($base.'cad-city-edge.svg'),
        'poster_url' => esc_url($base.'project-city-edge.png'),
        'video_url' => esc_url($base.'project-preview.mp4'),
        'cta_url' => $contact_url,
      ],
      [
        'tag' => 'Farm Land',
        'badge' => 'Aerial Estate Tour',
        'name' => 'Riverside Farm Plots',
        'title' => 'Gated Orchard Boundary, Water Access &amp; Weekend Plots',
        'location' => 'Kolkata &bull; 1 Acre Estate',
        'layout_map_url' => esc_url($base.'cad-riverside-farm.svg'),
        'poster_url' => esc_url($base.'project-riverside-farm.png'),
        'video_url' => esc_url($base.'project-preview.mp4'),
        'cta_url' => $contact_url,
      ],
    ],
  ];
}

function ld_sections(){
$action = esc_url(admin_url('admin-post.php'));
$ok = (isset($_GET['sent'])) ? '<div class="ld-ok">Thank you! We will call you shortly.</div>' : '';
$hero = ld_hero_parts();
$plots = ld_plots_parts();
$videos = ld_videos_parts();
$plot_cards = '';
foreach($plots['cards'] as $card){
  $plot_cards .= '<div class="ld-card ld-plot-glass"><div class="ld-plot-img"><img src="'.$card['image_url'].'" alt="'.esc_attr($card['alt']).'"></div>'.$card['body'].'</div>';
}
$video_cards = '';
foreach($videos['cards'] as $card){
  $video_cards .= '<article class="ld-glass-card ld-video-card">'
    .'<div class="ld-video-player ld-video-fallback"><video controls playsinline preload="metadata" poster="'.$card['poster_url'].'"><source src="'.$card['video_url'].'" type="video/mp4"></video></div>'
    .'<div class="ld-video-top"><span class="ld-gc-tag">'.$card['tag'].'</span><span class="ld-video-dur">'.$card['badge'].'</span></div>'
    .'<div class="ld-video-name"><h3>'.$card['name'].'</h3></div>'
    .'<div class="ld-video-title"><p>'.$card['title'].'</p></div>'
    .'<div class="ld-video-cad"><img src="'.$card['layout_map_url'].'" alt="'.esc_attr($card['name']).' CAD Plot Layout Map"></div>'
    .'<div class="ld-video-foot"><span class="ld-video-loc">'.$card['location'].'</span><a class="ld-video-cta" href="'.$card['cta_url'].'">Book Site Visit &rarr;</a></div>'
    .'</article>';
}

return [

'hero' => '<section class="ld-hero" id="home">'
.'<div class="ld-wrap">'
.'<div class="ld-hero-grid">'
.'<div>'.$hero['left'].'</div>'
.'<div class="ld-hero-glass">'
.'<div class="ld-hero-art"><img src="'.$hero['image_url'].'" alt="Featured Land Enclave"></div>'
.'</div>'
.'</div>'
.'</div>'
.$hero['stats']
.'</section>',

'plots' => '<section class="ld-sec ld-plots-sec" id="plots">'.$plots['head'].'<div class="ld-wrap"><div class="ld-grid-3">'.$plot_cards.'</div></div></section>',

'amenities' => '<section class="ld-glass-sec" id="amenities"><div class="ld-wrap">
<span class="ld-glass-kicker">Infrastructure &amp; Connectivity</span>
<h2>Complete Modern Facilities on Every Plot</h2>
<p class="ld-sub">Every enclave is engineered with ready-to-use civic infrastructure and seamless city connectivity.</p>
<div class="ld-grid-3">
<div class="ld-glass-card"><div class="ld-gc-top"><div class="ld-gc-ico">&#128739;&#65039;</div><span class="ld-gc-tag">5 Min Drive</span></div><h3>Express Highway Access</h3><p>Direct frontage near the 6-lane arterial corridor connecting downtown and airport hubs.</p></div>
<div class="ld-glass-card"><div class="ld-gc-top"><div class="ld-gc-ico">&#128647;</div><span class="ld-gc-tag">10 Min Drive</span></div><h3>Metro &amp; Tech Corridor</h3><p>Quick daily commute to upcoming metro stations, schools, hospitals, and business parks.</p></div>
<div class="ld-glass-card"><div class="ld-gc-top"><div class="ld-gc-ico">&#128274;</div><span class="ld-gc-tag">24/7 Guarded</span></div><h3>Gated Community &amp; CCTV</h3><p>Perimeter boundary walls, smart boom-barrier entry, and solar street lighting throughout.</p></div>
<div class="ld-glass-card"><div class="ld-gc-top"><div class="ld-gc-ico">&#9889;</div><span class="ld-gc-tag">Ready Supply</span></div><h3>Underground Utilities</h3><p>Concealed power cabling, dedicated water pipeline connections, and stormwater drainage.</p></div>
<div class="ld-glass-card"><div class="ld-gc-top"><div class="ld-gc-ico">&#127795;</div><span class="ld-gc-tag">35% Open Space</span></div><h3>Botanical Parks &amp; Trails</h3><p>Tree-lined 40 ft avenues, landscaped pocket gardens, jogging tracks, and kids&rsquo; play zones.</p></div>
<div class="ld-glass-card"><div class="ld-gc-top"><div class="ld-gc-ico">&#128167;</div><span class="ld-gc-tag">Eco Certified</span></div><h3>Water &amp; Rain Harvesting</h3><p>Central overhead water storage paired with eco-friendly groundwater recharge pits.</p></div>
</div></div></section>',

'why' => '<section class="ld-sec alt" id="why"><div class="ld-wrap">
<h2>Why Choose Us</h2><p class="ld-sub">Everything you need for a safe and profitable land purchase.</p>
<div class="ld-grid-4">
<div class="ld-feat"><div class="ld-ico">&#128220;</div><h3>Clear Legal Title</h3><p>Every plot is verified by our legal team.</p></div>
<div class="ld-feat"><div class="ld-ico">&#128739;&#65039;</div><h3>Roads &amp; Utilities</h3><p>Paved roads, water and electricity ready.</p></div>
<div class="ld-feat"><div class="ld-ico">&#128176;</div><h3>Easy Payment</h3><p>Flexible EMI and bank loan assistance.</p></div>
<div class="ld-feat"><div class="ld-ico">&#128200;</div><h3>High Appreciation</h3><p>Located in a rapidly developing area.</p></div>
</div></div></section>',

'videos' => '<section class="ld-glass-sec ld-videos-sec" id="videos">'.$videos['head'].'<div class="ld-wrap ld-videos-stage">'
  .'<div class="ld-videos-inner"><div class="ld-videos-track">'.$video_cards.'</div></div>'
  .'<div class="ld-vid-controls is-static" hidden><button class="ld-vid-arrow prev" type="button" aria-label="Previous project videos">&#8249;</button><div class="ld-vid-dots" role="tablist" aria-label="Project video slides"></div><button class="ld-vid-arrow next" type="button" aria-label="Next project videos">&#8250;</button></div>'
  .'</div></section>',

'process' => '<section class="ld-mesh-sec" id="process"><div class="ld-wrap">
<h2>Own Your Plot in 4 Simple Steps</h2>
<p class="ld-sub">A transparent, hassle-free buying journey from your first site tour to final registration.</p>
<div class="ld-grid-4">
<div class="ld-glass-light"><span class="ld-step-num">01</span><h3>Free Guided Site Visit</h3><p>Schedule a complimentary pickup and inspect plot boundaries, roads, and surroundings in person.</p></div>
<div class="ld-glass-light"><span class="ld-step-num">02</span><h3>Legal Title Inspection</h3><p>Review certified mutation records, layout approvals, and encumbrance certificates with zero surprises.</p></div>
<div class="ld-glass-light"><span class="ld-step-num">03</span><h3>Flexible Booking &amp; EMI</h3><p>Reserve your preferred corner or east-facing plot with a low booking amount and tailored payment plan.</p></div>
<div class="ld-glass-light"><span class="ld-step-num">04</span><h3>Registration &amp; Handover</h3><p>Complete fast deed registration and receive immediate physical possession with allotment papers.</p></div>
</div>
<div class="ld-plan-bar">
<div class="ld-plan-item"><div class="ld-plan-val">10%</div><div><b>Booking Deposit</b><span>Lock your plot price immediately</span></div></div>
<div class="ld-plan-item"><div class="ld-plan-val">0%</div><div><b>Interest 12-Month Plan</b><span>Direct developer installments</span></div></div>
<div class="ld-plan-item"><div class="ld-plan-val">80%</div><div><b>Bank Loan Assistance</b><span>Pre-approved by leading banks</span></div></div>
</div>
</div></section>',

'reviews' => '<section class="ld-glass-sec" id="reviews"><div class="ld-wrap">
<span class="ld-glass-kicker">Client Stories</span>
<h2>Trusted by 1,200+ Land Owners</h2>
<p class="ld-sub">Hear from families and investors who secured plots across our residential and farm enclaves.</p>
<div class="ld-grid-3">
<div class="ld-glass-card"><div class="ld-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="ld-quote">&ldquo;The title paperwork was crystal clear and our lawyer verified everything in a single day. Roads and street lights were already completed before handover.&rdquo;</p><div class="ld-author"><div class="ld-avatar">RK</div><div><b>Rajesh Kulkarni</b><span>Green Valley &bull; 3 Katha Residential</span></div></div></div>
<div class="ld-glass-card"><div class="ld-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="ld-quote">&ldquo;Booked a corner commercial plot with the 12-month installment option. The value has already appreciated noticeably since the highway widening began.&rdquo;</p><div class="ld-author"><div class="ld-avatar">AS</div><div><b>Ananya Sen</b><span>City Edge &bull; 5 Katha Commercial</span></div></div></div>
<div class="ld-glass-card"><div class="ld-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="ld-quote">&ldquo;From the free weekend pickup to registration day, the team was transparent and helpful. Our family now spends every weekend at our riverside farm plot.&rdquo;</p><div class="ld-author"><div class="ld-avatar">VM</div><div><b>Vikram Mehta</b><span>Riverside &bull; 1 Acre Farm Plot</span></div></div></div>
</div></div></section>',

'cta' => '<section class="ld-cta"><div class="ld-wrap"><h2>Limited Plots Left &mdash; Book Your Site Visit Today</h2>
<p style="opacity:.9;margin-bottom:24px">Free pickup and drop for site visits.</p><a class="ld-btn" href="#contact">Book Now</a></div></section>',

'faq' => '<section class="ld-sec" id="faq"><div class="ld-wrap"><h2>Frequently Asked Questions</h2><p class="ld-sub">Quick answers before you decide.</p>
<details class="ld-q"><summary>Are the plots legally approved?</summary><p>Yes. All plots have clear title and required approvals.</p></details>
<details class="ld-q"><summary>Can I pay in installments?</summary><p>Yes, we offer flexible EMI plans and help with bank loans.</p></details>
<details class="ld-q"><summary>Can I visit the site before booking?</summary><p>Of course. Contact us and we will arrange a free site visit.</p></details>
<details class="ld-q"><summary>What documents will I receive?</summary><p>Sale deed, mutation papers and a plot allotment letter.</p></details>
</div></section>',

'contact' => '<section class="ld-sec alt" id="contact"><div class="ld-wrap">'
.'<div class="ld-contact-head"><h2>Get in Touch</h2><p class="ld-sub">Fill the form and our team will call you back.</p></div>'.$ok
.'<div class="ld-contact-grid">'
.'<div class="ld-contact-info">'
.'<div class="ld-contact-card"><div class="ld-contact-ico">&#128222;</div><div><b>Phone</b><span>094775 11642</span></div></div>'
.'<div class="ld-contact-card"><div class="ld-contact-ico">&#9993;</div><div><b>Email</b><span>info@shreyproperties.com</span></div></div>'
.'<div class="ld-contact-card"><div class="ld-contact-ico">&#128205;</div><div><b>Address</b><span>P.O, police station, 871/1, Diamond Harbour Rd, State Bank Park, Thakurpukur, Kolkata, West Bengal 700063</span></div></div>'
.'</div>'
.'<form class="ld-form" method="post" action="'.$action.'">'
.'<input type="hidden" name="action" value="ld_contact">'.wp_nonce_field('ld_contact','ld_nonce',true,false)
.'<div class="ld-form-row"><input type="text" name="name" placeholder="Your Name" required><input type="tel" name="phone" placeholder="Phone Number" required></div>'
.'<div class="ld-form-row"><input type="email" name="email" placeholder="Email (optional)"><select name="interest"><option>Residential Plot</option><option>Commercial Plot</option><option>Farm Land</option></select></div>'
.'<textarea name="message" rows="4" placeholder="Your message"></textarea>'
.'<button class="ld-btn" type="submit">Send Enquiry</button>'
.'</form>'
.'</div></div></section>',
];}
