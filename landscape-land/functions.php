<?php
define('LD_THEME_VERSION', '3.0');

require_once get_template_directory().'/inc/sections.php';

add_action('after_setup_theme',function(){
  add_theme_support('title-tag'); add_theme_support('post-thumbnails');
  add_theme_support('custom-logo'); add_theme_support('html5',['search-form','gallery','caption']);
  add_theme_support('elementor');
  register_nav_menus(['primary'=>'Primary Menu']);
});

add_filter('wp_nav_menu_objects',function($items,$args){
  if(empty($args->theme_location) || $args->theme_location!=='primary') return $items;

  $home_index = null;
  $projects_index = null;
  $blogs_index = null;
  $home_path = untrailingslashit((string) wp_parse_url(home_url('/'),PHP_URL_PATH));
  $projects_path = untrailingslashit((string) wp_parse_url(home_url('/our-projects/'),PHP_URL_PATH));
  $blogs_id = (int) get_option('ld_blogs_id');
  $blogs_page = $blogs_id ? get_post($blogs_id) : null;
  $blogs_path = $blogs_page ? untrailingslashit((string) wp_parse_url(get_permalink($blogs_id),PHP_URL_PATH)) : '';
  foreach($items as $index=>$item){
    $item_path = untrailingslashit((string) wp_parse_url($item->url,PHP_URL_PATH));
    $item_title = trim(wp_strip_all_tags($item->title));
    $item_slug = $item->object==='page' ? get_post_field('post_name',(int) $item->object_id) : trim($item_path,'/');
    if(empty($item->menu_item_parent)){
      if($item_title==='Home' || $item_path===$home_path) $home_index = $index;
      if($item_slug==='our-projects' || $item_path===$projects_path) $projects_index = $index;
    }
  }

  if($home_index!==null && $projects_index!==null && $projects_index!==$home_index+1){
    $projects_item = $items[$projects_index];
    array_splice($items,$projects_index,1);
    if($projects_index<$home_index) $home_index--;
    array_splice($items,$home_index+1,0,[$projects_item]);
  }

  if($blogs_page && $blogs_page->post_status==='publish'){
    foreach($items as $index=>$item){
      $item_path = untrailingslashit((string) wp_parse_url($item->url,PHP_URL_PATH));
      $item_slug = $item->object==='page' ? get_post_field('post_name',(int) $item->object_id) : trim($item_path,'/');
      if($item_slug==='blogs' || ($blogs_path!=='' && $item_path===$blogs_path)){
        $blogs_index = $index;
        break;
      }
    }
    if($blogs_index!==null){
      $blogs_item = $items[$blogs_index];
      array_splice($items,$blogs_index,1);
      $blogs_item->menu_item_parent = '0';
      $items[] = $blogs_item;
    } else {
      $is_blogs_page = is_page($blogs_id);
      $classes = ['menu-item','menu-item-type-post_type','menu-item-object-page','menu-item-'.$blogs_id];
      if($is_blogs_page) $classes = array_merge($classes,['current-menu-item','current_page_item']);
      $items[] = (object) [
        'ID'=>0,
        'db_id'=>0,
        'menu_item_parent'=>'0',
        'object_id'=>$blogs_id,
        'object'=>'page',
        'type'=>'post_type',
        'type_label'=>__('Page'),
        'title'=>get_the_title($blogs_id),
        'url'=>get_permalink($blogs_id),
        'target'=>'',
        'attr_title'=>'',
        'description'=>'',
        'classes'=>$classes,
        'xfn'=>'',
        'current'=>$is_blogs_page,
        'current_item_parent'=>false,
        'current_item_ancestor'=>false,
        'current_item'=>$is_blogs_page,
      ];
    }
  }

  return array_values($items);
},10,2);

add_action('wp_enqueue_scripts',function(){
  $style_path = get_stylesheet_directory().'/style.css';
  $style_ver = file_exists($style_path) ? (string) filemtime($style_path) : LD_THEME_VERSION;
  wp_enqueue_style('ld-font','https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap',[],null);
  wp_enqueue_style('ld-style',get_stylesheet_uri(),[],$style_ver);
},99);

/* The Contact Us page uses static HTML widgets and does not need Elementor's frontend runtime */
add_action('wp_footer',function(){
  if(is_admin() || !is_page('contact-us') || isset($_GET['elementor-preview'])) return;
  foreach(['elementor-frontend','elementor-frontend-modules','elementor-webpack-runtime'] as $handle){
    wp_dequeue_script($handle);
  }
},19);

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

    if($k === 'videos'){
      $data[] = ld_build_videos_elementor($zero_pad);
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

/* Build Project Videos carousel section with Elementor Video widgets */
function ld_build_videos_elementor($zero_pad){
  $videos = function_exists('ld_videos_parts') ? ld_videos_parts() : ['head'=>'','cards'=>[]];
  $video_cols = [];
  foreach($videos['cards'] as $i=>$card){
    $name = wp_specialchars_decode($card['name'],ENT_QUOTES);
    $title = wp_specialchars_decode($card['title'],ENT_QUOTES);
    $video_cols[] = [
      'id'=>substr(md5('cvid_'.$i),0,7),
      'elType'=>'column',
      'isInner'=>true,
      'settings'=>[
        '_column_size'=>100,
        '_inline_size'=>100,
        'css_classes'=>'ld-glass-card ld-video-card',
        'space_between_widgets'=>['unit'=>'px','size'=>0],
        'padding'=>['unit'=>'px','top'=>'20','right'=>'20','bottom'=>'20','left'=>'20','isLinked'=>true]
      ],
      'elements'=>[
        [
          'id'=>substr(md5('wvid_player_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'video',
          'settings'=>[
            'video_type'=>'hosted',
            'insert_url'=>'',
            'hosted_url'=>['url'=>$card['video_url'],'id'=>''],
            'controls'=>'yes',
            'show_image_overlay'=>'yes',
            'image_overlay'=>['url'=>$card['poster_url'],'id'=>''],
            'aspect_ratio'=>'169',
            '_css_classes'=>'ld-video-player',
          ],
          'elements'=>[],
        ],
        [
          'id'=>substr(md5('wvid_top_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>[
            'html'=>'<div class="ld-video-top"><span class="ld-gc-tag">'.$card['tag'].'</span><span class="ld-video-dur">'.$card['badge'].'</span></div>',
            '_css_classes'=>'ld-video-top-widget',
          ],
          'elements'=>[],
        ],
        [
          'id'=>substr(md5('wvid_name_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'heading',
          'settings'=>[
            'title'=>$name,
            'header_size'=>'h3',
            '_css_classes'=>'ld-video-name',
          ],
          'elements'=>[],
        ],
        [
          'id'=>substr(md5('wvid_title_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'text-editor',
          'settings'=>[
            'editor'=>'<p>'.$title.'</p>',
            '_css_classes'=>'ld-video-title',
          ],
          'elements'=>[],
        ],
        [
          'id'=>substr(md5('wvid_cad_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'image',
          'settings'=>[
            'image'=>['url'=>$card['layout_map_url'],'id'=>''],
            'image_size'=>'full',
            'link_to'=>'none',
            '_css_classes'=>'ld-video-cad',
          ],
          'elements'=>[],
        ],
        [
          'id'=>substr(md5('wvid_foot_'.$i),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>[
            'html'=>'<div class="ld-video-foot"><span class="ld-video-loc">'.$card['location'].'</span><a class="ld-video-cta" href="'.$card['cta_url'].'">Book Site Visit &rarr;</a></div>',
            '_css_classes'=>'ld-video-foot-widget',
          ],
          'elements'=>[],
        ],
      ],
    ];
  }

  $controls_html = '<div class="ld-vid-controls is-static" hidden>'
    .'<button class="ld-vid-arrow prev" type="button" aria-label="Previous project videos">&#8249;</button>'
    .'<div class="ld-vid-dots" role="tablist" aria-label="Project video slides"></div>'
    .'<button class="ld-vid-arrow next" type="button" aria-label="Next project videos">&#8250;</button>'
    .'</div>';

  return [
    'id'=>substr(md5('videos'),0,7),
    'elType'=>'section',
    'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-glass-sec ld-videos-sec','padding'=>$zero_pad,'_element_id'=>'videos'],
    'elements'=>[[
      'id'=>substr(md5('cvideos'),0,7),
      'elType'=>'column',
      'settings'=>['_column_size'=>100,'padding'=>$zero_pad],
      'elements'=>[
        [
          'id'=>substr(md5('wvideos_h'),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>['html'=>$videos['head'],'_css_classes'=>'ld-videos-head'],
          'elements'=>[],
        ],
        [
          'id'=>substr(md5('svideos_inner'),0,7),
          'elType'=>'section',
          'isInner'=>true,
          'settings'=>['layout'=>'boxed','content_width'=>['unit'=>'px','size'=>1600],'gap'=>'no','css_classes'=>'ld-videos-inner','padding'=>$zero_pad],
          'elements'=>$video_cols,
        ],
        [
          'id'=>substr(md5('wvideos_nav'),0,7),
          'elType'=>'widget',
          'widgetType'=>'html',
          'settings'=>['html'=>$controls_html,'_css_classes'=>'ld-videos-controls-widget'],
          'elements'=>[],
        ],
      ],
      'isInner'=>false,
    ]],
    'isInner'=>false,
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

function ld_sync_gallery_page(){
  $existing_id = (int) get_option('ld_gallery_id');
  $existing_post = $existing_id ? get_post($existing_id) : null;
  if(!$existing_post) $existing_post = get_page_by_path('gallery');
  if($existing_post){
    $gallery_id = (int) $existing_post->ID;
    update_option('ld_gallery_id',$gallery_id);
    $gallery_data = (string) get_post_meta($gallery_id,'_elementor_data',true);
    $is_theme_gallery = strpos($gallery_data,'ld-gallery-shell')!==false;
    if(get_post_meta($gallery_id,'_elementor_edit_mode',true)!=='builder'){
      ld_set_page_elementor_metadata($gallery_id,ld_gallery_page_content(),'gallery');
      update_option('ld_gallery_content_version','2');
    } elseif($is_theme_gallery && get_option('ld_gallery_content_version')!=='2'){
      ld_set_page_elementor_metadata($gallery_id,ld_gallery_page_content(),'gallery');
      update_option('ld_gallery_content_version','2');
    } else {
      update_option('ld_gallery_content_version','2');
    }
    return;
  }

  $content = ld_gallery_page_content();
  $id = wp_insert_post([
    'post_title'=>'Gallery',
    'post_name'=>'gallery',
    'post_type'=>'page',
    'post_status'=>'publish',
    'post_content'=>$content,
  ],true);
  if(!is_wp_error($id) && $id){
    update_option('ld_gallery_id',(int) $id);
    ld_set_page_elementor_metadata((int) $id,$content,'gallery');
    update_option('ld_gallery_content_version','2');
  } elseif(is_wp_error($id)){
    error_log($id->get_error_message());
  }
}

function ld_gallery_page_content(){
  return '<section class="ld-gallery-page"><div class="ld-wrap">'
    .'<h1>Our Gallery</h1>'
    .'<p>Explore our properties, plots, and the places we are proud to share.</p>'
    .'<div class="ld-gallery-grid">'
    .'<figure><img src="'.esc_url(get_template_directory_uri().'/assets/project-green-valley.png').'" alt="Green Valley residential plots"></figure>'
    .'<figure><img src="'.esc_url(get_template_directory_uri().'/assets/project-city-edge.png').'" alt="City Edge commercial plots"></figure>'
    .'<figure><img src="'.esc_url(get_template_directory_uri().'/assets/project-riverside-farm.png').'" alt="Riverside farm plots"></figure>'
    .'<figure><img src="'.esc_url(get_template_directory_uri().'/assets/project-emerald-crest.png').'" alt="Emerald Crest residential plots"></figure>'
    .'<figure><img src="'.esc_url(get_template_directory_uri().'/assets/project-highway-hub.png').'" alt="Highway Hub commercial plots"></figure>'
    .'<figure><img src="'.esc_url(get_template_directory_uri().'/assets/project-orchard-grove.png').'" alt="Orchard Grove farmland"></figure>'
    .'</div></div></section>';
}

function ld_gallery_elementor_data($page_id){
  $base = get_template_directory_uri().'/assets/';
  $photos = [
    ['image'=>'project-green-valley.png','alt'=>'Green Valley residential plots'],
    ['image'=>'project-city-edge.png','alt'=>'City Edge commercial plots'],
    ['image'=>'project-riverside-farm.png','alt'=>'Riverside farm plots'],
    ['image'=>'project-emerald-crest.png','alt'=>'Emerald Crest residential plots'],
    ['image'=>'project-highway-hub.png','alt'=>'Highway Hub commercial plots'],
    ['image'=>'project-orchard-grove.png','alt'=>'Orchard Grove farmland'],
  ];
  $make_id = function($key) use($page_id){
    return substr(md5('ld-gallery-'.$page_id.'-'.$key),0,7);
  };
  $header_widgets = [
    [
      'id'=>$make_id('title'),
      'elType'=>'widget',
      'widgetType'=>'heading',
      'settings'=>['title'=>'Our Gallery','header_size'=>'h1','_css_classes'=>'ld-gallery-title'],
      'elements'=>[],
      'isInner'=>false,
    ],
    [
      'id'=>$make_id('intro'),
      'elType'=>'widget',
      'widgetType'=>'text-editor',
      'settings'=>['editor'=>'Explore our properties, plots, and the places we are proud to share.','_css_classes'=>'ld-gallery-intro'],
      'elements'=>[],
      'isInner'=>false,
    ],
  ];
  $columns = [];
  foreach($photos as $index=>$photo){
    $key = 'photo-'.$index;
    $columns[] = [
      'id'=>$make_id($key.'-column'),
      'elType'=>'column',
      'settings'=>[
        '_column_size'=>33,
        'padding'=>['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false],
        'css_classes'=>'ld-gallery-item',
      ],
      'elements'=>[[
        'id'=>$make_id($key.'-image'),
        'elType'=>'widget',
        'widgetType'=>'image',
        'settings'=>[
          'image'=>['url'=>$base.$photo['image'],'id'=>'','alt'=>$photo['alt']],
          'image_size'=>'full',
          '_css_classes'=>'ld-gallery-image',
        ],
        'elements'=>[],
        'isInner'=>false,
      ]],
      'isInner'=>false,
    ];
  }

  return [
    [
      'id'=>$make_id('header-section'),
      'elType'=>'section',
      'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-gallery-shell'],
      'elements'=>[[
        'id'=>$make_id('header-column'),
        'elType'=>'column',
        'settings'=>['_column_size'=>100,'padding'=>['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false]],
        'elements'=>$header_widgets,
        'isInner'=>false,
      ]],
      'isInner'=>false,
    ],
    [
      'id'=>$make_id('grid-section'),
      'elType'=>'section',
      'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-gallery-grid-section'],
      'elements'=>$columns,
      'isInner'=>false,
    ],
  ];
}

/* Create the default Our Projects page without overwriting an existing page */
function ld_sync_projects_page(){
  $existing_id = (int) get_option('ld_projects_id');
  $existing_post = $existing_id ? get_post($existing_id) : null;
  if(!$existing_post){
    $existing_post = get_page_by_path('our-projects');
  }
  if($existing_post){
    $projects_id = (int) $existing_post->ID;
    $update_projects_version = true;
    update_option('ld_projects_id',$projects_id);
    $project_elementor_data = (string) get_post_meta($projects_id,'_elementor_data',true);
    $is_theme_projects_page = strpos(get_post_field('post_content',$projects_id),'data-project-category')!==false || strpos($project_elementor_data,'data-project-category')!==false;
    if(get_post_meta($projects_id,'_elementor_edit_mode',true)!=='builder'){
      ld_set_page_elementor_metadata($projects_id,'','projects');
    } elseif(get_option('ld_projects_content_version')!=='6' && $is_theme_projects_page) {
      $content = ld_projects_page_content();
      $updated = wp_update_post(['ID'=>$projects_id,'post_content'=>$content],true);
      if(!is_wp_error($updated) && $updated){
        ld_set_page_elementor_metadata($projects_id,$content,'projects');
      } else {
        $update_projects_version = false;
        error_log(is_wp_error($updated) ? $updated->get_error_message() : 'Unable to update generated Our Projects page content.');
      }
    }
    if($update_projects_version) update_option('ld_projects_content_version','6');
    return;
  }

  $content = ld_projects_page_content();
  $had_kses = has_filter('content_save_pre','wp_filter_post_kses') !== false;
  if($had_kses && function_exists('kses_remove_filters')) kses_remove_filters();
  $id = wp_insert_post([
    'post_title'=>'Our Projects',
    'post_name'=>'our-projects',
    'post_type'=>'page',
    'post_status'=>'publish',
    'post_content'=>$content,
  ]);
  if($had_kses && function_exists('kses_init')) kses_init();

  if($id && !is_wp_error($id)){
    update_option('ld_projects_id',(int) $id);
    ld_set_page_elementor_metadata((int) $id,$content,'projects');
    update_option('ld_projects_content_version','6');
  }
}

function ld_sync_blogs_page(){
  $existing_id = (int) get_option('ld_blogs_id');
  $existing_post = $existing_id ? get_post($existing_id) : null;
  if(!$existing_post) $existing_post = get_page_by_path('blogs');
  if($existing_post){
    $blogs_id = (int) $existing_post->ID;
    update_option('ld_blogs_id',$blogs_id);
    if(get_post_meta($blogs_id,'_elementor_edit_mode',true)!=='builder' && trim((string) get_post_field('post_content',$blogs_id))===''){
      ld_set_page_elementor_metadata($blogs_id,ld_blogs_page_content(),'blogs');
    }
    return;
  }

  $content = ld_blogs_page_content();
  $id = wp_insert_post([
    'post_title'=>'Blogs',
    'post_name'=>'blogs',
    'post_type'=>'page',
    'post_status'=>'publish',
    'post_content'=>$content,
  ],true);
  if(!is_wp_error($id) && $id){
    update_option('ld_blogs_id',(int) $id);
    ld_set_page_elementor_metadata((int) $id,$content,'blogs');
  } elseif(is_wp_error($id)){
    error_log($id->get_error_message());
  }
}

function ld_blogs_page_content(){
  return '<section class="ld-blogs-page"><div class="ld-wrap">'
    .'<h1>Latest Blogs</h1>'
    .'<p class="ld-sub">Property news, buying guides, and updates from our team.</p>'
    .'[ld_blog_posts]'
    .'</div></section>';
}

function ld_blog_posts_shortcode(){
  $paged = max(1,(int) get_query_var('paged'),(int) get_query_var('page'));
  $posts = new WP_Query([
    'post_type'=>'post',
    'post_status'=>'publish',
    'posts_per_page'=>9,
    'paged'=>$paged,
    'ignore_sticky_posts'=>true,
  ]);
  if(!$posts->have_posts()) return '<p class="ld-blog-empty">No blog posts published yet. Check back soon.</p>';

  $output = '<div class="ld-blog-grid">';
  while($posts->have_posts()){
    $posts->the_post();
    $url = esc_url(get_permalink());
    $output .= '<article class="ld-blog-card">';
    if(has_post_thumbnail()){
      $output .= '<a class="ld-blog-image" href="'.$url.'">'.get_the_post_thumbnail(get_the_ID(),'large',['loading'=>'lazy','decoding'=>'async']).'</a>';
    }
    $output .= '<div class="ld-blog-card-body">'
      .'<time datetime="'.esc_attr(get_the_date(DATE_W3C)).'">'.esc_html(get_the_date()).'</time>'
      .'<h2><a href="'.$url.'">'.esc_html(get_the_title()).'</a></h2>'
      .'<p>'.wp_kses_post(get_the_excerpt()).'</p>'
      .'<a class="ld-blog-read-more" href="'.$url.'">Read More <span aria-hidden="true">&rarr;</span></a>'
      .'</div></article>';
  }
  $output .= '</div>';
  if($posts->max_num_pages>1){
    $output .= '<nav class="ld-blog-pagination" aria-label="Blog pages">'.wp_kses_post(paginate_links([
      'total'=>$posts->max_num_pages,
      'current'=>$paged,
      'type'=>'list',
    ])).'</nav>';
  }
  wp_reset_postdata();
  return $output;
}
add_shortcode('ld_blog_posts','ld_blog_posts_shortcode');

function ld_blogs_elementor_data($page_id){
  $section_id = substr(md5('ld-blogs-section-'.$page_id),0,7);
  $column_id = substr(md5('ld-blogs-column-'.$page_id),0,7);
  $widgets = [
    [
      'id'=>substr(md5('ld-blogs-title-'.$page_id),0,7),
      'elType'=>'widget',
      'widgetType'=>'heading',
      'settings'=>['title'=>'Latest Blogs','header_size'=>'h1','_css_classes'=>'ld-blogs-title'],
      'elements'=>[],
      'isInner'=>false,
    ],
    [
      'id'=>substr(md5('ld-blogs-intro-'.$page_id),0,7),
      'elType'=>'widget',
      'widgetType'=>'text-editor',
      'settings'=>['editor'=>'Property news, buying guides, and updates from our team.','_css_classes'=>'ld-blogs-intro'],
      'elements'=>[],
      'isInner'=>false,
    ],
    [
      'id'=>substr(md5('ld-blogs-shortcode-'.$page_id),0,7),
      'elType'=>'widget',
      'widgetType'=>'shortcode',
      'settings'=>['shortcode'=>'[ld_blog_posts]','_css_classes'=>'ld-blog-posts-shortcode'],
      'elements'=>[],
      'isInner'=>false,
    ],
  ];

  return [[
    'id'=>$section_id,
    'elType'=>'section',
    'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-blogs-page-section'],
    'elements'=>[[
      'id'=>$column_id,
      'elType'=>'column',
      'settings'=>['_column_size'=>100,'padding'=>['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false]],
      'elements'=>$widgets,
      'isInner'=>false,
    ]],
    'isInner'=>false,
  ]];
}

function ld_projects_data(){
  return [
    ['category'=>'residential','label'=>'Residential','status'=>'Ready for Registration','name'=>'Green Valley Plots','location'=>'Kolkata','details'=>['3 Katha','East facing','Near main road','40 ft avenues'],'price'=>'8.5 Lakh','image'=>'project-green-valley.png'],
    ['category'=>'commercial','label'=>'Commercial','status'=>'Corner Plots Left','name'=>'City Edge Commercial','location'=>'Kolkata','details'=>['5 Katha','Corner plot','High footfall','6-lane frontage'],'price'=>'22 Lakh','image'=>'project-city-edge.png'],
    ['category'=>'farm','label'=>'Farm Land','status'=>'Fenced & Gated','name'=>'Riverside Farm Plots','location'=>'Kolkata','details'=>['1 Acre','Fenced','Water access','Orchard plantation'],'price'=>'15 Lakh','image'=>'project-riverside-farm.png'],
    ['category'=>'residential','label'=>'Residential','status'=>'New Launch','name'=>'Emerald Crest Residency','location'=>'Kolkata','details'=>['2.5 Katha','Park facing','Underground power & STP'],'price'=>'7.2 Lakh','image'=>'project-emerald-crest.png'],
    ['category'=>'commercial','label'=>'Commercial','status'=>'Metro Corridor','name'=>'Highway Hub Commercial','location'=>'Kolkata','details'=>['4 Katha','Retail & showroom zone','10 min to Metro'],'price'=>'18.5 Lakh','image'=>'project-highway-hub.png'],
    ['category'=>'farm','label'=>'Farm Land','status'=>'Managed Estate','name'=>'Orchard Grove Farmland','location'=>'Kolkata','details'=>['0.5 Acre','Drip irrigation','Solar street lighting'],'price'=>'11.5 Lakh','image'=>'project-orchard-grove.png'],
  ];
}

function ld_projects_page_content(){
  $base = get_template_directory_uri().'/assets/';
  $projects = ld_projects_data();
  $counts = ['all'=>count($projects),'residential'=>0,'commercial'=>0,'farm'=>0];
  $cards = '';

  foreach($projects as $project){
    $counts[$project['category']]++;
    $details = implode(' <span aria-hidden="true">&bull;</span> ',array_map('esc_html',$project['details']));
    $image_url = esc_url($base.$project['image']);
    $cards .= '<article class="ld-project-card" data-project-category="'.esc_attr($project['category']).'">'
      .'<div class="ld-project-image"><img src="'.$image_url.'" alt="'.esc_attr($project['name']).'" loading="lazy" decoding="async"></div>'
      .'<div class="ld-project-card-body">'
      .'<div class="ld-project-meta"><span class="ld-project-category">'.esc_html($project['label']).'</span><span class="ld-project-status">'.esc_html($project['status']).'</span></div>'
      .'<h2>'.esc_html($project['name']).'</h2>'
      .'<div class="ld-project-location">'.esc_html($project['location']).'</div>'
      .'<p class="ld-project-details">'.$details.'</p>'
      .'<div class="ld-project-card-footer"><strong>From &#8377;'.esc_html($project['price']).'</strong><a href="'.esc_url(home_url('/contact-us/')).'">Book Visit <span aria-hidden="true">&rarr;</span></a></div>'
      .'</div></article>';
  }

  return '<main class="ld-projects-page"><div class="ld-projects-wrap">'
    .'<header class="ld-projects-heading"><h1>Our Active Projects &amp; Available Plots</h1>'
    .'<p>Choose the plot category, size, and corridor that fits your residential, commercial, or weekend farmland goals.</p></header>'
    .'<div class="ld-project-filters" role="group" aria-label="Filter projects">'
    .'<button type="button" class="is-active" data-project-filter="all" aria-pressed="true">All Projects <span>('.$counts['all'].')</span></button>'
    .'<button type="button" data-project-filter="residential" aria-pressed="false">Residential <span>('.$counts['residential'].')</span></button>'
    .'<button type="button" data-project-filter="commercial" aria-pressed="false">Commercial <span>('.$counts['commercial'].')</span></button>'
    .'<button type="button" data-project-filter="farm" aria-pressed="false">Farm Land <span>('.$counts['farm'].')</span></button>'
    .'</div><div class="ld-project-grid" id="ldProjectGrid">'.$cards.'</div>'
    .'</div></main>';
}

function ld_projects_elementor_data($page_id){
  $base = get_template_directory_uri().'/assets/';
  $projects = ld_projects_data();
  $counts = ['all'=>count($projects),'residential'=>0,'commercial'=>0,'farm'=>0];
  foreach($projects as $project) $counts[$project['category']]++;

  $make_id = function($key) use($page_id){
    return substr(md5('ld-projects-'.$page_id.'-'.$key),0,7);
  };
  $make_widget = function($key,$type,$settings) use($make_id){
    return ['id'=>$make_id($key),'elType'=>'widget','widgetType'=>$type,'settings'=>$settings,'elements'=>[],'isInner'=>false];
  };
  $make_column = function($key,$size,$elements,$classes='',$is_inner=false) use($make_id){
    $settings = ['_column_size'=>$size,'padding'=>['unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>false]];
    if($classes!=='') $settings['css_classes']=$classes;
    return ['id'=>$make_id($key),'elType'=>'column','settings'=>$settings,'elements'=>$elements,'isInner'=>$is_inner];
  };

  $filters = '<div class="ld-project-filters" role="group" aria-label="Filter projects">'
    .'<button type="button" class="is-active" data-project-filter="all" aria-pressed="true">All Projects <span class="ld-project-filter-count">('.$counts['all'].')</span></button>'
    .'<button type="button" data-project-filter="residential" aria-pressed="false">Residential <span class="ld-project-filter-count">('.$counts['residential'].')</span></button>'
    .'<button type="button" data-project-filter="commercial" aria-pressed="false">Commercial <span class="ld-project-filter-count">('.$counts['commercial'].')</span></button>'
    .'<button type="button" data-project-filter="farm" aria-pressed="false">Farm Land <span class="ld-project-filter-count">('.$counts['farm'].')</span></button>'
    .'</div>';

  $header_widgets = [
    $make_widget('page-title','heading',[
      'title'=>'Our Active Projects & Available Plots',
      'header_size'=>'h1',
      '_css_classes'=>'ld-projects-heading',
    ]),
    $make_widget('page-intro','text-editor',[
      'editor'=>'Choose the plot category, size, and corridor that fits your residential, commercial, or weekend farmland goals.',
      '_css_classes'=>'ld-projects-intro',
    ]),
    $make_widget('project-filters','html',[
      'html'=>$filters,
      '_css_classes'=>'ld-project-filters-widget',
    ]),
  ];
  $sections = [[
    'id'=>$make_id('page-shell'),
    'elType'=>'section',
    'settings'=>[
      'layout'=>'full_width',
      'gap'=>'no',
      'css_classes'=>'ld-projects-shell',
    ],
    'elements'=>[$make_column('page-shell-column',100,$header_widgets)],
    'isInner'=>false,
  ]];

  $card_columns = [];
  foreach($projects as $index=>$project){
    $key = 'card-'.$index;
    $details = implode(' &bull; ',array_map('esc_html',$project['details']));
    $card_widgets = [
      $make_widget($key.'-image','image',[
        'image'=>['url'=>$base.$project['image'],'id'=>''],
        'image_size'=>'full',
        '_css_classes'=>'ld-project-image',
      ]),
      $make_widget($key.'-meta','text-editor',[
        'editor'=>'<div class="ld-project-meta"><span class="ld-project-category">'.esc_html($project['label']).'</span><span class="ld-project-status">'.esc_html($project['status']).'</span></div>',
        '_css_classes'=>'ld-project-meta-widget',
      ]),
      $make_widget($key.'-title','heading',[
        'title'=>esc_html($project['name']),
        'header_size'=>'h2',
        '_css_classes'=>'ld-project-name',
      ]),
      $make_widget($key.'-location','text-editor',[
        'editor'=>'<div class="ld-project-location">'.esc_html($project['location']).'</div>',
        '_css_classes'=>'ld-project-location-widget',
      ]),
      $make_widget($key.'-details','text-editor',[
        'editor'=>$details,
        '_css_classes'=>'ld-project-details',
      ]),
    ];

    $footer = [
      'id'=>$make_id($key.'-footer'),
      'elType'=>'section',
      'settings'=>['layout'=>'full_width','gap'=>'no','css_classes'=>'ld-project-card-footer'],
      'elements'=>[
        $make_column($key.'-price-column',50,[
          $make_widget($key.'-price','heading',[
            'title'=>'From ₹'.esc_html($project['price']),
            'header_size'=>'h3',
            '_css_classes'=>'ld-project-price',
          ]),
        ],'',true),
        $make_column($key.'-button-column',50,[
          $make_widget($key.'-button','button',[
            'text'=>'Book Visit',
            'link'=>['url'=>home_url('/contact-us/'),'is_external'=>'','nofollow'=>'','custom_attributes'=>''],
            'size'=>'sm',
            '_css_classes'=>'ld-project-button',
          ]),
        ],'',true),
      ],
      'isInner'=>true,
    ];
    $card_widgets[] = $footer;
    $category = sanitize_html_class($project['category']);
    $card_columns[] = $make_column(
      $key.'-column',
      33,
      $card_widgets,
      'ld-project-card ld-project-category-'.$category
    );
    $card_columns[count($card_columns)-1]['settings']['custom_attributes'] = 'data-project-category|'.$category;
  }

  $sections[] = [
    'id'=>$make_id('project-grid'),
    'elType'=>'section',
    'settings'=>[
      'layout'=>'full_width',
      'gap'=>'no',
      'css_classes'=>'ld-project-grid',
    ],
    'elements'=>$card_columns,
    'isInner'=>false,
  ];
  return $sections;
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
  if($section==='projects'){
    $elementor_data = ld_projects_elementor_data($page_id);
  } elseif($section==='gallery'){
    $elementor_data = ld_gallery_elementor_data($page_id);
  } elseif($section==='blogs'){
    $elementor_data = ld_blogs_elementor_data($page_id);
  } else {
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
  }

  update_post_meta($page_id,'_elementor_edit_mode','builder');
  update_post_meta($page_id,'_elementor_template_type','wp-page');
  update_post_meta($page_id,'_elementor_version','3.20.0');
  update_post_meta($page_id,'_elementor_data',wp_slash(wp_json_encode($elementor_data)));
  update_post_meta($page_id,'_wp_page_template','elementor_header_footer');
  delete_post_meta($page_id,'_elementor_css');

  if(class_exists('\Elementor\Core\Files\CSS\Post')){
    \Elementor\Core\Files\CSS\Post::create($page_id)->update();
  }
  if(class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->files_manager)){
    \Elementor\Plugin::$instance->files_manager->clear_cache();
  }
}

/* Create default pages on activation */
add_action('after_switch_theme',function(){
  ld_sync_home_page(false);
  ld_sync_contact_page();
  ld_sync_about_page();
  ld_sync_gallery_page();
  ld_sync_projects_page();
  ld_sync_blogs_page();
});

/* Sync Home page sections automatically when theme version or inc/sections.php changes */
add_action('init',function(){
  $sec_file = get_template_directory().'/inc/sections.php';
  $stamp = LD_THEME_VERSION.':'.(file_exists($sec_file) ? (string) filemtime($sec_file) : '0');
  if(!(int) get_option('ld_contact_id')) ld_sync_contact_page();
  if(!(int) get_option('ld_about_id')) ld_sync_about_page();
  $gallery_id = (int) get_option('ld_gallery_id');
  if(!$gallery_id || !get_post($gallery_id) || get_option('ld_gallery_content_version')!=='2') ld_sync_gallery_page();
  if(!(int) get_option('ld_projects_id') || get_option('ld_projects_content_version')!=='6') ld_sync_projects_page();
  $blogs_id = (int) get_option('ld_blogs_id');
  if(!$blogs_id || !get_post($blogs_id)) ld_sync_blogs_page();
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
