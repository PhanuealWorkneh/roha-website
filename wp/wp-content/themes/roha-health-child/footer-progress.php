<!-- ========== FOOTER - PROGRESS PAGE ========== -->
<footer style="background:#003854;color:rgba(255,255,255,.78);padding:56px 0 32px;font-size:13px;margin-top:0;">
    <div style="max-width:1180px;margin:0 auto;padding:0 32px;">
        <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:56px;margin-bottom:40px;">
            <div>
                <div style="display:flex;align-items:center;gap:10px;color:#fff;font-family:'Poppins',Arial,sans-serif;font-weight:700;font-size:15px;margin-bottom:16px;">
                    <span style="width:30px;height:30px;border:1.5px solid rgba(255,255,255,.8);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <span style="width:8px;height:8px;background:#F6F222;border-radius:1px;transform:rotate(45deg);"></span>
                    </span>
                    ROHA HEALTH
                </div>
                <div style="font-family:'Poppins',Arial,sans-serif;font-weight:600;font-size:13px;color:#fff;margin-bottom:8px;">Visit Us</div>
                <?php
                $roha_progress_phone = get_theme_mod( 'roha_footer_phone', '+251 1163 93 910' );
                $roha_progress_email = get_theme_mod( 'roha_footer_email', 'info@rohahealth.com' );
                $roha_progress_tel   = preg_replace( '/[^0-9+]/', '', $roha_progress_phone );
                ?>
                <p style="margin:0 0 14px;color:rgba(255,255,255,.7);font-size:13px;line-height:1.6;"><?php echo esc_html( get_theme_mod( 'roha_footer_address_progress', '379 Cape Verde Street, A4 Building, 6th Floor, Addis Ababa' ) ); ?></p>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <a href="tel:<?php echo esc_attr( $roha_progress_tel ); ?>" style="color:rgba(255,255,255,.85);text-decoration:none;font-size:13px;"><?php echo esc_html( $roha_progress_phone ); ?></a>
                    <a href="mailto:<?php echo esc_attr( $roha_progress_email ); ?>" style="color:rgba(255,255,255,.85);text-decoration:none;font-size:13px;"><?php echo esc_html( $roha_progress_email ); ?></a>
                </div>
            </div>
            <div>
                <div style="font-family:'Poppins',Arial,sans-serif;font-weight:600;font-size:13px;color:#fff;margin-bottom:12px;">Quick Links</div>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer_progress',
                    'container'      => false,
                    'menu_class'     => 'footer-progress-quicklinks',
                    'items_wrap'     => '<ul id="%1$s" class="%2$s" style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px;">%3$s</ul>',
                    'depth'          => 1,
                    'fallback_cb'    => 'roha_footer_progress_nav_fallback',
                ) );
                ?>
            </div>
        </div>
        <div style="border-top:1px solid rgba(255,255,255,.14);padding-top:22px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:12.5px;color:rgba(255,255,255,.6);">
            <span>© <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_theme_mod( 'roha_footer_copyright_progress', 'Roha Medical Campus' ) ); ?>. All rights reserved.</span>
            <div style="display:flex;gap:16px;">
                <?php
                $roha_social_links = array(
                    'linkedin'  => array( 'label' => 'LinkedIn', 'default' => '#' ),
                    'twitter'   => array( 'label' => 'X', 'default' => '#' ),
                    'instagram' => array( 'label' => 'Instagram', 'default' => '#' ),
                    'facebook'  => array( 'label' => 'Facebook', 'default' => '#' ),
                );
                foreach ( $roha_social_links as $roha_social_key => $roha_social ) :
                    $roha_social_url = get_theme_mod( 'roha_footer_social_' . $roha_social_key, '' );
                    if ( empty( $roha_social_url ) ) {
                        $roha_social_url = $roha_social['default'];
                    }
                    ?>
                    <a href="<?php echo esc_url( $roha_social_url ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $roha_social['label'] ); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const navbar = document.getElementById('mainNavbar');
  const navLinks = document.getElementById('navLinks');
  const expandMenuBtn = document.getElementById('expandMenuBtn');
  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  const sideDrawer = document.getElementById('sideDrawer');
  const overlay = document.getElementById('sidebarOverlay');
  const closeSidebarBtn = document.getElementById('closeSidebarBtn');
  let isMenuExpanded = false;

  if (expandMenuBtn) {
    expandMenuBtn.addEventListener('click', function() {
      isMenuExpanded = !isMenuExpanded;
      navLinks.classList.toggle('active', isMenuExpanded);
      const icon = isMenuExpanded ? 'fa-chevron-circle-up' : 'fa-chevron-circle-down';
      const label = isMenuExpanded ? 'CLOSE' : 'MENU';
      expandMenuBtn.innerHTML = `<i class="fas ${icon}"></i>&nbsp;<span style="font-size:0.65rem;font-family:'Poppins',sans-serif;font-weight:700;letter-spacing:0.12em;">${label}</span>`;
    });
  }

  function openSidebar() { sideDrawer.classList.add('open'); overlay.classList.add('active'); document.body.style.overflow='hidden'; }
  function closeSidebar() { sideDrawer.classList.remove('open'); overlay.classList.remove('active'); document.body.style.overflow=''; }
  if (sidebarToggleBtn) sidebarToggleBtn.onclick = openSidebar;
  if (overlay) overlay.onclick = closeSidebar;
  if (closeSidebarBtn) closeSidebarBtn.onclick = closeSidebar;
  document.querySelectorAll('.sidebar-menu a').forEach(link => link.addEventListener('click', closeSidebar));

  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  });
});

// Smooth anchor scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const hash = this.getAttribute('href');
    if (hash === '#' || hash === 'javascript:void(0)') return;
    const target = document.querySelector(hash);
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
