<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>
</div>

<footer class="p-4 p-lg-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="ft-container">
                <div class="d-flex flex-column flex-lg-row gap-3 gap-lg-5">
                    <div class="col-address d-flex flex-column">
                        <a href="/" class="mb-4">
                            <img src="/wp-content/uploads/2025/07/logo-main.svg" alt="">
                        </a>
                        <strong class="text-white mb-3 d-flex">Kingdom of Saudi Arabia (HQ)</strong>
                        <span class="d-flex mb-4">KABi Technologies,Lumiere Center, 1st Floor,Prince Turki Bin
                            Abdulaziz
                            Al Awwal Rd,Hiteen District,Riyadh, Saudi Arabia.hello@kabi.ai</span>
                        <strong class="text-white mb-3 d-flex">Other Locations</strong>
                        <span class="d-flex mb-4">KSA | UAE | JOR | UK<br>
                            hello@kabi.ai</span>
                    </div>
                    <div class="w-100">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="ft-menu-box d-flex flex-column gap-3">
                                    <strong class="text-white">About Us</strong>
                                    <a href="/about-us/">About KABi</a>
                                    <a href="/team">Team</a>
                                    <a href="/clients">Clients</a>
                                    <a href="/why-kabi">Why KABi</a>
                                    <a href="/contact">Contact Us</a>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="ft-menu-box d-flex flex-column gap-3">
                                    <strong class="text-white">Solutions</strong>
                                    <a href="/hyrdd">HYRDD</a>
                                    <a href="/inviews">INVIEWS</a>
                                    <a href="/jobbit">JOBBIT</a>
                                </div>
                            </div>
<!--                             <div class="col-lg-3">
                                <div class="ft-menu-box d-flex flex-column gap-3">
                                    <strong class="text-white">Success Stories</strong>
                                    <a href="/success-stories/#samsung">Samsung</a>
                                    <a href="/success-stories/#neom">NEOM</a>
                                    <a href="/success-stories/#moh">Ministry of Haj</a>
                                    <a href="/success-stories/#hh">Health Holding</a>
                                    <a href="/success-stories/#takamol">Takamol</a>
                                </div>
                            </div> -->
                            <div class="col-lg-4">
                                <div class="ft-menu-box d-flex flex-column gap-3">
                                    <strong class="text-white">Resources</strong>
                                    <a href="/blog">Blog</a>
                                    <a href="/events">Events</a>
                                    <a href="/success-stories">Success Stories</a>
                                    <a href="#">Live Webinars </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="news-letter-container">
                    <strong class="text-white mb-3 d-flex">Newsletter</strong>
                    <div class="d-flex gap-2">
                        <!-- <input type="text" class="form-control small" placeholder="Email Address"> -->
                        <!-- <button class="button btn-small">SUBSCRIBE</button> -->
                         <?php mailchimpSF_signup_form(); ?>
                    </div>
                 
                    <div class="mt-4 d-flex gap-3 social-media">
                        <a href="https://x.com/kabi_ai?s=21&t=rQwxOX-_brNKsonnfQQIFA" traget="_blank"><i class="ti ti-brand-x-filled"></i></a>
                        <a href="https://www.instagram.com/kabi_ai/?hl=en" traget="_blank"><i class="ti ti-brand-instagram-filled"></i></a>
                        <a href="https://www.linkedin.com/company/kabi/" traget="_blank"><i class="ti ti-brand-linkedin-filled"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="text-center p-3 d-flex flex-column flex-lg-row justify-content-center gap-2 text-white flex-column-reverse ">
        <span>Copyright . All right reserved.</span>
        <a href="/terms-and-condition/" class="text-white">Terms and Conditions</a>
        <span class="d-none d-lg-block">|</span>
        <a href="/privacy-policy/" class="text-white">Privacy Policy</a>
    </div>
</footer>

<?php wp_footer(); ?>
<!-- script -->

<!-- script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>
</body>

</html>