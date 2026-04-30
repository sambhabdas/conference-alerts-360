<?php 
require 'header.inc.php';
?>
<style>
.background .mobile{
    display:none;
}
@media(max-width:767px){
    .background .desktop{
    display:none;
}
.background .mobile{
    display:inline;
}
}

</style>

<section id="main-slider" class="no-margin">
        <div class="carousel slide">
            <div class="carousel-inner">
                <div class="item active" style="background-image: url(bg1.jpg);height:70vh;"><!-----height adjustment--->
                    <div class="container">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="carousel-content">
                                    <h1 class="animation animated-item-1">Help Finding Information Online</h1>
                                    <div class="animation animated-item-2">
                                        Every new computer that’s brought home from the store has an operating system
                                        installed onto it.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            </div>
            <!--/.carousel-inner-->
        </div>

    </section>
    <!--/#main-slider-->
    <section class="recent">
        <div class="container">
            <h2>Recent Scopus Publications</h2>
            <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p>1. Sustainable Education through Creativity, Activity and Service (CAS) -<i> Sajan Jose</i></p>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p>2. Students’ perspectives in utilizing the affixation to learn English vocabulary:  A case study at Can Tho University - <i>Nguyễn Hữu Chánh</i></p>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p>3. Homestay Collaborative Economy: How to Upscaling Homestay Businesses in Malaysia? - <i>Sarina Mohamad Nor</i></p>
                </div>
            </div>
        </div>
    </section>
    <section class="body">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-6 col-sm-12 col-xs-12">
                    <h1>IIARP Conference & Publications</h1>
                    <p class="text-justify">IIARP Conference & Publications have been supporting the academic community for over 6 years. We manage a range of conferences worldwide as well as offering an open review publishing service.</p>
                    <p class="text-justify">To view our scheduled academic conferences please visit our Academic calendar</p>
                    <p class="text-justify">IIARP is taking a hybrid approach towards conference is this year we are planning to run our series of conferences as physical events with the option for participants to join virtually. If when it draws close to the time of the event we are unable to meet in person due to covid-19 restrictions the conference will move fully into the virtual format.
                        We ask you to continue to submit your tracks and disappeared in line with the published dates
                        (extensions will be granted on request)</p>
                    <p>For more details and regular updates please click the link here or contact:<a
                            href="mailto:info@iiarp.org">&nbsp;<b>info@iiarp.org</b></a></p>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                    <h3>Quick Links</h3>
                    <div class="links">
                        <a href="conference.php" class="btn mb-4">Academic Conferences</a><br>
                        <a href="Publication.php" class="btn mb-4">Journal Publications</a><br>
                        <a href="#" class="btn mb-4">Conference Proceedings</a><br>
                        <a href="https://www.facebook.com/iiarpindia/photos" target="_blank" class="btn mb-4">Conference Gallery</a><br>
                        <a href="https://www.youtube.com/iiarpconference" target="_blank" class="btn mb-4" >Presentation Videos</a><br>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="footer_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h2 style="font-weight:900; ">Supported By</h2>
                    <div class="row">
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                            <img src="images\f1.webp" alt=""> </div>
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <img src="images\tf.webp" alt=""> </div>
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <img src="images\scopus.webp" alt=""> </div>
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <img src="images\wos.webp" alt=""> </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- footer:s -->
   

    <?php 
require 'footer.inc.php';
?>