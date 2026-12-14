		<footer class="main-footer">
			<div class="container">
        <nav>
  				<div class="row">
  					<?php /* Footer Navigation - Find */
  						wp_nav_menu( array(
  						  'theme_location'		=> 'footer-menu-find',
  						  'menu' 				=> 'Footer Menu Find',
  						  'depth'				=> 2,
  						  'container'			=> 'div',
  						  'container_class'		=> 'col-sm-3',
  						  'menu_class' 			=> 'Find',)
  						  // 'fallback_cb'      	=> 'wp_bootstrap_navwalker::fallback',
  						  //Process nav menu using our custom nav walker
  						  // 'walker' => new wp_bootstrap_navwalker())
  						);
  					?>
  					<?php /* Footer Navigation - Find */
  						wp_nav_menu( array(
  						  'theme_location'		=> 'footer-menu-services',
  						  'menu' 				=> 'Footer Menu Services',
  						  'depth'				=> 2,
  						  'container'			=> 'div',
  						  'container_class'		=> 'col-sm-3',
  						  'menu_class' 			=> 'Services',)
  						  // 'fallback_cb'      	=> 'wp_bootstrap_navwalker::fallback',
  						  //Process nav menu using our custom nav walker
  						  // 'walker' => new wp_bootstrap_navwalker())
  						);
  					?>
  					<?php /* Footer Navigation - About */
  						wp_nav_menu( array(
  						  'theme_location'		=> 'footer-menu-about',
  						  'menu' 				=> 'Footer Menu About',
  						  'depth'				=> 2,
  						  'container'			=> 'div',
  						  'container_class'		=> 'col-sm-3',
  						  'menu_class' 			=> 'About',)
  						  // 'fallback_cb'      	=> 'wp_bootstrap_navwalker::fallback',
  						  //Process nav menu using our custom nav walker
  						  // 'walker' => new wp_bootstrap_navwalker())
  						);
  					?>
  					<?php /* Footer Navigation - Help */
  						wp_nav_menu( array(
  						  'theme_location'		=> 'footer-menu-help',
  						  'menu' 				=> 'Footer Menu Help',
  						  'depth'				=> 2,
  						  'container'			=> 'div',
  						  'container_class'		=> 'col-sm-3',
  						  'menu_class' 			=> 'Help',)
  						  // 'fallback_cb'      	=> 'wp_bootstrap_navwalker::fallback',
  						  //Process nav menu using our custom nav walker
  						  // 'walker' => new wp_bootstrap_navwalker())
  						);
  					?>
  				</div>
        </nav>
			</div>
			<div class="social-btn-group">
        <a class="facebook-btn" href="https://www.facebook.com/ucflibraries/" target="_blank"><i class="fa fa-facebook-square"></i><span class="visually-hidden">Follow on Facebook</span></a>
        <!-- <a class="twitter-btn" href="https://twitter.com/UCFLibrary"  target="_blank"><i class="fa fa-twitter-square"></i><span class="visually-hidden">Follow on Twitter</span></a> -->
        <a class="instagram-btn"  href="https://www.instagram.com/ucflibraries/" target="_blank"><i class="fa fa-instagram"></i><span class="visually-hidden">Follow us on Instagram</span></a>
        <!-- <a class="tumblr-btn" href="http://ucflibrary.tumblr.com/" target="_blank"><i class="fa fa-tumblr-square"></i><span class="visually-hidden">Follow us on Tumblr</span></a> -->
        <a class="vimeo-btn"  href="https://vimeo.com/ucflibraries" target="_blank"><i class="fa fa-vimeo-square"></i><span class="visually-hidden">Follow us on Vimeo</span></a>
			</div>
			<div class="brand">
				<img src="<?php echo get_template_directory_uri() ?>/images/Library-RGB-Bold-Gold-White-Text.png" alt="UCF Library"><br>
			</div>
			<p style="margin-top: 2em; text-align: center; color:#ccc;">Copyright ©<?php echo date("Y"); ?> UCF Library</p>
		</footer>
		<?php wp_footer(); ?>
				<button
			type="button"
			id="back-to-top"
			class="scroll-top fade"
			aria-label="Back to top">
			<i class="fa fa-solid fa-arrow-up" aria-hidden="true"></i>
		</button>
		<div id="libchat_f2c66578fad19608e948deeac0560c14"></div>
	</body>
</html>


