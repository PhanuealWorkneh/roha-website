<!-- REGISTER INTEREST -->
<section class="career-section career-section-soft" id="register">
    <div class="career-wrap">
        <div class="career-form-header">
            <div class="career-eyebrow">Get in touch</div>
            <h2>Register your interest</h2>
            <p>Positions at Roha are advertised here first — before any external job board. Register now and our HR team will reach out when a role matching your background becomes available. All fields marked with an asterisk are required.</p>
        </div>
        <div class="career-form-container">
            <form id="careerForm" class="career-form" novalidate>
                <div class="career-form-grid">

                    <div class="career-fg" id="career-fg-fn">
                        <label for="career-fn">First name *</label>
                        <input id="career-fn" type="text" placeholder="Selam" autocomplete="given-name">
                        <span class="career-field-err">Please enter your first name.</span>
                    </div>

                    <div class="career-fg" id="career-fg-ln">
                        <label for="career-ln">Last name *</label>
                        <input id="career-ln" type="text" placeholder="Tadesse" autocomplete="family-name">
                        <span class="career-field-err">Please enter your last name.</span>
                    </div>

                    <div class="career-fg" id="career-fg-em">
                        <label for="career-em">Email address *</label>
                        <input id="career-em" type="email" placeholder="selam@example.com" autocomplete="email">
                        <span class="career-field-err">Please enter a valid email address.</span>
                    </div>

                    <div class="career-fg">
                        <label for="career-ph">Phone number</label>
                        <input id="career-ph" type="tel" placeholder="+251 91 234 5678" autocomplete="tel">
                    </div>

                    <div class="career-fg" id="career-fg-sp">
                        <label for="career-sp">Specialty or area of interest *</label>
                        <input id="career-sp" type="text" placeholder="e.g. Interventional Cardiology / Hospital Administration">
                        <span class="career-field-err">Please enter your specialty or area of interest.</span>
                    </div>

                    <div class="career-fg">
                        <label for="career-loc">Current location</label>
                        <input id="career-loc" type="text" placeholder="e.g. Addis Ababa / Nairobi / London" autocomplete="country-name">
                    </div>

                    <div class="career-fg career-full">
                        <label for="career-msg">Tell us about yourself</label>
                        <textarea id="career-msg" placeholder="Your clinical background, what draws you to Roha, and what you would bring to the team. This helps us reach out with the right opportunity."></textarea>
                    </div>

                    <div class="career-form-footer">
                        <button type="submit" class="career-btn career-btn-primary" style="padding:14px 40px;font-size:14px">Submit expression of interest</button>
                        <p class="career-form-note">Your details are stored securely and shared only with the Roha Medical Campus HR team.<br>We do not share your information with third parties.</p>
                    </div>

                </div>
            </form>
            <div class="career-form-success" id="careerFormOk" role="alert" aria-live="polite">
                <div class="career-form-success-check"><i class="fa-solid fa-check"></i></div>
                <h3>Thank you — we've received your interest.</h3>
                <p>Our HR team will be in touch when a role matching your profile opens. In the meantime, follow our latest news on the <a href="news-media.php">Roha Newsroom</a>.</p>
            </div>
        </div>
    </div>
</section>

<script>
(function(){
  var form=document.getElementById('careerForm');
  var ok=document.getElementById('careerFormOk');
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
  ['fn','ln','em','sp'].forEach(function(id){
    var el=document.getElementById('career-'+id);
    if(el)el.addEventListener('input',function(){clean(id)});
  });
  form.addEventListener('submit',function(e){
    e.preventDefault();
    var v1=req('fn',function(v){return v.length>0});
    var v2=req('ln',function(v){return v.length>0});
    var v3=req('em',function(v){return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)});
    var v4=req('sp',function(v){return v.length>0});
    if(v1&&v2&&v3&&v4){
      form.style.display='none';
      ok.style.display='block';
    } else {
      var first=form.querySelector('.career-fg.career-err input');
      if(first)first.focus();
    }
  });
})();
</script>
