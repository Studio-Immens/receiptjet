<?php
defined( 'ABSPATH' ) || exit;

class ReceiptJet_Printer {

    private static $instance = null;
    const POST_TYPE = 'receiptjet_printer';

    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
        add_action( 'add_meta_boxes_' . self::POST_TYPE, array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_meta' ), 10, 2 );
        add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'columns' ) );
        add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'column_data' ), 10, 2 );
    }

    public function register_post_type() {
        register_post_type( self::POST_TYPE, array(
            'labels'          => array(
                'name'               => __( 'Printers', 'receiptjet' ),
                'singular_name'      => __( 'Printer', 'receiptjet' ),
                'add_new'            => __( 'Add Printer', 'receiptjet' ),
                'add_new_item'       => __( 'Add New Printer', 'receiptjet' ),
                'edit_item'          => __( 'Edit Printer', 'receiptjet' ),
                'view_item'          => __( 'View Printer', 'receiptjet' ),
                'search_items'       => __( 'Search Printers', 'receiptjet' ),
                'not_found'          => __( 'No printers found.', 'receiptjet' ),
                'not_found_in_trash' => __( 'No printers found in trash.', 'receiptjet' ),
                'menu_name'          => __( 'Printers', 'receiptjet' ),
            ),
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => 'woocommerce',
            'supports'        => array( 'title' ),
            'capability_type' => 'shop_order',
            'map_meta_cap'    => true,
            'show_in_rest'    => false,
        ) );
    }

    public function add_meta_boxes() {
        add_meta_box(
            'receiptjet_printer_settings',
            __( 'Printer Settings', 'receiptjet' ),
            array( $this, 'render_settings_metabox' ),
            self::POST_TYPE,
            'normal',
            'high'
        );
        add_meta_box(
            'receiptjet_printer_users',
            __( 'Assigned Users', 'receiptjet' ),
            array( $this, 'render_users_metabox' ),
            self::POST_TYPE,
            'side',
            'default'
        );
    }

    public function render_settings_metabox( $post ) {
        wp_nonce_field( 'receiptjet_printer_save', 'receiptjet_printer_nonce' );

        $connection = get_post_meta( $post->ID, '_receiptjet_connection', true ) ?: 'browser';
        $paper      = get_post_meta( $post->ID, '_receiptjet_paper_width', true ) ?: '80mm';
        $auto_print = get_post_meta( $post->ID, '_receiptjet_auto_print', true ) ?: 'no';
        $copies     = get_post_meta( $post->ID, '_receiptjet_copies', true ) ?: 1;
        ?>
        <table class="form-table">
            <tr>
                <th scope="row"><?php esc_html_e( 'Connection Type', 'receiptjet' ); ?></th>
                <td>
                    <select name="receiptjet_connection" id="receiptjet_connection">
                        <option value="browser" <?php selected( $connection, 'browser' ); ?>>
                            <?php esc_html_e( 'Browser (opens print dialog)', 'receiptjet' ); ?>
                        </option>
                    </select>
                    <p class="description"><?php esc_html_e( 'Additional connection types (Network ESC/POS, USB) available in the PRO version.', 'receiptjet' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e( 'Paper Width', 'receiptjet' ); ?></th>
                <td>
                    <select name="receiptjet_paper_width">
                        <option value="80mm" <?php selected( $paper, '80mm' ); ?>>80mm</option>
                        <option value="58mm" <?php selected( $paper, '58mm' ); ?>>58mm</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e( 'Auto Print', 'receiptjet' ); ?></th>
                <td>
                    <label>
                        <input type="checkbox" name="receiptjet_auto_print" value="yes" <?php checked( $auto_print, 'yes' ); ?>>
                        <?php esc_html_e( 'Print automatically when job arrives (no confirmation dialog)', 'receiptjet' ); ?>
                    </label>
                    <p class="description"><?php esc_html_e( 'Browser will open print dialog automatically. Works only when the staff user is logged in.', 'receiptjet' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e( 'Copies', 'receiptjet' ); ?></th>
                <td>
                    <input type="number" name="receiptjet_copies" value="<?php echo esc_attr( $copies ); ?>" min="1" max="10" step="1" class="small-text">
                </td>
            </tr>
        </table>
        <?php
    }

    public function render_users_metabox( $post ) {
        $assigned = get_post_meta( $post->ID, '_receiptjet_assigned_users', true ) ?: array();
        if ( !is_array( $assigned ) ) {
            $assigned = array();
        }

        $users = get_users( array(
            'role__in' => array( 'administrator', 'shop_manager' ),
            'fields'   => array( 'ID', 'display_name' ),
        ) );

        ?>
        <p><?php esc_html_e( 'Select users who will receive print jobs from this printer:', 'receiptjet' ); ?></p>
        <div style="max-height:200px;overflow-y:auto;">
            <?php foreach ( $users as $user ) : ?>
                <label style="display:block;margin:4px 0;">
                    <input type="checkbox" name="receiptjet_assigned_users[]" value="<?php echo esc_attr( $user->ID ); ?>" <?php checked( in_array( $user->ID, $assigned ) ); ?>>
                    <?php echo esc_html( $user->display_name ); ?>
                </label>
            <?php endforeach; ?>
        </div>
        <?php
    }

    public function save_meta( $post_id, $post ) {
        if ( !isset( $_POST['receiptjet_printer_nonce'] ) || !wp_verify_nonce( wp_unslash( $_POST['receiptjet_printer_nonce'] ), 'receiptjet_printer_save' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Difesa in profondità: WordPress verifica già edit_post sul CPT, ma il
        // controllo esplicito evita scritture se il CPT venisse reso pubblico o
        // registrato con capability diverse in futuro.
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Valori a whitelist: il select accetta solo 58mm/80mm, ma il meta era
        // salvato con qualunque stringa inviata via POST.
        $paper = isset( $_POST['receiptjet_paper_width'] ) ? sanitize_text_field( wp_unslash( $_POST['receiptjet_paper_width'] ) ) : '80mm';
        if ( ! in_array( $paper, array( '58mm', '80mm' ), true ) ) {
            $paper = '80mm';
        }

        $connection = isset( $_POST['receiptjet_connection'] ) ? sanitize_text_field( wp_unslash( $_POST['receiptjet_connection'] ) ) : 'browser';
        if ( ! in_array( $connection, array( 'browser' ), true ) ) {
            $connection = 'browser';
        }

        $copies = isset( $_POST['receiptjet_copies'] ) ? absint( $_POST['receiptjet_copies'] ) : 1;
        $copies = max( 1, min( 10, $copies ) );

        update_post_meta( $post_id, '_receiptjet_connection', $connection );
        update_post_meta( $post_id, '_receiptjet_paper_width', $paper );
        update_post_meta( $post_id, '_receiptjet_auto_print', isset( $_POST['receiptjet_auto_print'] ) ? 'yes' : 'no' );
        update_post_meta( $post_id, '_receiptjet_copies', $copies );

        $users = isset( $_POST['receiptjet_assigned_users'] ) ? array_map( 'absint', (array) $_POST['receiptjet_assigned_users'] ) : array();
        update_post_meta( $post_id, '_receiptjet_assigned_users', $users );
    }

    public function columns( $columns ) {
        $cols = array();
        foreach ( $columns as $k => $v ) {
            $cols[ $k ] = $v;
            if ( 'title' === $k ) {
                $cols['connection'] = __( 'Connection', 'receiptjet' );
                $cols['paper']      = __( 'Paper', 'receiptjet' );
                $cols['users']      = __( 'Users', 'receiptjet' );
            }
        }
        return $cols;
    }

    public function column_data( $column, $post_id ) {
        if ( 'connection' === $column ) {
            $c = get_post_meta( $post_id, '_receiptjet_connection', true );
            echo esc_html( $c ?: 'browser' );
        }
        if ( 'paper' === $column ) {
            echo esc_html( get_post_meta( $post_id, '_receiptjet_paper_width', true ) ?: '80mm' );
        }
        if ( 'users' === $column ) {
            $users = get_post_meta( $post_id, '_receiptjet_assigned_users', true ) ?: array();
            echo count( $users ) ? esc_html( count( $users ) . ' ' . __( 'users', 'receiptjet' ) ) : '—';
        }
    }

    public static function get_all_printers() {
        return get_posts( array(
            'post_type'      => self::POST_TYPE,
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ) );
    }

    public static function get_users_for_printer( $printer_id ) {
        $users = get_post_meta( $printer_id, '_receiptjet_assigned_users', true );
        return is_array( $users ) ? $users : array();
    }
}
