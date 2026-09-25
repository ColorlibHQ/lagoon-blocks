<?php
/**
 * The Lagoon demo: everything colorlibhub.com/lagoon-blocks/ shows that
 * the theme itself does not build.
 *
 * The theme's own activation builds the five starter pages and the menu
 * (inc/front-page-setup.php). This adds what a real forwarder's site would
 * have on top: the site title and tagline, an author for the byline, six blog
 * posts with categories, tags, featured photographs and a comment, and it
 * removes WordPress's "Hello world!" and "Sample Page".
 *
 * Run it with the theme active, from WP-CLI, as the user PHP runs as:
 *
 *     sudo -u www-data wp --path=/var/www/colorlibhub.com/public \
 *       --url=https://colorlibhub.com/lagoon-blocks/ \
 *       eval "require '/path/to/demo/import.php';"
 *
 * `wp eval` + `require`, not `wp eval-file`: eval-file runs the file inside a
 * function, where a top-level variable is not a global. Everything below lives
 * in functions anyway, so either works, but require is the tested path.
 *
 * Safe to run twice. Posts are found by slug with get_posts() — never
 * get_page_by_path(), which also matches attachments — and a photograph is
 * uploaded only once, found again by the `_lagoon_demo_file` meta it is
 * given. The photographs sit in media/ beside this file and are sideloaded from there;
 * none of them ships in the theme zip.
 *
 * The Playground blueprint (.dev/blueprint.json) runs this same file.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

if ( ! function_exists( 'lagoon_demo_log' ) ) {

	/**
	 * Print a line, through WP-CLI when there is one.
	 *
	 * @param string $line Message.
	 */
	function lagoon_demo_log( $line ) {
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::log( $line );
		} else {
			echo esc_html( $line ) . "\n";
		}
	}

	/**
	 * The posts. Plain lines: `## ` is a heading, `> words — who` a quote.
	 *
	 * @return array[]
	 */
	function lagoon_demo_posts() {
		return array(
			array(
				'slug'     => 'christmas-cut-offs-for-chilled-freight',
				'title'    => 'Christmas cut-off dates for chilled freight',
				'category' => 'Planning',
				'tags'     => array( 'road freight', 'peak season' ),
				'image'    => 'post-fog-trucks.jpg',
				'alt'      => 'Two articulated trucks with curtain-sided trailers on an empty highway in morning fog, two more further back',
				'days'     => 3,
				'excerpt'  => 'The last collection days for chilled and frozen loads before the holidays, and why the ferries decide them rather than we do.',
				'body'     => array(
					'Every December the same question arrives in the same week: when is the last day we can collect a chilled load and still have it on a supermarket shelf before Christmas? This year the answer is 18 December for Spain, Italy and Greece, and 22 December for France, Belgium, the Netherlands and Germany.',
					'## Why the ferries set the dates',
					'Our trucks run to a timetable, but the Channel and Mediterranean sailings do not add capacity for the holidays, and the freight decks fill a week before they empty. A load that misses its booked sailing waits for the next one with space, and on a chilled run a day in a queue is a day off the product\'s shelf life.',
					'> We book our December sailings in October. By the time a client asks about Christmas, the deck space is already ours. — Nina Holloway, operations desk',
					'## What to do now',
					'Tell your planner your December volumes as early as you can, even as an estimate. We would rather hold space we give back than turn a load away, and the price for a booked slot does not change if the numbers do.',
				),
				'comment'  => array( 'Paul Garner', 'Thanks for putting the dates up this early. Our buyers have them pinned above the desk already.' ),
			),
			array(
				'slug'     => 'what-goods-in-checks-on-a-chilled-pallet',
				'title'    => 'What our goods-in team checks on every chilled pallet',
				'category' => 'Warehousing',
				'tags'     => array( 'cold store', 'quality' ),
				'image'    => 'post-warehouse-team.jpg',
				'alt'      => 'Two warehouse workers in beige and brown overalls carrying cardboard boxes along an aisle of orange pallet racking',
				'days'     => 8,
				'excerpt'  => 'Four minutes at the dock door: temperature, paperwork, labels and the wrap. Why a pallet is never put away before all four are signed off.',
				'body'     => array(
					'A pallet arriving at our cold store spends about four minutes at the dock door before it goes anywhere near a rack. In that time the goods-in team checks four things, in the same order every time.',
					'## Temperature first',
					'A probe reading from the product itself, not the air in the trailer, and the trailer\'s own temperature record for the journey. A reading outside the agreed range stops the pallet on the dock and the client hears from us before it is unloaded any further.',
					'## Paperwork, labels, wrap',
					'The delivery note is checked against the booking, every case label is scanned, and the stretch wrap is inspected for tears. A torn wrap on a frozen pallet lets in warm air at every door it passes, so it is re-wrapped before it goes into the freezer.',
					'Only then does the pallet get a location, and the photograph of it on the dock goes into the client\'s portal the same minute.',
				),
			),
			array(
				'slug'     => 'export-paperwork-checklist',
				'title'    => 'The export paperwork checklist we send every new client',
				'category' => 'Customs',
				'tags'     => array( 'customs', 'exports' ),
				'image'    => 'post-clipboard.jpg',
				'alt'      => 'A warehouse clerk in a cap, glasses and a brown gilet writing on a clipboard in front of a white brick wall',
				'days'     => 14,
				'excerpt'  => 'Commercial invoice, packing list, commodity codes and the certificates food and plants need. What we ask for, and why we ask for it early.',
				'body'     => array(
					'Most loads held at a border are held for paperwork, not for anything wrong with the goods. So before a new client\'s first shipment we send the same one-page checklist, and our customs team goes through it with them on the phone.',
					'## The basics for every export',
					'A commercial invoice with the value, currency and terms of sale; a packing list that matches it case for case; the commodity code for every line; and the exporter\'s registration number. We prepare the export declaration from those.',
					'## What food, flowers and medicines add',
					'Products of animal origin need a health certificate signed by a vet, plants and cut flowers a phytosanitary certificate, and some medicines an export licence. Each has its own lead time, which is why we ask for them a week before collection rather than the day before.',
					'> The checklist is dull. That is the point: a dull border crossing is the only kind we want. — our customs team',
				),
			),
			array(
				'slug'     => 'italy-runs-now-cross-the-alps-by-rail',
				'title'    => 'Why our Italy runs now cross the Alps by rail',
				'category' => 'Sustainability',
				'tags'     => array( 'rail', 'intermodal' ),
				'image'    => 'post-rail-yard.jpg',
				'alt'      => 'Rows of rust-brown hopper wagons and tank cars in a freight yard under a hazy golden sky',
				'days'     => 21,
				'excerpt'  => 'Our refrigerated trailers ride the train through the Alps, and our trucks meet them at both ends. Lower emissions, the same transit time.',
				'body'     => array(
					'Since the spring, most of our full loads to northern Italy have crossed the Alps on a train. The trailer is lifted onto a rail wagon at the terminal, travels unaccompanied with its refrigeration unit running, and is collected by one of our drivers on the other side.',
					'## What changes for the load',
					'Very little. The transit time is the same as by road, because the train does not stop for drivers\' rest breaks, and the fridge unit reports its temperature to our desk throughout.',
					'## What changes for the emissions',
					'The rail leg cuts the carbon dioxide of the run by around two thirds, and we can show each client the figures for their own loads. It also takes our drivers off the mountain passes in winter, which they have not complained about.',
				),
			),
			array(
				'slug'     => 'forty-florists-before-nine',
				'title'    => 'Forty florists before nine: a morning on the flower run',
				'category' => 'Case studies',
				'tags'     => array( 'flowers', 'distribution' ),
				'image'    => 'post-delivery.jpg',
				'alt'      => 'A driver in a white polo shirt and black cap checking a clipboard beside a parcel on a sunlit suburban street',
				'days'     => 29,
				'excerpt'  => 'From the auction floor at dawn to forty shop doors by nine, in vans kept at five degrees. How the busiest flower week of the year runs.',
				'body'     => array(
					'The week before Mother\'s Day, our flower run starts at half past three in the morning at the auction, where a wholesale florist\'s buyers have already bought the day\'s stock. By five it is sorted into forty shop orders in our chilled cross-dock.',
					'## Five degrees, all the way',
					'Cut flowers last longest at around five degrees, and suffer most from being warmed and cooled again. So the orders stay in the cross-dock until the vans are loaded, and the vans are chilled before the first box goes in.',
					'## The last door by nine',
					'Six vans cover the forty shops, each on a route planned the evening before. Every shop gets a text when its van is two stops away, and the last delivery lands before the shops open at nine.',
				),
				'comment'  => array( 'Marcus Bello', 'Worth saying: when a ferry was cancelled that week, the flowers still arrived. We only found out afterwards.' ),
			),
			array(
				'slug'     => 'peak-season-in-the-cold-store',
				'title'    => 'Peak season in the cold store: how we plan for December',
				'category' => 'Warehousing',
				'tags'     => array( 'cold store', 'peak season' ),
				'image'    => 'post-warehouse-aisle.jpg',
				'alt'      => 'A long warehouse aisle between orange racking stacked with boxes, three workers moving stock with a pallet truck',
				'days'     => 36,
				'excerpt'  => 'Twelve thousand pallet spaces, three times the usual orders and no extra walls. The planning that starts in September.',
				'body'     => array(
					'Our cold store holds twelve thousand pallets, and in December it handles three times its usual orders without getting any bigger. The work that makes that possible starts in September.',
					'## Move the slow stock back',
					'Stock that sells slowly moves to the high racks at the back of the store, and the fast lines for the season take the ground-level locations nearest the dock doors. It adds a night of work in October and saves hours every day in December.',
					'## People, not just space',
					'We train our seasonal team in October, not the week they start, and every new starter works beside someone who has done a December with us before. The busiest week is not the week to learn where the freezer door is.',
				),
			),
		);
	}

	/**
	 * Turn the plain lines into block markup.
	 *
	 * @param string[] $lines Paragraphs, `## ` headings and `> ` quotes.
	 * @return string
	 */
	function lagoon_demo_blocks( $lines ) {
		$out = array();
		foreach ( $lines as $line ) {
			if ( 0 === strpos( $line, '## ' ) ) {
				$out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $line, 3 ) ) . "</h2>\n<!-- /wp:heading -->";
			} elseif ( 0 === strpos( $line, '> ' ) ) {
				list( $words, $who ) = array_map( 'trim', explode( '—', substr( $line, 2 ) ) );
				$out[]               = "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . esc_html( $words ) . "</p>\n<!-- /wp:paragraph --><cite>" . esc_html( $who ) . "</cite></blockquote>\n<!-- /wp:quote -->";
			} else {
				$out[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $line ) . "</p>\n<!-- /wp:paragraph -->";
			}
		}
		return implode( "\n\n", $out );
	}

	/**
	 * The ID of a post of this type with this slug, in any status, or 0.
	 *
	 * @param string $slug Slug.
	 * @param string $type Post type.
	 * @return int
	 */
	function lagoon_demo_find( $slug, $type ) {
		$ids = get_posts(
			array(
				'name'             => $slug,
				'post_type'        => $type,
				'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * An attachment for one of the photographs next to this file, uploaded once.
	 *
	 * @param string $file    File name in this directory.
	 * @param int    $post_id Post to attach a new upload to.
	 * @param string $title   Attachment title.
	 * @param string $alt     Alt text.
	 * @return int Attachment ID, or 0.
	 */
	function lagoon_demo_media( $file, $post_id, $title, $alt ) {
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'meta_key'       => '_lagoon_demo_file', // phpcs:ignore WordPress.DB.SlowDBQuery -- a one-off import.
				'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $found ) {
			update_post_meta( $found[0], '_wp_attachment_image_alt', $alt );
			return (int) $found[0];
		}

		$source = __DIR__ . '/media/' . $file;
		if ( ! is_readable( $source ) ) {
			lagoon_demo_log( "  missing photograph: $file" );
			return 0;
		}

		// media_handle_sideload() moves the file it is given, so hand it a copy.
		$tmp = wp_tempnam( $file );
		copy( $source, $tmp );
		$id = media_handle_sideload(
			array(
				'name'     => $file,
				'tmp_name' => $tmp,
			),
			$post_id,
			$title
		);
		if ( is_wp_error( $id ) ) {
			lagoon_demo_log( '  upload failed: ' . $file . ' — ' . $id->get_error_message() );
			if ( file_exists( $tmp ) ) {
				wp_delete_file( $tmp );
			}
			return 0;
		}

		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		update_post_meta( $id, '_lagoon_demo_file', $file );
		return (int) $id;
	}

	/**
	 * A category by name, created when missing.
	 *
	 * @param string $name Category name.
	 * @return int Term ID, or 0.
	 */
	function lagoon_demo_category( $name ) {
		$term = term_exists( $name, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'category' );
		}
		return is_array( $term ) ? (int) $term['term_id'] : 0;
	}

	/**
	 * The demo's author, created once and found again by login.
	 *
	 * @return int User ID.
	 */
	function lagoon_demo_author() {
		$user = get_user_by( 'login', 'lagoon-nina' );
		if ( $user ) {
			return (int) $user->ID;
		}
		$id = wp_insert_user(
			wp_slash(
				array(
					'user_login'   => 'lagoon-nina',
					'user_pass'    => wp_generate_password( 32 ),
					'user_email'   => 'lagoon-demo-author@yourdomain.com',
					'display_name' => 'Nina Holloway',
					'first_name'   => 'Nina',
					'last_name'    => 'Holloway',
					'nickname'     => 'Nina Holloway',
					'description'  => 'Nina has planned chilled freight at Lagoon Logistics for twelve years and runs the operations desk.',
					'role'         => 'author',
				)
			)
		);
		if ( is_wp_error( $id ) ) {
			lagoon_demo_log( 'author failed: ' . $id->get_error_message() . ' — using the first administrator' );
			$admins = get_users(
				array(
					'role'    => 'administrator',
					'number'  => 1,
					'orderby' => 'ID',
					'fields'  => 'ids',
				)
			);
			return $admins ? (int) $admins[0] : 1;
		}
		// On a multisite, the user must belong to this site to be listed.
		if ( is_multisite() ) {
			add_user_to_blog( get_current_blog_id(), $id, 'author' );
		}
		lagoon_demo_log( 'created author Nina Holloway' );
		return (int) $id;
	}

	/**
	 * Run the import.
	 */
	function lagoon_demo_import() {
		if ( ! function_exists( 'lagoon_create_front_page' ) ) {
			lagoon_demo_log( 'Lagoon is not the active theme on ' . home_url( '/' ) . ' — activate it first. Nothing imported.' );
			return;
		}

		// Site identity. The header prints the site title beside the logo mark.
		update_option( 'blogname', 'Lagoon Logistics' );
		update_option( 'blogdescription', 'Chilled and frozen freight by road, sea and air' );

		// The starter pages and menu are the theme's own job. Its function is
		// one-shot and checks every slug, so calling it again only fills in what
		// activation did not get to (for example when it ran before patterns
		// were registered).
		lagoon_create_front_page();
		lagoon_demo_log( 'starter pages: ' . get_option( LAGOON_SETUP_FLAG ) );

		// WordPress's own sample content.
		foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
			$id = lagoon_demo_find( $sample[0], $sample[1] );
			if ( $id ) {
				wp_delete_post( $id, true );
				lagoon_demo_log( "removed {$sample[1]} {$sample[0]}" );
			}
		}

		// The single post prints an author box, so the posts get an author of
		// their own. Created, never borrowed: renaming user 1 would
		// rename whoever that is — on colorlibhub, the network's super admin.
		$author = lagoon_demo_author();

		// Activation from WP-CLI runs with no user, so the starter pages are
		// saved with author 0. Give them the same author as the posts — in the
		// table, not through wp_update_post(): that re-saves the content through
		// kses, which strips the contact page's map <iframe> when there is no user.
		global $wpdb;
		foreach ( array_keys( lagoon_starter_pages() ) as $slug ) {
			$page = lagoon_demo_find( $slug, 'page' );
			if ( $page && ! (int) get_post_field( 'post_author', $page ) ) {
				$wpdb->update( $wpdb->posts, array( 'post_author' => $author ), array( 'ID' => $page ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $page );
			}
		}

		foreach ( lagoon_demo_posts() as $post ) {
			$id = lagoon_demo_find( $post['slug'], 'post' );

			if ( ! $id ) {
				$id = wp_insert_post(
					wp_slash(
						array(
							'post_title'    => $post['title'],
							'post_name'     => $post['slug'],
							'post_excerpt'  => $post['excerpt'],
							'post_content'  => lagoon_demo_blocks( $post['body'] ),
							'post_status'   => 'publish',
							'post_author'   => $author,
							'post_date'     => wp_date( 'Y-m-d H:i:s', time() - $post['days'] * DAY_IN_SECONDS ),
							'post_category' => array( lagoon_demo_category( $post['category'] ) ),
							'tags_input'    => $post['tags'],
						)
					),
					true
				);
				if ( is_wp_error( $id ) ) {
					lagoon_demo_log( 'post failed: ' . $post['slug'] . ' — ' . $id->get_error_message() );
					continue;
				}
				lagoon_demo_log( 'created post ' . $post['slug'] );
			} else {
				lagoon_demo_log( 'kept post ' . $post['slug'] );
			}

			if ( ! has_post_thumbnail( $id ) ) {
				$media = lagoon_demo_media( $post['image'], $id, $post['title'], $post['alt'] );
				if ( $media ) {
					set_post_thumbnail( $id, $media );
				}
			}

			if ( ! empty( $post['comment'] ) ) {
				list( $who, $words ) = $post['comment'];
				$has                 = get_comments(
					array(
						'post_id'      => $id,
						'search'       => $words,
						'count'        => true,
					)
				);
				if ( ! $has ) {
					wp_insert_comment(
						wp_slash(
							array(
								'comment_post_ID'  => $id,
								'comment_author'   => $who,
								'comment_content'  => $words,
								'comment_approved' => 1,
								'comment_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $post['days'] - 1 ) * DAY_IN_SECONDS ),
							)
						)
					);
				}
			}
		}

		$count = wp_count_posts( 'post' );
		lagoon_demo_log( sprintf( 'done: %d published posts, %d pages', $count->publish, wp_count_posts( 'page' )->publish ) );
	}
}

lagoon_demo_import();
