<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the id=main div and all content after
 *
 * @package GWT
 * @since Government Website Template 2.0
 * eol-89
 */
?>


<!-- agency footer -->
<?php if(is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') ||
is_active_sidebar('footer-4')): ?>
<div id="footer" class="anchor" name="agencyfooter" >
  <div id="supplementary" class="row">
    <?php if(is_active_sidebar('footer-1')): ?>
    <div class="<?php govph_displayoptions( 'govph_position_agency_footer' ); ?>" role="complementary" >
      <?php do_action( 'before_sidebar' ); ?>
      <?php dynamic_sidebar( 'footer-1' ) ?>
    </div>
    <?php endif; // if active footer-1 ?>

    <?php if(is_active_sidebar('footer-2')): ?>
    <div class="<?php govph_displayoptions( 'govph_position_agency_footer' ); ?>" role="complementary" >
      <?php do_action( 'before_sidebar' ); ?>
      <?php dynamic_sidebar( 'footer-2' ) ?>
    </div>
    <?php endif; // if active footer-2 ?>

    <?php if(is_active_sidebar('footer-3')): ?>
    <div class="<?php govph_displayoptions( 'govph_position_agency_footer' ); ?>" role="complementary" >
      <?php do_action( 'before_sidebar' ); ?>
      <?php dynamic_sidebar( 'footer-3' ) ?>
    </div>
    <?php endif; // if active footer-3 ?>

    <?php if(is_active_sidebar('footer-4')): ?>
    <div class="<?php govph_displayoptions( 'govph_position_agency_footer' ); ?>" role="complementary" >
      <?php do_action( 'before_sidebar' ); ?>
      <?php dynamic_sidebar( 'footer-4' ) ?>
    </div>
    <?php endif; // if active footer-4 ?>
  </div>
</div>
<?php endif; ?>

<!-- standard footer -->
<footer id="gwt-standard-footer">
  <div class="row">
    <section class="large-4 medium-4 columns">
      <div class="republic-footer-brand">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/images/govph-seal-mono-footer-transparent.png' ); ?>" alt="Seal of the Republic of the Philippines">
        <div>
          <h3>Republic of the Philippines</h3>
          <p>All content is in the public domain unless otherwise stated.</p>
        </div>
      </div>
    </section>

    <section class="large-4 medium-4 columns">
      <h3>About GOVPH</h3>
      <p>Learn more about the Philippine government, its structure, how government works and the people behind it.</p>
      <ul>
        <li><a href="https://www.gov.ph/">GOV.PH</a></li>
        <li><a href="https://www.gov.ph/data">Open Data Portal</a></li>
        <li><a href="https://www.officialgazette.gov.ph/">Official Gazette</a></li>
      </ul>
    </section>

    <section class="large-4 medium-4 columns">
      <h3>Government Links</h3>
      <ul>
        <li><a href="https://op-proper.gov.ph/">Office of the President</a></li>
        <li><a href="https://ovp.gov.ph/">Office of the Vice President</a></li>
        <li><a href="https://www.senate.gov.ph/">Senate of the Philippines</a></li>
        <li><a href="https://www.congress.gov.ph/">House of Representatives</a></li>
        <li><a href="https://sc.judiciary.gov.ph/">Supreme Court</a></li>
        <li><a href="https://ca.judiciary.gov.ph/">Court of Appeals</a></li>
        <li><a href="https://sb.judiciary.gov.ph/">Sandiganbayan</a></li>
      </ul>
    </section>
  </div>
</footer>
<footer class="site-copyright" aria-label="Copyright notice">
  <div class="row">
    <div class="columns">
      <p>All rights reserved.</p>
    </div>
  </div>
</footer>
<!-- end standard footer -->
</div><!-- #off-canvass-content -->
</div><!-- #off-canvass-wrapper inner -->
</div><!-- #off-canvass-wrapper -->

<!-- philippine standard time script-->
<script type="text/javascript" id="gwt-pst">
(function(d, eId) {
	var js, gjs = d.getElementById(eId);
	js = d.createElement('script'); js.id = 'gwt-pst-jsdk';
	js.src = "//gwhs.i.gov.ph/pst/gwtpst.js?"+new Date().getTime();
	gjs.parentNode.insertBefore(js, gjs);
}(document, 'gwt-pst'));

var gwtpstReady = function(){
	var firstPst = new gwtpstTime('pst-time');
}
</script>
<!-- end philippine standard time -->

<?php wp_footer(); ?>

<div><a href="#page" id="back-to-top" style="display: inline;"><i class="fa fa-arrow-circle-up fa-2x"></i></a></div>
</body>
</html>