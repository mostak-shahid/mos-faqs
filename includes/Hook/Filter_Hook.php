<?php
namespace MosPress\MosFaqs\Hook;

if ( ! defined( 'ABSPATH' ) ) exit;
use MosPress\MosFaqs\Helpers\Utils;

class Filter_Hook {

    private $plugin_slug;      // mos-faqs
    private $plugin_basename;  // mos-faqs/mos-faqs.php
    private static $instance = null;

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {

        // Automatically detect plugin slug + basename
        $this->plugin_basename = plugin_basename( MOS_FAQS_MAIN_FILE ); 
        $this->plugin_slug     = dirname( $this->plugin_basename );

        /**
         * Now supports:
         * plugin_action_links_mos-faqs/mos-faqs.php
         * WITHOUT hard-coding strings.
         */
        add_filter(
            "plugin_action_links_{$this->plugin_basename}",
            [ $this, 'mos_faqs_add_action_links' ]
        );

        add_filter('admin_body_class', [ $this, 'mos_faqs_admin_body_class' ]);

        add_filter('mos_faqs_default_options_modify', [ $this, 'modify_mos_faqs_default_options' ]);
        add_filter('mos_faqs_default_options_details_modify', [ $this, 'modify_mos_faqs_default_options_details' ]);
        add_filter('mos_faqs_default_colors_modify', [ $this, 'modify_mos_faqs_default_colors' ]);
        add_filter('mos_faqs_default_gradients_modify', [ $this, 'modify_mos_faqs_default_gradients' ]);
        add_filter('mos_faqs_default_tables_modify', [ $this, 'modify_mos_faqs_default_tables' ]);

        /**
         * Allow PRO add-ons or Module Federation remotes to inject links dynamically
         */
        add_filter('mos_faqs_action_links_extra', '__return_empty_array');

        

    }

    /**
     * Add Settings link + dynamic injected links
     */
    public function mos_faqs_add_action_links( $links ) {

        $default_links = [
            '<a href="' . admin_url("admin.php?page={$this->plugin_slug}") . '">' .
                esc_html__('Settings', 'mos-faqs') .
            '</a>',
            '<a href="https://mostak-shahid.github.io/plugins/mos-faqs.html" target="_blank">' .
                esc_html__('Docs', 'mos-faqs') .
            '</a>',
            '<a href="https://www.facebook.com/mospressbd" target="_blank">' .
                esc_html__('Community', 'mos-faqs') .
            '</a>',
        ];

        /**
         * Dynamic links injected from PRO plugin or remote MF
         * Example:
         * add_filter( 'mos_faqs_action_links_extra', function($links) {
         *     $links[] = '<a href="https://example.com/pro">Go Pro</a>';
         *     return $links;
         * });
         */
        $extra_links = apply_filters('mos_faqs_action_links_extra', []);

        return array_merge( $default_links, $extra_links, $links );
    }

    /**
     * Add body classes on plugin pages
     */
    public function mos_faqs_admin_body_class( $classes ) {
        if (Utils::mos_faqs_is_plugin_page()) {
            $classes .= ' ' . sanitize_html_class( $this->plugin_slug . '-settings-template' ) . ' ';
        }
        return $classes;
    }

    /**
     * Default options filter (still dynamic)
     */
    public function modify_mos_faqs_default_options( $opts ) {
        $defaults = [
            'inputs' => [
                'basic_inputs' => [
                    'text' => '',
                    'textarea' => '',
                    'radio' => 'radio-1',
                    'select' => 'select-2',
                    'number' => '10',
                    'range' => '100',
                    'color' => '#ff0000',
                    'checkbox' => 0,
                    'switch' => 1,
                    'date' => '',
                    'time' => '',
                    'datetime' => '',
                ],
                'array_inputs' => [
                    'checkbox' => ['checkbox-1', 'checkbox-3']
                ],
                'complex_inputs' => [
                    'multiselect' => [],
                    'multiselectposts' => [],
                    'multiselectpost' => [],
                    'media' => [],
                    'repeater' => [],
                    'sortableaccordion' => [],
                    'imageselector' => '10',
                    'colorpicker' => '#ffffff',
                    'background' => [
                        'color' => '#ffffff',
                        'image' => [
                            'id' => '9',
                            'url' => 'http://localhost:10003/wp-content/uploads/2026/04/people-surfing-coasts-varkala-near-trivandrum-scaled.jpg',
                        ],
                        'position' => "left center",
                        'size' => "cover",
                        'repeat' => "no-repeat",
                        'origin' => "border-box",
                        'clip' => "content-box",
                        'attachment' => "scroll"
                    ],
                ],

            ],
            'utilities' => [
                'tools' => [
                    'hide_plugin' => 0, // delete, uninstall, none
                    // 'self_defense' => false, // delete, uninstall, none
                    // 'delete_data_on' => 'none', // delete, uninstall, none
                ],
            ]
        ];
        return wp_parse_args( $opts, $defaults );
    }
    /**
     * Default options details filter (still dynamic)
     */
    public function modify_mos_faqs_default_options_details( $opts ) {
        $defaults = [
            'inputs' => [
                'basic_inputs' => [
                    'text' => [
                        'title' => __('Text Input', 'mos-faqs'),
                        'intro' => __('This is a intro for Text Input', 'mos-faqs'),
                        'hint' => __('This is a hints for Text Input', 'mos-faqs'),
                        'before' => __('This is a before text for Text Input', 'mos-faqs'),
                        'after' => __('This is a after text for Text Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'textarea' => [
                        'title' => __('Textarea Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'radio' => [
                        'title' => __('Radio Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'select' => [
                        'title' => __('Select Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'number' => [
                        'title' => __('Number Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'range' => [
                        'title' => __('Range Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'color' => [
                        'title' => __('Color Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'checkbox' => [
                        'title' => __('Checkbox Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'switch' => [
                        'title' => __('Switch Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'date' => [
                        'title' => __('Date Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'time' => [
                        'title' => __('Time Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                    'datetime' => [
                        'title' => __('Datetime Input', 'mos-faqs'),
                        'url' => '/settings/inputs/basic_inputs',
                    ],
                ],
                'array_inputs' => [
                    'checkbox' => [
                        'title' => __('Checkbox Input', 'mos-faqs'),
                        'url' => '/settings/inputs/array_inputs',
                    ],
                ],
                'complex_inputs' => [
                    'multiselect' => [
                        'title' => __('Multiselect Input', 'mos-faqs'),
                        'url' => '/settings/inputs/complex_inputs',
                    ],
                    'media' => [
                        'title' => __('Media Input', 'mos-faqs'),
                        'url' => '/settings/inputs/complex_inputs',
                    ],
                    'repeater' => [
                        'title' => __('Repeater Input', 'mos-faqs'),
                        'url' => '/settings/inputs/complex_inputs',
                    ],
                    'sortableaccordion' => [
                        'title' => __('Sortable Accordion Input', 'mos-faqs'),
                        'url' => '/settings/inputs/complex_inputs',
                    ],
                ],

            ],
            'utilities' => [
                'tools' => [
                    'hide_plugin' => [
                        'title' => __('Hide Plugin', 'mos-faqs'),
                        'intro' => __('Hide this plugin from plugin list.', 'mos-faqs'),
                        'url' => '/settings/utilities/tools',
                    ],
                    // 'self_defense' => false, // delete, uninstall, none
                    // 'delete_data_on' => 'none', // delete, uninstall, none
                ],
            ],
            'feedback' => [
                'title' => __('Feedback', 'mos-faqs'),
                'intro' => __('Share feedback, report issues, or suggest improvements.', 'mos-faqs'),
                'url' => '/feedback',

            ]
        ];
        return wp_parse_args( $opts, $defaults );
    }

    /**
     * Default options filter (still dynamic)
     */
    public function modify_mos_faqs_default_colors( $opts ) {
        $defaults = [
            ['name' => esc_html__('Black', 'mos-faqs'), 'color' => '#000000'],
            ['name' => esc_html__('Blue', 'mos-faqs'), 'color' => '#0073AA'],
            ['name' => esc_html__('Cyan', 'mos-faqs'), 'color' => '#00A0D2'],
            ['name' => esc_html__('Deep Blue', 'mos-faqs'), 'color' => '#005075'],
            ['name' => esc_html__('Deep Purple', 'mos-faqs'), 'color' => '#23036A'],
            ['name' => esc_html__('Gold', 'mos-faqs'), 'color' => '#FFB900'],
            ['name' => esc_html__('Gray', 'mos-faqs'), 'color' => '#888888'],
            ['name' => esc_html__('Green', 'mos-faqs'), 'color' => '#008000'],
            ['name' => esc_html__('Light Gray', 'mos-faqs'), 'color' => '#E6E6E6'],
            ['name' => esc_html__('Lime Green', 'mos-faqs'), 'color' => '#82C91E'],
            ['name' => esc_html__('Navy Blue', 'mos-faqs'), 'color' => '#001F3F'],
            ['name' => esc_html__('Orange', 'mos-faqs'), 'color' => '#FF6600'],
            ['name' => esc_html__('Pink', 'mos-faqs'), 'color' => '#FF4081'],
            ['name' => esc_html__('Purple', 'mos-faqs'), 'color' => '#800080'],
            ['name' => esc_html__('Red', 'mos-faqs'), 'color' => '#FF0000'],
            ['name' => esc_html__('Silver', 'mos-faqs'), 'color' => '#C0C0C0'],
            ['name' => esc_html__('White', 'mos-faqs'), 'color' => '#FFFFFF'],
            ['name' => esc_html__('Yellow', 'mos-faqs'), 'color' => '#FFFF00'],
        ];
        return wp_parse_args( $opts, $defaults );
    }

    /**
     * Default options filter (still dynamic)
     */
    public function modify_mos_faqs_default_gradients( $opts ) {
        $defaults = [
            ['name' => esc_html__('Blue to Purple', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #0064fa 0%, #800080 100%)'],
            ['name' => esc_html__('Pink to Orange', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #ff4081 0%, #ff6600 100%)'],
            ['name' => esc_html__('Cyan to Blue', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #00a0d2 0%, #0073aa 100%)'],
            ['name' => esc_html__('Lime Green to Green', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #82c91e 0%, #008000 100%)'],
            ['name' => esc_html__('Gold to Orange', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #ffb900 0%, #ff6600 100%)'],
            ['name' => esc_html__('Red to Deep Purple', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #ff0000 0%, #23036a 100%)'],
            ['name' => esc_html__('Yellow to Lime Green', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #ffff00 0%, #82c91e 100%)'],
            ['name' => esc_html__('Silver to Gray', 'mos-faqs'), 'gradient' => 'linear-gradient(135deg, #c0c0c0 0%, #888888 100%)'],
	    ];
        return wp_parse_args( $opts, $defaults );
    }

    /**
     * Default options filter (still dynamic)
     */
    public function modify_mos_faqs_default_tables( $opts ) {
        $defaults = [
            ['mos_faqs_logs'],
	    ];
        return wp_parse_args( $opts, $defaults );
    }
}