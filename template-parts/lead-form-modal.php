<?php
/**
 * Lead form popup (frontend validation only, no backend).
 *
 * @package University_Theme
 */

$university_theme_options  = university_theme_lead_form_options();
$university_theme_levels   = university_theme_get_program_types();
$university_theme_privacy  = university_theme_privacy_url();
$university_theme_programs = get_posts(
	array(
		'post_type'      => 'program',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
?>
<dialog id="lead-form-modal" class="lead-modal" aria-labelledby="lead-modal-title">
	<div class="lead-modal__inner">
		<button type="button" class="lead-modal__close" data-lead-close aria-label="<?php esc_attr_e( 'Close', 'university-theme' ); ?>">&times;</button>

		<div class="lead-modal__form-view" data-lead-form-view>
			<h2 id="lead-modal-title" class="lead-modal__title"><?php esc_html_e( 'Enquire now', 'university-theme' ); ?></h2>
			<p class="lead-modal__intro"><?php esc_html_e( 'All fields are required.', 'university-theme' ); ?></p>

			<form class="lead-form" novalidate data-lead-form>
				<div class="lead-form__field">
					<label for="lead-enquiring-as"><?php esc_html_e( 'I am enquiring as', 'university-theme' ); ?></label>
					<select id="lead-enquiring-as" name="enquiring_as" required aria-describedby="lead-enquiring-as-error">
						<option value=""><?php esc_html_e( 'Please select', 'university-theme' ); ?></option>
						<?php foreach ( $university_theme_options['enquiring_as'] as $university_theme_value => $university_theme_label ) : ?>
							<option value="<?php echo esc_attr( $university_theme_value ); ?>"><?php echo esc_html( $university_theme_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<p id="lead-enquiring-as-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-level"><?php esc_html_e( 'Level of interest', 'university-theme' ); ?></label>
					<select id="lead-level" name="level" required aria-describedby="lead-level-error" data-lead-level>
						<option value=""><?php esc_html_e( 'Please select', 'university-theme' ); ?></option>
						<?php foreach ( $university_theme_levels as $university_theme_level ) : ?>
							<option value="<?php echo esc_attr( $university_theme_level->slug ); ?>"><?php echo esc_html( $university_theme_level->name ); ?></option>
						<?php endforeach; ?>
					</select>
					<p id="lead-level-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field lead-form__field--full">
					<label for="lead-programme"><?php esc_html_e( 'Programme of interest', 'university-theme' ); ?></label>
					<select id="lead-programme" name="programme" required aria-describedby="lead-programme-error" data-lead-programme>
						<option value=""><?php esc_html_e( 'Please select', 'university-theme' ); ?></option>
						<?php foreach ( $university_theme_programs as $university_theme_program ) : ?>
							<?php $university_theme_type = university_theme_get_program_type( $university_theme_program->ID ); ?>
							<option
								value="<?php echo esc_attr( $university_theme_program->ID ); ?>"
								data-level="<?php echo esc_attr( $university_theme_type ? $university_theme_type->slug : '' ); ?>"
							><?php echo esc_html( get_the_title( $university_theme_program ) ); ?></option>
						<?php endforeach; ?>
					</select>
					<p id="lead-programme-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-first-name"><?php esc_html_e( 'First name', 'university-theme' ); ?></label>
					<input id="lead-first-name" name="first_name" type="text" autocomplete="given-name" required aria-describedby="lead-first-name-error">
					<p id="lead-first-name-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-last-name"><?php esc_html_e( 'Last name', 'university-theme' ); ?></label>
					<input id="lead-last-name" name="last_name" type="text" autocomplete="family-name" required aria-describedby="lead-last-name-error">
					<p id="lead-last-name-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-country"><?php esc_html_e( 'Country', 'university-theme' ); ?></label>
					<select id="lead-country" name="country" required aria-describedby="lead-country-error">
						<option value=""><?php esc_html_e( 'Please select', 'university-theme' ); ?></option>
						<?php foreach ( $university_theme_options['country'] as $university_theme_value => $university_theme_label ) : ?>
							<option value="<?php echo esc_attr( $university_theme_value ); ?>"><?php echo esc_html( $university_theme_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<p id="lead-country-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-city"><?php esc_html_e( 'City', 'university-theme' ); ?></label>
					<select id="lead-city" name="city" required aria-describedby="lead-city-error">
						<option value=""><?php esc_html_e( 'Please select', 'university-theme' ); ?></option>
						<?php foreach ( $university_theme_options['city'] as $university_theme_value => $university_theme_label ) : ?>
							<option value="<?php echo esc_attr( $university_theme_value ); ?>"><?php echo esc_html( $university_theme_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<p id="lead-city-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-phone"><?php esc_html_e( 'Phone number', 'university-theme' ); ?></label>
					<input id="lead-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+91 98765 43210" required aria-describedby="lead-phone-error">
					<p id="lead-phone-error" class="lead-form__error" hidden></p>
				</div>

				<div class="lead-form__field">
					<label for="lead-email"><?php esc_html_e( 'Email', 'university-theme' ); ?></label>
					<input id="lead-email" name="email" type="email" autocomplete="email" required aria-describedby="lead-email-error">
					<p id="lead-email-error" class="lead-form__error" hidden></p>
				</div>

				<p class="lead-form__consent lead-form__field--full">
					<?php
					printf(
						/* translators: %s: site name, e.g. University of Aberdeen. */
						esc_html__( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from %s or its trusted third-party partners and service providers.', 'university-theme' ),
						esc_html( get_bloginfo( 'name' ) )
					);

					if ( $university_theme_privacy ) {
						printf(
							' <a href="%1$s" target="_blank" rel="noopener">%2$s</a>',
							esc_url( $university_theme_privacy ),
							esc_html__( 'Privacy Policy', 'university-theme' )
						);
					}
					?>
				</p>

				<div class="lead-form__actions lead-form__field--full">
					<button
						type="submit"
						class="button button--primary"
						data-track="<?php echo program_track_attr( 'button', 'submit-enquiry', 'lead-form', 'componentButton' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in program_track_attr(). ?>"
					><?php esc_html_e( 'Submit', 'university-theme' ); ?></button>
				</div>
			</form>
		</div>

		<div class="lead-modal__thanks" data-lead-thanks hidden>
			<h2 class="lead-modal__title" tabindex="-1" data-lead-thanks-title><?php esc_html_e( 'Thank you for registering your interest', 'university-theme' ); ?></h2>
			<p><?php esc_html_e( "We'll send you helpful information and updates about this programme, the application process, and more.", 'university-theme' ); ?></p>
			<button type="button" class="button button--secondary" data-lead-close><?php esc_html_e( 'Close', 'university-theme' ); ?></button>
		</div>
	</div>
</dialog>
