<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo sprintf(
	// translators: %s is the survey title.
	esc_html__( 'New Response to %s', 'userfeedback-lite' ),
	esc_html( $survey_title ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variable set by caller.
);


echo "\n\n";

$notification_config_url = userfeedback_get_screen_url( 'userfeedback_surveys', "edit/$survey_id/notifications" ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variable set by caller.

echo sprintf(
	// translators: %1$s is the site name, %2$s is the URL to notification settings.
	esc_html__( 'You are receiving this UserFeedback survey notification from %1$s. Adjust your settings here: %2$s.', 'userfeedback-lite' ),
	esc_html( get_bloginfo( 'name' ) ),
	esc_url_raw($notification_config_url)
);

echo "\n\n";

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

foreach ( $answers as $answer ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variable set by caller.
	echo "\t" . esc_html( $answer['question_title'] ) . "\n\n";
	// The value is already escaped when the answer is built; the plain-text send decodes it once.
	// Keep the answer's line breaks (comment-box extras) as plain-text breaks before the tags go.
	$userfeedback_plain_value = preg_replace( '#<br\s*/?>|</p>#i', "\n\t", $answer['value'] );
	echo "\t" . wp_strip_all_tags( $userfeedback_plain_value ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in get_question_answer_html().
	echo "\t--------\n\n";
}

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

// translators: %s is the site URL.
echo esc_html( sprintf( __( 'Sent from %s', 'userfeedback-lite' ), esc_url_raw( get_site_url() ) ) );
