<?php
/**
 * ========== NEWS ==========
 * Content editable on the front page's edit screen, News & Updates tab.
 */

$roha_news_chapter_number = get_field( 'news_chapter_number' ) ?: '04';
$roha_news_chapter_title  = get_field( 'news_chapter_title' ) ?: 'News &amp; Updates';
$roha_news_eyebrow        = get_field( 'news_eyebrow' ) ?: 'Latest from <em class="text-yellow">Roha Health</em>';
$roha_news_all_label      = get_field( 'news_all_news_link_label' ) ?: 'All News';
$roha_news_all_url        = get_field( 'news_all_news_link_url' ) ?: '#';

$roha_news_items = get_field( 'news_items' );

if ( ! $roha_news_items ) {
	$roha_news_items = array(
		array(
			'thumbnail'     => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-4x3-dark.jpg' ),
			'tag'           => 'Deep Dive',
			'title'         => 'Green Buildings with Yenework Tsegaye',
			'excerpt'       => "Exploring Roha's approach to sustainable healthcare infrastructure — and why green design is a health intervention in itself.",
			'date_label'    => 'Dec 2024',
			'read_more_url' => '#',
		),
		array(
			'thumbnail'     => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-4x3-dark.jpg' ),
			'tag'           => 'Press Release',
			'title'         => 'IFC-Accredited Green Hospital',
			'excerpt'       => 'First healthcare facility in Ethiopia to achieve EDGE certification — a milestone that sets a new standard for the industry.',
			'date_label'    => 'Nov 2024',
			'read_more_url' => '#',
		),
		array(
			'thumbnail'     => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-4x3-dark.jpg' ),
			'tag'           => 'News',
			'title'         => 'Environmental Clearance',
			'excerpt'       => "ESIA clearance marks a pivotal milestone in Roha's journey toward becoming the most sustainable hospital on the continent.",
			'date_label'    => 'Sep 2024',
			'read_more_url' => '#',
		),
	);
}

$roha_fade_delays = array( '', ' fade-up-delay-1', ' fade-up-delay-2' );
?>

<!-- ========== NEWS ========== -->
<section class="news" id="news">
  <div class="chapter-break py-5 pb-5 px-0" style="background: transparent; border-bottom: 0px !important;">
  <div class="chapter-break-number text-white opacity-75"><?php echo esc_html( $roha_news_chapter_number ); ?></div>
  <div class="chapter-break-text">

    <div class="chapter-break-title text-white"><?php echo wp_kses_post( $roha_news_chapter_title ); ?></div>

     <div class="section-eyebrow fade-up"><?php echo wp_kses_post( $roha_news_eyebrow ); ?></div>
     <a href="<?php echo esc_url( $roha_news_all_url ); ?>" class="news-all-link fade-up"><?php echo esc_html( $roha_news_all_label ); ?> &nbsp;→</a>
  </div>
</div>

  <div class="news-grid">
    <?php foreach ( $roha_news_items as $roha_news_index => $roha_news_item ) :
        $roha_news_image = ! empty( $roha_news_item['thumbnail']['url'] ) ? $roha_news_item['thumbnail']['url'] : '';
        ?>
    <div class="news-card fade-up<?php echo esc_attr( $roha_fade_delays[ $roha_news_index % 3 ] ); ?>">
      <?php if ( $roha_news_image ) : ?>
      <div class="news-card-image">
        <img src="<?php echo esc_url( $roha_news_image ); ?>" alt="<?php echo esc_attr( $roha_news_item['title'] ); ?>">
      </div>
      <?php endif; ?>
      <div class="news-card-tag"><?php echo esc_html( $roha_news_item['tag'] ); ?></div>
      <h3 class="news-card-title"><?php echo esc_html( $roha_news_item['title'] ); ?></h3>
      <p><?php echo esc_html( $roha_news_item['excerpt'] ); ?></p>
      <div class="news-card-footer">
        <span class="news-date"><?php echo esc_html( $roha_news_item['date_label'] ); ?></span>
        <a href="<?php echo esc_url( $roha_news_item['read_more_url'] ); ?>" class="news-read-link">Read →</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
