<?php
/* Template Name: contact */
?>
<?php get_header(); ?>

<section class="padding-top pb-5">
    <div class="container">
        <div class="row justify-content-between text-center">
            <div class="w-100 w-lg-70 m-auto" data-aos="zoom-out">
                <h2 class="h1 text-white">Ready to build the future of work with us?</h2>
                <p class="paragraph text-white opacity-50 py-4">
                    Explore a collaborative culture of inclusion, growth, and originality, supported by
                    resources that make a difference in your life.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="px-5 padding-bottom">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="contact-card">
                    <h3 class="text-white mb-4">Leave your message</h3>
                    <?php echo do_shortcode('[contact-form-7 id="1270" title="contact"]'); ?>
                </div>
            </div>
            <div class="col-lg-6">
                <h4 class="h3 text-white">Let’s Connect and Build What’s Next!</h4>
                <p class="paragraph text-white opacity-50">
                    Whether you’re ready to transform your hiring process, explore assessment solutions, or just
                    want to learn more about how KABi can support your goals—our team is here for you.
                </p>
                <div class="pt-5 d-flex flex-column flex-lg-row">
                    <div class="d-flex gap-3 w-100 mb-4 mb-lg-0">
                        <div>
                            <img src="https://staging.kabi.ai/wp-content/uploads/2025/07/phone.svg" alt="">
                        </div>
                        <div class="d-flex flex-column">
                            <div class="text-white small opacity-50">Phone numbers</div>
                            <div class="text-white fs-6">+966 55 555 5555</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 w-100 mb-4 mb-lg-0">
                        <div>
                            <img src="https://staging.kabi.ai/wp-content/uploads/2025/07/email.png" alt="">
                        </div>
                        <div class="d-flex flex-column">
                            <div class="text-white small opacity-50">Email address</div>
                            <div class="text-white fs-6">hello@kabi.ai</div>
                        </div>
                    </div>
                </div>
                <div class="pt-lg-5 d-flex flex-column flex-lg-row">
                    <div class="d-flex gap-3 w-100 mb-4 mb-lg-0">
                        <div>
                            <img src="https://staging.kabi.ai/wp-content/uploads/2025/07/working-hr.svg" alt="">
                        </div>
                        <div class="d-flex flex-column">
                            <div class="text-white small opacity-50">Working Hours</div>
                            <div class="text-white fs-6">Sunday to Thursday,
                                9:00 AM – 5:00 PM (KSA Time)</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 w-100 mb-4 mb-lg-0">
                        <div>
                            <img src="https://staging.kabi.ai/wp-content/uploads/2025/07/office.svg" alt="">
                        </div>
                        <div class="d-flex flex-column">
                            <div class="text-white small opacity-50">Office</div>
                            <div class="text-white fs-6">Riyadh, Saudi Arabia
                                Lumere Center – Prince Turki Al-Awwal Rd.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-5">
                    <div class="social-card">
                        <h4 class="text-white">Social Media</h4>
                        <div class="d-flex justify-content-between">
                            <p class="text-white opacity-50">Follow us on Social media and stay updated with our
                                latest features, success stories, and insights.</p>
                            <div class="mt-4 d-flex gap-2 social-media">
                                <a href="#"><i class="ti ti-brand-x-filled"></i></a>
                                <a href="#"><i class="ti ti-brand-instagram-filled"></i></a>
                                <a href="#"><i class="ti ti-brand-linkedin-filled"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>