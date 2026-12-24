<?php
/**
 * ========== REGISTER INTEREST ==========
 * Content editable on this page's edit screen, Form tab.
 * The field labels/placeholders are functional, not editorial, so they
 * stay fixed in code — the surrounding copy and the Specialty / phone
 * country code dropdown lists (uploaded CSV files) are ACF-driven. Submits to
 * roha_handle_career_form_submit() in inc/career-form.php, which stores the
 * application and emails the Form Settings notification address; the
 * success block below is rendered after that handler redirects back here.
 */

$roha_career_form_eyebrow = get_field( 'career_form_eyebrow' ) ?: 'Get in touch';
$roha_career_form_heading = get_field( 'career_form_heading' ) ?: 'Register your interest';
$roha_career_form_desc    = get_field( 'career_form_desc' ) ?: 'Positions at Roha are advertised here first — before any external job board. Register now and our HR team will reach out when a role matching your background becomes available. All fields marked with an asterisk are required.';
$roha_career_form_button  = get_field( 'career_form_button_label' ) ?: 'Submit expression of interest';
$roha_career_form_note    = get_field( 'career_form_note' ) ?: '';

$roha_career_form_success_heading = get_field( 'career_form_success_heading' ) ?: 'Thank you — we\'ve received your interest.';
$roha_career_form_success_text    = get_field( 'career_form_success_text' ) ?: 'Our HR team will be in touch when a role matching your profile opens. In the meantime, follow our latest news on the <a href="' . esc_url( roha_page_url( 'news-media' ) ) . '">Roha Newsroom</a>.';

// Dropdown lists come from CSV files uploaded on the Form tab; the theme's
// assets/data/ copies are used when none is uploaded. Specialties: one per
// row. Phone codes: Country, Code per row — the first is pre-selected. Excel
// strips the + from codes like +251, so it is added back here.
$roha_career_form_specialties = array();
foreach ( roha_career_form_csv_rows( 'career_form_specialties_file', 'career-specialties.csv', '/^speciali?t(y|ies)$/i' ) as $roha_row ) {
    $roha_career_form_specialties[] = $roha_row[0];
}

$roha_career_form_phone_codes = array();
foreach ( roha_career_form_csv_rows( 'career_form_phone_codes_file', 'career-phone-codes.csv', '/^countr(y|ies)$/i' ) as $roha_row ) {
    $roha_code = preg_replace( '/[^\d]/', '', $roha_row[1] ?? '' );
    if ( '' !== $roha_code ) {
        $roha_career_form_phone_codes[] = array( $roha_row[0], '+' . $roha_code );
    }
}

$roha_career_form_status = roha_form_status( 'career' );

// With the portal's address set (inc/portal.php), registration happens on careers.roha.health:
// it takes the CV and the brief's questions. The section then shows a button instead of the form.
$roha_career_portal_register = roha_portal_register_url( 'roha-careers-page' );
if ( $roha_career_portal_register ) {
    $roha_career_form_desc = trim( str_replace( 'All fields marked with an asterisk are required.', '', $roha_career_form_desc ) );
}
?>
<!-- REGISTER INTEREST -->
<section class="career-section career-section-soft" id="register">
    <div class="career-wrap">
        <div class="career-form-header">
            <div class="career-eyebrow"><?php echo esc_html( $roha_career_form_eyebrow ); ?></div>
            <h2><?php echo esc_html( $roha_career_form_heading ); ?></h2>
            <p><?php echo esc_html( $roha_career_form_desc ); ?></p>
        </div>
        <div class="career-form-container" id="career-form">
            <?php if ( $roha_career_portal_register ) : ?>
            <div class="career-form-success career-portal-cta">
                <div class="career-form-success-check"><i class="fa-solid fa-user-plus"></i></div>
                <h3>Register on our careers portal</h3>
                <p>Tell us about your expertise and the roles you would like, and attach your CV. It takes a few minutes, and you get a registration ID by email.</p>
                <p><a href="<?php echo esc_url( $roha_career_portal_register ); ?>" class="career-btn career-btn-accent">Register your interest</a></p>
            </div>
            <?php elseif ( 'success' === $roha_career_form_status ) : ?>
            <div class="career-form-success" role="alert" aria-live="polite">
                <div class="career-form-success-check"><i class="fa-solid fa-check"></i></div>
                <h3><?php echo esc_html( $roha_career_form_success_heading ); ?></h3>
                <p><?php echo wp_kses_post( $roha_career_form_success_text ); ?></p>
            </div>
            <?php else : ?>
            <?php if ( 'error' === $roha_career_form_status ) : ?>
                <p class="career-form-notice career-form-notice--error"><?php echo esc_html( roha_form_error_message() ); ?></p>
            <?php endif; ?>
            <form id="careerForm" class="career-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
                <input type="hidden" name="action" value="roha_career_submit">
                <?php wp_nonce_field( 'roha_career_form', 'roha_career_form_nonce' ); ?>
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label for="career-hp">Leave this field empty</label>
                    <input type="text" id="career-hp" name="roha_career_hp" tabindex="-1" autocomplete="off">
                </div>
                <div class="career-form-grid">

                    <div class="career-fg" id="career-fg-fn">
                        <label for="career-fn">First name *</label>
                        <input id="career-fn" name="first_name" type="text" placeholder="Selam" autocomplete="given-name">
                        <span class="career-field-err">Please enter your first name.</span>
                    </div>

                    <div class="career-fg" id="career-fg-ln">
                        <label for="career-ln">Last name *</label>
                        <input id="career-ln" name="last_name" type="text" placeholder="Tadesse" autocomplete="family-name">
                        <span class="career-field-err">Please enter your last name.</span>
                    </div>

                    <div class="career-fg" id="career-fg-em">
                        <label for="career-em">Email address *</label>
                        <input id="career-em" name="email" type="email" placeholder="selam@example.com" autocomplete="email">
                        <span class="career-field-err">Please enter a valid email address.</span>
                    </div>

                    <div class="career-fg">
                        <label for="career-ph">Phone number</label>
                        <div class="career-phone">
                            <select id="career-ph-code" name="phone_code" aria-label="Country code" autocomplete="tel-country-code">
                                <?php foreach ( $roha_career_form_phone_codes as $roha_code ) : ?>
                                <option value="<?php echo esc_attr( $roha_code[1] ); ?>"><?php echo esc_html( trim( $roha_code[0] . ' (' . $roha_code[1] . ')' ) ); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input id="career-ph" name="phone" type="tel" placeholder="91 234 5678" autocomplete="tel-national">
                        </div>
                    </div>

                    <div class="career-fg" id="career-fg-sp">
                        <label for="career-sp">Specialty or area of interest *</label>
                        <select id="career-sp" name="specialty">
                            <option value="">Select a specialty…</option>
                            <?php foreach ( $roha_career_form_specialties as $roha_specialty ) : ?>
                            <option value="<?php echo esc_attr( $roha_specialty ); ?>"><?php echo esc_html( $roha_specialty ); ?></option>
                            <?php endforeach; ?>
                            <option value="__other">Other (please specify)</option>
                        </select>
                        <input id="career-sp-other" name="specialty_other" type="text" placeholder="Please specify your specialty" hidden>
                        <span class="career-field-err">Please select your specialty or area of interest.</span>
                    </div>

                    <div class="career-fg">
                        <label for="career-loc">Current location</label>
                        <input id="career-loc" name="location" type="text" placeholder="e.g. Addis Ababa / Nairobi / London" autocomplete="country-name">
                    </div>

                    <div class="career-fg career-full">
                        <label for="career-msg">Tell us about yourself</label>
                        <textarea id="career-msg" name="message" placeholder="Your background, what draws you to Roha, and what you would bring to the team. This helps us reach out with the right opportunity."></textarea>
                    </div>

                    <div class="career-form-footer">
                        <button type="submit" class="career-btn career-btn-primary" style="padding:14px 40px;font-size:14px"><?php echo esc_html( $roha_career_form_button ); ?></button>
                        <p class="career-form-note"><?php echo wp_kses_post( $roha_career_form_note ); ?></p>
                    </div>

                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
(function(){
  var form=document.getElementById('careerForm');
  if(!form)return;
  function req(id,check){
    var fg=document.getElementById('career-fg-'+id);
    var el=document.getElementById('career-'+id);
    if(!fg||!el)return true;
    var pass=check(el.value.trim());
    fg.classList.toggle('career-err',!pass);
    return pass;
  }
  function clean(id){var fg=document.getElementById('career-fg-'+id);if(fg)fg.classList.remove('career-err')}
  var sp=document.getElementById('career-sp');
  var spOther=document.getElementById('career-sp-other');
  ['fn','ln','em','sp','sp-other'].forEach(function(id){
    var el=document.getElementById('career-'+id);
    if(el)el.addEventListener('input',function(){clean(id==='sp-other'?'sp':id)});
  });
  if(sp&&spOther)sp.addEventListener('change',function(){
    spOther.hidden=sp.value!=='__other';
    if(!spOther.hidden)spOther.focus();
  });
  form.addEventListener('submit',function(e){
    var v1=req('fn',function(v){return v.length>0});
    var v2=req('ln',function(v){return v.length>0});
    var v3=req('em',function(v){return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)});
    var v4=req('sp',function(v){return v.length>0&&(v!=='__other'||spOther.value.trim().length>0)});
    if(!(v1&&v2&&v3&&v4)){
      e.preventDefault();
      var first=form.querySelector('.career-fg.career-err select, .career-fg.career-err input:not([hidden])');
      if(first)first.focus();
    }
  });
})();
</script>
