<?php
class IGILatestPosts {

    public function init() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_shortcode('latest_posts', [$this, 'display_latest_posts']);
    }

    public function add_admin_menu() {
        add_options_page(
            'Settings Latest Posts', 
            'Latest Posts Settings', 
            'manage_options', 
            'igi-latest-posts', 
            [$this, 'settings_page_html']
        );
    }

    public function register_settings() {
        register_setting('igi_settings_group', 'igi_post_count');
    }

    public function settings_page_html() {
        $count = get_option('igi_post_count', 5); 
        ?>
        <div class="wrap">
            <h1>Latest Posts Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('igi_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th>Jumlah Postingan:</th>
                        <td><input type="number" name="igi_post_count" value="<?php echo esc_attr($count); ?>" min="1" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function display_latest_posts() {
        $post_count = get_option('igi_post_count', 5);
        
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => $post_count,
            'post_status'    => 'publish',
        ];

        $query = new WP_Query($args);
        
        $output = '<style>
            .igi-post-container { display: flex; flex-direction: column; gap: 15px; font-family: sans-serif; }
            .igi-post-card { 
                border: 1px solid #eee; 
                padding: 20px; 
                border-radius: 8px; 
                box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
                transition: transform 0.2s;
                background: #fff;
            }
            .igi-post-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-color: #0073aa; }
            .igi-post-title { margin: 0 0 10px 0; font-size: 1.2rem; }
            .igi-post-title a { color: #222; text-decoration: none; font-weight: bold; }
            .igi-post-title a:hover { color: #0073aa; }
            .igi-post-date { color: #777; font-size: 0.85rem; display: flex; align-items: center; gap: 5px; }
        </style>';

        $output .= '<div class="igi-post-container">';

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $output .= sprintf(
                    '<div class="igi-post-card">
                        <h3 class="igi-post-title"><a href="%s">%s</a></h3>
                        <div class="igi-post-date">
                            <span>📅</span> %s
                        </div>
                    </div>',
                    get_permalink(),
                    get_the_title(),
                    get_the_date()
                );
            }
            wp_reset_postdata();
        } else {
            $output .= '<p>Tidak ada postingan terbaru.</p>';
        }

        $output .= '</div>';
        return $output;
    }
}