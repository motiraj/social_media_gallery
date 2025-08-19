<?php
/*
Plugin Name: Social Media Gallery Display
Description: Fetches and displays Social Media photos in a gallery.
Version: 1.0
Author: Moti Raj Gautam
*/

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

function social_media_gallery_settings_init() {
    // Register a new section in the "social-media-gallery" page
    add_settings_section(
        'social_media_gallery_facebook_section',
        'Facebook Settings',
        'social_media_gallery_facebook_section_callback',
        'social-media-gallery'
    );

    // Register all settings fields
    $settings = array(
        'social_media_gallery_facebook_url' => array(
            'title'       => 'Facebook Page URL',
            'callback'    => 'social_media_gallery_text_field_callback',
            'page'        => 'social-media-gallery',
            'section'     => 'social_media_gallery_facebook_section',
            'label_for'   => 'social_media_gallery_facebook_url',
            'class'       => 'regular-text',
            'description' => 'Enter your Facebook Page link. Example: https://www.facebook.com/YourPageName',
            'sanitize_callback' => 'social_media_gallery_sanitize_facebook'
        ),     
        'social_media_gallery_fb_app_id' => array(
            'title'       => 'Facebook App ID',
            'callback'    => 'social_media_gallery_text_field_callback',
            'page'        => 'social-media-gallery',
            'section'     => 'social_media_gallery_facebook_section',
            'label_for'   => 'social_media_gallery_fb_app_id',
            'class'       => 'regular-text',
            'description' => 'Enter your Facebook App ID',
            'description' => 'Example: 123456789012345',
            'sanitize_callback' => 'sanitize_text_field'
        ),
        'social_media_gallery_fb_album_id' => array(
            'title'       => 'Facebook Album ID',
            'callback'    => 'social_media_gallery_text_field_callback',
            'page'        => 'social-media-gallery',
            'section'     => 'social_media_gallery_facebook_section',
            'label_for'   => 'social_media_gallery_fb_album_id',
            'class'       => 'regular-text',
            'description' => 'Enter the Facebook Album ID you want to display. Example: 123456789012345',
            'sanitize_callback' => 'sanitize_text_field'
        ),
        'social_media_gallery_fb_app_secret' => array(
            'title'       => 'Facebook App Secret',
            'callback'    => 'social_media_gallery_password_field_callback',
            'page'        => 'social-media-gallery',
            'section'     => 'social_media_gallery_facebook_section',
            'label_for'   => 'social_media_gallery_fb_app_secret',
            'class'       => 'regular-text',
            'description' => 'Enter your Facebook App Secret',
            'sanitize_callback' => 'sanitize_text_field'
        ),
        'social_media_gallery_fb_access_token' => array(
            'title'       => 'Facebook Access Token',
            'callback'    => 'social_media_gallery_textarea_field_callback',
            'page'        => 'social-media-gallery',
            'section'     => 'social_media_gallery_facebook_section',
            'label_for'   => 'social_media_gallery_fb_access_token',
            'class'       => 'large-text',
            'rows'        => 3,
            'description' => 'Enter your Facebook Access Token',
            'sanitize_callback' => 'sanitize_text_field'
        )
    );
    
    // Register settings and add fields
    foreach ($settings as $option_name => $args) {
        // Register setting
        register_setting(
            'social_media_gallery_settings_group',
            $option_name,
            array(
                'type'              => 'string',
                'sanitize_callback' => $args['sanitize_callback'],
                'default'           => ''
            )
        );

        // Add settings field
        add_settings_field(
            $option_name,
            $args['title'],
            $args['callback'],
            $args['page'],
            $args['section'],
            array(
                'label_for'   => $args['label_for'],
                'class'       => $args['class'],
                'description' => $args['description'],
                'rows'        => isset($args['rows']) ? $args['rows'] : 0
            )
        );
    }
}
add_action('admin_init', 'social_media_gallery_settings_init');

// Section callback function
function social_media_gallery_facebook_section_callback() {
    echo '<p>Configure your Facebook API settings to display your gallery.</p>';
    echo'';
}

// Text field callback function
function social_media_gallery_text_field_callback($args) {
    $option = get_option($args['label_for']);
    ?>
    <input type="text" 
           id="<?php echo esc_attr($args['label_for']); ?>" 
           name="<?php echo esc_attr($args['label_for']); ?>" 
           value="<?php echo esc_attr($option); ?>" 
           class="<?php echo esc_attr($args['class']); ?>" />
    <?php if (!empty($args['description'])) : ?>
        <p class="description"><?php echo esc_html($args['description']); ?></p>
    <?php endif;
}

// Password field callback function
function social_media_gallery_password_field_callback($args) {
    $option = get_option($args['label_for']);
    ?>
    <input type="password" 
           id="<?php echo esc_attr($args['label_for']); ?>" 
           name="<?php echo esc_attr($args['label_for']); ?>" 
           value="<?php echo esc_attr($option); ?>" 
           class="<?php echo esc_attr($args['class']); ?>" />
    <?php if (!empty($args['description'])) : ?>
        <p class="description"><?php echo esc_html($args['description']); ?></p>
    <?php endif;
}

// Textarea field callback function
function social_media_gallery_textarea_field_callback($args) {
    $option = get_option($args['label_for']);
    ?>
    <textarea id="<?php echo esc_attr($args['label_for']); ?>" 
              name="<?php echo esc_attr($args['label_for']); ?>" 
              class="<?php echo esc_attr($args['class']); ?>"
              rows="<?php echo esc_attr($args['rows']); ?>"
              ><?php echo esc_textarea($option); ?></textarea>
    <?php if (!empty($args['description'])) : ?>
        <p class="description"><?php echo esc_html($args['description']); ?></p>
        <p class="description"> Get Facebook Access Token <a href="https://developers.facebook.com/tools/explorer/">Facebook Developer Tools</a></p>
    <?php endif;
    echo '<hr>';   
    echo'<h3>Shortcode</h3>';
    echo '<p class="description">Facebook Post Shortcode : <b>[facebook_post]</b> </p>';
    echo '<p class="description">Facebook Album Photos Shortcode : <b>[facebook_album_photos album_id="YOUR_ALBUM_ID" limit="YOUR_LIMIT" columns="NUMBER_OF_COLUMNS"]</b><br>Example: [facebook_album_photos album_id="1055421749925082" limit="50" columns="3"]</br> </p>';
    echo '<p class="description"><i>To display facebook album photos, you need to provide the album ID. You can find the album ID in the URL of the album page on Facebook. The number right after a. → Album ID 123456789012345</p>';
}

function social_media_gallery_init() {
    add_menu_page(
        'Social Media Gallery',
        'Social Media Gallery',
        'manage_options',
        'social-media-gallery',
        'social_media_gallery_settings_page_html',
        'dashicons-format-gallery',
        25
    );
}
add_action('admin_menu', 'social_media_gallery_init');


function social_media_gallery_sanitize_facebook($input) {
    $input = strip_tags($input); // Remove HTML

    if (!filter_var($input, FILTER_VALIDATE_URL)) {
        add_settings_error(
            'social_media_gallery_facebook_url',
            'invalid-url',
            'Please enter a valid URL.',
            'error'
        );
        return get_option('social_media_gallery_facebook_url'); // Keep old value if invalid
    }

    return esc_url_raw($input); // Clean and return URL
}

function social_media_gallery_settings_page_html() {
    // Check user capabilities
    if (!current_user_can('manage_options')) {
        return;
    }

    // Add error/update messages
    if (isset($_GET['settings-updated'])) {
        add_settings_error(
            'social_media_gallery_messages',
            'social_media_gallery_message',
            __('Settings Saved', 'social-media-gallery'),
            'updated'
        );
    }

    // Show error/update messages
    settings_errors('social_media_gallery_messages');
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <form action="options.php" method="post">
            <?php
            // Output security fields
            settings_fields('social_media_gallery_settings_group');
            // Output setting sections and their fields
            do_settings_sections('social-media-gallery');
            // Output save settings button
            submit_button('Save Settings');
            ?>
        </form>
    </div>
    <?php
}

// Shortcode: [facebook_post page_url="https://www.facebook.com/YourPageName" width="800" height="600" tabs="timeline"]
function facebook_post_shortcode($atts) {
    $atts = shortcode_atts([
        'page_url' => get_option('social_media_gallery_facebook_url'), // fallback to your option
        'width'    => '500',
        'height'   => '500',
        'tabs'     => 'timeline', // allowed: timeline, events, messages
        'small'    => 'false',    // small header: true/false
        'cover'    => 'false',    // hide cover photo: true/false  (FB expects "false" to show cover)
        'facepile' => 'false',     // show friends' faces
    ], $atts, 'facebook_post');

    if (empty($atts['page_url'])) {
        return '<p style="color:#c00">Facebook Page URL is missing. Set it in Settings → Social Media Gallery or pass page_url="" in the shortcode.</p>';
    }

    // Ensure SDK loads once (footer)
    add_action('wp_footer', 'smp_print_fb_sdk');

    ob_start(); ?>
    <div class="fb-page"
         data-href="<?php echo esc_url($atts['page_url']); ?>"
         data-tabs="<?php echo esc_attr($atts['tabs']); ?>"
         data-width="<?php echo esc_attr($atts['width']); ?>"
         data-height="<?php echo esc_attr($atts['height']); ?>"
         data-small-header="<?php echo esc_attr($atts['small']); ?>"
         data-adapt-container-width="true"
         data-hide-cover="<?php echo esc_attr($atts['cover']); ?>"
         data-show-facepile="<?php echo esc_attr($atts['facepile']); ?>">
        <blockquote cite="<?php echo esc_url($atts['page_url']); ?>" class="fb-xfbml-parse-ignore">
            <a href="<?php echo esc_url($atts['page_url']); ?>">Facebook</a>
        </blockquote>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('facebook_post', 'facebook_post_shortcode');

function smp_print_fb_sdk() {
    static $printed = false;
    if ($printed) return;
    $printed = true;
    echo '<div id="fb-root"></div>';
    echo '<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v17.0"></script>';
}

function enqueue_slick_assets() {
    // Enqueue Lightbox2 CSS and JS
    wp_enqueue_style('lightbox2-css', 'https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css');
    wp_enqueue_script('lightbox2-js', 'https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js', array('jquery'), '2.11.3', true);
    
    // Enqueue Slick CSS
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
    wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
    
    // Enqueue Slick JS
    wp_enqueue_script('jquery');
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true);
    
    // Custom CSS with lightbox styles
    $custom_css = "
        .facebook-gallery {
            margin: 20px 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        .facebook-gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            background: #fff;
        }
        .facebook-gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .facebook-gallery-caption {
            padding: 12px;
            font-size: 0.9em;
            color: #333;
            background: #f9f9f9;
            border-top: 1px solid #eee;
            line-height: 1.4;
        }
        .facebook-gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .facebook-gallery-item:hover img {
            transform: scale(1.05);
        }
        /* Lightbox caption styling */
        .lb-data .lb-caption {
            font-size: 16px;
            line-height: 1.4;
            margin-top: 15px;
        }
        .fb-slider {
            margin: 60px auto;
            max-width: 90%;
            padding: 30px 0;
        }
        .fb-slider.multiple-slides .slick-slide {
            padding: 20px 10px;
            box-sizing: border-box;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0.7;
            transform: scale(0.9);
        }
        .fb-slider.few-slides .slick-slide {
            padding: 20px 10px;
            box-sizing: border-box;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 1;
            transform: scale(1);
        }
        .fb-slider .slick-center {
            opacity: 1;
            transform: scale(1.05);
            z-index: 2;
        }
        .fb-slider .fb-gallery-item {
            margin: 0 5px;
            text-align: center;
            transition: all 0.5s ease;
            position: relative;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }
        .fb-slider .slick-center .fb-gallery-item {
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            transform: translateY(-10px);
        }
        .fb-slider .fb-gallery-item:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .fb-slider .fb-gallery-item {
            overflow: hidden;
            position: relative;
        }
        .fb-slider .fb-gallery-item .image-container {
            width: 100%;
            height: 250px;
            overflow: hidden;
            position: relative;
            border-radius: 12px 12px 0 0;
        }
        .fb-slider .fb-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.1);
            transition: transform 15s linear;
            will-change: transform;
        }
        .fb-slider .fb-gallery-item:hover img {
            transform: scale(1.2);
        }
        .fb-slider .slick-center .fb-gallery-item img {
            animation: kenburns 25s infinite alternate;
        }
        @keyframes kenburns {
            0% {
                transform: scale(1.1) translate(0, 0);
            }
            20% {
                transform: scale(1.15) translate(-2%, -2%);
            }
            40% {
                transform: scale(1.2) translate(2%, 2%);
            }
            60% {
                transform: scale(1.25) translate(-3%, 3%);
            }
            80% {
                transform: scale(1.3) translate(3%, -3%);
            }
            100% {
                transform: scale(1.35) translate(0, 0);
            }
        }
        .fb-slider .fb-gallery-item .card-content {
            padding: 15px;
            background: #fff;
            border-radius: 0 0 12px 12px;
        }
        .fb-slider .fb-gallery-item .card-title {
            margin: 10px 0 5px;
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        .fb-slider .fb-gallery-item .card-date {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }
        .slick-prev, .slick-next {
            width: 50px;
            height: 50px;
            z-index: 10;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .slick-prev:hover, .slick-next:hover {
            background: #4267B2;
        }
        .slick-prev:before, .slick-next:before {
            font-size: 24px;
            color: #4267B2;
            opacity: 1;
            transition: all 0.3s ease;
        }
        .slick-prev:hover:before, .slick-next:hover:before {
            color: #fff;
        }
        .slick-prev {
            left: -25px;
        }
        .slick-next {
            right: -25px;
        }
    ";
    wp_add_inline_style('slick-css', $custom_css);
    
    // Initialize Slick Slider
    $slick_js = "
    jQuery(document).ready(function($) {
        $('.fb-slider').slick({
            centerMode: true,
            centerPadding: '0',
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            speed: 500,
            dots: false,
            infinite: true,
            focusOnSelect: true,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        infinite: true,
                        dots: false
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        centerMode: false
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        centerMode: false
                    }
                }
            ]
        });
    });
    ";
    wp_add_inline_script('slick-js', $slick_js);
}
add_action('wp_enqueue_scripts', 'enqueue_slick_assets');

function facebook_gallery_shortcode($atts) {
    // $atts = shortcode_atts(array(
    //     'album_id' => '1340076784792909',
    //     'limit' => 100, // Increased to a high number to fetch all photos
    //     'page_id' => '442016784240234',
    //     'slides_to_show' => 4, // Increased default slides to show
    //     'autoplay' => 'true',
    //     'dots' => 'true'
    // ), $atts);

    // Get access token from settings
    $access_token = get_option('social_media_gallery_fb_access_token'); //'EAASLRq8uUEABPBEw0nHKS50X95jvIUFOnCsOUddmWvvEpMnZBAFUXIsRzMyaTFZCdtfl3whIZBAH3x23qgndnYR9spOoZBplVu27AWJmBCz30GQGRrOzAnCqgiHmBHK9PMtKo3Xzw66RrRj7uDPtSrI81R2tXlkG63ODPgWiBgJwtd4bJxtsTTE7nZCWwdzig5VQDwj9u0oXvGev8';
    
    if (empty($access_token)) {
        return '<p>Facebook Access Token is not configured. Please check plugin settings.</p>';
    }
    $gallery_id = get_option('social_media_gallery_fb_gallery_id');
    $album_id = get_option('social_media_gallery_album_id');
    $page_id = get_option('social_media_gallery_page_id');
    
    if (empty($gallery_id) && empty($album_id) && empty($page_id)) {
        return '<p>Either album_id or page_id parameter is required.</p>';
    }
    
    $transient_key = 'fb_gallery_' . md5(($gallery_id ?: $album_id ?: $page_id) . $atts['limit']);
    
    // Check for cached data
    if (false === ($photos = get_transient($transient_key))) {
        // If page_id is provided but no album_id, get the page's photos
        if (!empty($page_id) && empty($album_id)) {
            $endpoint = sanitize_text_field($page_id) . '/photos';
        } else {
            $endpoint = sanitize_text_field($album_id) . '/photos';
        }
        
        // First, get the total count of photos
        $count_url = add_query_arg(array(
            'fields' => 'count',
            'limit' => 0,
            'access_token' => $access_token
        ), 'https://graph.facebook.com/v23..0/' . $endpoint);
        
        $count_response = wp_remote_get($count_url, array('timeout' => 15, 'sslverify' => true));
        $count_data = !is_wp_error($count_response) ? json_decode(wp_remote_retrieve_body($count_response), true) : [];
        $total_photos = isset($count_data['count']) ? $count_data['count'] : 100;
        
        // Fetch all photos with a single request using a high limit
        $api_url = add_query_arg(array(
            'fields' => 'images,link,created_time',
            'limit' => min(100, $total_photos), // Facebook's max limit per request is 100
            'access_token' => $access_token
        ), 'https://graph.facebook.com/v23.0/' . $endpoint);

        $response = wp_remote_get($api_url, array(
            'timeout' => 15,
            'sslverify' => true
        ));

        if (is_wp_error($response)) {
            error_log('Facebook Gallery Error: ' . $response->get_error_message());
            return '<p>Error connecting to Facebook.</p>';
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['error'])) {
            error_log('Facebook API Error: ' . $body['error']['message']);
            return '<p>Facebook API Error: ' . esc_html($body['error']['message']) . '</p>';
        }

        $photos = isset($body['data']) ? $body['data'] : array();
        set_transient($transient_key, $photos, 12 * HOUR_IN_SECONDS);
    }

    if (empty($photos)) {
        return '<p>No photos found in this album.</p>';
    }

    // Enqueue the Slick assets
    wp_enqueue_style('slick-css');
    wp_enqueue_script('slick-js');

    // Add a custom class based on the number of photos
    $slider_class = (count($photos) > 3) ? 'multiple-slides' : 'few-slides';
    $output = '<div class="fb-slider ' . $slider_class . '">';
    foreach ($photos as $photo) {
        if (!isset($photo['images'][0]['source'])) continue;
        
        $image_url = esc_url($photo['images'][0]['source']);
        $link_url = esc_url($photo['link'] ?? $image_url);
        $caption = !empty($photo['name']) ? esc_attr(wp_strip_all_tags($photo['name'])) : '';
        
        $post_date = !empty($photo['created_time']) ? date('F j, Y', strtotime($photo['created_time'])) : '';
        $output .= sprintf(
            '<div class="fb-gallery-item">
                <a href="%s" target="_blank" rel="noopener noreferrer nofollow">
                    <div class="image-container">
                        <img src="%s" alt="%s" loading="lazy">
                    </div>
                    <div class="card-content">
                        <div class="card-title">%s</div>
                        <div class="card-date">%s</div>
                    </div>
                </a>
            </div>',
            $link_url,
            $image_url,
            $caption,
            wp_trim_words($caption, 8, '...'),
            $post_date
        );
    }
    $output .= '</div>';
    
    // Initialize slider with custom settings
    $slider_settings = array(
        'slidesToShow' => absint($atts['slides_to_show']),
        'autoplay' => $atts['autoplay'] === 'true',
        'dots' => $atts['dots'] === 'true',
    );
    
    $output .= sprintf(
        '<script>
        jQuery(document).ready(function($) {
            $(".fb-slider").slick(%s);
        });
        </script>',
        json_encode($slider_settings, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)
    );

    return $output;
}
add_shortcode('facebook_gallery', 'facebook_gallery_shortcode');

/**
 * Fetch photos from a Facebook album using the Graph API
 * 
 * @param string $album_id Facebook Album ID
 * @param int $limit Number of photos to retrieve (max 100)
 * @return array|WP_Error Array of photo data or WP_Error on failure
 */
function social_media_gallery_fetch_facebook_photos($album_id, $limit = 12) {
    // Get the saved credentials
    $app_id = get_option('social_media_gallery_fb_app_id');
    $app_secret = get_option('social_media_gallery_fb_app_secret');
    $access_token = get_option('social_media_gallery_fb_access_token');
    
    // Validate required credentials
    if (empty($app_id) || empty($app_secret) || empty($access_token) || empty($album_id)) {
        return new WP_Error('missing_credentials', 'Missing required Facebook API credentials or album ID');
    }
    
    // Build the API endpoint URL with proper parameters
    $fields = 'images,alt_text,created_time,height,width,link,name';
    $limit = min(absint($limit), 100); // Max 100 photos per request
    
    // First, verify the album exists and get its photos edge
    $url = sprintf(
        'https://graph.facebook.com/v23.0/%s?fields=photos.limit(%d){%s}&access_token=%s',
        urlencode($album_id),
        $limit,
        $fields,
        urlencode($access_token)
    );
    
    // Make the API request
    $response = wp_remote_get($url, array(
        'timeout' => 30,
        'sslverify' => false // Only for development, consider proper SSL verification in production
    ));
    
    // Check for errors
    if (is_wp_error($response)) {
        return $response;
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    // Check for API errors
    if (isset($data['error'])) {
        return new WP_Error(
            'facebook_api_error',
            sprintf('Facebook API Error: %s', $data['error']['message'] ?? 'Unknown error')
        );
    }
    
    // Return the photos data from the photos edge
    if (isset($data['photos']['data'])) {
        return $data['photos']['data'];
    }
    
    // Fallback: Try the direct photos endpoint if the above doesn't work
    $direct_url = sprintf(
        'https://graph.facebook.com/v23.0/%s/photos?fields=%s&limit=%d&access_token=%s',
        urlencode($album_id),
        $fields,
        $limit,
        urlencode($access_token)
    );
    
    $direct_response = wp_remote_get($direct_url, array(
        'timeout' => 30,
        'sslverify' => false
    ));
    
    if (!is_wp_error($direct_response)) {
        $direct_data = json_decode(wp_remote_retrieve_body($direct_response), true);
        if (isset($direct_data['data'])) {
            return $direct_data['data'];
        }
    }
    
    // If we get here, return an empty array
    return array();
}

/**
 * Shortcode to display Facebook album photos
 * 
 * Usage: [facebook_album_photos album_id="123" limit="12"]
 */
function facebook_album_photos_shortcode($atts) {
    // Parse shortcode attributes
    // $atts = shortcode_atts(array(
    //     'album_id' => get_option('social_media_gallery_fb_album_id'),
    //     'limit'    => 12,
    //     'columns'  => 3,
    //     'size'     => 'thumbnail' // thumbnail, medium, large, full
    // ), $atts, 'facebook_album_photos');
    
    // Get photos from Facebook
    $photos = social_media_gallery_fetch_facebook_photos($atts['album_id'], $atts['limit']);
    
    // Handle errors
    if (is_wp_error($photos)) {
        return sprintf(
            '<div class="facebook-gallery-error">%s</div>',
            esc_html($photos->get_error_message())
        );
    }
    
    // Start output buffering
    ob_start();
    
    if (!empty($photos)) : ?>
        <div class="facebook-gallery" style="display: grid; grid-template-columns: repeat(<?php echo absint($atts['columns']); ?>, 1fr); gap: 15px;">
            <?php foreach ($photos as $photo) : 
                $image_url = $photo['images'][0]['source'] ?? ''; // Get the highest resolution image
                $alt_text = $photo['alt_text'] ?? '';
                $caption = $photo['name'] ?? '';
                $link = $photo['link'] ?? '';
                
                if (empty($image_url)) continue; // Skip if no image URL
                ?>
                <div class="facebook-gallery-item">
                    <?php 
                    // Use the highest resolution image for lightbox
                    $lightbox_image = $photo['images'][0]['source'] ?? $image_url;
                    $data_title = !empty($caption) ? 'data-title="' . esc_attr($caption) . '"' : '';
                    ?>
                    
                    <a href="<?php echo esc_url($lightbox_image); ?>" 
                       data-lightbox="facebook-gallery" 
                       <?php echo $data_title; ?>
                       data-alt="<?php echo esc_attr($alt_text); ?>">
                        
                        <img src="<?php echo esc_url($image_url); ?>" 
                             alt="<?php echo esc_attr($alt_text); ?>" 
                             loading="lazy" />
                        
                        <?php if (!empty($caption)) : ?>
                            <div class="facebook-gallery-caption">
                                <?php echo esc_html($caption); ?>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <style>
            .facebook-gallery {
                margin: 20px 0;
            }
            .facebook-gallery-item {
                overflow: hidden;
                border-radius: 4px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                transition: transform 0.3s ease;
            }
            .facebook-gallery-item:hover {
                transform: translateY(-5px);
            }
            .facebook-gallery-caption {
                padding: 8px;
                font-size: 0.9em;
                color: #333;
                background: #f9f9f9;
                border-top: 1px solid #eee;
            }
        </style>
    <?php 
    endif;
    
    return ob_get_clean();
}
add_shortcode('facebook_album_photos', 'facebook_album_photos_shortcode');