@extends('layouts.layout1-onepage')
@section('title', 'Nitin Dhandore | Social Media & Influencer Marketing Specialist')

@section('content')

<style>
/* p {
    color: #fff !important;
} */
/* a {
    color: #fff !important;
} */


</style>
    <!-- Banner One Start -->
    <section class="banner-one" id="home">
        <div class="banner-one__shape"></div>
        <div class="banner-one__bg1"
            style="background-image: url({{ asset('assets/images/pattern/banner-one-bg-pattern.jpg') }});">
        </div>
        <div class="container">
            <div class="banner-one__inner">
                <div class="banner-one__content wow fadeInLeft" data-wow-delay="100ms">
                   
                    <div class="banner-one__content-title">
                        <h2><span>Nitin  Dhandore</span><br> Social Media Marketing Professional</h2>
                    </div>
                    <div class="banner-one__content-text">
                        <p>
                            Social Media, Influencer Marketing & Video Production Professional with 4 years of experience across digital agencies, political consulting, and freelance practice.
                        </p>
                    </div>
                    <ul class="banner-one__content-list list-unstyled">
                        <li>
                            <span>Phone :</span>
                            <p><a href="tel:+919619998816"> +91 96199 98816</a></p>
                        </li>
                        <li>
                            <span>Email :</span>
                            <p><a href="mailto:nitindhandore0505@gmail.com">nitindhandore0505@gmail.com</a></p>
                        </li>
                        <li class="last">
                            <span>Address :</span>
                            <p>Mumbai, Maharashtra</p>
                        </li>
                    </ul>
                    <div class="banner-one__content-btn">
                        <a href="mailto:nitindhandore0505@gmail.com" class="thm-btn">
                            <span>Hire Me</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner-one__img">
            <div class="banner-one__img-shape"></div>
            <div class="banner-one__img-bg"
                style="background-image: url({{ asset('assets/images/pattern/banner-one-bg-pattern-right.jpg') }});">
            </div>
            <div class="banner-one__img-inner wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                <img src="{{ asset('assets/images/resources/banner-v1-1.png') }}" alt="Image">
            </div>
            <div class="banner-one__shape-one"
                style="background-image: url({{ asset('assets/images/shapes/banner-one-shape-1.gif') }});"></div>
        </div>
        <ul class="banner-one__social list-unstyled">
            <li>
                <a href="#"><i class="icon-facebook-app-symbol"></i></a>
            </li>
            <li>
                <a href="#"><i class="icon-twitter"></i></a>
            </li>
            <li>
                <a href="https://instagram.com/nitin_yudees" target="_blank"><i class="icon-instagram"></i></a>
            </li>
            <li>
                <a href="#"><i class="icon-pinterest"></i></a>
            </li>
        </ul>
    </section>
    <!--Banner One End -->

    <!-- Start Scroling Text One -->
    <section class="scroling-text-one">
        <div class="scroling-text-one__wrap">
            <ul class="scroling-text-one__list list-unstyled marquee_mode">
                <li>
                        <div class="scroling-text-one__inner">
                            <img src="{{ asset('assets/images/icon/star1.png') }}" alt="Icon">
                            <h2>Social Media Marketing</h2>
                        </div>
                    </li>
                    <li>
                        <div class="scroling-text-one__inner">
                            <img src="{{ asset('assets/images/icon/star1.png') }}" alt="Icon">
                           <h2>Content Strategy</h2>
                        </div>
                    </li>
                    <li>
                        <div class="scroling-text-one__inner">
                            <img src="{{ asset('assets/images/icon/star1.png') }}" alt="Icon">
                             <h2>Video Production</h2>
                        </div>
                    </li>
                    <li>
                        <div class="scroling-text-one__inner">
                            <img src="{{ asset('assets/images/icon/star1.png') }}" alt="Icon">
                              <h2>Creator Partnerships</h2>
                        </div>
                    </li>
                    <li>
                        <div class="scroling-text-one__inner">
                            <img src="{{ asset('assets/images/icon/star1.png') }}" alt="Icon">
                               <h2>Campaign Management</h2>
                        </div>
                    </li>
            </ul>
        </div>
    </section>
    <!-- End Scroling Text One -->

    <!-- Start About One -->
    <section class="about-one" id="about">
        <div class="about-one__shape"></div>
        <div class="about-one__shape2"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="about-one__img1">
                        <div class="about-one__img1-inner">
                            <img src="{{ asset('assets/images/resources/about-v1-1.jpg') }}" alt="Image">
                        </div>
                        <div class="about-one__img1-content">
                            <div class="about-one__img1-content-count">
                                <h2 class="odometer" data-count="4">00</h2>
                                <span> </span>
                            </div>
                            <h3>Years of <br>Experience</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="100ms">
                    <div class="about-one__img2">
                        <div class="about-one__img2-content">
                            <div class="about-one__img2-content-count">
                                <h2 class="odometer" data-count="100">00</h2>
                                <span>+</span>
                            </div>
                            <h3>Creators & <br>Influencers</h3>
                        </div>
                        <div class="about-one__img2-inner">
                            <img src="{{ asset('assets/images/resources/about-v1-2.jpg') }}" alt="Image">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12">
                    <div class="about-one__content">
                        <div class="section-title">
                            <div class="section-title__tagline">
                                <p>About Us</p>
                                <div class="line2"></div>
                            </div>
                            <h2 class="section-title__title">Who Am I ?</h2>
                        </div>
                        <div class="about-one__content-title">
                            <h5>
                                 I am a Social Media and Influencer Marketing professional
                                with 4 years of experience across digital agencies,
                                freelance projects and campaign environments.
                            </h5>
                        </div>
                        <div class="about-one__content-text">
                              <p>
                                    My work spans social media management, influencer marketing,
                                    content strategy, creator partnerships, campaign execution,
                                    paid media coordination and team operations.
                                </p>

                                <p>
                                    I have worked across FMCG, healthcare, lifestyle, travel
                                    and political communication, giving me experience in both
                                    brand-led marketing and high-pressure, real-time campaign
                                    environments.
                                </p>

                                <p>
                                    From building creator strategies to managing execution,
                                    approvals, budgets and performance reporting, I focus on
                                    turning campaign objectives into structured, measurable
                                    digital outcomes.
                                </p>
                                  <!-- <ul style="color:white;">
                                    <li>
                                        <span>Name</span>: Nitin Mohan Dhandore
                                    </li>

                                    <li>
                                        <span>Experience</span>: 5+ Years
                                    </li>

                                    <li>
                                        <span>Location</span>: Mumbai, Maharashtra
                                    </li>

                                    <li>
                                        <span>Email</span>:
                                        <a href="mailto:nitindhandore0505@gmail.com">
                                            nitindhandore0505@gmail.com
                                        </a>
                                    </li>

                                    <li>
                                        <span>Phone</span>:
                                        <a href="tel:+919619998816">
                                            +91 96199 98816
                                        </a>
                                    </li>

                                    <li>
                                        <span>Instagram</span>:
                                        <a href="https://instagram.com/nitin_yudees" target="_blank">
                                            @nitin_yudees
                                        </a>
                                    </li>

                                    <li>
                                        <span>Instagram Audience</span>: 13K+
                                    </li>

                                    <li>
                                        <span>YouTube Audience</span>: 15.5K+
                                    </li>

                                    <li>
                                        <span>Creator Network</span>: 100+ Creators
                                    </li>
                                </ul> -->
                               
                                <p>One vision: <strong>Create. Connect. Grow.</strong></p>
                        </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About One -->
     
      <!-- Start Resume One -->
  <!-- Resume Start -->
<section class="rs-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Resume</p>
                <div class="line2"></div>
            </div>
        </div>

        <div class="row g-4">

            <!-- Education -->
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="100ms">
                <div class="rs-head">
                    <span class="rs-head__icon"><i class="fas fa-graduation-cap"></i></span>
                    <h2>Education</h2>
                </div>

                <ul class="rs-timeline">

                    <li class="rs-item">
                        <span class="rs-date">2015</span>
                        <h5>Bachelor of Commerce (B.Com)</h5>
                        <p class="rs-org">Sabarmati University</p>
                        <p class="rs-desc">Completed Bachelor of Commerce.</p>
                    </li>

                    <li class="rs-item">
                        <span class="rs-date">2012</span>
                        <h5>Higher Secondary Certificate (H.S.C)</h5>
                        <p class="rs-org">Mumbai University</p>
                        <p class="rs-desc">Completed higher secondary education from Mumbai University.</p>
                    </li>

                    <li class="rs-item">
                        <span class="rs-date">2010</span>
                        <h5>Secondary School Certificate (S.S.C)</h5>
                        <p class="rs-org">Mumbai University</p>
                        <p class="rs-desc">Completed secondary school education from Mumbai University.</p>
                    </li>

                    <li class="rs-item">
                        <span class="rs-date">Certified</span>
                        <h5>Advanced Digital Marketing Programme</h5>
                        <p class="rs-org">RushiPandit Digital Academy</p>
                        <p class="rs-desc">Professional training focused on digital marketing, social media and campaign execution.</p>
                    </li>

                </ul>
            </div>

            <!-- Experience -->
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms">
                <div class="rs-head">
                    <span class="rs-head__icon"><i class="fas fa-briefcase"></i></span>
                    <h2>Experience</h2>
                </div>

                <ul class="rs-timeline">
                    <li class="rs-item">
                        <span class="rs-date">2025 –  2026</span>
                        <h5>Social Media Executive </h5>
                        <p class="rs-org">Buzzwing Media &amp; Entertainment, Mumbai</p>
                        <p class="rs-desc">Leads end-to-end campaign delivery across 10+ client mandates, managing influencer strategy, creator partnerships, content approvals, media spend and performance reporting. Manages a network of 100+ creators and leads a 6+ member delivery team.</p>
                    </li>
                    <li class="rs-item">
                        <span class="rs-date">2023 – 2024</span>
                        <h5>Social Media Executive &amp; Influencer Marketing</h5>
                        <p class="rs-org">RewardPort, Mumbai</p>
                        <p class="rs-desc">Planned, negotiated and executed influencer campaigns for Nutorio, Suffderma and Tripxoxo Travel. Managed creator sourcing, negotiations, paid media budgets, campaign execution and performance reporting.</p>
                    </li>

                    <li class="rs-item">
                        <span class="rs-date">2022</span>
                        <h5>Freelance Social Media &amp; Influencer Consultant</h5>
                        <p class="rs-org">Independent Practice, Mumbai</p>
                        <p class="rs-desc">Managed social media marketing, content strategies, influencer collaborations, content calendars and campaign reporting for SMEs, startups and local brands.</p>
                    </li>

                    <li class="rs-item">
                        <span class="rs-date">2021 - 2022</span>
                        <h5>Social Media Executive – Political Campaigns</h5>
                        <p class="rs-org">Cyberneeti Political Strategy Consulting Pvt. Ltd. Mumbai</p>
                        <p class="rs-desc">Executed cross-platform political campaigns across Instagram, Twitter/X, YouTube and Facebook. Managed real-time media monitoring, voter segmentation and regional digital communication.</p>
                    </li>

                    <li class="rs-item">
                        <span class="rs-date">2019</span>
                        <h5>Campaign Associate – Voter Awareness</h5>
                        <p class="rs-org">Jarvis Technology &amp; Strategy Consulting, Mumbai</p>
                        <p class="rs-desc">Directed and coordinated flash-mob voter awareness activations during the 2019 Lok Sabha elections, converting on-ground events into digital content moments.</p>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</section>
<!-- Resume End -->

<style>
.rs-section, .rs-section * { box-sizing: border-box; }
.rs-section { margin-top: 3rem; padding: 40px 0 20px; }

/* ---------- Heading ---------- */
.rs-head {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 30px 0 28px;
}
.rs-head__icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e40a2d;
    color: #fff;
    font-size: 19px;
    box-shadow: 0 8px 18px rgba(228,10,45,0.28);
}
.rs-head h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 800;
    text-transform: uppercase;
    color: #111;
    line-height: 1;
}

/* ---------- Timeline ---------- */
.rs-timeline {
    position: relative;
    list-style: none;
    margin: 0;
    padding: 0 0 0 30px;
}
.rs-timeline::before {
    content: "";
    position: absolute;
    left: 6px;
    top: 8px;
    bottom: 8px;
    width: 2px;
    background: linear-gradient(to bottom, #e40a2d, rgba(228,10,45,0.08));
}

.rs-item {
    position: relative;
    padding: 20px 22px;
    margin-bottom: 16px;
    background: #fff;
    border: 1px solid #ececec;
    border-radius: 14px;
    transition: all 0.3s ease;
}
.rs-item:last-child { margin-bottom: 0; }

/* dot */
.rs-item::before {
    content: "";
    position: absolute;
    left: -31px;
    top: 26px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #e40a2d;
    transition: all 0.3s ease;
}
.rs-item:hover {
    transform: translateX(6px);
    border-color: #e40a2d;
    box-shadow: 0 14px 32px rgba(228,10,45,0.1);
}
.rs-item:hover::before {
    background: #e40a2d;
    box-shadow: 0 0 0 5px rgba(228,10,45,0.15);
}

.rs-date {
    display: inline-block;
    padding: 4px 12px;
    margin-bottom: 10px;
    border-radius: 50px;
    background: #171717;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}
.rs-item h5 {
    margin: 0 0 4px;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.35;
    color: #111;
}
.rs-org {
    margin: 0 0 8px;
    font-size: 13px;
    font-weight: 600;
    color: #e40a2d;
}
.rs-desc {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.7;
    color: #777;
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .rs-section { padding-top: 20px; }
    .rs-head { margin: 24px 0 20px; }
    .rs-head h2 { font-size: 24px; }
    .rs-head__icon { width: 40px; height: 40px; min-width: 40px; font-size: 16px; }

    .rs-timeline { padding-left: 24px; }
    .rs-item { padding: 16px 16px; }
    .rs-item::before { left: -25px; top: 22px; width: 12px; height: 12px; }
    .rs-item h5 { font-size: 16px; }
    .rs-desc { font-size: 13px; }
}

@media (hover: none) {
    .rs-item:hover { transform: none; }
}
</style>

<style>
    .resume-one__single-item p {
    color: #fff !important;
}
</style>
    <!-- End Resume One -->
         <!--Start Services One-->
    <section class="services-one" id="services">
        <div class="container">
            <div class="services-one__top">
                <div class="section-title">
                    <div class="section-title__tagline">
                        <!-- <p>What I Do</p> -->
                        <div class="line2"></div>
                    </div>
                    <h2 class="section-title__title">What I Do</h2>
                </div>
                <div class="services-one__top-btn">
                    <ahref="mailto:nitindhandore0505@gmail.com" class="thm-btn">
                        <span>Lets Start</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="row">
                <!-- Start Services One Single -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                    <div class="services-one__single">
                        <div class="services-one__single-icon">
                              <i class="fas fa-share-alt"></i>
                        </div>
                        <div class="services-one__single-content">
                            <div class="services-one__single-text">
                                <h4><a href="#">SOCIAL MEDIA MANAGEMENT</a></h4>
                                <p>Content Planning | Platform Management | Community Management | Analytics</p>
                            </div>
                          
                        </div>
                    </div>
                </div>
                <!-- Start Services One Single -->
                <!-- Start Services One Single -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="services-one__single">
                        <div class="services-one__single-icon">
                              <i class="fas fa-users"></i>
                        </div>
                        <div class="services-one__single-content">
                            <div class="services-one__single-text">
                                <h4><a href="#">INFLUENCER MARKETING</a></h4>
                                <p>Creator Discovery | Campaign Strategy | Briefing | Deliverables | Tracking</p>
                            </div>
                          
                        </div>
                    </div>
                </div>
                <!-- Start Services One Single -->
                <!-- Start Services One Single -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="300ms">
                    <div class="services-one__single">
                        <div class="services-one__single-icon">
                             <i class="fas fa-pen-nib"></i>
                        </div>
                        <div class="services-one__single-content">
                            <div class="services-one__single-text">
                                <h4><a href="#">CONTENT STRATEGY</a></h4>
                                <p>Content Pillars | Campaign Concepts | Storytelling | Reels | Short-form Content</p>
                            </div>
                          
                        </div>
                    </div>
                </div>
                <!-- Start Services One Single -->
                <!-- Start Services One Single -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="400ms">
                    <div class="services-one__single">
                        <div class="services-one__single-icon">
                           <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="services-one__single-content">
                            <div class="services-one__single-text">
                                <h4><a href="#">CAMPAIGN MANAGEMENT</a></h4>
                                <p>Planning | Execution | Client Coordination | Reporting</p>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <!-- Start Services One Single -->
                <!-- Start Services One Single -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="500ms">
                    <div class="services-one__single">
                        <div class="services-one__single-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="services-one__single-content">
                            <div class="services-one__single-text">
                                <h4><a href="#">CREATOR ECOSYSTEM</a></h4>
                                <p>500+ Creator Network | Regional Creators | Category-wise Sourcing | Relationships</p>
                            </div>
                         
                        </div>
                    </div>
                </div>
                <!-- Start Services One Single -->
                <!-- Start Services One Single -->
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="600ms">
                    <div class="services-one__single">
                        <div class="services-one__single-icon">
                           <i class="fas fa-cogs"></i>
                        </div>
                        <div class="services-one__single-content">
                            <div class="services-one__single-text">
                                <h4><a href="#">TEAM & OPERATIONS</a></h4>
                                <p>Team Coordination | SOPs | Workflow Management | Approvals</p>
                            </div>
                           
                        </div>
                    </div>
                </div>
                
                <!-- Start Services One Single -->
            </div>
        </div>
    </section>
    <!--End Services One-->
<style>
    /* Services Section */

.services-one__single-content {
    background: #ffffff !important;
    border: 1px solid rgba(230, 0, 45, 0.10);
    border-radius: 18px !important;
    box-shadow: 0 8px 25px rgba(40, 20, 20, 0.06);

    transition: all 0.35s ease;
}

.services-one__single-text h4 a {
    color: #171717 !important;
    text-decoration: none;
    transition: color 0.3s ease;
}



</style>
<!-- ================= STACK + CERTIFICATE ================= -->
<div class="container">
    <div class="row">

        <!-- STACK -->
        <div class="col-12">
            <section class="stack-section">

                <h2 class="stack-title">stack<span>.</span></h2>

                <div class="stack-grid">

                    <!-- AI & Productivity -->
                    <div class="stack-card stack-span-5">
                        <div class="stack-card-head">
                            <span class="stack-head-icon ai"><i class="fas fa-brain"></i></span>
                            <h3>AI &amp; Productivity</h3>
                        </div>
                        <div class="stack-logos">
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/chatgpt.png') }}" alt="ChatGPT"><p>ChatGPT</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/claude.png') }}" alt="Claude"><p>Claude</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/perplexity.png') }}" alt="Perplexity"><p>Perplexity</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/notebooklm.png') }}" alt="NotebookLM"><p>NotebookLM</p></div>
                        </div>
                    </div>

                    <!-- Creative & Content -->
                    <div class="stack-card stack-span-7">
                        <div class="stack-card-head">
                            <span class="stack-head-icon dark"><i class="fas fa-pen"></i></span>
                            <h3>Creative &amp; Content</h3>
                        </div>
                        <div class="stack-logos">
       
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/canva.png') }}" alt="Canva"><p>Canva</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/capcut.png') }}" alt="CapCut"><p>CapCut</p></div>
                        </div>
                    </div>

                    <!-- Research & Analytics -->
                    <div class="stack-card stack-span-7">
                        <div class="stack-card-head">
                            <span class="stack-head-icon red"><i class="fas fa-chart-bar"></i></span>
                            <h3>Research &amp; Analytics</h3>
                        </div>
                        <div class="stack-logos">
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/google-analytics.png') }}" alt="Google Analytics"><p>Google Analytics</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/search-console.png') }}" alt="Google Search Console"><p>Google Search Console</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/google-trends.png') }}" alt="Google Trends"><p>Google Trends</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/meta-ad-library.png') }}" alt="Meta Ad Library"><p>Meta Ad Library</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/manus.png') }}" alt="Manus AI"><p>Manus AI</p></div>
                        </div>
                    </div>

                    <!-- Performance Marketing -->
                    <div class="stack-card stack-span-5">
                        <div class="stack-card-head">
                            <span class="stack-head-icon dark"><i class="fas fa-bullseye"></i></span>
                            <h3>Performance Marketing</h3>
                        </div>
                        <div class="stack-logos">
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/meta-ad-library.png') }}" alt="Meta Ads"><p>Meta Ads</p></div>
                            <div class="stack-logo"><img src="{{ asset('assets/images/tools/google-ads.png') }}" alt="Google Ads"><p>Google Ads</p></div>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <!-- CERTIFICATE -->
        <div class="col-12">
            <section class="cert-section">

                <h2 class="cert-title">Certificate<span>.</span></h2>

                <div class="cert-list">

                    <div class="cert-card">
                        <div class="cert-logo">
                            <img src="{{ asset('assets/images/tools/google-analytics.png') }}" alt="Google Analytics">
                        </div>
                        <div class="cert-info">
                            <h4>Google Analytics</h4>
                            <p>Certification</p>
                        </div>
                    </div>

                    <div class="cert-card">
                        <div class="cert-logo">
                            <img src="{{ asset('assets/images/tools/linkedin.png') }}" alt="LinkedIn Marketing Labs">
                        </div>
                        <div class="cert-info">
                            <h4>LinkedIn Marketing Labs</h4>
                            <p>Certification</p>
                        </div>
                    </div>

                    <div class="cert-card">
                        <div class="cert-logo">
                            <img src="{{ asset('assets/images/tools/search-console.png') }}" alt="Google Search Console">
                        </div>
                        <div class="cert-info">
                            <h4>Google Search Console</h4>
                            <p>Certification</p>
                        </div>
                    </div>

                </div>
            </section>
        </div>

    </div>
</div>

<!-- ================= STYLES ================= -->
<style>
.stack-section, .stack-section *,
.cert-section, .cert-section * {
    box-sizing: border-box;
}

/* ---------- STACK ---------- */
.stack-section {
    margin-top: 30px;
    padding: 0;
    background: transparent;
}

.stack-title {
    font-family: Georgia, 'Times New Roman', serif;
    font-size: clamp(38px, 6vw, 56px);
    font-weight: 500;
    color: #111;
    margin: 0 0 25px;
    line-height: 1;
}
.stack-title span { color: #b3121f; }

.stack-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 20px;
}
.stack-span-5 { grid-column: span 5; }
.stack-span-7 { grid-column: span 7; }

.stack-card {
    min-width: 0;
    background: #f7f7f7;
    border: 1px solid #dcdcdc;
    border-radius: 28px;
    padding: 22px 24px 26px;
    transition: all 0.3s ease;
}
.stack-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.stack-card-head {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 14px;
    margin-bottom: 18px;
    border-bottom: 1px solid #dedede;
}
.stack-card-head h3 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #111;
}

.stack-head-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}
.stack-head-icon.ai   { background: #fde3e1; color: #e5493a; }
.stack-head-icon.dark { background: #111; color: #fff; }
.stack-head-icon.red  { background: #e5322d; color: #fff; }

.stack-logos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(95px, 1fr));
    gap: 14px;
}
.stack-logo {
    text-align: center;
    background: #fff;
    border-radius: 18px;
    padding: 16px 8px 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}
.stack-logo:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.1);
}
.stack-logo img {
    width: 50px;
    height: 50px;
    max-width: 100%;
    object-fit: contain;
    display: block;
    margin: 0 auto 8px;
}
.stack-logo p {
    margin: 0;
    font-size: 12px;
    font-weight: 600;
    color: #222;
    line-height: 1.3;
    word-break: break-word;
}

/* ---------- CERTIFICATE ---------- */
.cert-section {
    margin-top: 40px;
    margin-bottom: 30px;
    padding: 0;
    background: transparent;
}
.cert-title {
    font-family: Georgia, 'Times New Roman', serif;
    font-size: clamp(38px, 6vw, 56px);
    font-weight: 500;
    color: #111;
    margin: 0 0 25px;
    line-height: 1;
}
.cert-title span { color: #b3121f; }

.cert-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.cert-card {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 22px;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 22px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}
.cert-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(0,0,0,0.1);
}
.cert-logo {
    width: 72px;
    min-width: 72px;
    height: 56px;
    padding-right: 18px;
    border-right: 1px solid #dcdcdc;
    display: flex;
    align-items: center;
    justify-content: center;
}
.cert-logo img {
    width: 50px;
    height: 50px;
    max-width: 100%;
    object-fit: contain;
}
.cert-info { min-width: 0; }
.cert-info h4 {
    margin: 0 0 4px;
    font-size: 20px;
    font-weight: 700;
    color: #111;
    line-height: 1.25;
}
.cert-info p {
    margin: 0;
    font-size: 14px;
    color: #444;
}

/* ---------- TABLET ---------- */
@media (max-width: 991px) {
    .stack-span-5,
    .stack-span-7 { grid-column: span 12; }
    .stack-grid { gap: 18px; }
    .stack-logos { grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); }

    .cert-list { grid-template-columns: repeat(2, 1fr); gap: 16px; }
}

/* ---------- MOBILE ---------- */
@media (max-width: 767px) {
    .stack-grid { gap: 16px; }
    .stack-card { padding: 18px 16px 20px; border-radius: 22px; }
    .stack-card-head { gap: 12px; margin-bottom: 14px; }
    .stack-card-head h3 { font-size: 18px; }
    .stack-head-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        font-size: 17px;
    }
    .stack-logos { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stack-logos .stack-logo:last-child:nth-child(odd) { grid-column: span 2; }

    .cert-list { grid-template-columns: 1fr; gap: 14px; }
    .cert-card { padding: 16px 18px; gap: 16px; border-radius: 18px; }
    .cert-logo { width: 64px; min-width: 64px; padding-right: 16px; }
    .cert-logo img { width: 44px; height: 44px; }
    .cert-info h4 { font-size: 17px; }
    .cert-info p { font-size: 13px; }
}

/* ---------- SMALL PHONE ---------- */
@media (max-width: 480px) {
    .stack-logo { padding: 12px 6px 10px; border-radius: 14px; }
    .stack-logo img { width: 40px; height: 40px; }
    .stack-logo p { font-size: 11px; }

    .cert-card { padding: 14px; gap: 12px; }
    .cert-logo { width: 54px; min-width: 54px; padding-right: 12px; }
    .cert-logo img { width: 36px; height: 36px; }
    .cert-info h4 { font-size: 15px; }
    .cert-info p { font-size: 12px; }
}

/* ---------- TOUCH DEVICES ---------- */
@media (hover: none) {
    .stack-card:hover,
    .stack-logo:hover,
    .cert-card:hover {
        transform: none;
    }
}
</style>
 <!-- Digital Presence Start -->
<section class="dp-section">
    <div class="container dp-container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Digital Presence</p>
                <div class="line2"></div>
            </div>
            <h2 class="section-title__title">Building Influence Beyond Campaigns</h2>
            <p class="dp-intro">
                A strong personal presence across social platforms, backed by
                consistent content, audience growth and real-world campaign experience.
            </p>
        </div>

        <div class="dp-grid">

            <!-- Instagram -->
            <div class="dp-card dp-insta">
                <i class="fab fa-instagram dp-watermark"></i>

                <div class="dp-head">
                    <span class="dp-icon"><i class="fab fa-instagram"></i></span>
                    <div>
                        <h3>Instagram</h3>
                        <small>@nitin_yudees</small>
                    </div>
                </div>

                <div class="dp-big">13K<span>+</span></div>
                <p class="dp-label">Followers</p>

                <div class="dp-chips">
                    <span>100+ Creator Network</span>
                    <span>5 Yrs Exp.</span>
                </div>

                <p class="dp-desc">Branded content, collabs and campaign behind-the-scenes.</p>

                <a href="https://instagram.com/nitin_yudees" target="_blank" class="dp-btn">
                    View Profile <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- YouTube -->
            <div class="dp-card dp-yt">
                <i class="fab fa-youtube dp-watermark"></i>

                <div class="dp-head">
                    <span class="dp-icon"><i class="fab fa-youtube"></i></span>
                    <div>
                        <h3>YouTube</h3>
                        <small>Creator &amp; Strategist</small>
                    </div>
                </div>

                <div class="dp-big">15.5K<span>+</span></div>
                <p class="dp-label">Subscribers</p>

                <div class="dp-chips">
                    <span>3+ Content Areas</span>
                    <span>100% Hands-on</span>
                </div>

                <p class="dp-desc">Influencer strategy, campaign breakdowns and political communication.</p>

                <a href="#" target="_blank" class="dp-btn">
                    View Channel <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Philosophy -->
            <div class="dp-card dp-philo">
                <i class="fas fa-bullseye dp-watermark"></i>

                <div class="dp-head">
                    <span class="dp-icon"><i class="fas fa-bullseye"></i></span>
                    <div>
                        <h3>Brand Philosophy</h3>
                        <small>How influence is built</small>
                    </div>
                </div>

                <ul class="dp-steps">
                    <li><b>1</b> Strategy</li>
                    <li><b>2</b> Content</li>
                    <li><b>3</b> Community</li>
                    <li><b>4</b> Influence</li>
                    <li><b>5</b> Results</li>
                </ul>
            </div>

        </div>
    </div>
</section>
<!-- Digital Presence End -->

<style>
.dp-section,
.dp-section * { box-sizing: border-box; }

.dp-section {
    padding: 50px 0;
    overflow: hidden;
}
.dp-container { max-width: 1100px; }

.dp-intro {
    max-width: 600px;
    margin: 10px auto 26px;
    font-size: 14px;
    line-height: 1.6;
    color: #777;
}

.dp-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

/* ---------- Card ---------- */
.dp-card {
    position: relative;
    overflow: hidden;
    padding: 20px;
    border-radius: 18px;
    background: #fff;
    border: 1px solid #eee;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}
.dp-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 36px rgba(0,0,0,0.12);
}

.dp-watermark {
    position: absolute;
    right: -14px;
    bottom: -18px;
    font-size: 110px;
    opacity: 0.06;
    pointer-events: none;
}

/* ---------- Head ---------- */
.dp-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    position: relative;
    z-index: 2;
}
.dp-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #fff;
}
.dp-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.2;
}
.dp-head small {
    display: block;
    font-size: 12px;
    color: #999;
}

.dp-insta .dp-icon { background: linear-gradient(45deg, #f09433, #dc2743, #bc1888); }
.dp-yt .dp-icon    { background: linear-gradient(45deg, #e00000, #ff4d4d); }
.dp-philo .dp-icon { background: #e40a2d; }

.dp-insta .dp-watermark { color: #dc2743; }
.dp-yt .dp-watermark    { color: #ff0000; }

/* ---------- Numbers ---------- */
.dp-big {
    position: relative;
    z-index: 2;
    font-size: 44px;
    font-weight: 800;
    line-height: 1;
    color: #111;
}
.dp-big span { color: #e40a2d; }

.dp-label {
    position: relative;
    z-index: 2;
    margin: 4px 0 12px;
    font-size: 11px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #999;
}

.dp-chips {
    position: relative;
    z-index: 2;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 12px;
}
.dp-chips span {
    padding: 4px 10px;
    border-radius: 50px;
    background: #f5f5f5;
    font-size: 11px;
    font-weight: 600;
    color: #444;
}

.dp-desc {
    position: relative;
    z-index: 2;
    margin: 0 0 14px;
    font-size: 12.5px;
    line-height: 1.55;
    color: #777;
    flex: 1;
}

.dp-btn {
    position: relative;
    z-index: 2;
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    border-radius: 50px;
    background: #111;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.dp-btn:hover {
    background: #e40a2d;
    color: #fff;
}
.dp-btn i { font-size: 10px; }

/* ---------- Philosophy (dark) ---------- */
.dp-philo {
    background: #171717;
    border-color: rgba(255,255,255,0.08);
}
.dp-philo .dp-head h3 { color: #fff; }
.dp-philo .dp-head small { color: #aaa; }
.dp-philo .dp-watermark { color: #e40a2d; opacity: 0.1; }

.dp-steps {
    position: relative;
    z-index: 2;
    list-style: none;
    margin: 0;
    padding: 0;
}
.dp-steps li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 7px 0;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    position: relative;
}
.dp-steps li:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 11px;
    top: 80%;
    width: 1px;
    height: 100%;
    background: rgba(211,152,45,0.4);
}
.dp-steps li b {
    width: 23px;
    height: 23px;
    min-width: 23px;
    border-radius: 50%;
    background: #e40a2d;
    color: #fff;
    font-size: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

/* ---------- Tablet ---------- */
@media (max-width: 991px) {
    .dp-grid { grid-template-columns: repeat(2, 1fr); }
    .dp-philo { grid-column: span 2; }
    .dp-steps {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .dp-steps li {
        padding: 6px 14px 6px 6px;
        border-radius: 50px;
        background: rgba(255,255,255,0.06);
        font-size: 13px;
    }
    .dp-steps li::after { display: none; }
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .dp-section { padding: 40px 0; }
    .dp-intro { font-size: 13px; margin-bottom: 20px; }
    .dp-grid { grid-template-columns: 1fr; gap: 14px; }
    .dp-philo { grid-column: auto; }
    .dp-card { padding: 18px 16px; }
    .dp-big { font-size: 38px; }
}

@media (hover: none) {
    .dp-card:hover { transform: none; }
}
</style>
 <!-- Social Positioning Start -->
<section class="sp-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Social Media Management</p>
                <div class="line2"></div>
            </div>
            <h2 class="section-title__title">Social Media Is Not Posting, It's Positioning</h2>
        </div>

        <div class="sp-grid">

            <div class="sp-card">
                <span class="sp-num">01</span>
                <small>Your Feed</small>
                <del>A Portfolio</del>
                <h3>A First Impression</h3>
            </div>

            <div class="sp-card">
                <span class="sp-num">02</span>
                <small>Your Bio</small>
                <del>An Introduction</del>
                <h3>A Conversion Tool</h3>
            </div>

            <div class="sp-card">
                <span class="sp-num">03</span>
                <small>Your Content</small>
                <del>Decoration</del>
                <h3>Communication</h3>
            </div>

            <div class="sp-card">
                <span class="sp-num">04</span>
                <small>Your Profile</small>
                <del>A Gallery</del>
                <h3>A Sales Page</h3>
            </div>

        </div>

        <div class="sp-bottom">
            <p>
                Most brands treat social media as a checkbox.
                The ones that win treat it as a <b>strategy</b>.
            </p>
            <span>Being present vs. being positioned</span>
        </div>

    </div>
</section>
<!-- Social Positioning End -->

<style>
.sp-section, .sp-section * { box-sizing: border-box; }
.sp-section { padding: 60px 0; }

.sp-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-top: 35px;
}

.sp-card {
    position: relative;
    overflow: hidden;
    padding: 24px 22px 26px;
    background: #fff;
    border: 1px solid #ececec;
    border-radius: 14px;
    transition: all 0.35s ease;
}
.sp-card::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 3px;
    background: #e40a2d;
    transition: width 0.4s ease;
}
.sp-card:hover {
    transform: translateY(-6px);
    border-color: #e40a2d;
    box-shadow: 0 18px 40px rgba(228,10,45,0.12);
}
.sp-card:hover::after { width: 100%; }

.sp-num {
    position: absolute;
    top: 12px;
    right: 18px;
    font-size: 52px;
    font-weight: 800;
    line-height: 1;
    color: rgba(0,0,0,0.05);
}

.sp-card small {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #e40a2d;
    margin-bottom: 18px;
}
.sp-card del {
    display: block;
    font-size: 15px;
    color: #aaa;
    text-decoration-color: #e40a2d;
    margin-bottom: 6px;
}
.sp-card h3 {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.15;
    text-transform: uppercase;
    color: #111;
}

.sp-bottom {
    margin-top: 16px;
    padding: 22px 28px;
    border-radius: 14px;
    background: #171717;
    border-left: 4px solid #e40a2d;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}
.sp-bottom p {
    margin: 0;
    font-size: 17px;
    color: #fff;
    line-height: 1.5;
}
.sp-bottom p b { color: #e40a2d; }
.sp-bottom span {
    font-size: 12px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #aaa;
    white-space: nowrap;
}

@media (max-width: 991px) {
    .sp-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 767px) {
    .sp-section { padding: 40px 0; }
    .sp-grid { gap: 12px; margin-top: 25px; }
    .sp-card { padding: 18px 16px 20px; }
    .sp-card h3 { font-size: 18px; }
    .sp-num { font-size: 40px; }
    .sp-bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        padding: 18px;
    }
    .sp-bottom p { font-size: 15px; }
    .sp-bottom span { white-space: normal; }
}
@media (max-width: 480px) {
    .sp-grid { grid-template-columns: 1fr; }
}
@media (hover: none) {
    .sp-card:hover { transform: none; }
}
</style>
    <!-- Start Project One -->
    <div class="project-one" id="portfolio">
        <div class="container">
            <div class="project-one__top">
                <div class="section-title">
                    <div class="section-title__tagline">
                        <h2 style="color:white;">Social Media & Creative Case Study</h2>
                        <div class="line2"></div>
                    </div>
                    <!-- <h2 class="section-title__title">Featured Portfolio</h2> -->
                </div>
                <!-- <div class="project-one__top-btn">
                    <a href="#" class="thm-btn">
                        <span>View All Project</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div> -->
            </div>
            <div class="project-one__inner">
                <div class="swiper-container project-one__carousel">
                    <div class="swiper-wrapper">

                       
                        <!-- 01 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-1.jpg') }}"
                                            alt="GlowUp Fashion Social Media Campaign">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                GlowUp Fashion
                                            </a>
                                        </h3>

                                        <p>
                                            Influencer campaign focused on fashion reels and creator collaborations
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Influencer Marketing</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>1.8M+ Reach</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 02 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-2.jpg') }}"
                                            alt="UrbanBite Social Media Campaign">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                UrbanBite
                                            </a>
                                        </h3>

                                        <p>
                                            Social media campaign designed to increase engagement and brand visibility
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Social Media Marketing</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram & Facebook</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>42% Engagement Growth</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 03 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-3.jpg') }}"
                                            alt="StyleNest Content Creation">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Content</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                StyleNest
                                            </a>
                                        </h3>

                                        <p>
                                            Reels and creative content created for a modern fashion lifestyle brand
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Content Creation</p>
                                            </li>
                                            <li>
                                                <h4>Content</h4>
                                                <p>Reels & Social Posts</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>850K+ Video Views</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 04 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-4.jpg') }}"
                                            alt="FitLife Personal Branding">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                FitLife Studio
                                            </a>
                                        </h3>

                                        <p>
                                            Personal branding strategy to build authority and a stronger online presence
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Personal Branding</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram & YouTube</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>28K+ New Followers</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 05 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-5.jpg') }}"
                                            alt="Aura Beauty Brand Campaign">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                Aura Beauty
                                            </a>
                                        </h3>

                                        <p>
                                            Creator-led product campaign designed to drive awareness and audience interaction
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Brand Campaign</p>
                                            </li>
                                            <li>
                                                <h4>Campaign</h4>
                                                <p>Creator Collaboration</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>2.1M+ Impressions</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 06 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-6.jpg') }}"
                                            alt="TravelVibe Social Media Growth">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Results</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                TravelVibe
                                            </a>
                                        </h3>

                                        <p>
                                            Organic social media strategy focused on reach, community and consistent growth
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Social Media Growth</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>63% Reach Growth</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="project-one__nav">
                    <div class="project-one__nav-prev">
                        <span><i class="fa fa-solid fa-arrow-left left" aria-hidden="true"></i></span>
                    </div>
                    <div class="project-one__nav-next">
                        <span><i class="fa fa-solid fa-arrow-right right" aria-hidden="true"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Project One -->
     <style>
        /* ===== Section background ===== */
.project-one {
    background: linear-gradient(135deg, #0f1117 0%, #1b1f2a 100%);
    padding: 100px 0;
}
.project-one .section-title__tagline p {
    color: #fff;
}

/* ===== Card ===== */
.project-one__single {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.35);
    transition: transform .4s ease, box-shadow .4s ease;
}
.project-one__single:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(228, 0, 43, 0.25);
}

/* ===== Image + hover overlay ===== */
.project-one__single-img-box,
.project-one__single-img {
    position: relative;
    overflow: hidden;
    border-radius: 0;
}
.project-one__single-img img {
    width: 100%;
    display: block;
    transition: transform .6s ease;
}
.project-one__single:hover .project-one__single-img img {
    transform: scale(1.1);
}
.project-one__single-btn {
    position: absolute !important;
    inset: 0;
    width: 100% !important;
    height: 100% !important;
    display: flex !important;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: linear-gradient(135deg, rgba(228, 0, 43, 0.88), rgba(15, 17, 23, 0.92));
    opacity: 0;
    transform: none !important;
    transition: opacity .4s ease;
}
.project-one__single:hover .project-one__single-btn {
    opacity: 1;
}
.project-one__single-btn a {
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.7);
    padding: 8px 26px;
    border-radius: 50px;
    font-size: 14px;
    text-decoration: none;
    transition: all .3s ease;
}
.project-one__single-btn a:hover {
    background: #fff;
    color: #e4002b;
}

/* ===== Content ===== */
.project-one__single-content {
    padding: 26px 26px 20px;
    background: #fff;
}
.project-one__single-text h3,
.project-one__single-text h3 a {
    color: #111 !important;
    font-size: 26px;
    margin-bottom: 8px;
    transition: color .3s ease;
}
.project-one__single-text h3 a:hover {
    color: #e4002b !important;
}
.project-one__single-text p {
    color: #666;
    line-height: 1.7;
    margin-bottom: 18px;
}

/* ===== Campaign info list ===== */
.project-one__single-list ul li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 11px 0;
    border-bottom: 1px dashed #e2e2e2;
}
.project-one__single-list ul li:last-child {
    border-bottom: none;
}
.project-one__single-list h4 {
    color: #888 !important;
    font-size: 15px;
    margin: 0;
}
.project-one__single-list h4.color {
    color: #e4002b !important;
    font-size: 16px;
}
.project-one__single-list p {
    color: #111;
    font-weight: 600;
    margin: 0;
}
.project-one__single-list li:last-child p {
    color: #e4002b;   /* Result highlight */
}

/* ===== Nav arrows ===== */
.project-one__nav {
    display: flex;
    justify-content: center;
    gap: 14px;
    margin-top: 40px;
}
.project-one__nav-prev span,
.project-one__nav-next span {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #fff;
    cursor: pointer;
    transition: all .3s ease;
}
.project-one__nav-prev span:hover,
.project-one__nav-next span:hover {
    background: #e4002b;
    border-color: #e4002b;
    transform: scale(1.08);
}
.project-one__carousel {
    padding: 20px 10px 30px;
}
     </style>
<section class="process-section">
    <div class="container">

        <div class="section-title text-center">
            <h2 class="section-title__title">The Process Behind Brand Growth?</h2>
        </div>

        <div class="process-wrap">

            <!-- 1 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/step-1.png') }}" alt="Discovery and Brand Audit">
                    </div>
                    <span class="process-step__badge">01</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 01</span>
                    <h3>DISCOVERY AND BRAND AUDIT</h3>
                    <ul class="process-list">
                        <li>Study the brand</li>
                        <li>Analyze the audience</li>
                        <li>Find what works first</li>
                    </ul>
                </div>
            </div>

            <!-- 2 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/step-2.png') }}" alt="Content Strategy and Pillars">
                    </div>
                    <span class="process-step__badge">02</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 02</span>
                    <h3>CONTENT STRATEGY AND PILLARS</h3>
                    <ul class="process-list">
                        <li>Clear content direction</li>
                        <li>No random posting</li>
                        <li>Every post has a purpose</li>
                    </ul>
                </div>
            </div>

            <!-- 3 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/step-3.png') }}" alt="Monthly Content Calendar">
                    </div>
                    <span class="process-step__badge">03</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 03</span>
                    <h3>MONTHLY CONTENT CALENDAR</h3>
                    <ul class="process-list">
                        <li>Everything planned ahead</li>
                        <li>Organized workflow</li>
                        <li>Client-approved scheduling</li>
                    </ul>
                </div>
            </div>

            <!-- 4 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/step-4.png') }}" alt="Content Creation and Publishing">
                    </div>
                    <span class="process-step__badge">04</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 04</span>
                    <h3>CONTENT CREATION AND PUBLISHING</h3>
                    <ul class="process-list">
                        <li>Reels and Carousels</li>
                        <li>Engaging captions</li>
                        <li>Created to match the brand</li>
                        <li>Published at the right time</li>
                    </ul>
                </div>
            </div>

            <!-- 5 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/step-5.png') }}" alt="Community Management">
                    </div>
                    <span class="process-step__badge">05</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 05</span>
                    <h3>COMMUNITY MANAGEMENT</h3>
                    <ul class="process-list">
                        <li>Reply to comments</li>
                        <li>Handle DMs daily</li>
                        <li>Keep the audience active</li>
                    </ul>
                </div>
            </div>

            <!-- 6 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/step-6.png') }}" alt="Monthly Report and Strategy Review">
                    </div>
                    <span class="process-step__badge">06</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 06</span>
                    <h3>MONTHLY REPORT AND STRATEGY REVIEW</h3>
                    <ul class="process-list">
                        <li>Track performance clearly</li>
                        <li>Measure growth monthly</li>
                        <li>Plan the next move smarter</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
<style>
:root { --brand: #e40a2d; }

.process-section { padding: 40px 0 60px; overflow: hidden; }
.process-wrap { margin-top: 40px; }

/* ===== Row ===== */
.process-step {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 70px;
    padding: 50px 0;
}

/* ===== Alternate (even rows: image right, content left) ===== */
.process-step:nth-child(even) .process-step__img { order: 2; }
.process-step:nth-child(even) .process-step__content { order: 1; }

/* ===== Image side ===== */
.process-step__img {
    position: relative;
    perspective: 1000px;
}
.process-step__img::before {
    content: "";
    position: absolute;
    inset: 24px -18px -18px 24px;
    border: 2px solid var(--brand);
    border-radius: 22px;
    z-index: 0;
    transition: transform .5s ease;
}
.process-step__img:hover::before { transform: translate(8px, 8px); }

.process-step:nth-child(even) .process-step__img::before {
    inset: 24px 24px -18px -18px;
}
.process-step:nth-child(even) .process-step__img:hover::before {
    transform: translate(-8px, 8px);
}

.process-step__tilt {
    position: relative;
    z-index: 1;
    border-radius: 22px;
    overflow: hidden;
    background: #111;
    box-shadow: 0 30px 60px rgba(0, 0, 0, .28);
    transform-style: preserve-3d;
    transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
    transition: transform .25s ease-out, box-shadow .4s ease;
    will-change: transform;
}
.process-step__tilt img {
    width: 100%;
    display: block;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    transition: transform .8s ease;
}
.process-step__img:hover .process-step__tilt img { transform: scale(1.06); }
.process-step__img:hover .process-step__tilt {
    box-shadow: 0 40px 80px rgba(228, 10, 45, .30);
}

/* floating number badge */
.process-step__badge {
    position: absolute;
    top: -22px;
    left: -22px;
    z-index: 3;
    width: 74px;
    height: 74px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #0f0f0f;
    color: var(--brand);
    font-size: 26px;
    font-weight: 700;
    border: 3px solid var(--brand);
    box-shadow: 0 12px 28px rgba(0, 0, 0, .35);
    animation: pFloat 4s ease-in-out infinite;
}
.process-step:nth-child(even) .process-step__badge {
    left: auto;
    right: -22px;
}
@keyframes pFloat {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-10px); }
}

/* ===== Content side ===== */
.process-step__tag {
    display: inline-block;
    padding: 6px 18px;
    margin-bottom: 18px;
    border-radius: 50px;
    background: rgba(228, 10, 45, .10);
    color: var(--brand);
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}
.process-step__content h3 {
    font-size: clamp(30px, 3.6vw, 52px);
    line-height: 1.1;
    color: #0f0f0f;
    margin: 0 0 26px;
    position: relative;
    padding-bottom: 20px;
}
.process-step__content h3::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 4px;
    border-radius: 4px;
    background: var(--brand);
    transition: width 1s ease .6s;
}
.process-step.in-view .process-step__content h3::after { width: 90px; }

.process-step .process-list {
    margin: 0;
    padding: 0;
    list-style: none;
}
.process-step .process-list li {
    position: relative;
    padding-left: 46px;
    margin-bottom: 16px;
    font-size: clamp(18px, 1.9vw, 26px);
    line-height: 1.4;
    color: #222 !important;
    opacity: 0;
    transform: translateX(30px);
    transition: opacity .6s ease, transform .6s ease;
}
.process-step:nth-child(even) .process-list li { transform: translateX(-30px); }

.process-step .process-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 2px;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--brand);
    color: #fff;
    font-size: 15px;
    font-weight: 700;
}
.process-step.in-view .process-list li { opacity: 1; transform: none; }
.process-step.in-view .process-list li:nth-child(1) { transition-delay: .45s; }
.process-step.in-view .process-list li:nth-child(2) { transition-delay: .65s; }
.process-step.in-view .process-list li:nth-child(3) { transition-delay: .85s; }
.process-step.in-view .process-list li:nth-child(4) { transition-delay: 1.05s; }

/* ===== Scroll reveal ===== */
.reveal-left, .reveal-right {
    opacity: 0;
    transition: opacity .9s ease, transform .9s cubic-bezier(.2, .7, .2, 1);
}
.reveal-left  { transform: translateX(-80px) scale(.95); }
.reveal-right { transform: translateX(80px); }

/* even rows: opposite direction */
.process-step:nth-child(even) .reveal-left  { transform: translateX(80px) scale(.95); }
.process-step:nth-child(even) .reveal-right { transform: translateX(-80px); }

.process-wrap .process-step.in-view .reveal-left,
.process-wrap .process-step.in-view .reveal-right { opacity: 1; transform: none; }

/* ===== Responsive ===== */
@media (max-width: 991px) {
    .process-step { gap: 40px; padding: 36px 0; }
}
@media (max-width: 767px) {
    .process-step { grid-template-columns: 1fr; gap: 34px; }

    .process-step:nth-child(even) .process-step__img,
    .process-step:nth-child(even) .process-step__content { order: 0; }

    .process-step__img,
    .process-step:nth-child(even) .process-step__img { margin: 0 14px 0 22px; }

    .process-step__img::before,
    .process-step:nth-child(even) .process-step__img::before { inset: 16px -12px -12px 16px; }
    .process-step:nth-child(even) .process-step__img:hover::before { transform: translate(8px, 8px); }

    .process-step__badge,
    .process-step:nth-child(even) .process-step__badge {
        width: 58px; height: 58px; font-size: 20px;
        top: -18px; left: -18px; right: auto;
    }

    .process-step .reveal-left,
    .process-step .reveal-right,
    .process-step:nth-child(even) .reveal-left,
    .process-step:nth-child(even) .reveal-right { transform: translateY(50px); }

    .process-step .process-list li,
    .process-step:nth-child(even) .process-list li { transform: translateX(30px); }
    .process-wrap .process-step.in-view .process-list li { transform: none; }
}

@media (prefers-reduced-motion: reduce) {
    .process-step__badge { animation: none; }
    .reveal-left, .reveal-right, .process-list li { transition: none; opacity: 1 !important; transform: none !important; }
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // Scroll reveal
    var steps = document.querySelectorAll(".process-step");
    if ("IntersectionObserver" in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add("in-view");
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.25 });
        steps.forEach(function (s) { io.observe(s); });
    } else {
        steps.forEach(function (s) { s.classList.add("in-view"); });
    }

    // 3D tilt (sirf mouse wale devices pe)
    if (window.matchMedia("(hover: hover)").matches) {
        document.querySelectorAll(".process-step__img").forEach(function (box) {
            var tilt = box.querySelector(".process-step__tilt");
            box.addEventListener("mousemove", function (e) {
                var r = box.getBoundingClientRect();
                var x = (e.clientX - r.left) / r.width - 0.5;
                var y = (e.clientY - r.top) / r.height - 0.5;
                tilt.style.setProperty("--ry", (x * 14) + "deg");
                tilt.style.setProperty("--rx", (-y * 14) + "deg");
            });
            box.addEventListener("mouseleave", function () {
                tilt.style.setProperty("--rx", "0deg");
                tilt.style.setProperty("--ry", "0deg");
            });
        });
    }
});
</script>
     <!-- Influencer Positioning Start -->
<section class="sp-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Influencer Marketing</p>
                <div class="line2"></div>
            </div>
            <h2 class="section-title__title">Influencer Marketing Is Not About Followers. It's About Influence.</h2>
        </div>

        <div class="sp-grid">

            <div class="sp-card">
                <span class="sp-num">01</span>
                <small>A Creator</small>
                <del>A Media Channel</del>
                <h3>A Connection To A Community</h3>
            </div>

            <div class="sp-card">
                <span class="sp-num">02</span>
                <small>Follower Count</small>
                <del>A Campaign Strategy</del>
                <h3>Relevance</h3>
            </div>

            <div class="sp-card">
                <span class="sp-num">03</span>
                <small>A Collaboration</small>
                <del>Just A Post</del>
                <h3>A Brand Experience</h3>
            </div>

            <div class="sp-card">
                <span class="sp-num">04</span>
                <small>A Campaign</small>
                <del>Just Reach</del>
                <h3>The Right Audience Taking Notice</h3>
            </div>

        </div>

        <div class="sp-bottom">
            <p>
                Most brands choose influencers based on numbers.
                The ones that win choose creators based on
                <b>relevance, credibility, content, and audience fit</b>.
            </p>
            <span>Collaboration vs. Strategy</span>
        </div>

        <div class="sp-bottom" style="margin-top:12px;">
            <p>
                That's the difference between an influencer collaboration
                and an influencer <b>marketing strategy</b>.
            </p>
        </div>

    </div>
</section>
<!-- Influencer Positioning End -->

    <!-- Start Project One -->
    <div class="project-one" id="portfolio">
        <div class="container">
            <div class="project-one__top">
                <div class="section-title">
                    <div class="section-title__tagline">
                        <h2 style="color:#fff">INFLUENCER CAMPAIGNS & CASE STUDY</h2>
                        <div class="line2"></div>
                    </div>
                    <!-- <h2 class="section-title__title">Featured Portfolio</h2> -->
                </div>
                <!-- <div class="project-one__top-btn">
                    <a href="#" class="thm-btn">
                        <span>View All Project</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div> -->
            </div>
            <div class="project-one__inner">
                <div class="swiper-container project-one__carousel">
                    <div class="swiper-wrapper">

                       
                        <!-- 01 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-1.jpg') }}"
                                            alt="GlowUp Fashion Social Media Campaign">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                GlowUp Fashion
                                            </a>
                                        </h3>

                                        <p>
                                            Influencer campaign focused on fashion reels and creator collaborations
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Influencer Marketing</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>1.8M+ Reach</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 02 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-2.jpg') }}"
                                            alt="UrbanBite Social Media Campaign">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                UrbanBite
                                            </a>
                                        </h3>

                                        <p>
                                            Social media campaign designed to increase engagement and brand visibility
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Social Media Marketing</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram & Facebook</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>42% Engagement Growth</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 03 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-3.jpg') }}"
                                            alt="StyleNest Content Creation">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Content</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                StyleNest
                                            </a>
                                        </h3>

                                        <p>
                                            Reels and creative content created for a modern fashion lifestyle brand
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Content Creation</p>
                                            </li>
                                            <li>
                                                <h4>Content</h4>
                                                <p>Reels & Social Posts</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>850K+ Video Views</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 04 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-4.jpg') }}"
                                            alt="FitLife Personal Branding">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                FitLife Studio
                                            </a>
                                        </h3>

                                        <p>
                                            Personal branding strategy to build authority and a stronger online presence
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Personal Branding</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram & YouTube</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>28K+ New Followers</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 05 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-5.jpg') }}"
                                            alt="Aura Beauty Brand Campaign">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Campaign</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                Aura Beauty
                                            </a>
                                        </h3>

                                        <p>
                                            Creator-led product campaign designed to drive awareness and audience interaction
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Brand Campaign</p>
                                            </li>
                                            <li>
                                                <h4>Campaign</h4>
                                                <p>Creator Collaboration</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>2.1M+ Impressions</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 06 -->
                        <div class="swiper-slide">
                            <div class="project-one__single">

                                <div class="project-one__single-img-box">
                                    <div class="project-one__single-img">
                                        <img src="{{ asset('assets/images/project/project-v1-6.jpg') }}"
                                            alt="TravelVibe Social Media Growth">

                                        <div class="project-one__single-btn">
                                            <a href="#">View Results</a>
                                            <a href="#">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="project-one__single-content">

                                    <div class="project-one__single-text">
                                        <h3>
                                            <a href="#">
                                                TravelVibe
                                            </a>
                                        </h3>

                                        <p>
                                            Organic social media strategy focused on reach, community and consistent growth
                                        </p>
                                    </div>

                                    <div class="project-one__single-list">
                                        <ul class="list-unstyled">
                                            <li>
                                                <h4 class="color">Campaign Info</h4>
                                            </li>
                                            <li>
                                                <h4>Category</h4>
                                                <p>Social Media Growth</p>
                                            </li>
                                            <li>
                                                <h4>Platform</h4>
                                                <p>Instagram</p>
                                            </li>
                                            <li>
                                                <h4>Result</h4>
                                                <p>63% Reach Growth</p>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="project-one__nav">
                    <div class="project-one__nav-prev">
                        <span><i class="fa fa-solid fa-arrow-left left" aria-hidden="true"></i></span>
                    </div>
                    <div class="project-one__nav-next">
                        <span><i class="fa fa-solid fa-arrow-right right" aria-hidden="true"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Project One -->
      <!-- Start Faq Two -->
<section class="process-section">
    <div class="container">

        <div class="section-title text-center">
            <h2 class="section-title__title">The Process Behind Influencer Campaigns</h2>
        </div>

        <div class="process-wrap">

            <!-- 1 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-1.jpg') }}" alt="Discovery and Brand Understanding">
                    </div>
                    <span class="process-step__badge">01</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 01</span>
                    <h3>DISCOVERY AND BRAND UNDERSTANDING</h3>
                    <ul class="process-list">
                        <li>Study the brand</li>
                        <li>Understand the campaign objective</li>
                        <li>Identify the target audience</li>
                    </ul>
                </div>
            </div>

            <!-- 2 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-2.jpg') }}" alt="Creator Discovery and Shortlisting">
                    </div>
                    <span class="process-step__badge">02</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 02</span>
                    <h3>CREATOR DISCOVERY AND SHORTLISTING</h3>
                    <ul class="process-list">
                        <li>Find relevant creators</li>
                        <li>Analyze their niche and audience</li>
                        <li>Shortlist creators based on brand fit</li>
                    </ul>
                </div>
            </div>

            <!-- 3 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-3.jpg') }}" alt="Influencer Audit and Creator Matching">
                    </div>
                    <span class="process-step__badge">03</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 03</span>
                    <h3>INFLUENCER AUDIT AND CREATOR MATCHING</h3>
                    <ul class="process-list">
                        <li>Look beyond follower count</li>
                        <li>Analyze audience demographics</li>
                        <li>Check engagement and content quality</li>
                        <li>Understand location and audience relevance</li>
                        <li>Match the right creator with the right campaign</li>
                    </ul>
                </div>
            </div>

            <!-- 4 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-4.jpg') }}" alt="Campaign Strategy and Creator Brief">
                    </div>
                    <span class="process-step__badge">04</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 04</span>
                    <h3>CAMPAIGN STRATEGY AND CREATOR BRIEF</h3>
                    <ul class="process-list">
                        <li>Clear campaign direction</li>
                        <li>No random collaborations</li>
                        <li>Every creator has a purpose</li>
                    </ul>
                </div>
            </div>

            <!-- 5 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-5.jpg') }}" alt="Content Creation and Campaign Execution">
                    </div>
                    <span class="process-step__badge">05</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 05</span>
                    <h3>CONTENT CREATION AND CAMPAIGN EXECUTION</h3>
                    <ul class="process-list">
                        <li>Reels and Stories</li>
                        <li>Posts and UGC</li>
                        <li>Created to feel authentic to the creator</li>
                        <li>Aligned with the brand and campaign objective</li>
                    </ul>
                </div>
            </div>

            <!-- 6 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-6.jpg') }}" alt="Creator Coordination and Management">
                    </div>
                    <span class="process-step__badge">06</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 06</span>
                    <h3>CREATOR COORDINATION AND MANAGEMENT</h3>
                    <ul class="process-list">
                        <li>Communicate with creators</li>
                        <li>Manage deliverables</li>
                        <li>Coordinate content approvals</li>
                        <li>Track publishing schedules</li>
                    </ul>
                </div>
            </div>

            <!-- 7 -->
            <div class="process-step">
                <div class="process-step__img reveal-left">
                    <div class="process-step__tilt">
                        <img src="{{ asset('assets/images/process/influencer-step-7.jpg') }}" alt="Campaign Report and Strategy Review">
                    </div>
                    <span class="process-step__badge">07</span>
                </div>
                <div class="process-step__content reveal-right">
                    <span class="process-step__tag">Step 07</span>
                    <h3>CAMPAIGN REPORT AND STRATEGY REVIEW</h3>
                    <ul class="process-list">
                        <li>Track campaign performance clearly</li>
                        <li>Measure reach, views, and engagement</li>
                        <li>Understand what worked</li>
                        <li>Plan the next campaign smarter</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Performance Marketing Start -->
<section class="pm-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Performance Marketing</p>
                <div class="line2"></div>
            </div>

            <h2 class="section-title__title">Performance Marketing</h2>

            <h4 class="pm-sub">
                Bad ads waste your money. <span>Great ads make it back.</span>
            </h4>

            <p class="pm-text">
                Most brands don't have an ad problem, they have a strategy problem.
                The right creative, the right audience, the right offer. That's the
                difference between burning budget and building revenue. That's
                performance marketing done right.
            </p>
        </div>

        <div class="pm-marquee">
            <div class="pm-track" id="pmTrack">
                <div class="pm-group">
                    <div class="pm-logo"><img  src="{{ asset('assets/images/tools/meta-ad-library.png') }}" alt="Meta Ads Manager"><p>Meta Ads Manager</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/google-ads.png') }}" alt="Google Ads"><p>Google Ads</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/chatgpt.png') }}" alt="ChatGPT"><p>ChatGPT</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/claude.png') }}" alt="Claude AI"><p>Claude AI</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/manus.png') }}" alt="Manus AI"><p>Manus AI</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/canva.png') }}" alt="Canva"><p>Canva</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/capcut.png') }}" alt="CapCut"><p>CapCut</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/google-analytics.png') }}" alt="Google Analytics"><p>Google Analytics</p></div>
                    <div class="pm-logo"><img src="{{ asset('assets/images/tools/meta-manager.png') }}" alt="Meta Ads Library"><p>Meta Ads Library</p></div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Performance Marketing End -->

<style>
.pm-section, .pm-section * { box-sizing: border-box; }
.pm-section { padding: 60px 0; overflow: hidden; }

.pm-sub {
    margin: 14px 0 12px;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #111;
}
.pm-sub span { color: #e40a2d; }

.pm-text {
    max-width: 760px;
    margin: 0 auto;
    font-size: 15px;
    line-height: 1.8;
    color: #111;
}

/* ---------- Marquee ---------- */
.pm-marquee {
    position: relative;
    margin-top: 40px;
    overflow: hidden;
    -webkit-mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
            mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
}
.pm-track {
    display: flex;
    width: max-content;
    animation: pmScroll 35s linear infinite;
}
.pm-marquee:hover .pm-track { animation-play-state: paused; }

.pm-group {
    display: flex;
    gap: 16px;
    padding: 10px 8px 18px;
}
.pm-group + .pm-group { padding-left: 0; }

.pm-logo {
    width: 130px;
    min-width: 130px;
    padding: 18px 8px 14px;
    text-align: center;
    background: #fff;
    border: 1px solid #ececec;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
.pm-logo:hover {
    transform: translateY(-6px);
    border-color: #e40a2d;
    box-shadow: 0 14px 28px rgba(228,10,45,0.14);
}
.pm-logo img {
    width: 48px;
    height: 48px;
    object-fit: contain;
    display: block;
    margin: 0 auto 10px;
}
.pm-logo p {
    margin: 0;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.3;
    color: #222;
}

@keyframes pmScroll {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}

/* ---------- Responsive ---------- */
@media (max-width: 767px) {
    .pm-section { padding: 40px 0; }
    .pm-sub { font-size: 15px; }
    .pm-text { font-size: 13.5px; }
    .pm-marquee { margin-top: 28px; }
    .pm-logo { width: 105px; min-width: 105px; padding: 14px 6px 12px; border-radius: 14px; }
    .pm-logo img { width: 38px; height: 38px; }
    .pm-logo p { font-size: 11px; }
    .pm-track { animation-duration: 28s; }
}

@media (prefers-reduced-motion: reduce) {
    .pm-track { animation: none; }
    .pm-marquee { overflow-x: auto; }
}
@media (hover: none) {
    .pm-logo:hover { transform: none; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var track = document.getElementById('pmTrack');
    if (!track) return;
    var group = track.querySelector('.pm-group');
    track.appendChild(group.cloneNode(true));
});
</script>
<!-- Ad Breakdown Start -->
<section class="ab-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>The Breakdown</p>
                <div class="line2"></div>
            </div>
            <h2 class="section-title__title">Creative Decides The Result</h2>
            <p class="ab-intro">
                A marketer builds a campaign through layers: budgets, audiences,
                placements, objectives. The audience sees none of it. They see one
                thing: your creative. A poster. A reel. A visual. Three seconds.
                That's where every campaign is won or lost, before the strategy
                even gets a chance to work.
            </p>
        </div>

        <!-- BAD -->
        <div class="ab-block ab-bad">
            <div class="ab-label">
                <span class="ab-badge"><i class="fas fa-times"></i></span>
                <div>
                    <small>Don't do this</small>
                    <h3>The Example Of The Bad Real Estate AD Creative</h3>
                </div>
            </div>

            <div class="ab-grid">
                <div class="ab-img"><img src="{{ asset('assets/images/ads/bad-1.png') }}" alt="Bad real estate ad 1"></div>
                <div class="ab-img"><img src="{{ asset('assets/images/ads/bad-2.png') }}" alt="Bad real estate ad 2"></div>
                <div class="ab-img"><img src="{{ asset('assets/images/ads/bad-3.png') }}" alt="Bad real estate ad 3"></div>
            </div>
        </div>
        <div class="ab-bottom">
            <div class="ab-bottom__icon"><i class="fas fa-bolt"></i></div>
            <h4>
               What Your Audience Sees in 3 Seconds Noisy. Overwhelming. Generic. They scroll past before they even read the headline.
            </h4>
        </div>

        <!-- GOOD -->
        <div class="ab-block ab-good">
            <div class="ab-label">
                <span class="ab-badge"><i class="fas fa-check"></i></span>
                <div>
                    <small>Do this instead</small>
                    <h3>The Example Of The Good Real Estate AD Creative</h3>
                </div>
            </div>

            <div class="ab-grid">
                <div class="ab-img"><img src="{{ asset('assets/images/ads/good-1.jpg') }}" alt="Good real estate ad 1"></div>
                <div class="ab-img"><img src="{{ asset('assets/images/ads/good-2.jpg') }}" alt="Good real estate ad 2"></div>
                <div class="ab-img"><img src="{{ asset('assets/images/ads/good-3.jpg') }}" alt="Good real estate ad 3"></div>
            </div>
        </div>

        <!-- Closing -->
        <div class="ab-bottom">
            <div class="ab-bottom__icon"><i class="fas fa-bolt"></i></div>
            <h4>
                Built to Stop the Scroll. <span>Built to Convert.</span>
                Each creative is designed with one goal: results.
            </h4>
        </div>

    </div>
</section>
<!-- Ad Breakdown End -->

<style>
.ab-section, .ab-section * { box-sizing: border-box; }
.ab-section { padding: 60px 0; }

.ab-intro {
    max-width: 780px;
    margin: 14px auto 0;
    font-size: 15px;
    line-height: 1.8;
    color: #111;
}

.ab-block {
    margin-top: 40px;
    padding: 24px;
    border-radius: 20px;
    background: #fff;
    border: 1px solid #ececec;
    position: relative;
    overflow: hidden;
}
.ab-block::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
}
.ab-bad::before  { background: linear-gradient(90deg, #e40a2d, #ff7a7a); }
.ab-good::before { background: linear-gradient(90deg, #1fa855, #6fdc9a); }

/* ---------- Label ---------- */
.ab-label {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}
.ab-badge {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 17px;
}
.ab-bad .ab-badge  { background: #e40a2d; box-shadow: 0 8px 18px rgba(228,10,45,0.3); }
.ab-good .ab-badge { background: #1fa855; box-shadow: 0 8px 18px rgba(31,168,85,0.3); }

.ab-label small {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}
.ab-bad .ab-label small  { color: #e40a2d; }
.ab-good .ab-label small { color: #1fa855; }

.ab-label h3 {
    margin: 2px 0 0;
    font-size: 24px;
    font-weight: 800;
    text-transform: uppercase;
    line-height: 1.2;
    color: #111;
}

/* ---------- Images ---------- */
.ab-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    align-items: start;
}

.ab-img {
    position: relative;
    overflow: hidden;
    border-radius: 14px;
    aspect-ratio: 1300 / 1921;
    background: #fff;
    border: 2px solid transparent;
    transition: all 0.35s ease;
}

.ab-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}
.ab-img:hover img { transform: scale(1.04); }

.ab-bad .ab-img  { border-color: rgba(228,10,45,0.25); }
.ab-good .ab-img { border-color: rgba(31,168,85,0.25); }
.ab-bad .ab-img:hover  { border-color: #e40a2d; box-shadow: 0 16px 34px rgba(228,10,45,0.18); }
.ab-good .ab-img:hover { border-color: #1fa855; box-shadow: 0 16px 34px rgba(31,168,85,0.2); }

/* ---------- Bottom ---------- */
.ab-bottom {
    margin-top: 30px;
    padding: 24px 30px;
    border-radius: 16px;
    background: #171717;
    border-left: 4px solid #e40a2d;
    display: flex;
    align-items: center;
    gap: 18px;
}
.ab-bottom__icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e40a2d;
    color: #fff;
    font-size: 20px;
}
.ab-bottom h4 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.4;
    color: #fff;
}
.ab-bottom h4 span { color: #e40a2d; }

/* ---------- Tablet ---------- */
@media (max-width: 991px) {
    .ab-grid { gap: 12px; }
    .ab-label h3 { font-size: 20px; }
    .ab-block { padding: 18px; }
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .ab-section { padding: 40px 0; }
    .ab-intro { font-size: 13.5px; }
    .ab-block { margin-top: 28px; padding: 16px 14px; border-radius: 16px; }
    .ab-label { gap: 10px; margin-bottom: 14px; }
    .ab-badge { width: 36px; height: 36px; min-width: 36px; font-size: 15px; }
    .ab-label h3 { font-size: 15px; }

    /* mobile pe swipe slider */
    .ab-grid {
        display: flex;
        overflow-x: auto;
        gap: 12px;
        scroll-snap-type: x mandatory;
        padding-bottom: 6px;
        -webkit-overflow-scrolling: touch;
    }
    .ab-img {
    flex: 0 0 72%;
    scroll-snap-align: center;
    aspect-ratio: 1300 / 1921;
}

    .ab-bottom { padding: 16px; gap: 12px; align-items: flex-start; }
    .ab-bottom__icon { width: 40px; height: 40px; min-width: 40px; font-size: 16px; }
    .ab-bottom h4 { font-size: 15px; }
}

@media (hover: none) {
    .ab-img:hover img { transform: none; }
}
</style>
<!-- Ad Copy Start -->
<section class="ac-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Ad Copy</p>
                <div class="line2"></div>
            </div>
            <h2 class="section-title__title">Hook, Body and CTA</h2>

            <div class="ac-steps">
                <span><b>1</b> Hook</span>
                <i class="fas fa-arrow-right"></i>
                <span><b>2</b> Body</span>
                <i class="fas fa-arrow-right"></i>
                <span><b>3</b> CTA</span>
            </div>
        </div>

        <div class="ac-grid">

            <div class="ac-card">
                <div class="ac-img">
                    <img src="{{ asset('images/adcopy/adcopy-1.jpg') }}" alt="Ad copy example 1">
                </div>
                <div class="ac-meta">
                    <span class="ac-num">01</span>
                    <h4>Ad Copy Example</h4>
                </div>
            </div>

            <div class="ac-card">
                <div class="ac-img">
                    <img src="{{ asset('images/adcopy/adcopy-2.jpg') }}" alt="Ad copy example 2">
                </div>
                <div class="ac-meta">
                    <span class="ac-num">02</span>
                    <h4>Ad Copy Example</h4>
                </div>
            </div>

            <div class="ac-card">
                <div class="ac-img">
                    <img src="{{ asset('images/adcopy/adcopy-3.jpg') }}" alt="Ad copy example 3">
                </div>
                <div class="ac-meta">
                    <span class="ac-num">03</span>
                    <h4>Ad Copy Example</h4>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- Ad Copy End -->

<style>
.ac-section, .ac-section * { box-sizing: border-box; }
.ac-section { padding: 60px 0; }

/* ---------- Steps ---------- */
.ac-steps {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-top: 18px;
}
.ac-steps span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px 6px 6px;
    border-radius: 50px;
    background: #171717;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.ac-steps span b {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #e40a2d;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ac-steps i {
    font-size: 12px;
    color: #e40a2d;
}

/* ---------- Grid ---------- */
.ac-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-top: 40px;
}

.ac-card {
    min-width: 0;
    padding: 12px;
    background: #fff;
    border: 1px solid #ececec;
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.05);
    transition: all 0.35s ease;
}
.ac-card:hover {
    transform: translateY(-6px);
    border-color: #e40a2d;
    box-shadow: 0 18px 40px rgba(228,10,45,0.12);
}

.ac-img {
    overflow: hidden;
    border-radius: 12px;
    aspect-ratio: 6 / 5;
    background: #0b0b0b;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ac-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.5s ease;
}
.ac-card:hover .ac-img img { transform: scale(1.04); }

.ac-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 6px 4px;
}
.ac-num {
    font-size: 26px;
    font-weight: 800;
    line-height: 1;
    color: #e40a2d;
}
.ac-meta h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #111;
}

/* ---------- Tablet: swipe slider ---------- */
@media (max-width: 991px) {
    .ac-grid {
        display: flex;
        overflow-x: auto;
        gap: 16px;
        scroll-snap-type: x mandatory;
        padding: 6px 4px 14px;
        margin-top: 30px;
        -webkit-overflow-scrolling: touch;
    }
    .ac-card {
        flex: 0 0 55%;
        scroll-snap-align: center;
    }
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .ac-section { padding: 40px 0; }
    .ac-steps { gap: 6px; }
    .ac-steps span { font-size: 11px; padding: 5px 12px 5px 5px; }
    .ac-steps span b { width: 20px; height: 20px; font-size: 11px; }
    .ac-card { flex: 0 0 85%; padding: 10px; border-radius: 16px; }
    .ac-num { font-size: 22px; }
    .ac-meta h4 { font-size: 13px; }
}

@media (hover: none) {
    .ac-card:hover { transform: none; }
    .ac-card:hover .ac-img img { transform: none; }
}
</style>
<!-- Campaign Strategy & Funnel Start -->
<section class="cs-section">
    <div class="container">

        <div class="section-title text-center">
            <div class="section-title__tagline">
                <div class="line1"></div>
                <p>Strategy</p>
                <div class="line2"></div>
            </div>
            <h2 class="section-title__title">Campaign Strategy &amp; Funnel</h2>
            <p class="cs-intro">
                For every campaign, I build a structured strategy before touching the
                ad account. The goal is always <b>clarity of thinking first,
                execution second.</b>
            </p>
        </div>

        <!-- Approach points -->
        <div class="cs-points">

            <div class="cs-point">
                <span class="cs-point__icon"><i class="fas fa-bullseye"></i></span>
                <h4>Define The Objective</h4>
                <p>Clear goal before any spend.</p>
            </div>

            <div class="cs-point">
                <span class="cs-point__icon"><i class="fas fa-users"></i></span>
                <h4>Map The Audience</h4>
                <p>Demographic and psychographic layers.</p>
            </div>

            <div class="cs-point">
                <span class="cs-point__icon"><i class="fas fa-lightbulb"></i></span>
                <h4>Plan The Creative</h4>
                <p>Direction planned across formats.</p>
            </div>

            <div class="cs-point">
                <span class="cs-point__icon"><i class="fas fa-filter"></i></span>
                <h4>Design The Funnel</h4>
                <p>A 3-stage funnel built for results.</p>
            </div>

        </div>

        <!-- Funnel -->
        <div class="cs-funnel">

            <div class="cs-stage cs-stage--1">
                <span class="cs-stage__tag">Stage 01</span>
                <h3>Awareness</h3>
                <p>Reach the right people and get noticed.</p>
            </div>

            <div class="cs-arrow"><i class="fas fa-arrow-right"></i></div>

            <div class="cs-stage cs-stage--2">
                <span class="cs-stage__tag">Stage 02</span>
                <h3>Consideration</h3>
                <p>Build interest, trust and intent.</p>
            </div>

            <div class="cs-arrow"><i class="fas fa-arrow-right"></i></div>

            <div class="cs-stage cs-stage--3">
                <span class="cs-stage__tag">Stage 03</span>
                <h3>Conversion</h3>
                <p>Turn intent into leads and sales.</p>
            </div>

        </div>

        <!-- Bottom note -->
        <div class="cs-bottom">
            <div class="cs-bottom__icon"><i class="fas fa-coins"></i></div>
            <h4>
                Budget is allocated by funnel stage, <span>not spent flat.</span>
            </h4>
        </div>

    </div>
</section>
<!-- Campaign Strategy & Funnel End -->

<style>
.cs-section, .cs-section * { box-sizing: border-box; }
.cs-section { padding: 60px 0; }

.cs-intro {
    max-width: 720px;
    margin: 14px auto 0;
    font-size: 15px;
    line-height: 1.8;
    color: #777;
}
.cs-intro b { color: #111; }

/* ---------- Points ---------- */
.cs-points {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-top: 36px;
}
.cs-point {
    position: relative;
    overflow: hidden;
    padding: 22px 18px;
    background: #fff;
    border: 1px solid #ececec;
    border-radius: 16px;
    transition: all 0.35s ease;
}
.cs-point::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 3px;
    background: #e40a2d;
    transition: width 0.4s ease;
}
.cs-point:hover {
    transform: translateY(-5px);
    border-color: #e40a2d;
    box-shadow: 0 16px 34px rgba(228,10,45,0.12);
}
.cs-point:hover::after { width: 100%; }

.cs-point__icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    background: #e40a2d;
    color: #fff;
    font-size: 18px;
    box-shadow: 0 8px 18px rgba(228,10,45,0.28);
}
.cs-point h4 {
    margin: 0 0 6px;
    font-size: 16px;
    font-weight: 800;
    text-transform: uppercase;
    color: #111;
}
.cs-point p {
    margin: 0;
    font-size: 13px;
    line-height: 1.6;
    color: #777;
}

/* ---------- Funnel ---------- */
.cs-funnel {
    display: flex;
    align-items: stretch;
    gap: 12px;
    margin-top: 30px;
}
.cs-stage {
    flex: 1;
    min-width: 0;
    padding: 26px 22px;
    border-radius: 16px;
    color: #fff;
    position: relative;
    overflow: hidden;
    transition: all 0.35s ease;
}
.cs-stage:hover { transform: translateY(-5px); }

.cs-stage--1 { background: #171717; }
.cs-stage--2 { background: #3a1a20; }
.cs-stage--3 { background: #e40a2d; }

.cs-stage__tag {
    display: inline-block;
    padding: 3px 12px;
    margin-bottom: 12px;
    border-radius: 50px;
    background: rgba(255,255,255,0.14);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}
.cs-stage h3 {
    margin: 0 0 6px;
    font-size: 26px;
    font-weight: 800;
    text-transform: uppercase;
    color: #fff;
}
.cs-stage p {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.6;
    color: rgba(255,255,255,0.75);
}

.cs-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    min-width: 30px;
    color: #e40a2d;
    font-size: 18px;
}

/* ---------- Bottom ---------- */
.cs-bottom {
    margin-top: 20px;
    padding: 18px 26px;
    border-radius: 14px;
    background: #f8f8f8;
    border-left: 4px solid #e40a2d;
    display: flex;
    align-items: center;
    gap: 16px;
}
.cs-bottom__icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e40a2d;
    color: #fff;
    font-size: 17px;
}
.cs-bottom h4 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    color: #111;
}
.cs-bottom h4 span { color: #e40a2d; }

/* ---------- Tablet ---------- */
@media (max-width: 991px) {
    .cs-points { grid-template-columns: repeat(2, 1fr); }
    .cs-stage h3 { font-size: 21px; }
    .cs-stage { padding: 20px 16px; }
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .cs-section { padding: 40px 0; }
    .cs-intro { font-size: 13.5px; }
    .cs-points { gap: 12px; margin-top: 26px; }
    .cs-point { padding: 16px 14px; }
    .cs-point h4 { font-size: 14px; }
    .cs-point p { font-size: 12px; }

    .cs-funnel { flex-direction: column; gap: 6px; }
    .cs-arrow { width: 100%; height: 24px; }
    .cs-arrow i { transform: rotate(90deg); }

    .cs-bottom { padding: 14px 16px; gap: 12px; }
    .cs-bottom__icon { width: 38px; height: 38px; min-width: 38px; font-size: 15px; }
    .cs-bottom h4 { font-size: 15px; line-height: 1.5; }
}

@media (max-width: 420px) {
    .cs-points { grid-template-columns: 1fr; }
}

@media (hover: none) {
    .cs-point:hover,
    .cs-stage:hover { transform: none; }
}
</style>
    


   







    <x-footer-style-one />
@endsection