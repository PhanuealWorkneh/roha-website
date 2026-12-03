<?php
/**
 * ========== MILESTONES ==========
 * Content editable on the front page's edit screen, Milestones tab.
 */

$roha_milestones_chapter_number = get_field( 'milestones_chapter_number' ) ?: '04';
$roha_milestones_chapter_title  = get_field( 'milestones_chapter_title' ) ?: 'The Journey';
$roha_milestones_chapter_label  = get_field( 'milestones_chapter_label' ) ?: 'Watch how the facility has <em style="color: var(--roha-premium-accent);">advanced</em>';
$roha_milestones_intro_text     = get_field( 'milestones_intro_text' ) ?: "What began as a bold vision is steadily taking shape in the heart of Addis Ababa. Explore the milestones that have defined the journey so far, from groundbreaking to international recognition of Ethiopia's first EDGE-accredited hospital.";

$roha_milestones_cta_label = get_field( 'milestones_cta_label' ) ?: 'View All Milestones';
$roha_milestones_cta_link  = get_field( 'milestones_cta_link' );

$roha_milestones = get_field( 'milestones_items' );

if ( ! $roha_milestones ) {
	$roha_milestones = array(
		array( 'thumbnail' => array( 'url' => ROHA_THEME_URI . '/assets/images/milestones/ifc-edge.png' ), 'step_number' => '01', 'title' => 'Groundbreaking ceremony', 'is_current' => false ),
		array( 'thumbnail' => array( 'url' => ROHA_THEME_URI . '/assets/images/milestones/uk-trade.png' ), 'step_number' => '02', 'title' => 'Diplomatic visit', 'is_current' => false ),
		array( 'thumbnail' => array( 'url' => ROHA_THEME_URI . '/assets/images/milestones/environmental.png' ), 'step_number' => '03', 'title' => 'EDGE-accreditation', 'is_current' => false ),
		array( 'thumbnail' => array( 'url' => ROHA_THEME_URI . '/assets/images/milestones/construction.png' ), 'step_number' => '04', 'title' => 'Completion of the Super Structure', 'is_current' => true ),
	);
}
?>

<!-- ========== CHAPTER BREAK 4 ========== -->
<div class="chapter-break pb-1" style="background: #faf8f4; border-bottom: 0px !important;">
  <div class="chapter-break-number"><?php echo esc_html( $roha_milestones_chapter_number ); ?></div>
  <div class="chapter-break-text">
    <div class="chapter-break-title"><?php echo esc_html( $roha_milestones_chapter_title ); ?></div>
    <div class="chapter-break-label"><?php echo wp_kses_post( $roha_milestones_chapter_label ); ?></div>
  </div>
</div>

<style>
/* ===================================
   MILESTONES
=================================== */

.milestones-horizontal{
    background:#faf8f4;
    padding:100px 0;
    overflow:hidden;
}

.milestone-intro{
    max-width:850px;
    margin-bottom:60px;
}

.milestone-intro h2{
    margin-bottom:20px;
}

.milestone-intro .lead{
    max-width:fit-content;
    font-size:18px;
    line-height:1.6;
}

/* SLIDER WRAPPER + ARROWS */

.milestone-slider{
    position:relative;
}

.milestone-nav{
    position:absolute;
    top:50%;
    z-index:10;

    display:flex;
    align-items:center;
    justify-content:center;

    width:44px;
    height:44px;
    padding:0;

    color:#0f7b51;
    background:#fff;
    border:1px solid #e7e1d7;
    border-radius:50%;
    box-shadow:0 6px 18px rgba(10,61,43,.12);

    cursor:pointer;
    transform:translateY(-50%);
    transition:background .3s ease, color .3s ease, opacity .3s ease;
}

.milestone-nav:hover,
.milestone-nav:focus-visible{
    color:#fff;
    background:#0f7b51;
    border-color:#0f7b51;
}

.milestone-nav svg{
    width:18px;
    height:18px;
}

.milestone-nav-prev{
    left:-22px;
}

.milestone-nav-next{
    right:-22px;
}

/* Hide arrows when all cards already fit */
.milestone-slider.no-overflow .milestone-nav{
    display:none;
}

/* TRACK */

.milestone-track{
    position:relative;
    display:flex;
    gap:40px;

    overflow-x:auto;
    overflow-y:hidden;

    scroll-behavior:smooth;
    scroll-snap-type:x mandatory;

    padding:50px 0 30px;

    scrollbar-width:none;
    -ms-overflow-style:none;
}

.milestone-track::-webkit-scrollbar{
    display:none;
}

/* BASE TIMELINE LINE */

.milestone-track::before{
    content:'';
    position:absolute;
    left:0;
    right:0;
    top:115px;
    height:5px;
    background:#dcd6cb;
    z-index:1;
}

/* ANIMATED TIMELINE LINE */

.milestone-progress-line{
    position:absolute;
    top:115px;
    left:0;
    height:5px;
    width:0;
    background:linear-gradient(90deg, #0f7b51, #c9a84c);
    z-index:2;
    transition:width 2.8s ease-in-out;
}

.milestone-track.animate-line .milestone-progress-line{
    width:100%;
}

/* CARD */

.milestone-card{
    position:relative;

    min-width:220px;
    max-width:350px;

    background:#fff;
    border:1px solid #e7e1d7;

    scroll-snap-align:start;

    transition:.35s ease;

    z-index:3;
}

.milestone-card:hover{
    transform:translateY(-8px);
}

/* STEP NUMBER */

.milestone-card::after{
    content:attr(data-step);

    position:absolute;
    top:-18px;
    left:22px;

    font-family:'Poppins',sans-serif;
    font-size:12px;
    font-weight:700;
    letter-spacing:2px;

    color:#0f7b51;
}

/* IMAGE */

.milestone-thumb{
    height:150px;
    overflow:hidden;
}

.milestone-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.6s ease;
}

.milestone-card:hover img{
    transform:scale(1.08);
}

/* CONTENT */

.milestone-content{
    padding:22px;
}

.milestone-date{
    display:block;

    margin-bottom:6px;

    font-size:11px;
    font-weight:700;
    letter-spacing:2px;

    color:#888;
}

.milestone-tag{
    display:block;

    margin-bottom:5px;

    font-size:11px;
    font-weight:700;
    letter-spacing:2px;

    color:#0f7b51;

    text-transform:uppercase;
}

.milestone-card h3{
    font-size:15px;
    line-height:1.35;
    margin-bottom:10px;
    margin-top:5px;
}

.milestone-card p{
    font-size:14px;
    line-height:1.6;
    color:#555;
}

/* CURRENT CARD */

.milestone-card.current{
    background:#0a3d2b;
}

.milestone-card.current::after{
    color:#c9a84c;
}

.milestone-card.current h3,
.milestone-card.current p,
.milestone-card.current .milestone-tag{
    color:white;
}

.milestone-card.current .milestone-date{
    color:#c9a84c;
}

/* CTA BUTTON */

.milestone-cta{
    margin-top:40px;
    text-align:center;
}

.btn-milestone-cta{
    display:inline-block;

    padding:14px 34px;

    font-family:'Poppins',sans-serif;
    font-size:13px;
    font-weight:700;
    letter-spacing:1px;
    text-transform:uppercase;
    text-decoration:none;

    color:#fff;
    background:#0f7b51;
    border:1px solid #0f7b51;
    border-radius:2px;

    transition:.3s ease;
}

.btn-milestone-cta:hover{
    color:#0f7b51;
    background:transparent;
}

/* RESPONSIVE */

@media(max-width:768px){

    .milestones-horizontal{
        padding:70px 0;
    }

    .milestone-intro{
        margin-bottom:40px;
    }

    .milestone-intro .lead{
        font-size:16px;
    }

    .milestone-track{
        gap:24px;
        margin:0;
        padding:45px 0 25px;
    }

    .milestone-track::before,
    .milestone-progress-line{
        top:108px;
    }

    .milestone-card{
        min-width:270px;
        max-width:270px;
    }

    .milestone-thumb{
        height:140px;
    }

    .milestone-nav{
        width:38px;
        height:38px;
    }

    .milestone-nav-prev{
        left:0;
    }

    .milestone-nav-next{
        right:0;
    }
}
</style>
<!-- ===================================
     MILESTONES
=================================== -->
<section class="milestones-horizontal pt-3" id="milestones">

    <div class="container pt-3">

        <!-- Intro -->
        <div class="milestone-intro fade-up">
            <p class="lead"><?php echo esc_html( $roha_milestones_intro_text ); ?></p>
        </div>

      <!-- Timeline -->
<div class="milestone-slider">

<button type="button" class="milestone-nav milestone-nav-prev" aria-label="Previous milestone">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
</button>

<div class="milestone-track">

    <!-- Animated Progress Line -->
    <div class="milestone-progress-line"></div>

    <?php foreach ( $roha_milestones as $roha_milestone ) :
        $roha_milestone_image = ! empty( $roha_milestone['thumbnail']['url'] ) ? $roha_milestone['thumbnail']['url'] : '';
        $roha_milestone_class = 'milestone-card fade-up' . ( ! empty( $roha_milestone['is_current'] ) ? ' current' : '' );
        ?>
    <article class="<?php echo esc_attr( $roha_milestone_class ); ?>" data-step="<?php echo esc_attr( $roha_milestone['step_number'] ); ?>">

        <?php if ( $roha_milestone_image ) : ?>
        <div class="milestone-thumb">
            <img src="<?php echo esc_url( $roha_milestone_image ); ?>" alt="<?php echo esc_attr( $roha_milestone['title'] ); ?>">
        </div>
        <?php endif; ?>

        <div class="milestone-content">
            <h3><?php echo esc_html( $roha_milestone['title'] ); ?></h3>
        </div>

    </article>
    <?php endforeach; ?>

</div>

<button type="button" class="milestone-nav milestone-nav-next" aria-label="Next milestone">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
</button>

</div>

        <?php if ( ! empty( $roha_milestones_cta_link ) ) : ?>
        <div class="milestone-cta fade-up">
            <a class="btn-milestone-cta" href="<?php echo esc_url( $roha_milestones_cta_link ); ?>">
                <?php echo esc_html( $roha_milestones_cta_label ); ?>
            </a>
        </div>
        <?php endif; ?>

    </div>

</section>
