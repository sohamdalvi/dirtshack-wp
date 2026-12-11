<?php
/**
 * Project cover video: a <video> tag for self-hosted (custom) videos,
 * an <iframe> for YouTube / Vimeo embeds.
 */
global $post;

$project = OhioObjectParser::parse_to_project_object( $post );
$video_link = isset( $project['video']['link'] ) ? $project['video']['link'] : '';

if ( empty( $video_link ) ) {
    return;
}

$video_type = OhioOptions::get( 'project_video_type' );
?>
<?php if ( $video_type == 'custom' ) :
    $video_attrs = array( 'playsinline' );
    if ( OhioOptions::get( 'project_video_autoplay' ) ) {
        $video_attrs[] = 'autoplay';
    }
    if ( OhioOptions::get( 'project_video_muted' ) ) {
        $video_attrs[] = 'muted';
    }
    if ( OhioOptions::get( 'project_video_controls' ) ) {
        $video_attrs[] = 'controls';
    }
    if ( OhioOptions::get( 'project_video_loop' ) ) {
        $video_attrs[] = 'loop';
    }
?>
    <video <?php echo esc_attr( implode( ' ', $video_attrs ) ); ?>>
        <source src="<?php echo esc_url( $video_link ); ?>">
    </video>
<?php else : ?>
    <iframe src="<?php echo esc_url( $video_link ); ?>" frameborder="0"></iframe>
<?php endif; ?>
