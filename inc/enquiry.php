<?php
/**
 * The theme's own forms: freight quote request, shipment question, contact
 * and newsletter.
 *
 * A freight forwarder's site exists to bring in quote requests, so Lagoon
 * ships the forms rather than requiring a plugin for the one thing a visitor
 * came to do. One shortcode draws all four:
 *
 *     [lagoon_form type="quote" button="Request a quote"]
 *     [lagoon_form type="shipment"]
 *     [lagoon_form type="contact"]
 *     [lagoon_form type="newsletter"]
 *
 * A quote request is a request: nothing here prices, books or confirms a
 * shipment, and the shipment form is a question to a person, not a tracking
 * lookup — the theme has no carrier data and never pretends to.
 *
 * It is a **shortcode**, not inline PHP in a pattern. That is not a style
 * preference: inc/front-page-setup.php expands patterns into real post content
 * so the copy stays editable, and PHP inside stored post content never runs.
 * A pattern that rendered the form inline would freeze whatever it produced at
 * activation into the page forever.
 *
 * A theme must not create database tables or register a post type, so Lagoon
 * stores nothing. It validates, then hands the submission to whoever wants it:
 *
 *   - `lagoon_form_handlers` — return true from any handler to say the
 *     submission has been dealt with, and the built-in email is skipped. This
 *     is where a CRM, a transport management system or a webhook hooks in,
 *     and where a demo site swallows mail.
 *   - `lagoon_form_email_to` / `_subject` / `_body` — adjust the email the
 *     theme sends when nothing else claims the submission.
 *   - `lagoon_form_fields` — add, remove or relabel fields, per form type.
 *   - `lagoon_quote_services` — the services offered in the quote form.
 *
 * The forms work with JavaScript off: each is a plain POST to the same URL,
 * answered with a redirect carrying the result.
 *
 * @package Lagoon
 */

defined( 'ABSPATH' ) || exit;

const LAGOON_FORM_ACTION = 'lagoon_form';

/**
 * The form types and their fields.
 *
 * @param string $type quote, shipment, contact or newsletter.
 * @return array<string, array<string, mixed>>
 */
function lagoon_form_fields( $type ) {
	$name  = array(
		'label'        => __( 'Your name', 'lagoon' ),
		'type'         => 'text',
		'autocomplete' => 'name',
		'required'     => true,
	);
	$email = array(
		'label'        => __( 'Email address', 'lagoon' ),
		'type'         => 'email',
		'autocomplete' => 'email',
		'required'     => true,
	);

	$sets = array(
		'quote'      => array(
			'service'     => array(
				'label'    => __( 'Service', 'lagoon' ),
				'type'     => 'select',
				'required' => true,
				'options'  => lagoon_quote_services(),
			),
			'origin'      => array(
				'label'    => __( 'Collect from (town, country)', 'lagoon' ),
				'type'     => 'text',
				'required' => true,
			),
			'destination' => array(
				'label'    => __( 'Deliver to (town, country)', 'lagoon' ),
				'type'     => 'text',
				'required' => true,
			),
			'ready'       => array(
				'label'    => __( 'Ready to collect on', 'lagoon' ),
				'type'     => 'date',
				'required' => false,
				'min'      => current_time( 'Y-m-d' ),
			),
			'weight'      => array(
				'label'    => __( 'Weight and volume', 'lagoon' ),
				'type'     => 'text',
				'required' => true,
				'hint'     => __( 'e.g. 12 pallets, 8,400 kg', 'lagoon' ),
			),
			'phone'       => array(
				'label'        => __( 'Phone number', 'lagoon' ),
				'type'         => 'tel',
				'autocomplete' => 'tel',
				'required'     => false,
			),
			'name'        => $name,
			'company'     => array(
				'label'        => __( 'Company', 'lagoon' ),
				'type'         => 'text',
				'autocomplete' => 'organization',
				'required'     => false,
			),
			'email'       => $email,
			'cargo'       => array(
				'label'    => __( 'Cargo description: the goods, how they are packed, the temperature they need', 'lagoon' ),
				'type'     => 'textarea',
				'required' => true,
			),
		),
		'shipment'   => array(
			'name'      => $name,
			'email'     => $email,
			'reference' => array(
				'label'    => __( 'Booking or shipment reference', 'lagoon' ),
				'type'     => 'text',
				'required' => false,
			),
			'question'  => array(
				'label'    => __( 'Your question', 'lagoon' ),
				'type'     => 'textarea',
				'required' => true,
			),
		),
		'contact'    => array(
			'message' => array(
				'label'    => __( 'Message', 'lagoon' ),
				'type'     => 'textarea',
				'required' => true,
			),
			'name'    => $name,
			'email'   => $email,
			'subject' => array(
				'label'    => __( 'Subject', 'lagoon' ),
				'type'     => 'text',
				'required' => false,
			),
		),
		'newsletter' => array(
			'email' => $email,
		),
	);

	$fields = isset( $sets[ $type ] ) ? $sets[ $type ] : array();

	/**
	 * Filters the fields of one of the theme's forms.
	 *
	 * @param array  $fields Field definitions keyed by name.
	 * @param string $type   quote, shipment, contact or newsletter.
	 */
	return apply_filters( 'lagoon_form_fields', $fields, $type );
}

/**
 * The services a quote can be for: the first choice in the quote form.
 *
 * @return string[]
 */
function lagoon_quote_services() {
	/**
	 * Filters the services offered in the quote form's first field.
	 *
	 * @param string[] $services Service names, in the order shown.
	 */
	return apply_filters(
		'lagoon_quote_services',
		array(
			__( 'Road freight: full load', 'lagoon' ),
			__( 'Road freight: part load', 'lagoon' ),
			__( 'Sea freight: full container', 'lagoon' ),
			__( 'Sea freight: shared container', 'lagoon' ),
			__( 'Air freight', 'lagoon' ),
			__( 'Cold-store warehousing', 'lagoon' ),
			__( 'Rail and intermodal', 'lagoon' ),
			__( 'Customs clearance only', 'lagoon' ),
			__( 'Not sure yet', 'lagoon' ),
		)
	);
}

/**
 * The known form types.
 *
 * @return string[]
 */
function lagoon_form_types() {
	return array( 'quote', 'shipment', 'contact', 'newsletter' );
}

/**
 * Render one field, label included.
 *
 * Every field has a real <label for>. The split and inline layouts hide it
 * visually and show the same words as the placeholder, as the template's
 * contact and newsletter forms do — the label is still what a screen reader
 * announces. The grid and stacked layouts show it above the field, as the
 * template's quote card does.
 *
 * @param string $form  Form type.
 * @param string $name  Field name.
 * @param array  $field Field definition.
 * @param bool   $quiet Whether the label is visually hidden.
 * @return string
 */
function lagoon_form_field( $form, $name, $field, $quiet ) {
	$id       = 'lagoon-' . $form . '-' . $name;
	$required = ! empty( $field['required'] );

	$attributes = array(
		'id'    => $id,
		'name'  => $name,
		'class' => 'lagoon-field__control',
	);

	if ( $required ) {
		$attributes['required'] = 'required';
	}
	if ( ! empty( $field['autocomplete'] ) ) {
		$attributes['autocomplete'] = $field['autocomplete'];
	}
	if ( isset( $field['min'] ) ) {
		$attributes['min'] = $field['min'];
	}
	if ( $quiet && ! in_array( $field['type'], array( 'select', 'date' ), true ) ) {
		$attributes['placeholder'] = $field['label'] . ( $required ? ' *' : '' );
	} elseif ( ! empty( $field['hint'] ) ) {
		$attributes['placeholder'] = $field['hint'];
	}

	$label_class = 'lagoon-field__label' . ( $quiet ? ' screen-reader-text' : '' );

	$out  = '<p class="lagoon-field lagoon-field--' . esc_attr( $name ) . '">';
	$out .= '<label class="' . esc_attr( $label_class ) . '" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] );
	if ( $required ) {
		$out .= ' <span class="lagoon-field__required" aria-hidden="true">*</span>';
	}
	$out .= '</label>';

	if ( 'textarea' === $field['type'] ) {
		$attributes['rows'] = 4;
		$out               .= '<textarea' . lagoon_attributes( $attributes ) . '></textarea>';
	} elseif ( 'select' === $field['type'] ) {
		// The first option is the prompt, and it is empty, so `required` makes
		// the browser insist on a real choice before the form is sent.
		$out .= '<select' . lagoon_attributes( $attributes ) . '>';
		$out .= '<option value="">' . esc_html( $field['label'] . ( $required ? ' *' : '' ) ) . '</option>';
		foreach ( (array) $field['options'] as $option ) {
			$out .= '<option value="' . esc_attr( $option ) . '">' . esc_html( $option ) . '</option>';
		}
		$out .= '</select>';
	} else {
		$attributes['type'] = $field['type'];
		$out               .= '<input' . lagoon_attributes( $attributes ) . '>';
	}

	return $out . '</p>';
}

/**
 * Build an attribute string from a map, escaping every value.
 *
 * @param array $attributes Attribute map.
 * @return string
 */
function lagoon_attributes( $attributes ) {
	$out = '';
	foreach ( $attributes as $key => $value ) {
		if ( '' === $value ) {
			continue;
		}
		$out .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
	}
	return $out;
}

/**
 * The form shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function lagoon_form( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'type'   => 'quote',
			'layout' => '',
			'button' => '',
		),
		$atts,
		'lagoon_form'
	);

	$type = in_array( $atts['type'], lagoon_form_types(), true ) ? $atts['type'] : 'quote';

	$defaults = array(
		'quote'      => array( 'grid', __( 'Request a quote', 'lagoon' ) ),
		'shipment'   => array( 'grid', __( 'Send question', 'lagoon' ) ),
		'contact'    => array( 'split', __( 'Send message', 'lagoon' ) ),
		'newsletter' => array( 'inline', __( 'Subscribe', 'lagoon' ) ),
	);

	$layout = in_array( $atts['layout'], array( 'grid', 'split', 'inline', 'stacked' ), true ) ? $atts['layout'] : $defaults[ $type ][0];
	$label  = '' !== $atts['button'] ? $atts['button'] : $defaults[ $type ][1];
	$quiet  = in_array( $layout, array( 'split', 'inline' ), true );
	$anchor = 'lagoon-form-' . $type;

	$out  = '<form class="lagoon-form lagoon-form--' . esc_attr( $layout ) . ' lagoon-form--' . esc_attr( $type ) . '" method="post" action="' . esc_url( lagoon_current_url() ) . '#' . esc_attr( $anchor ) . '">';
	$out .= '<span id="' . esc_attr( $anchor ) . '" class="lagoon-form__anchor"></span>';
	$out .= lagoon_form_notice( $type );
	$out .= wp_nonce_field( LAGOON_FORM_ACTION, 'lagoon_form_nonce', true, false );
	$out .= '<input type="hidden" name="action" value="' . esc_attr( LAGOON_FORM_ACTION ) . '">';
	$out .= '<input type="hidden" name="lagoon_form_type" value="' . esc_attr( $type ) . '">';

	// The page to come back to, carried explicitly.
	//
	// wp_get_referer() cannot do this job: it returns false whenever the
	// referer matches the current request URI, which is always the case for a
	// form that posts to its own page, and the visitor would land on the front
	// page with no form in sight. Validated with wp_validate_redirect() on the
	// way back out, so a crafted value cannot send anyone off-site.
	$out .= '<input type="hidden" name="lagoon_redirect" value="' . esc_url( lagoon_current_url() ) . '">';

	// A field no visitor sees and no visitor fills in. Bots fill everything.
	$out .= '<p class="lagoon-form__trap" aria-hidden="true">';
	$out .= '<label for="lagoon-' . esc_attr( $type ) . '-website">' . esc_html__( 'Leave this field empty', 'lagoon' ) . '</label>';
	$out .= '<input id="lagoon-' . esc_attr( $type ) . '-website" type="text" name="lagoon_website" tabindex="-1" autocomplete="off">';
	$out .= '</p>';

	$out .= '<div class="lagoon-form__grid">';
	foreach ( lagoon_form_fields( $type ) as $name => $field ) {
		$out .= lagoon_form_field( $type, $name, $field, $quiet );
	}

	if ( 'inline' === $layout ) {
		// A square button with an arrow, as the template's newsletter has it:
		// the words are for screen readers.
		$out .= '<button type="submit" class="lagoon-form__round wp-element-button"><span class="screen-reader-text">' . esc_html( $label ) . '</span></button>';
		$out .= '</div>';
	} else {
		$out .= '</div>';
		$out .= '<p class="lagoon-form__actions">';
		$out .= '<button type="submit" class="wp-block-button__link wp-element-button">' . esc_html( $label ) . '</button>';
		$out .= '</p>';
	}

	$out .= '</form>';

	return $out;
}
add_shortcode( 'lagoon_form', 'lagoon_form' );

/**
 * The current URL, without any previous result parameters.
 *
 * @return string
 */
function lagoon_current_url() {
	$url = is_singular() ? get_permalink() : '';
	if ( ! $url ) {
		$url = home_url( add_query_arg( array() ) );
	}
	return remove_query_arg( array( 'lagoon-form', 'lagoon-form-type' ), $url );
}

/**
 * The message shown after a submission, on the form that was submitted.
 *
 * @param string $type Form type.
 * @return string
 */
function lagoon_form_notice( $type ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display only.
	$result = isset( $_GET['lagoon-form'] ) ? sanitize_key( wp_unslash( $_GET['lagoon-form'] ) ) : '';
	$which  = isset( $_GET['lagoon-form-type'] ) ? sanitize_key( wp_unslash( $_GET['lagoon-form-type'] ) ) : '';
	// phpcs:enable

	if ( $which !== $type ) {
		return '';
	}

	$sent = array(
		'quote'      => __( 'Thank you — your request is with our planners. A written price will follow by email; nothing is booked until you confirm it.', 'lagoon' ),
		'shipment'   => __( 'Thank you — your question is with our operations desk, and we will reply by email.', 'lagoon' ),
		'contact'    => __( 'Thank you — your message is with us. We will reply by email shortly.', 'lagoon' ),
		'newsletter' => __( 'Thank you — you are on the list for the next newsletter.', 'lagoon' ),
	);

	$messages = array(
		'sent'    => array( 'ok', $sent[ $type ] ),
		'invalid' => array( 'error', __( 'Please check the form: every field marked * needs an answer.', 'lagoon' ) ),
		'email'   => array( 'error', __( 'That email address does not look right.', 'lagoon' ) ),
		'failed'  => array( 'error', __( 'Sorry, that could not be sent. Please call or email us instead.', 'lagoon' ) ),
		'expired' => array( 'error', __( 'That form had been open a while and expired. Please send it again.', 'lagoon' ) ),
	);

	if ( ! isset( $messages[ $result ] ) ) {
		return '';
	}

	list( $kind, $text ) = $messages[ $result ];

	return '<p class="lagoon-form__notice is-' . esc_attr( $kind ) . '" role="status">' . esc_html( $text ) . '</p>';
}

/**
 * Handle a submitted form.
 *
 * Runs on `template_redirect` so it can redirect before anything is sent —
 * the POST/redirect/GET that stops a refresh from sending it twice.
 */
function lagoon_handle_form() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked immediately below.
	if ( ! isset( $_POST['action'] ) || LAGOON_FORM_ACTION !== $_POST['action'] ) {
		return;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce checked below; these only select the form and where to go.
	$type     = isset( $_POST['lagoon_form_type'] ) ? sanitize_key( wp_unslash( $_POST['lagoon_form_type'] ) ) : '';
	$posted   = isset( $_POST['lagoon_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['lagoon_redirect'] ) ) : '';
	// phpcs:enable
	$type     = in_array( $type, lagoon_form_types(), true ) ? $type : 'quote';
	$redirect = wp_validate_redirect( $posted, home_url( '/' ) );
	$redirect = remove_query_arg( array( 'lagoon-form', 'lagoon-form-type' ), $redirect );

	$nonce = isset( $_POST['lagoon_form_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['lagoon_form_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, LAGOON_FORM_ACTION ) ) {
		lagoon_form_redirect( $redirect, $type, 'expired' );
	}

	// Silently accept and discard anything that filled the honeypot: telling a
	// bot it failed only teaches it to try again differently.
	if ( ! empty( $_POST['lagoon_website'] ) ) {
		lagoon_form_redirect( $redirect, $type, 'sent' );
	}

	$submission = array();
	foreach ( lagoon_form_fields( $type ) as $name => $field ) {
		$raw = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised by type below.
		$raw = is_string( $raw ) ? $raw : '';

		if ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $raw );
		} elseif ( 'select' === $field['type'] ) {
			// Only one of the offered choices is a value; anything else is empty.
			$value = in_array( $raw, (array) $field['options'], true ) ? $raw : '';
		} elseif ( 'date' === $field['type'] ) {
			// The browser sends ISO dates; anything else is not a date.
			$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
		} elseif ( 'email' === $field['type'] ) {
			$value = sanitize_email( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}

		// Something typed that is not an address gets the email message, not
		// "every field marked * needs an answer": sanitize_email() empties it.
		if ( 'email' === $field['type'] && '' !== trim( $raw ) && ! is_email( $value ) ) {
			lagoon_form_redirect( $redirect, $type, 'email' );
		}

		if ( ! empty( $field['required'] ) && '' === $value ) {
			lagoon_form_redirect( $redirect, $type, 'invalid' );
		}

		$submission[ $name ] = $value;
	}

	if ( ! empty( $submission['email'] ) && ! is_email( $submission['email'] ) ) {
		lagoon_form_redirect( $redirect, $type, 'email' );
	}

	/**
	 * Filters whether the submission has already been handled.
	 *
	 * Return true from any handler and Lagoon will not send its own email —
	 * which is how a CRM, a mailing list or a webhook takes over, and how a
	 * demo site keeps from sending mail.
	 *
	 * @param bool   $handled    Whether something has dealt with it.
	 * @param array  $submission The sanitised submission.
	 * @param string $type       quote, shipment, contact or newsletter.
	 */
	$handled = apply_filters( 'lagoon_form_handlers', false, $submission, $type );

	if ( ! $handled ) {
		$handled = lagoon_form_email( $submission, $type );
	}

	lagoon_form_redirect( $redirect, $type, $handled ? 'sent' : 'failed' );
}
add_action( 'template_redirect', 'lagoon_handle_form' );

/**
 * Redirect back to the form with a result, and stop.
 *
 * @param string $url    Where to go.
 * @param string $type   Form type.
 * @param string $result Result key.
 */
function lagoon_form_redirect( $url, $type, $result ) {
	$url = add_query_arg(
		array(
			'lagoon-form'      => $result,
			'lagoon-form-type' => $type,
		),
		$url
	);
	wp_safe_redirect( $url . '#lagoon-form-' . $type, 303 );
	exit;
}

/**
 * Email the submission to the site's admin address.
 *
 * From: is the site's own address, never the visitor's. Putting the visitor
 * there fails SPF and DMARC — the mail is sent by this server, not by their
 * provider — and it is the classic route to header injection. Reply-To carries
 * them instead, and wp_mail() rejects a header containing a newline.
 *
 * @param array  $submission Sanitised submission.
 * @param string $type       Form type.
 * @return bool
 */
function lagoon_form_email( $submission, $type ) {
	$to = apply_filters( 'lagoon_form_email_to', get_option( 'admin_email' ), $type );

	if ( ! $to || ! is_email( $to ) ) {
		return false;
	}

	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$what = array(
		/* translators: %s: site name. */
		'quote'      => __( '[%s] Freight quote request', 'lagoon' ),
		/* translators: %s: site name. */
		'shipment'   => __( '[%s] Question about a shipment', 'lagoon' ),
		/* translators: %s: site name. */
		'contact'    => __( '[%s] Website message', 'lagoon' ),
		/* translators: %s: site name. */
		'newsletter' => __( '[%s] Newsletter sign-up', 'lagoon' ),
	);
	$subject = sprintf( $what[ $type ], $site );
	$subject = apply_filters( 'lagoon_form_email_subject', $subject, $submission, $type );

	$lines  = array();
	$fields = lagoon_form_fields( $type );
	foreach ( $submission as $name => $value ) {
		if ( '' === $value ) {
			continue;
		}
		$label   = isset( $fields[ $name ]['label'] ) ? $fields[ $name ]['label'] : $name;
		$lines[] = $label . ': ' . $value;
	}

	$body = implode( "\n", $lines );
	$body = apply_filters( 'lagoon_form_email_body', $body, $submission, $type );

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( ! empty( $submission['email'] ) && is_email( $submission['email'] ) ) {
		$headers[] = 'Reply-To: ' . $submission['email'];
	}

	return (bool) wp_mail( $to, $subject, $body, $headers );
}
