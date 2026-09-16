<?php
/**
 * The contact form and its success notice.
 */

defined( 'ABSPATH' ) || exit;

$theme_craft_topics = theme_craft_parse_lines( theme_craft_mod( 'contact_topics' ) );

$theme_craft_items = get_posts(
	[
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'numberposts'            => 50,
		'orderby'                => 'title',
		'order'                  => 'ASC',
		'suppress_filters'       => false,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	]
);

$theme_craft_state = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$theme_craft_sent  = ( 'sent' === $theme_craft_state );

$theme_craft_field = 'w-full rounded border border-rule bg-paper px-4 py-3 text-[0.9375rem] text-ink transition placeholder:text-graphite/70 focus:border-ink focus:bg-plate focus:outline-none focus:ring-2 focus:ring-ultra/30';
$theme_craft_label = 'mb-2 block font-mono text-spec uppercase tracking-[0.14em] text-graphite';
?>

<div class="rounded border border-rule bg-plate p-7 shadow-sheet md:p-10 lg:col-span-7" id="contact-form">
	<form
		id="form"
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		class="<?php echo esc_attr( $theme_craft_sent ? 'hidden' : '' ); ?>"
		novalidate
	>
		<input type="hidden" name="action" value="theme_craft_contact" />
		<input type="hidden" name="theme_craft_redirect" value="<?php echo esc_url( get_permalink() ); ?>" />
		<?php wp_nonce_field( 'theme_craft_contact', 'theme_craft_contact_nonce' ); ?>

		<div class="absolute left-[-9999px]" aria-hidden="true">
			<label for="website"><?php esc_html_e( 'Leave this field empty', 'theme-craft' ); ?></label>
			<input id="website" name="website" type="text" tabindex="-1" autocomplete="off" value="" />
		</div>

		<div class="grid gap-5 md:grid-cols-2">
			<div>
				<label class="<?php echo esc_attr( $theme_craft_label ); ?>" for="name"><?php echo esc_html( theme_craft_mod( 'contact_name_label' ) ); ?></label>
				<input class="<?php echo esc_attr( $theme_craft_field ); ?>" id="name" name="name" type="text" placeholder="<?php echo esc_attr( theme_craft_mod( 'contact_name_hint' ) ); ?>" />
			</div>

			<div>
				<label class="<?php echo esc_attr( $theme_craft_label ); ?>" for="email"><?php echo esc_html( theme_craft_mod( 'contact_email_label' ) ); ?></label>
				<input class="<?php echo esc_attr( $theme_craft_field ); ?>" id="email" name="email" type="email" placeholder="<?php echo esc_attr( theme_craft_mod( 'contact_email_hint' ) ); ?>" required aria-required="true" />
			</div>
		</div>

		<div class="mt-5 grid gap-5 md:grid-cols-2">
			<?php if ( ! empty( $theme_craft_topics ) ) : ?>
				<div>
					<label class="<?php echo esc_attr( $theme_craft_label ); ?>" for="topic"><?php echo esc_html( theme_craft_mod( 'contact_topic_label' ) ); ?></label>
					<select class="<?php echo esc_attr( $theme_craft_field ); ?>" id="topic" name="topic">
						<?php foreach ( $theme_craft_topics as $theme_craft_topic ) : ?>
							<option value="<?php echo esc_attr( $theme_craft_topic['label'] ); ?>"><?php echo esc_html( $theme_craft_topic['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $theme_craft_items ) ) : ?>
				<div>
					<label class="<?php echo esc_attr( $theme_craft_label ); ?>" for="item"><?php echo esc_html( theme_craft_mod( 'contact_item_label' ) ); ?></label>
					<select class="<?php echo esc_attr( $theme_craft_field ); ?>" id="item" name="item">
						<option value=""><?php echo esc_html( theme_craft_mod( 'contact_item_default' ) ); ?></option>
						<?php foreach ( $theme_craft_items as $theme_craft_item ) : ?>
							<option value="<?php echo esc_attr( get_the_title( $theme_craft_item ) ); ?>"><?php echo esc_html( get_the_title( $theme_craft_item ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>
		</div>

		<div class="mt-5">
			<label class="<?php echo esc_attr( $theme_craft_label ); ?>" for="message"><?php echo esc_html( theme_craft_mod( 'contact_message_label' ) ); ?></label>
			<textarea class="<?php echo esc_attr( $theme_craft_field . ' leading-6' ); ?>" id="message" name="message" rows="6" placeholder="<?php echo esc_attr( theme_craft_mod( 'contact_message_hint' ) ); ?>" required aria-required="true"></textarea>

			<div class="mt-3 flex flex-wrap justify-between gap-3">
				<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'contact_note_left' ) ); ?></span>
				<span class="font-mono text-meta uppercase text-graphite"><?php echo esc_html( theme_craft_mod( 'contact_note_right' ) ); ?></span>
			</div>
		</div>

		<div class="mt-6 flex items-start gap-3">
			<input class="mt-1 accent-ultra" id="agree" name="consent" type="checkbox" value="1" required aria-required="true" />
			<label class="text-[13px] leading-6 text-graphite" for="agree">
				<?php echo wp_kses_post( theme_craft_mod( 'contact_consent_text' ) ); ?>
			</label>
		</div>

		<button class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded border border-ink bg-ink px-[1.375rem] py-3 font-mono text-label uppercase text-plate shadow-key transition duration-150 hover:-translate-x-px hover:-translate-y-px hover:shadow-key-slip active:translate-x-px active:translate-y-px active:shadow-key-press focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none" type="submit">
			<?php echo esc_html( theme_craft_mod( 'contact_submit_label' ) ); ?>
		</button>

		<p id="error" class="<?php echo esc_attr( 'error' === $theme_craft_state ? 'mt-4 rounded border border-ultra p-4 text-[14px] leading-6 text-ink' : 'mt-4 hidden rounded border border-ultra p-4 text-[14px] leading-6 text-ink' ); ?>" role="alert">
			<?php echo esc_html( theme_craft_mod( 'contact_error_text' ) ); ?>
		</p>
	</form>

	<div id="sent" class="<?php echo esc_attr( $theme_craft_sent ? '' : 'hidden' ); ?>">
		<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_sent_eyebrow' ) ) ) : ?>
			<p class="flex w-fit items-center gap-2.5 font-mono text-label uppercase text-graphite before:h-px before:w-7 before:bg-ink before:content-['']">
				<?php echo esc_html( theme_craft_mod( 'contact_sent_eyebrow' ) ); ?>
			</p>
		<?php endif; ?>

		<h2 class="mt-5 font-display text-display-m" tabindex="-1" id="sent-heading">
			<?php echo esc_html( theme_craft_mod( 'contact_sent_title_1' ) ); ?>
			<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_sent_title_2' ) ) ) : ?>
				<br><em class="italic text-graphite"><?php echo esc_html( theme_craft_mod( 'contact_sent_title_2' ) ); ?></em>
			<?php endif; ?>
		</h2>

		<?php if ( '' !== trim( (string) theme_craft_mod( 'contact_sent_body' ) ) ) : ?>
			<p class="mt-5 max-w-[42ch] text-[15px] leading-7 text-graphite">
				<?php echo wp_kses_post( theme_craft_mod( 'contact_sent_body' ) ); ?>
			</p>
		<?php endif; ?>

		<button id="again" type="button" class="mt-7 inline-flex items-center justify-center gap-2 rounded border border-rule px-[1.375rem] py-3 font-mono text-label uppercase text-ink transition duration-150 hover:border-ink hover:shadow-key focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra motion-reduce:transition-none">
			<?php echo esc_html( theme_craft_mod( 'contact_again_label' ) ); ?>
		</button>
	</div>
</div>
