<?php
/**
 * @package Izzycart Dashboard Widget
 */

if ( ! defined( 'ABSPATH' ) )
	exit;

include_once( ABSPATH . 'wp-admin/includes/plugin.php' );

add_action('wp_dashboard_setup', 'izzycart_welcome_dashboard_widgets');

function izzycart_welcome_dashboard_widgets() {
global $wp_meta_boxes;

wp_add_dashboard_widget('izzycart_welcome_widget', __('Welcome To Your Dashboard', 'eventsbyrsquare-core'), 'izzycart_welcome_box');
}

function izzycart_welcome_box() {
	$email_ico = IzzycartCore()->plugin_url() .'assets/images/gmail.png';
	$skype_ico = IzzycartCore()->plugin_url() .'assets/images/skype.png';
	$fiverr_ico = IzzycartCore()->plugin_url() .'assets/images/fiverr.png';
	$whatsapp_ico = IzzycartCore()->plugin_url() .'assets/images/whatsapp.png';
	$customize2_ico = IzzycartCore()->plugin_url() .'assets/images/customize-site-2.png';
	$newPost_ico = IzzycartCore()->plugin_url() .'assets/images/add-new-post.png';
	$newPage_ico = IzzycartCore()->plugin_url() .'assets/images/add-new-page.png';
	$ViewPost_ico = IzzycartCore()->plugin_url() .'assets/images/view-all-post-2.png';
	$ViewPage_ico = IzzycartCore()->plugin_url() .'assets/images/view-all-page-2.png';
	$editForm_ico = IzzycartCore()->plugin_url() .'assets/images/contact-form-7-ico.png';
	$allproduct_ico = IzzycartCore()->plugin_url() .'assets/images/all-product-ico.png';
	$addproduct_ico = IzzycartCore()->plugin_url() .'assets/images/add-new-product-ico.png';
	$vieworders_ico = IzzycartCore()->plugin_url() .'assets/images/view-orders-ico.png';
	$managecoupon_ico = IzzycartCore()->plugin_url() .'assets/images/coupons-ico.png';
	$editcomments_ico = IzzycartCore()->plugin_url() .'assets/images/comment.png';
	$gravityForms_ico = IzzycartCore()->plugin_url() .'assets/images/gravity-forms.png';

	ob_start();
	?>
		<div class="welcome-widget_wrap">
			<div class="welcome_heading">
				<h3><?php _e('Thank you for choosing Us', 'eventsbyrsquare-core'); ?></h3>
				<div class="sub_heading"><?php _e('I\'ve put together some useful links to get you started.', 'eventsbyrsquare-core'); ?></div>
				<div class="links">
                    <a href="<?php  echo admin_url('edit.php?post_type=edenbrooks_property'); ?>" class="useful_link" target="_self" title="View All Properties"><img src="<?php echo $ViewPost_ico; ?>" alt="View All Properties" width="50px" height="auto"><span><?php _e('View All Properties', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('post-new.php?post_type=edenbrooks_property'); ?>" class="useful_link" target="_self" title="Add New Property"><img src="<?php echo $newPost_ico; ?>" alt="Add New Property" width="50px" height="auto"><span><?php _e('Add New Property', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('edit.php?post_type=page'); ?>" class="useful_link" target="_self" title="View All Pages"><img src="<?php echo $ViewPage_ico; ?>" alt="View All Pages" width="50px" height="auto"><span><?php _e('View All Pages', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('post-new.php?post_type=page'); ?>" class="useful_link" target="_self" title="Add New Page"><img src="<?php echo $newPage_ico; ?>" alt="Add New Page" width="50px" height="auto"><span><?php _e('Add New Page', 'eventsbyrsquare-core') ?></span></a>
                    <a href="<?php  echo admin_url('edit.php'); ?>" class="useful_link" target="_self" title="View All Posts"><img src="<?php echo $ViewPost_ico; ?>" alt="View All Posts" width="50px" height="auto"><span><?php _e('View All Posts', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('post-new.php'); ?>" class="useful_link" target="_self" title="Add New Post"><img src="<?php echo $newPost_ico; ?>" alt="Add New Post" width="50px" height="auto"><span><?php _e('Add New Post', 'eventsbyrsquare-core') ?></span></a>

					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a href="<?php  echo admin_url('edit.php?post_type=product'); ?>" class="useful_link" target="_self" title="All Products"><img src="<?php echo $allproduct_ico; ?>" alt="All Products" width="50px" height="auto"><span><?php _e('All Products', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('post-new.php?post_type=product'); ?>" class="useful_link" target="_self" title="Add Product"><img src="<?php echo $addproduct_ico; ?>" alt="Add New Product" width="50px" height="auto"><span><?php _e('Add Product', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('edit.php?post_type=shop_order'); ?>" class="useful_link" target="_self" title="View Orders"><img src="<?php echo $vieworders_ico; ?>" alt="View Orders" width="50px" height="auto"><span><?php _e('View Orders', 'eventsbyrsquare-core') ?></span></a>
					<a href="<?php  echo admin_url('edit.php?post_type=shop_coupon'); ?>" class="useful_link" target="_self" title="View Orders"><img src="<?php echo $managecoupon_ico; ?>" alt="View Orders" width="50px" height="auto"><span><?php _e('Coupon', 'eventsbyrsquare-core') ?></span></a>
					<?php endif; ?>

					<a href="<?php  echo admin_url('edit-comments.php'); ?>" class="useful_link" target="_self" title="Edit Comments"><img src="<?php echo $editcomments_ico; ?>" alt="Comments" width="50px" height="auto"><span><?php _e('Comments', 'eventsbyrsquare-core') ?></span></a>

					<?php if (is_plugin_active( 'contact-form-7/wp-contact-form-7.php' )) : ?>
					<a href="<?php  echo admin_url('admin.php?page=wpcf7'); ?>" class="useful_link" target="_self" title="Contact Form"><img src="<?php echo $editForm_ico; ?>" alt="Contact Form" width="50px" height="auto"><span><?php _e('Contact Form', 'eventsbyrsquare-core') ?></span></a>
					<?php endif; ?>

					<?php if ( class_exists( 'GFForms' ) ) : ?>
					<a href="<?php  echo admin_url('admin.php?page=gf_edit_forms'); ?>" class="useful_link" target="_self" title="Gravity Forms"><img src="<?php echo $gravityForms_ico; ?>" alt="Gravity Forms" width="50px" height="auto"><span><?php _e('Gravity Forms', 'eventsbyrsquare-core') ?></span></a>
					<?php endif; ?>

					<a href="<?php  echo admin_url('customize.php?return='.urlencode( admin_url() )); ?>" class="useful_link" target="_self" title="Customize Site"><img src="<?php echo $customize2_ico; ?>" alt="Customize Site" width="50px" height="auto"><span><?php _e('Customize Site', 'eventsbyrsquare-core') ?></span></a>
				</div>
			</div>
			<div class="separator"><hr></div>
			<div class="izzycart_signoff">
				<div class="content"><?php _e('Feel Free to contact me if you have any question or request regarding your website. You can contact me via any of the following links;', 'eventsbyrsquare-core'); ?></div>
				<div class="links">
					<a href="mailto:emma.o.kolawole@gmail.com" class="reachout_link email" target="_blank" title="Email Me"><img src="<?php echo $email_ico; ?>" alt="Email Me" width="32px" height="auto"><span><?php _e('Email', 'eventsbyrsquare-core') ?></span></a>
					<a href="https://join.skype.com/invite/LiY8qtHcIXL3" class="reachout_link skype" target="_blank" title="Skype Me"><img src="<?php echo $skype_ico; ?>" alt="Skype Me" width="32px" height="auto"><span><?php _e('Skype', 'eventsbyrsquare-core') ?></span></a>
				</div>
			</div>
		</div>
	<?php
	$result = ob_get_clean();
	echo $result;
}