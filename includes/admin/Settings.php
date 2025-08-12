<?php
if ( ! class_exists( 'BPLSettings' ) ) {
	class BPLSettings {
		public function __construct() {
			add_action( 'wp_ajax_bPlSettingsOptions', [ $this, 'bPlSettingsOptions' ] );
			add_action( 'wp_ajax_getDynamicData', [ $this, 'getDynamicData' ] );
			add_action( 'admin_enqueue_scripts', [ $this, 'adminEnqueueScripts' ] );
		}

		public function adminEnqueueScripts( $hook ) {
			wp_enqueue_media();
			wp_enqueue_editor();
		}

		public function bPlSettingsOptions() {
			$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';

			$key = isset( $_POST['id'] ) ? sanitize_key( wp_unslash( $_POST['id'] ) ) : '';

			if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
				wp_send_json_error( esc_html__( 'Invalid Request', 'bplvf' ) );
			}

			$json_raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : null;
			$js_data  = json_decode( wp_kses_stripslashes( sanitize_text_field( $json_raw ) ), true );

			$db_data = get_option( $key, [] );

			if ( ! $js_data && $db_data ) {
				wp_send_json_success( $db_data );
			}

			if ( $js_data ) {
				update_option( $key, $js_data );
			}

			wp_send_json_success( $js_data );
		}

		public function getDynamicData() {
			$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';

			if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
				wp_send_json_error( esc_html__( 'Invalid Request', 'bplvf' ) );
			}

			$dataType = isset( $_POST['dataType'] ) ? sanitize_text_field( wp_unslash( $_POST['dataType'] ) ) : 'posts';

			$postsList = array_map(
				function ( $post ) {
					return [
						'value' => absint( $post->ID ),
						'label' => esc_html( $post->post_title ),
						'url'   => esc_url_raw( $post->guid ),
					];
				},
				get_posts( [
					'post_type'      => 'pages' === $dataType ? 'page' : 'post',
					'orderby'        => 'name',
					'posts_per_page' => -1,
					'post_status'    => 'publish',
				] )
			);

			$categories = array_values(
				array_map(
					function ( $cat ) {
						return [
							'value' => absint( $cat->term_id ),
							'label' => esc_html( $cat->name ),
						];
					},
					get_categories( [
						'orderby' => 'name',
						'order'   => 'DESC',
					] )
				)
			);

			$editable_roles = get_editable_roles();
			$roles          = array_map(
				function ( $key, $value ) {
					return [
						'label' => esc_html( $value['name'] ),
						'value' => sanitize_key( $key ),
					];
				},
				array_keys( $editable_roles ),
				$editable_roles
			);

			$users = array_map(
				function ( $user ) {
					return [
						'label' => esc_html( $user->display_name ),
						'value' => absint( $user->ID ),
					];
				},
				get_users()
			);

			$post_type_objects = get_post_types( [ 'public' => true ], 'object' );
			$post_type         = [];
			foreach ( $post_type_objects as $key => $object ) {
				if ( 'attachment' !== $key ) {
					$post_type[] = [
						'label' => esc_html( $object->label ),
						'value' => sanitize_key( $object->name ),
					];
				}
			}

			$menus = array_map(
				function ( $menu ) {
					return [
						'label' => esc_html( $menu->name ),
						'value' => sanitize_title( $menu->slug ),
					];
				},
				wp_get_nav_menus()
			);

			$data = [];

			switch ( $dataType ) {
				case 'pages':
					$data = $postsList;
					break;
				case 'categories':
					$data = $categories;
					break;
				case 'roles':
					$data = $roles;
					break;
				case 'users':
					$data = $users;
					break;
				case 'postTypes':
					$data = $post_type;
					break;
				case 'menus':
					$data = $menus;
					break;
				case 'taxonomies':
					$data = [];
					break;
				default:
					$data = $postsList;
					break;
			}

			wp_send_json_success( $data );
		}
	}

	new BPLSettings();
}
