<?php
define('LD_THEME_VERSION', '2.2');

require_once get_template_directory().'/inc/sections.php';

add_action('after_setup_theme',function(){
  add_theme_support('title-tag'); add_theme_support('post-thumbnails');
  add_theme_support('custom-logo'); add_theme_support('html5',['search-form','gallery','caption']);
  add_theme_support('elementor');
  register_nav_menus(['primary'=>'Primary Menu']);
});

add_action('wp_enqueue_scripts',function(){
  $style_path = get_stylesheet_directory().'/style.css';
  $style_ver = file_exists($style_path) ? (string) filemtime($style_path) : LD_THEME_VERSION;
  wp_enqueue_style('ld-font','https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap',[],null);
  wp_enqueue_style('ld-style',get_stylesheet_uri(),[],$style_ver);
},99);

/* Build Elementor section/column/widget payload from ld_sections() */
function ld_build_elementor_data(array $sec){
  $data = [];
  $zero_pad = ['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false];
  foreach($sec as $k=>$html){
    if($k === 'hero' && function_exists('ld_hero_parts')){
      $hero = ld_hero_parts();
      $data[] = [
        'id'=>substr(md5('s'.$k),0,7),
        'elType'=>'section',
        'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-hero','padding'=>$zero_pad,'_element_id'=>'home'],
        'elements'=>[[
          'id'=>substr(md5('c'.$k),0,7),
          'elType'=>'column',
          'settings'=>['_column_size'=>100,'padding'=>$zero_pad],
          'elements'=>[
            [
              'id'=>substr(md5('shero_in'),0,7),
              'elType'=>'section',
              'isInner'=>true,
              'settings'=>['layout'=>'boxed','content_width'=>['unit'=>'px','size'=>1600],'gap'=>'no','css_classes'=>'ld-hero-inner','padding'=>$zero_pad],
              'elements'=>[
                [
                  'id'=>substr(md5('chero_l'),0,7),
                  'elType'=>'column',
                  'isInner'=>true,
                  'settings'=>['_column_size'=>56,'_inline_size'=>56,'css_classes'=>'ld-hero-col-left'],
                  'elements'=>[[
                    'id'=>substr(md5('whero_l'),0,7),
                    'elType'=>'widget',
                    'widgetType'=>'html',
                    'settings'=>['html'=>$hero['left']],
                    'elements'=>[]
                  ]]
                ],
                [
                  'id'=>substr(md5('chero_r'),0,7),
                  'elType'=>'column',
                  'isInner'=>true,
                  'settings'=>[
                    '_column_size'=>44,
                    '_inline_size'=>44,
                    'css_classes'=>'ld-hero-glass',
                    'space_between_widgets'=>['unit'=>'px','size'=>14],
                    'padding'=>['unit'=>'px','top'=>'22','right'=>'22','bottom'=>'22','left'=>'22','isLinked'=>true]
                  ],
                  'elements'=>[
                    [
                      'id'=>substr(md5('whero_ri'),0,7),
                      'elType'=>'widget',
                      'widgetType'=>'image',
                      'settings'=>[
                        'image'=>['url'=>$hero['image_url'],'id'=>''],
                        'image_size'=>'full',
                        '_css_classes'=>'ld-hero-art'
                      ],
                      'elements'=>[]
                    ]
                  ]
                ]
              ]
            ],
            [
              'id'=>substr(md5('whero_st'),0,7),
              'elType'=>'widget',
              'widgetType'=>'html',
              'settings'=>['html'=>$hero['stats']],
              'elements'=>[]
            ]
          ],
          'isInner'=>false
        ]],
        'isInner'=>false
      ];
      continue;
    }

    if($k === 'plots'){
      $data[] = ld_build_plots_elementor($zero_pad);
      continue;
    }

    $data[] = [
      'id'=>substr(md5('s'.$k),0,7),
      'elType'=>'section',
      'settings'=>['layout'=>'full_width','gap'=>'no','padding'=>$zero_pad],
      'elements'=>[[
        'id'=>substr(md5('c'.$k),0,7),
        'elType'=>'column',
        'settings'=>['_column_size'=>100,'padding'=>$zero_pad],
        'elements'=>[[
          'id'=>substr(md5('w'.$k),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>['html'=>$html],
          'elements'=>[]
        ]],
        'isInner'=>false
      ]],
      'isInner'=>false
    ];
  }
  return $data;
}

/* Build Plots section using frosted-glass columns with native Elementor Image widgets */
function ld_build_plots_elementor($zero_pad){
  $plots = function_exists('ld_plots_parts') ? ld_plots_parts() : ['head'=>'','cards'=>[]];
  $plot_cols = [];
  foreach($plots['cards'] as $i=>$card){
    $plot_cols[] = [
      'id'=>substr(md5('cplot_'.$i),0,7),
      'elType'=>'column',
      'isInner'=>true,
      'settings'=>[
        '_column_size'=>33,
        '_inline_size'=>33.333,
        'css_classes'=>'ld-card ld-plot-glass',
        'space_between_widgets'=>['unit'=>'px','size'=>0],
        'padding'=>['unit'=>'px','top'=>'14','right'=>'14','bottom'=>'14','left'=>'14','isLinked'=>true]
      ],
      'elements'=>[
        [
          'id'=>substr(md5('wplot_img_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'image',
          'settings'=>[
            'image'=>['url'=>$card['image_url'],'id'=>''],
            'image_size'=>'full',
            '_css_classes'=>'ld-plot-img'
          ],
          'elements'=>[]
        ],
        [
          'id'=>substr(md5('wplot_body_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>['html'=>$card['body']],
          'elements'=>[]
        ]
      ]
    ];
  }
  return [
    'id'=>substr(md5('plots'),0,7),
    'elType'=>'section',
    'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-sec ld-plots-sec','padding'=>$zero_pad,'_element_id'=>'plots'],
    'elements'=>[[
      'id'=>substr(md5('cplots'),0,7),
      'elType'=>'column',
      'settings'=>['_column_size'=>100,'padding'=>$zero_pad],
      'elements'=>[
        [
          'id'=>substr(md5('wplots_h'),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>['html'=>$plots['head'],'_css_classes'=>'ld-plots-head'],
          'elements'=>[]
        ],
        [
          'id'=>substr(md5('splots_inner'),0,7),
          'elType'=>'section',
          'isInner'=>true,
          'settings'=>['layout'=>'boxed','content_width'=>['unit'=>'px','size'=>1600],'gap'=>'no','css_classes'=>'ld-plots-inner','padding'=>$zero_pad],
          'elements'=>$plot_cols
        ]
      ],
      'isInner'=>false
    ]],
    'isInner'=>false
  ];
}

/* Create or update the Home page and refresh Elementor metadata */
function ld_sync_home_page($update_existing = false){
  $existing_id = (int) get_option('ld_home_id');
  $existing_post = $existing_id ? get_post($existing_id) : null;
  if($existing_post && !$update_existing) return;

  $sec = ld_sections();
  $data = ld_build_elementor_data($sec);
  $content = implode("\n",$sec);

  $had_kses = has_filter('content_save_pre', 'wp_filter_post_kses') !== false;
  if($had_kses && function_exists('kses_remove_filters')) kses_remove_filters();
  if($existing_post){
    $id = $existing_id;
    wp_update_post(['ID'=>$id,'post_content'=>$content,'post_status'=>'publish']);
  } else {
    $id = wp_insert_post(['post_title'=>'Home','post_type'=>'page','post_status'=>'publish','post_content'=>$content]);
  }
  if($had_kses && function_exists('kses_init')) kses_init();

  if($id && !is_wp_error($id)){
    update_post_meta($id,'_elementor_edit_mode','builder');
    update_post_meta($id,'_elementor_template_type','wp-page');
    update_post_meta($id,'_elementor_version','3.20.0');
    update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode($data)));
    update_post_meta($id,'_wp_page_template','elementor_header_footer');
    delete_post_meta($id,'_elementor_css');
    update_option('show_on_front','page');
    update_option('page_on_front',$id);
    update_option('ld_home_id',$id);
    if(class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->files_manager)){
      \Elementor\Plugin::$instance->files_manager->clear_cache();
    }
    if(class_exists('\Elementor\Core\Files\CSS\Post')){
      \Elementor\Core\Files\CSS\Post::create($id)->update();
    }
  }
}

/* Create the default Contact Us page without overwriting an existing page */
function ld_sync_contact_page(){
  $existing_id = (int) get_option('ld_contact_id');
  $existing_post = $existing_id ? get_post($existing_id) : null;
  if(!$existing_post){
    $existing_post = get_page_by_path('contact-us');
  }
  if($existing_post){
    $contact_id = (int) $existing_post->ID;
    update_option('ld_contact_id',$contact_id);
    if(get_post_meta($contact_id,'_elementor_edit_mode',true)!=='builder'){
      ld_set_page_elementor_metadata($contact_id,'','contact');
    }
    return;
  }

  $sections = ld_sections();
  $content = $sections['contact'] ?? '<h1>Contact Us</h1>';
  $had_kses = has_filter('content_save_pre','wp_filter_post_kses') !== false;
  if($had_kses && function_exists('kses_remove_filters')) kses_remove_filters();
  $id = wp_insert_post([
    'post_title'=>'Contact Us',
    'post_name'=>'contact-us',
    'post_type'=>'page',
    'post_status'=>'publish',
    'post_content'=>$content,
  ]);
  if($had_kses && function_exists('kses_init')) kses_init();

  if($id && !is_wp_error($id)){
    update_option('ld_contact_id',(int) $id);
    ld_set_page_elementor_metadata((int) $id,$content,'contact');
  }
}

/* Create the default About Us page without overwriting an existing page */
function ld_sync_about_page(){
  $existing_id = (int) get_option('ld_about_id');
  $existing_post = $existing_id ? get_post($existing_id) : null;
  if(!$existing_post){
    $existing_post = get_page_by_path('about-us');
  }
  if($existing_post){
    $about_id = (int) $existing_post->ID;
    update_option('ld_about_id',$about_id);
    if(get_post_meta($about_id,'_elementor_edit_mode',true)!=='builder'){
      ld_set_page_elementor_metadata($about_id,'','about-us');
    }
    return;
  }

  $content = ld_about_page_content();
  $had_kses = has_filter('content_save_pre','wp_filter_post_kses') !== false;
  if($had_kses && function_exists('kses_remove_filters')) kses_remove_filters();
  $id = wp_insert_post([
    'post_title'=>'About Us',
    'post_name'=>'about-us',
    'post_type'=>'page',
    'post_status'=>'publish',
    'post_content'=>$content,
  ]);
  if($had_kses && function_exists('kses_init')) kses_init();

  if($id && !is_wp_error($id)){
    update_option('ld_about_id',(int) $id);
    ld_set_page_elementor_metadata((int) $id,$content,'about-us');
  }
}

function ld_about_page_content(){
  return '<section class="ld-glass-sec" id="about-us"><div class="ld-wrap">'
    .'<span class="ld-glass-kicker">About Shrey Properties</span>'
    .'<h2>Helping You Explore Land Opportunities</h2>'
    .'<p class="ld-sub">We help individuals and families explore land and property options, understand the buying process, and arrange a site visit.</p>'
    .'<div class="ld-grid-3">'
    .'<div class="ld-glass-card"><h3>Land &amp; Plot Options</h3><p>Explore residential, commercial, and farm land options to find a property that suits your goals.</p></div>'
    .'<div class="ld-glass-card"><h3>Guidance Through the Process</h3><p>Get help understanding the steps involved in choosing a plot, reviewing details, and moving forward.</p></div>'
    .'<div class="ld-glass-card"><h3>Site Visit Assistance</h3><p>Contact our team to discuss available options and arrange a visit to a property of interest.</p></div>'
    .'</div>'
    .'<p class="ld-sub" style="margin-top:32px;margin-bottom:0"><a class="ld-btn" href="'.esc_url(home_url('/contact-us')).'">Contact Us</a></p>'
    .'</div></section>';
}

/* Make a page editable in Elementor while preserving its existing content */
function ld_set_page_elementor_metadata($page_id,$content='',$section='contact'){
  if(!$page_id) return;

  if($content===''){
    $content = get_post_field('post_content',$page_id);
  }

  $section_id = substr(md5('ld-'.$section.'-section-'.$page_id),0,7);
  $column_id = substr(md5('ld-'.$section.'-column-'.$page_id),0,7);
  $widget_id = substr(md5('ld-'.$section.'-widget-'.$page_id),0,7);
  $elementor_data = [[
    'id'=>$section_id,
    'elType'=>'section',
    'settings'=>[
      'layout'=>'full_width',
      'gap'=>'no',
      'padding'=>['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false],
      '_element_id'=>$section,
      'css_classes'=>'ld-'.$section.'-page-section',
    ],
    'elements'=>[[
      'id'=>$column_id,
      'elType'=>'column',
      'settings'=>['_column_size'=>100,'padding'=>['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false]],
      'elements'=>[[
        'id'=>$widget_id,
        'elType'=>'widget',
        'widgetType'=>'html',
        'settings'=>['html'=>$content],
        'elements'=>[],
      ]],
      'isInner'=>false,
    ]],
    'isInner'=>false,
  ]];

  update_post_meta($page_id,'_elementor_edit_mode','builder');
  update_post_meta($page_id,'_elementor_template_type','wp-page');
  update_post_meta($page_id,'_elementor_version','3.20.0');
  update_post_meta($page_id,'_elementor_data',wp_slash(wp_json_encode($elementor_data)));
  update_post_meta($page_id,'_wp_page_template','elementor_header_footer');
  delete_post_meta($page_id,'_elementor_css');

  if(class_exists('\Elementor\Core\Files\CSS\Post')){
    \Elementor\Core\Files\CSS\Post::create($page_id)->update();
  }
}

/* Create default pages on activation */
add_action('after_switch_theme',function(){
  ld_sync_home_page(false);
  ld_sync_contact_page();
  ld_sync_about_page();
});

/* Sync Home page sections automatically when theme version or inc/sections.php changes */
add_action('init',function(){
  $sec_file = get_template_directory().'/inc/sections.php';
  $stamp = LD_THEME_VERSION.':'.(file_exists($sec_file) ? (string) filemtime($sec_file) : '0');
  ld_sync_contact_page();
  ld_sync_about_page();
  if(get_option('ld_sections_stamp') === $stamp) return;
  ld_sync_home_page(true);
  update_option('ld_sections_stamp',$stamp);
},20);

/* Contact form handler: emails the site admin */
function ld_handle_contact(){
  if(!isset($_POST['ld_nonce']) || !wp_verify_nonce($_POST['ld_nonce'],'ld_contact')) wp_die('Invalid request');
  $b  = "Name: ".sanitize_text_field($_POST['name'] ?? '')."\n";
  $b .= "Phone: ".sanitize_text_field($_POST['phone'] ?? '')."\n";
  $b .= "Email: ".sanitize_email($_POST['email'] ?? '')."\n";
  $b .= "Interest: ".sanitize_text_field($_POST['interest'] ?? '')."\n\n";
  $b .= sanitize_textarea_field($_POST['message'] ?? '');
  wp_mail(get_option('admin_email'),'New land enquiry - '.get_bloginfo('name'),$b);
  $redirect = wp_get_referer();
  if(!$redirect){
    $redirect = home_url('/contact-us');
  }
  $redirect = add_query_arg('sent','1',$redirect);
  if(strpos($redirect,'#') === false){
    $redirect .= '#contact';
  }
  wp_safe_redirect($redirect); exit;
}
add_action('admin_post_nopriv_ld_contact','ld_handle_contact');
add_action('admin_post_ld_contact','ld_handle_contact');
