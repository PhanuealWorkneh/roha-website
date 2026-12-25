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
 * The entry and the optional CV are then sent to the Roha Health Portal's
 * talent pool (inc/portal-sync.php), when it is connected.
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

// "How did you hear about us": the same list as the portal's form (assets/data/career-sources.csv).
$roha_career_form_sources = array();
foreach ( roha_career_form_csv_rows( 'career_form_sources_file', 'career-sources.csv', '/^how did you hear/i' ) as $roha_row ) {
    $roha_career_form_sources[] = $roha_row[0];
}

$roha_career_form_status = roha_form_status( 'career' );
$roha_career_cv_mb       = ROHA_CAREER_CV_MAX_BYTES / 1024 / 1024;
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
            <?php if ( 'success' === $roha_career_form_status ) : ?>
            <div class="career-form-success" role="alert" aria-live="polite">
                <div class="career-form-success-check"><i class="fa-solid fa-check"></i></div>
                <h3><?php echo esc_html( $roha_career_form_success_heading ); ?></h3>
                <p><?php echo wp_kses_post( $roha_career_form_success_text ); ?></p>
            </div>
            <?php else : ?>
            <?php if ( 'error' === $roha_career_form_status ) : ?>
                <p class="career-form-notice career-form-notice--error"><?php echo esc_html( roha_form_error_message() ); ?></p>
            <?php endif; ?>
            <form id="careerForm" class="career-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" novalidate>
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

                    <div class="career-fg" id="career-fg-yr">
                        <label for="career-yr">Years of relevant job experience *</label>
                        <input id="career-yr" name="years" type="number" min="0" max="60" step="1" inputmode="numeric" placeholder="e.g. 5">
                        <span class="career-field-err">Please enter a whole number from 0 to 60.</span>
                    </div>

                    <div class="career-fg" id="career-fg-src">
                        <label for="career-src">How did you hear about us? *</label>
                        <select id="career-src" name="source">
                            <option value="">Select one…</option>
                            <?php foreach ( $roha_career_form_sources as $roha_source ) : ?>
                            <option value="<?php echo esc_attr( $roha_source ); ?>"><?php echo esc_html( $roha_source ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="career-field-err">Please tell us how you heard about us.</span>
                    </div>

                    <div class="career-fg career-full">
                        <label for="career-msg">Tell us about yourself</label>
                        <textarea id="career-msg" name="message" maxlength="2000" placeholder="Your background, what draws you to Roha, and what you would bring to the team. This helps us reach out with the right opportunity."></textarea>
                    </div>

                    <div class="career-fg career-full" id="career-fg-cv">
                        <label for="career-cv">Your CV (optional)</label>
                        <input id="career-cv" name="cv" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" data-max="<?php echo esc_attr( ROHA_CAREER_CV_MAX_BYTES ); ?>">
                        <span class="career-field-hint">PDF or Word (PDF, DOC, DOCX), up to <?php echo esc_html( $roha_career_cv_mb ); ?> MB.</span>
                        <span class="career-field-err">Please attach a PDF or Word file smaller than <?php echo esc_html( $roha_career_cv_mb ); ?> MB.</span>
                    </div>

                    <div class="career-fg career-full career-consent" id="career-fg-ok">
                        <label for="career-ok" class="career-check">
                            <input id="career-ok" name="consent" type="checkbox" value="1">
                            <span><?php echo esc_html( roha_career_consent_text() ); ?> *</span>
                        </label>
                        <span class="career-field-err">Please tick the box to agree.</span>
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
  ['fn','ln','em','sp','sp-other','yr','src','cv','ok'].forEach(function(id){
    var el=document.getElementById('career-'+id);
    if(el)el.addEventListener(id==='cv'||id==='ok'||id==='src'?'change':'input',function(){clean(id==='sp-other'?'sp':id)});
  });
  var cv=document.getElementById('career-cv');
  var ok=document.getElementById('career-ok');
  function cvOk(){
    if(!cv||!cv.files||!cv.files.length)return true;
    var f=cv.files[0];
    return /\.(pdf|docx?)$/i.test(f.name)&&f.size>0&&f.size<=parseInt(cv.getAttribute('data-max'),10);
  }
  if(sp&&spOther)sp.addEventListener('change',function(){
    spOther.hidden=sp.value!=='__other';
    if(!spOther.hidden)spOther.focus();
  });
  form.addEventListener('submit',function(e){
    var v1=req('fn',function(v){return v.length>0});
    var v2=req('ln',function(v){return v.length>0});
    var v3=req('em',function(v){return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)});
    var v4=req('sp',function(v){return v.length>0&&(v!=='__other'||spOther.value.trim().length>0)});
    var v5=req('yr',function(v){return /^\d{1,2}$/.test(v)&&parseInt(v,10)<=60});
    var v6=req('src',function(v){return v.length>0});
    var v7=cvOk();document.getElementById('career-fg-cv').classList.toggle('career-err',!v7);
    var v8=!!(ok&&ok.checked);document.getElementById('career-fg-ok').classList.toggle('career-err',!v8);
    if(!(v1&&v2&&v3&&v4&&v5&&v6&&v7&&v8)){
      e.preventDefault();
      var first=form.querySelector('.career-fg.career-err select, .career-fg.career-err input:not([hidden]), .career-fg.career-err textarea');
      if(first)first.focus();
    }
  });
})();
</script>
