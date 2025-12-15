@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<style>
  .owl-nav i {
    font-size: 30px;
    color: #333;
  }
</style>
<!--body content wrap start-->
<div class="main">

  <!--hero section start-->
  <section class="ptb-70 gradient-bg">
    <div class="container pt-5">

      <div id="latest-info" class="owl-carousel owl-theme custom-dot">
        <div class="item">
          <div class="row align-items-center flex-column-reverse flex-md-row ">
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="hero-slider-content text-white">
                <h1 class="text-white"> <span>Brand Promise</span> Innovative IT & Digital Marketing Solutions That Drive Real Results</h1>
                <p class="lead">We help brands grow faster with data-driven strategies and future-ready digital solutions.</p>
                <div class="action-btns mt-3"><a href="{{ url('/get-quote') }}/" class="btn secondary-solid-btn">Start Now</a></div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="image-wrap"><img src="{{ storage_cdn('front/') }}/img/slider-one.png"
                  class="img-fluid custom-width" alt="hero" />
              </div>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="row align-items-center flex-column-reverse flex-md-row ">
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="hero-slider-content text-white ">
                <h1 class="text-white"><span>Credibility & Reach</span> Years of Excellence | 150+ Clients | Global Presence</h1>
                <p class="lead"> Trusted by businesses worldwide to deliver technology and marketing that scales.</p>
                <div class="action-btns mt-3"><a href="{{ url('/get-quote') }}/" class="btn secondary-solid-btn">Start Now</a></div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="image-wrap"><img src="{{ storage_cdn('front/') }}/img/slider-two.png"
                  class="img-fluid custom-width" alt="hero" />
              </div>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="row align-items-center flex-column-reverse flex-md-row ">
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="hero-slider-content text-white ">
                <h1 class="text-white"><span>Core Value Proposition </span>From Code to Conversions — We Build Growth Engines, Not Just Campaigns</h1>
                <p class="lead">Custom IT and marketing solutions designed to attract, engage, and convert customers.</p>
                <div class="action-btns mt-3"><a href="{{ url('/get-quote') }}/" class="btn secondary-solid-btn">Start Now</a></div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="image-wrap"><img src="{{ storage_cdn('front/') }}/img/slider-three.png"
                  class="img-fluid custom-width" alt="hero" />
              </div>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="row align-items-center flex-column-reverse flex-md-row ">
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="hero-slider-content text-white ">
                <h1 class="text-white"><span>Unique Initiative</span> Empowering Rural & B-town Talent Through Technical Training</h1>
                <p class="lead">Upskilling local talent to create sustainable growth and innovative digital experiences.</p>
                <div class="action-btns mt-3"><a href="{{ url('/get-quote') }}/" class="btn secondary-solid-btn">Start Now</a></div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 mb-4">
              <div class="image-wrap"><img src="{{ storage_cdn('front/') }}/img/slider-four.png"
                  class="img-fluid custom-width" alt="hero" />
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!--hero section end-->

  <!--promo section start-->
  <section class="promo-block ptb-100">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-lg-3 mb-4">
          <div class="promo-item main-promo">
            <div class="promo-img"><img src="{{ storage_cdn('front/') }}/img/increase.svg" alt="prevention" width="75"></div>
            <h5>Increased Traffic</h5>
            <p>Increase visitors to your site while improving visibility, engagement, and conversions.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
          <div class="promo-item main-promo">
            <div class="promo-img"><img src="{{ storage_cdn('front/') }}/img/interface.svg" alt="prevention" width="75"></div>
            <h5>Page Rankings</h5>
            <p>Measure your website’s SEO performance and track search engine rankings for better visibility.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
          <div class="promo-item main-promo">
            <div class="promo-img"><img src="{{ storage_cdn('front/') }}/img/search-engine.svg" alt="prevention" width="75">
            </div>
            <h5>Site Optimisation</h5>
            <p>Boost website speed, performance, and SEO for better user experience and higher rankings.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
          <div class="promo-item main-promo">
            <div class="promo-img"><img src="{{ storage_cdn('front/') }}/img/consult.svg" alt="prevention" width="75"></div>
            <h5>Need Help? Call Now</h5>
            <a href="tel:+919818560331" class="emergency-btn">+91 98185 60331</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--promo section end-->

  <!--about us section start-->
  <section class="about-us-section ptb-100 gray-light-bg">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-lg-6">
          <div class="about-us-img">
            <img src="{{ storage_cdn('front/') }}/img/about-us-img.svg" alt="about us" class="img-fluid about-single-img">
            <img src="{{ storage_cdn('front/') }}/img/about-us-img-bg.svg" alt="about bg" class="about-us-bg">
          </div>
        </div>
        <div class="col-md-6 col-lg-6">
          <div class="about-us-content-wrap">
            <strong class="color-secondary">About Us</strong>
            <h3>Grow Your Business With Experts</h3>
            <span class="animate-border mb-4"></span>
            <p>Marketing your brand without an internet marketing strategy or using an inappropriate online marketing
              plan is a
              surefire way to lose money, waste time and get nowhere.</p>

            <ul class="list-unstyled tech-feature-list w-100 mb-3">
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span>Determine marketing gaps
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Expand your reach</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Improve audience targeting
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Save time, money and
                resources</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Increase traffic,
                leads and conversions</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Generate better, faster
                revenue</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Discover more opportunities
                to build brand awareness</li>

              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Take appropriate actions
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Measure campaign
                performance and
                brand success</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Build a brand reputation
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Scale business</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Compete with industry
                giants
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Accomplish business goals
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Manage your financial
                resources</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Rank better with us</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Our search engine</li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Optimization (SEO) service
              </li>
              <li class="py-1"><span class="ti-control-forward mr-2 color-secondary"></span> Get organic traffic from
                the best
                SEO agency in India</li>
            </ul>

            <div class="row hide-this">
              <div class="col-4">
                <div class="counter-single">
                  <h2 class="mb-0 color-secondary">4566</h2>
                  <strong>Total Project</strong>
                </div>
              </div>
              <div class="col-4">
                <div class="counter-single">
                  <h2 class="mb-0 color-secondary">25002</h2>
                  <strong>Total Customer</strong>
                </div>
              </div>
              <div class="col-4">
                <div class="counter-single">
                  <h2 class="mb-0 color-secondary">4566</h2>
                  <strong>Total Project</strong>
                </div>
              </div>
            </div>
            <div class="action-btns mt-4 hide-this">
              <a href="#" class="btn secondary-solid-btn mr-3">Start Now</a>
              <a href="#" class="btn secondary-outline-btn">Learn More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--about us section end-->

  <!--services section start-->
  <section class="services-section ptb-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-9">
          <div class="section-heading text-center mb-5">
            <strong class="color-secondary">Services</strong>
            <h2>What We Do</h2>
            <span class="animate-border mr-auto ml-auto mb-4"></span>
            <p class="lead">We help businesses grow online through result-driven digital marketing, SEO, and custom website development solutions tailored to boost visibility, engagement, and conversions.</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
          <a class="h-100" href="{{ url('static-website-designing') }}">
            <div class="services-single single-serv text-center">
              <span class="ti-desktop icon-lg color-secondary d-block mb-4"></span>
              <h5>Website Designing</h5>
              <p class="mb-0">The best website design company in Gurugram, Britannica Bots, is known for offering
                cutting-edge web...</p>
              <p class="detail-link mt-4 font-weight-bold d-flex align-items-center justify-content-center">Read more <span class="ti-arrow-right ml-1"></span></p>
            </div>
          </a>

        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
          <a class="h-100" href="web-development">
            <div class="services-single single-serv text-center">
              <span class="profile-icons d-block mb-4">
                <svg fill="#3395ff" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="40px" height="40px" viewBox="0 0 419.931 419.931" xml:space="preserve">
                  <g>
                    <g>
                      <g>
                        <path d="M282.895,352.367c-2.176-1.324-4.072-3.099-5.579-5.25c-0.696-0.992-1.284-2.041-1.771-3.125H28.282V100.276h335.624
                          v159.138c7.165,0.647,13.177,5.353,15.701,11.797c2.235-1.225,4.726-1.982,7.344-2.213c1.771-0.154,3.53-0.044,5.236,0.293
                          V39.561c0-12.996-10.571-23.569-23.566-23.569H23.568C10.573,15.992,0,26.565,0,39.561v309.146
                          c0,12.996,10.573,23.568,23.568,23.568h257.179c-2.007-4.064-2.483-8.652-1.302-13.066
                          C280.126,356.67,281.304,354.354,282.895,352.367z M338.025,55.569c0-4.806,3.896-8.703,8.702-8.703h8.702
                          c4.807,0,8.702,3.896,8.702,8.703v9.863c0,4.806-3.896,8.702-8.702,8.702h-8.702c-4.807,0-8.702-3.896-8.702-8.702V55.569z
                          M297.56,55.569c0-4.806,3.896-8.703,8.702-8.703h8.703c4.807,0,8.702,3.896,8.702,8.703v9.863c0,4.806-3.896,8.702-8.702,8.702
                          h-8.703c-4.806,0-8.702-3.896-8.702-8.702V55.569z M257.094,55.569c0-4.806,3.897-8.703,8.702-8.703h8.702
                          c4.807,0,8.703,3.896,8.703,8.703v9.863c0,4.806-3.896,8.702-8.703,8.702h-8.702c-4.805,0-8.702-3.896-8.702-8.702V55.569z" />
                        <path d="M419.875,335.77l-2.615-14.83c-0.353-1.997-2.256-3.331-4.255-2.979l-13.188,2.324c-1.583-3.715-3.605-7.195-6.005-10.38
                          l8.614-10.268c0.626-0.744,0.931-1.709,0.847-2.68c-0.086-0.971-0.554-1.867-1.3-2.494l-11.534-9.68
                          c-0.746-0.626-1.713-0.93-2.683-0.845c-0.971,0.085-1.867,0.552-2.493,1.298l-8.606,10.26c-3.533-1.8-7.312-3.188-11.271-4.104
                          v-13.392c0-2.028-1.645-3.674-3.673-3.674h-15.06c-2.027,0-3.673,1.646-3.673,3.674v13.392
                          c-3.961,0.915-7.736,2.304-11.271,4.104l-8.608-10.259c-1.304-1.554-3.62-1.756-5.175-0.453l-11.535,9.679
                          c-0.746,0.627-1.213,1.523-1.299,2.494c-0.084,0.971,0.22,1.937,0.846,2.683l8.615,10.266c-2.396,3.184-4.422,6.666-6.005,10.38
                          l-13.188-2.325c-1.994-0.351-3.901,0.982-4.255,2.979l-2.614,14.83c-0.169,0.959,0.05,1.945,0.607,2.744
                          c0.561,0.799,1.41,1.342,2.37,1.511l13.198,2.326c0.215,4.089,0.927,8.045,2.073,11.812l-11.6,6.695
                          c-0.844,0.485-1.459,1.289-1.712,2.229c-0.252,0.941-0.119,1.943,0.367,2.787l7.529,13.041c0.485,0.844,1.289,1.459,2.229,1.711
                          c0.313,0.084,0.632,0.125,0.951,0.125c0.639,0,1.272-0.166,1.836-0.492l11.609-6.703c2.73,2.925,5.812,5.517,9.18,7.709
                          l-4.584,12.593c-0.332,0.916-0.289,1.926,0.123,2.809s1.157,1.566,2.072,1.898l14.148,5.149c0.406,0.148,0.832,0.224,1.257,0.224
                          c0.53,0,1.063-0.115,1.554-0.345c0.883-0.411,1.564-1.157,1.897-2.073l4.583-12.593c1.965,0.238,3.965,0.361,5.994,0.361
                          s4.029-0.125,5.994-0.361l4.584,12.593c0.332,0.916,1.016,1.662,1.897,2.073c0.49,0.229,1.021,0.345,1.554,0.345
                          c0.424,0,0.85-0.074,1.256-0.224l14.15-5.149c0.913-0.332,1.659-1.017,2.07-1.898c0.412-0.883,0.456-1.893,0.123-2.809
                          l-4.584-12.591c3.365-2.192,6.447-4.786,9.18-7.709l11.609,6.703c0.563,0.324,1.197,0.492,1.836,0.492
                          c0.318,0,0.64-0.043,0.951-0.125c0.941-0.252,1.743-0.869,2.229-1.711l7.529-13.043c0.486-0.842,0.619-1.846,0.367-2.787
                          c-0.253-0.938-0.868-1.742-1.712-2.229l-11.598-6.693c1.146-3.768,1.856-7.724,2.071-11.812l13.198-2.327
                          c0.96-0.169,1.812-0.712,2.37-1.511C419.825,337.715,420.044,336.729,419.875,335.77z M354.184,359.336
                          c-11.155,0-20.2-9.045-20.2-20.201s9.046-20.2,20.2-20.2c11.156,0,20.201,9.044,20.201,20.2S365.34,359.336,354.184,359.336z" />
                        <g>
                          <path d="M164.695,235.373c0-4.752-2.785-9.117-7.096-11.119l-39.455-18.332l39.456-18.334c4.31-2.004,7.095-6.368,7.095-11.118
                            v-0.319c0-4.21-2.119-8.075-5.665-10.334c-1.962-1.253-4.247-1.916-6.606-1.916c-1.778,0-3.563,0.391-5.16,1.133l-63.078,29.333
                            c-4.309,2.004-7.092,6.368-7.092,11.117v0.877c0,4.743,2.782,9.104,7.093,11.118l63.084,29.336
                            c1.631,0.755,3.368,1.138,5.162,1.138c2.338,0,4.616-0.664,6.597-1.924c3.548-2.268,5.666-6.13,5.666-10.335L164.695,235.373
                            L164.695,235.373z" />
                          <path d="M226.932,134.012c-2.301-3.15-6.002-5.03-9.901-5.03h-0.314c-5.354,0-10.048,3.425-11.679,8.516L163.478,266.27
                            c-1.183,3.718-0.517,7.813,1.781,10.962c2.301,3.148,6.002,5.029,9.901,5.029h0.315c5.352,0,10.043-3.426,11.672-8.516
                            l41.555-128.762C229.896,141.268,229.234,137.167,226.932,134.012z" />
                          <path d="M308.001,194.366l-63.079-29.333c-1.592-0.74-3.374-1.131-5.152-1.131c-2.358,0-4.644,0.661-6.605,1.912
                            c-3.552,2.263-5.671,6.127-5.671,10.337v0.319c0,4.746,2.783,9.111,7.097,11.123l39.454,18.33l-39.455,18.331
                            c-4.311,2.002-7.096,6.367-7.096,11.119v0.321c0,4.205,2.119,8.066,5.669,10.336c1.974,1.258,4.254,1.923,6.595,1.923
                            c1.792,0,3.527-0.383,5.169-1.141l63.082-29.336c4.307-2.009,7.088-6.371,7.088-11.114v-0.877
                            C315.094,200.735,312.311,196.371,308.001,194.366z" />
                        </g>
                      </g>
                    </g>
                  </g>
                </svg>
              </span>
              <!-- <span class="ti-files icon-lg color-secondary d-block mb-4"></span> -->
              <h5>Website Development</h5>
              <p class="mb-0">With experience in the agile development process and a user-friendly admin panel,
                Britannica...</p>
              <p class="detail-link mt-4 font-weight-bold d-flex align-items-center justify-content-center">Read more <span class="ti-arrow-right ml-1"></span></p>
            </div>
          </a>


        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
          <a class="h-100" href="{{ url('logo-design') }}">
            <div class="services-single single-serv text-center">
              <span class="profile-icons d-block mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#3395ff" height="40px" width="40px" version="1.1" id="Layer_1" viewBox="0 0 491.52 491.52" xml:space="preserve">
                  <g>
                    <g>
                      <path d="M287.389,399.36c6.621-54.792,64.479-82.587,65.101-82.88l9.105-4.265l-88.7-199.575H245.76h-27.135L129.94,312.22    l9.09,4.26c0.622,0.293,58.481,28.088,65.101,82.88H122.88v92.16h245.76v-92.16H287.389z M245.76,245.76    c5.645,0,10.24,4.595,10.24,10.24c0,5.645-4.595,10.24-10.24,10.24s-10.24-4.595-10.24-10.24    C235.52,250.355,240.115,245.76,245.76,245.76z M156.575,302.685l75.36-169.565h3.585v94.047    c-11.894,4.241-20.48,15.501-20.48,28.833c0,16.94,13.78,30.72,30.72,30.72s30.72-13.78,30.72-30.72    c0-13.332-8.586-24.592-20.48-28.833V133.12h3.585l75.36,169.565c-19.269,11.306-63.148,42.756-68.196,96.675H224.77    C219.723,345.441,175.844,313.991,156.575,302.685z M348.16,471.04h-204.8v-51.2h204.8V471.04z" />
                    </g>
                  </g>
                  <g>
                    <g>
                      <path d="M430.08,0v20.48h-153.6V0h-61.44v20.48H61.44V0H0v61.44h61.44V40.96h105.133c-47.875,26.592-80.612,76.407-84.177,133.12    H61.44v61.44h61.44v-61.44h-20.004c4.538-63.164,50.507-116.276,112.164-129.758V61.44h61.44V44.323    c61.657,13.482,107.627,66.594,112.164,129.758H368.64v61.44h61.44v-61.44h-20.956c-3.566-56.713-36.302-106.528-84.177-133.12    H430.08v20.48h61.44V0H430.08z M40.96,40.96H20.48V20.48h20.48V40.96z M102.4,215.04H81.92v-20.48h20.48V215.04z M256,40.96    h-20.48V20.48H256V40.96z M389.12,194.56h20.48v20.48h-20.48V194.56z M471.04,40.96h-20.48V20.48h20.48V40.96z" />
                    </g>
                  </g>
                </svg>
              </span>
              <!-- <span class="ti-brush icon-lg color-secondary d-block mb-4"></span> -->
              <h5>Graphic Designing</h5>
              <p class="mb-0">Britannica Bots creates amazing, ever-changing images that effectively communicate your
                company's...</p>
              <p class="detail-link mt-4 font-weight-bold d-flex align-items-center justify-content-center">Read more <span class="ti-arrow-right ml-1"></span></p>
            </div>
          </a>

        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">

          <a class="h-100" href="android-app-development">
            <div class="services-single single-serv text-center">
              <span class="ti-mobile icon-lg color-secondary d-block mb-4"></span>
              <h5>App Development</h5>
              <p class="mb-0">Britannica Bots is a leading Android and IOS app development firm that creates native,
                cross-platform...</p>
              <p class="detail-link mt-4 font-weight-bold d-flex align-items-center justify-content-center">Read more <span class="ti-arrow-right ml-1"></span></p>
            </div>
          </a>

        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
          <a class="h-100" href="{{ url('social-media-optimization') }}">
            <div class="services-single single-serv text-center">
              <span class="ti-announcement icon-lg color-secondary d-block mb-4"></span>
              <h5>Digital Marketing</h5>
              <p class="mb-0">Boost audience, reach & traffic with SMO on Facebook, Instagram & more. Britannica Bots builds strong brands....</p>
              <p class="detail-link mt-4 font-weight-bold d-flex align-items-center justify-content-center">Read more <span class="ti-arrow-right ml-1"></span></p>
            </div>
          </a>

        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
          <a class="h-100" href="{{ url('payment-gateway-integration') }}">
            <div class="services-single single-serv text-center">
              <span class="ti-settings icon-lg color-secondary d-block mb-4"></span>
              <h5>Other Services</h5>
              <p class="mb-0">Integrate multiple payment gateways to process online orders securely. Trusted services in Gurugram...</p>
              <p class="detail-link mt-4 font-weight-bold d-flex align-items-center justify-content-center">Read more <span class="ti-arrow-right ml-1"></span></p>
            </div>
          </a>

        </div>
      </div>
    </div>
  </section>
  <!--services section end-->

  <!--work process section start-->
  <section class="work-process-section ptb-100 gray-light-bg hide-this">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">
          <div class="section-heading text-center">
            <strong class="color-secondary">Work Process</strong>
            <h2>Follow Few Steps</h2>
            <span class="animate-border mr-auto ml-auto mb-4"></span>
            <p class="lead">Globally reinvent cross-unit human capital whereas virtual catalysts for change.
              Assertively
              network accurate methods of empowerment rather than client-centered improvements.</p>
          </div>
        </div>
      </div>

      <div class="timeline">
        <div class="timeline__event animated fadeInDown timeline__event--type2">
          <div class="timeline__event__icon">1</div>
          <div class="timeline__event__date"><span class="ti-light-bulb icon-xl d-block"></span></div>
          <div class="timeline__event__content">
            <div class="timeline__event__title">Step 1 Heading Here</div>
            <div class="timeline__event__description">
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab
                asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum
                quidem dolorem in!</p>
            </div>
          </div>
        </div>
        <div class="timeline__event animated fadeInDown delay-1s timeline__event--type2">
          <div class="timeline__event__icon">2</div>
          <div class="timeline__event__date"><span class="ti-brush icon-xl d-block"></span></div>
          <div class="timeline__event__content">
            <div class="timeline__event__title">Step 2 Heading Here</div>
            <div class="timeline__event__description">
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab
                asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum
                quidem dolorem in!</p>
            </div>
          </div>
        </div>
        <div class="timeline__event animated fadeInDown delay-2s timeline__event--type3">
          <div class="timeline__event__icon">3</div>
          <div class="timeline__event__date"><span class="ti-vector icon-xl d-block"></span></div>
          <div class="timeline__event__content">
            <div class="timeline__event__title">Step 3 Heading Here</div>
            <div class="timeline__event__description">
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab
                asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum
                quidem dolorem in!</p>
            </div>
          </div>
        </div>
        <div class="timeline__event animated fadeInDown delay-3s timeline__event--type1">
          <div class="timeline__event__icon">4</div>
          <div class="timeline__event__date"><span class="ti-desktop icon-xl d-block"></span></div>
          <div class="timeline__event__content">
            <div class="timeline__event__title">Step 4 Heading Here</div>
            <div class="timeline__event__description">
              <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab
                asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum
                quidem dolorem in!</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!--work process section end-->

  <!--why choose us section start-->
  <section class="why-choose-us ptb-100">
    <div class="container">
      <div class="row align-items-center justify-content-between flex-column-reverse flex-md-row">
        <div class="col-md-6 col-lg-5 mb-4">
          <div class="why-choose-us-wrap">
            <strong class="color-secondary">Why Choose Us</strong>
            <h3>Best agency to grow your Business</h3>
            <span class="animate-border mb-4"></span>
            <p>Choose us for data-driven digital marketing that delivers real results. From SEO to paid ads and social media, we craft strategies that grow your brand, generate leads, and boost ROI. Transparent reporting, creative excellence, and performance-first mindset set us apart.</p>

            <div class="skill-content-wrap">
              <div class="progress-item">
                <div class="progress-title">
                  <h6>Technical skills<span class="float-right"><span class="progress-number">100</span>%</span>
                  </h6>
                </div>
                <div class="progress">
                  <span style="width:100%;"><span class="progress-line"></span></span>
                </div>
              </div>
              <div class="progress-item">
                <div class="progress-title">
                  <h6>Web Consulting<span class="float-right"><span class="progress-number">100</span>%</span>
                  </h6>
                </div>
                <div class="progress">
                  <span style="width:100%;"><span class="progress-line"></span></span>
                </div>
              </div>
              <!-- <div class="progress-item">
                <div class="progress-title">
                  <h6>Web Consulting<span class="float-right"><span class="progress-number">85</span>%</span>
                  </h6>
                </div>
                <div class="progress">
                  <span style="width:85%;"><span class="progress-line"></span></span>
                </div>
              </div>
              <div class="progress-item">
                <div class="progress-title">
                  <h6>Technical skills<span class="float-right"><span class="progress-number">80</span>%</span>
                  </h6>
                </div>
                <div class="progress">
                  <span style="width:80%;"><span class="progress-line"></span></span>
                </div>
              </div> -->
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-6 mb-4">
          <div class="image-wrap">
            <img src="{{ storage_cdn('front/') }}/img/why-choose-us.png" alt="why choose us" class="img-fluid">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--why choose us section end-->

  <!--call to action section start-->
  <section class="call-to-action-video hide-this">
    <div class="row m-0">
      <div class="col-lg-6 col-md-12 p-0">
        <div class="free-trial-image text-center">
          <img src="{{ storage_cdn('front/') }}/img/cta-2-girl-img.jpg" alt="image" class="img-fluid">
          <a href="https://www.youtube.com/watch?v=9No-FiEInLA"
            class="popup-youtube video-play-icon white-bip shadow"><span class="ti-control-play"></span> </a>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 p-0">
        <div class="free-trial-content text-white">
          <h2 class="text-white">Best Consulting Every Business</h2>
          <p>Interactively evisculate performance based ROI whereas premier mindshare. Dramatically matrix
            real-time convergence rather than empowered manufactured products.</p>
          <a href="#" class="btn primary-solid-btn mt-3">Start Now</a>
        </div>
      </div>
    </div>
  </section>
  <!--call to action section end-->

  <!--portfolio section start-->
  <section class="our-portfolio-section ptb-100 hide-this">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="section-heading text-center mb-4">
            <strong class="color-secondary">Our Portfolio</strong>
            <h2>Case Studies</h2>
            <span class="animate-border mr-auto ml-auto mb-4"></span>
            <p class="lead">Dynamically pursue reliable convergence rather than 24/7 process improvements. Intrinsicly
              develop end-to-end customer service without extensive data.</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="text-center pb-2">
            <button type="button" class="filter-btn" data-mixitup-control data-filter="all">Digital Marketing</button>
            <button type="button" class="filter-btn" data-mixitup-control data-filter=".branding">Marketing
              Strategy</button>
            <button type="button" class="filter-btn" data-mixitup-control data-filter=".animation">Content
              Marketing</button>
            <button type="button" class="filter-btn" data-mixitup-control data-filter=".other">SEO Services</button>
          </div>
          <div class="portfolio-container" id="MixItUp">
            <div class="mix portfolio-item branding" data-ref="mixitup-target">
              <div class="portfolio-wrapper">
                <a href="project-details" target="_blank">
                  <div class="content-overlay"></div>
                  <img class="img-fluid" src="{{ storage_cdn('front/') }}/img/portfolios/3.jpg" alt="portfolio" />
                  <div class="content-details fadeIn-bottom text-white">
                    <h5 class="text-white mb-1">Creative Design</h5>
                    <p>Design</p>
                  </div>
                </a>
                <div class="text-center p-4">
                  <h5 class="mb-1">Market Research Analysis</h5>
                  <span>Sales, SEO, Marketing</span>
                </div>
              </div>
            </div>
            <div class="mix portfolio-item other animation" data-ref="mixitup-target">
              <div class="portfolio-wrapper">
                <a href="project-details" target="_blank">
                  <div class="content-overlay"></div>
                  <img class="img-fluid" src="{{ storage_cdn('front/') }}/img/portfolios/2.jpg" alt="portfolio" />
                  <div class="content-details fadeIn-bottom text-white">
                    <h5 class="text-white mb-1">Web UI/UX Design</h5>
                    <p>Web, Design</p>
                  </div>
                </a>
                <div class="text-center p-4">
                  <h5 class="mb-1">Market Research Analysis</h5>
                  <span>Sales, SEO, Marketing</span>
                </div>
              </div>
            </div>
            <div class="mix portfolio-item animation" data-ref="mixitup-target">
              <div class="portfolio-wrapper">
                <a href="project-details" target="_blank">
                  <div class="content-overlay"></div>
                  <img class="img-fluid" src="{{ storage_cdn('front/') }}/img/portfolios/4.jpg" alt="portfolio" />
                  <div class="content-details fadeIn-bottom text-white">
                    <h5 class="text-white mb-1">Corporate Flyer Design</h5>
                    <p>Flyer Design</p>
                  </div>
                </a>
                <div class="text-center p-4">
                  <h5 class="mb-1">Market Research Analysis</h5>
                  <span>Sales, SEO, Marketing</span>
                </div>
              </div>
            </div>
            <div class="mix portfolio-item branding" data-ref="mixitup-target">
              <div class="portfolio-wrapper">
                <a href="project-details" target="_blank">
                  <div class="content-overlay"></div>
                  <img class="img-fluid" src="{{ storage_cdn('front/') }}/img/portfolios/1.jpg" alt="portfolio" />
                  <div class="content-details fadeIn-bottom text-white">
                    <h5 class="text-white mb-1">Web UI/UX Design</h5>
                    <p>Web, Design</p>
                  </div>
                </a>
                <div class="text-center p-4">
                  <h5 class="mb-1">Market Research Analysis</h5>
                  <span>Sales, SEO, Marketing</span>
                </div>
              </div>
            </div>
            <div class="mix portfolio-item animation other" data-ref="mixitup-target">
              <div class="portfolio-wrapper">
                <a href="project-details" target="_blank">
                  <div class="content-overlay"></div>
                  <img class="img-fluid" src="{{ storage_cdn('front/') }}/img/portfolios/5.jpg" alt="portfolio" />
                  <div class="content-details fadeIn-bottom text-white">
                    <h5 class="text-white mb-1">Wall Painting Design</h5>
                    <p>Painting Design</p>
                  </div>
                </a>
                <div class="text-center p-4">
                  <h5 class="mb-1">Market Research Analysis</h5>
                  <span>Sales, SEO, Marketing</span>
                </div>
              </div>
            </div>
            <div class="mix portfolio-item branding " data-ref="mixitup-target">
              <div class="portfolio-wrapper">
                <a href="project-details" target="_blank">
                  <div class="content-overlay"></div>
                  <img class="img-fluid" src="{{ storage_cdn('front/') }}/img/portfolios/6.jpg" alt="portfolio" />
                  <div class="content-details fadeIn-bottom text-white">
                    <h5 class="text-white mb-1">Corporate Identity Design</h5>
                    <p>Corporate Design</p>
                  </div>
                </a>
                <div class="text-center p-4">
                  <h5 class="mb-1">Market Research Analysis</h5>
                  <span>Sales, SEO, Marketing</span>
                </div>
              </div>
            </div>
            <div class="gap"></div>
            <div class="gap"></div>
            <div class="gap"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--portfolio section end-->

  <!--testimonial section start-->
  <section class="testimonial-section ptb-100 hide-thi"
    style="background: url('{{ storage_url('/front/') }}/img/testimonial-bg.png')no-repeat center center / cover">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 col-lg-5">
          <div class="testimonial-heading text-white">
            <h2 class="text-white">What Our Client Say About Us</h2>
            <span class="animate-border mb-4"></span>
            <p>Collaboratively actualize excellent schemas without effective models. Synergistically
              engineer functionalized applications rather than backend e-commerce.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-6">
          <div class="testimonial-content-wrap">
            <!-- <img src="{{ storage_cdn('front/') }}/img/client-1.jpg"
              class="img-fluid testimonial-tb-shape shape-top" alt="testimonial shape"> -->
            <div class="owl-carousel owl-theme client-testimonial-1 custom-dot testimonial-shape">
              @foreach ($testimonial as $tes)
              <div class="item">
                <div class="testimonial-quote-wrap">
                  <div class="media author-info mb-3">
                    <!-- <div class="author-img mr-3">
                      <img src="{{ $tes->thumbnail_path==null?'uploads/default.png':asset($tes->thumbnail_path) }}"
                        alt="client" class="img-fluid">
                    </div> -->
                    <div class="media-body text-white">
                      <h5 class="mb-0 text-white">{{ $tes->name }}</h5>
                      <span>{{ $tes->company }}</span>
                    </div>
                    <span class="fas fa-quote-right icon-md text-white"></span>
                  </div>
                  <div class="client-say text-white">
                    <p>
                      {!! $tes->review !!}
                    </p>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
            <img src="{{ storage_cdn('front/') }}/img/testimonial-arrow-bottom.png"
              class="img-fluid testimonial-tb-shape shape-bottom" alt="testimonial shape">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--testimonial section end-->

  <!--blog section start-->
  <section class="our-blog-section ptb-100 hide-this">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">
          <div class="section-heading text-center mb-5">
            <strong class="color-secondary">Latest News and Blog</strong>
            <h2>Latest Blog</h2>
            <span class="animate-border mr-auto ml-auto mb-4"></span>
            <p class="lead">Enthusiastically drive revolutionary opportunities before emerging leadership.
              Distinctively transform tactical methods of empowerment via resource.</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div id="blog" class="owl-carousel owl-theme custom-dot">

          <div class="item">
            <div class="single-blog-card card border-0 shadow-sm">
              <div class="blog-img position-relative">
                <img src="{{ storage_cdn('front/') }}/img/blog/1.jpg" class="card-img-top" alt="blog">
                <div class="meta-date"><strong>24</strong><small>Apr</small></div>
              </div>
              <div class="card-body">
                <div class="post-meta mb-2">
                  <ul class="list-inline meta-list">
                    <li class="list-inline-item"><i class="fas fa-heart mr-2"></i><span>45</span> Comments</li>
                    <li class="list-inline-item"><i class="fas fa-share-alt mr-2"></i><span>10</span> Share</li>
                  </ul>
                </div>
                <h3 class="h5 mb-2 card-title"><a href="#">Appropriately productize fully</a></h3>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk.</p>
                <a href="#" class="detail-link">Read more <span class="ti-arrow-right"></span></a>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="single-blog-card card border-0 shadow-sm">
              <div class="blog-img position-relative">
                <img src="{{ storage_cdn('front/') }}/img/blog/2.jpg" class="card-img-top" alt="blog">
                <div class="meta-date"><strong>24</strong><small>Apr</small></div>
              </div>
              <div class="card-body">
                <div class="post-meta mb-2">
                  <ul class="list-inline meta-list">
                    <li class="list-inline-item"><i class="fas fa-heart mr-2"></i><span>45</span> Comments</li>
                    <li class="list-inline-item"><i class="fas fa-share-alt mr-2"></i><span>10</span> Share</li>
                  </ul>
                </div>
                <h3 class="h5 mb-2 card-title"><a href="#">Quickly formulate backend</a></h3>
                <p class="card-text">Synergistically engage effective ROI after customer directed partnerships.</p>
                <a href="#" class="detail-link">Read more <span class="ti-arrow-right"></span></a>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="single-blog-card card border-0 shadow-sm">
              <div class="blog-img position-relative">
                <img src="{{ storage_cdn('front/') }}/img/blog/3.jpg" class="card-img-top" alt="blog">
                <div class="meta-date"><strong>24</strong><small>Apr</small></div>
              </div>
              <div class="card-body">
                <div class="post-meta mb-2">
                  <ul class="list-inline meta-list">
                    <li class="list-inline-item"><i class="fas fa-heart mr-2"></i><span>45</span> Comments</li>
                    <li class="list-inline-item"><i class="fas fa-share-alt mr-2"></i><span>10</span> Share</li>
                  </ul>
                </div>
                <h3 class="h5 mb-2 card-title"><a href="#">Objectively extend extensive</a></h3>
                <p class="card-text">Holisticly mesh open-source leadership rather than proactive users.</p>
                <a href="#" class="detail-link">Read more <span class="ti-arrow-right"></span></a>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="single-blog-card card border-0 shadow-sm">
              <div class="blog-img position-relative">
                <img src="{{ storage_cdn('front/') }}/img/blog/1.jpg" class="card-img-top" alt="blog">
                <div class="meta-date"><strong>24</strong><small>Apr</small></div>
              </div>
              <div class="card-body">
                <div class="post-meta mb-2">
                  <ul class="list-inline meta-list">
                    <li class="list-inline-item"><i class="fas fa-heart mr-2"></i><span>45</span> Comments</li>
                    <li class="list-inline-item"><i class="fas fa-share-alt mr-2"></i><span>10</span> Share</li>
                  </ul>
                </div>
                <h3 class="h5 mb-2 card-title"><a href="#">Appropriately productize fully</a></h3>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk.</p>
                <a href="#" class="detail-link">Read more <span class="ti-arrow-right"></span></a>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="single-blog-card card border-0 shadow-sm">
              <div class="blog-img position-relative">
                <img src="{{ storage_cdn('front/') }}/img/blog/2.jpg" class="card-img-top" alt="blog">
                <div class="meta-date"><strong>24</strong><small>Apr</small></div>
              </div>
              <div class="card-body">
                <div class="post-meta mb-2">
                  <ul class="list-inline meta-list">
                    <li class="list-inline-item"><i class="fas fa-heart mr-2"></i><span>45</span> Comments</li>
                    <li class="list-inline-item"><i class="fas fa-share-alt mr-2"></i><span>10</span> Share</li>
                  </ul>
                </div>
                <h3 class="h5 mb-2 card-title"><a href="#">Quickly formulate backend</a></h3>
                <p class="card-text">Synergistically engage effective ROI after customer directed partnerships.</p>
                <a href="#" class="detail-link">Read more <span class="ti-arrow-right"></span></a>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="single-blog-card card border-0 shadow-sm">
              <div class="blog-img position-relative">
                <img src="{{ storage_cdn('front/') }}/img/blog/3.jpg" class="card-img-top" alt="blog">
                <div class="meta-date"><strong>24</strong><small>Apr</small></div>
              </div>
              <div class="card-body">
                <div class="post-meta mb-2">
                  <ul class="list-inline meta-list">
                    <li class="list-inline-item"><i class="fas fa-heart mr-2"></i><span>45</span> Comments</li>
                    <li class="list-inline-item"><i class="fas fa-share-alt mr-2"></i><span>10</span> Share</li>
                  </ul>
                </div>
                <h3 class="h5 mb-2 card-title"><a href="#">Objectively extend extensive</a></h3>
                <p class="card-text">Holisticly mesh open-source leadership rather than proactive users.</p>
                <a href="#" class="detail-link">Read more <span class="ti-arrow-right"></span></a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
  <!--blog section end-->

  <!--clientle two section start-->
  <section class="team-two-section ptb-100 gray-light-bg hide-this">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-8">
          <div class="section-heading text-center mb-5">
            <strong class="color-secondary">Who are Happy With Services and Work</strong>
            <h2>Our Clientele</h2>
            <span class="animate-border mr-auto ml-auto mb-4"></span>
            <p class="lead">Distinctively grow go forward manufactured products and optimal networks. Enthusiastically
              disseminate user-centric outsourcing.</p>
          </div>
        </div>
      </div>

      <div class="row">

        <div id="clientale" class="owl-carousel owl-theme custom-dot">
          <div class="item">
            <div class="staff-member my-md-3 my-lg-3 my-sm-0">
              <div class="card text-center">
                <img src="{{ storage_cdn('front/') }}/img/c1.png" alt="team image" class="m-auto pt-4" style="width:120px">
                <div class="card-body">
                  <h5 class="teacher mb-0">Company Name</h5>
                  <span>Country / Location</span>
                  <p class="teacher-quote pt-3">Dramatically leverage existing fully researched platforms.</p>
                </div>
              </div>
              <div class="overlay d-flex align-items-center justify-content-center">
                <div class="overlay-inner">
                  <p class="teacher-quote">"Dramatically leverage existing fully researched platforms vis-a-vis
                    viral."</p>
                  <a href="#" class="teacher-name">
                    <h5 class="mb-0 teacher text-white">Company Name</h5>
                  </a>
                  <span class="teacher-field text-white mb-3">Country / Location</span>
                  <p class="teacher-see-profile"><a href="#" class="btn outline-white-btn">Case Studies</a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="staff-member my-md-3 my-lg-3 my-sm-0">
              <div class="card text-center">
                <img src="{{ storage_cdn('front/') }}/img/c1.png" alt="team image" class="m-auto pt-4" style="width:120px">
                <div class="card-body">
                  <h5 class="teacher mb-0">Company Name</h5>
                  <span>Country / Location</span>
                  <p class="teacher-quote pt-3">Dramatically leverage existing fully researched platforms.</p>
                </div>
              </div>
              <div class="overlay d-flex align-items-center justify-content-center">
                <div class="overlay-inner">
                  <p class="teacher-quote">"Dramatically leverage existing fully researched platforms vis-a-vis
                    viral."</p>
                  <a href="#" class="teacher-name">
                    <h5 class="mb-0 teacher text-white">Company Name</h5>
                  </a>
                  <span class="teacher-field text-white mb-3">Country / Location</span>
                  <p class="teacher-see-profile"><a href="#" class="btn outline-white-btn">Case Studies</a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="staff-member my-md-3 my-lg-3 my-sm-0">
              <div class="card text-center">
                <img src="{{ storage_cdn('front/') }}/img/c1.png" alt="team image" class="m-auto pt-4" style="width:120px">
                <div class="card-body">
                  <h5 class="teacher mb-0">Company Name</h5>
                  <span>Country / Location</span>
                  <p class="teacher-quote pt-3">Dramatically leverage existing fully researched platforms.</p>
                </div>
              </div>
              <div class="overlay d-flex align-items-center justify-content-center">
                <div class="overlay-inner">
                  <p class="teacher-quote">"Dramatically leverage existing fully researched platforms vis-a-vis
                    viral."</p>
                  <a href="#" class="teacher-name">
                    <h5 class="mb-0 teacher text-white">Company Name</h5>
                  </a>
                  <span class="teacher-field text-white mb-3">Country / Location</span>
                  <p class="teacher-see-profile"><a href="#" class="btn outline-white-btn">Case Studies</a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="staff-member my-md-3 my-lg-3 my-sm-0">
              <div class="card text-center">
                <img src="{{ storage_cdn('front/') }}/img/c1.png" alt="team image" class="m-auto pt-4" style="width:120px">
                <div class="card-body">
                  <h5 class="teacher mb-0">Company Name</h5>
                  <span>Country / Location</span>
                  <p class="teacher-quote pt-3">Dramatically leverage existing fully researched platforms.</p>
                </div>
              </div>
              <div class="overlay d-flex align-items-center justify-content-center">
                <div class="overlay-inner">
                  <p class="teacher-quote">"Dramatically leverage existing fully researched platforms vis-a-vis
                    viral."</p>
                  <a href="#" class="teacher-name">
                    <h5 class="mb-0 teacher text-white">Company Name</h5>
                  </a>
                  <span class="teacher-field text-white mb-3">Country / Location</span>
                  <p class="teacher-see-profile"><a href="#" class="btn outline-white-btn">Case Studies</a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="staff-member my-md-3 my-lg-3 my-sm-0">
              <div class="card text-center">
                <img src="{{ storage_cdn('front/') }}/img/c1.png" alt="team image" class="m-auto pt-4" style="width:120px">
                <div class="card-body">
                  <h5 class="teacher mb-0">Company Name</h5>
                  <span>Country / Location</span>
                  <p class="teacher-quote pt-3">Dramatically leverage existing fully researched platforms.</p>
                </div>
              </div>
              <div class="overlay d-flex align-items-center justify-content-center">
                <div class="overlay-inner">
                  <p class="teacher-quote">"Dramatically leverage existing fully researched platforms vis-a-vis
                    viral."</p>
                  <a href="#" class="teacher-name">
                    <h5 class="mb-0 teacher text-white">Company Name</h5>
                  </a>
                  <span class="teacher-field text-white mb-3">Country / Location</span>
                  <p class="teacher-see-profile"><a href="#" class="btn outline-white-btn">Case Studies</a></p>
                </div>
              </div>
            </div>
          </div>

          <div class="item">
            <div class="staff-member my-md-3 my-lg-3 my-sm-0">
              <div class="card text-center">
                <img src="{{ storage_cdn('front/') }}/img/c1.png" alt="team image" class="m-auto pt-4" style="width:120px">
                <div class="card-body">
                  <h5 class="teacher mb-0">Company Name</h5>
                  <span>Country / Location</span>
                  <p class="teacher-quote pt-3">Dramatically leverage existing fully researched platforms.</p>
                </div>
              </div>
              <div class="overlay d-flex align-items-center justify-content-center">
                <div class="overlay-inner">
                  <p class="teacher-quote">"Dramatically leverage existing fully researched platforms vis-a-vis
                    viral."</p>
                  <a href="#" class="teacher-name">
                    <h5 class="mb-0 teacher text-white">Company Name</h5>
                  </a>
                  <span class="teacher-field text-white mb-3">Country / Location</span>
                  <p class="teacher-see-profile"><a href="#" class="btn outline-white-btn">Case Studies</a></p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
  <!--clientle two section end-->

  <!--call to action section start-->
  <section class="call-to-action py-5">
    <div class="container">
      <div class="row justify-content-around align-items-center">
        <div class="col-md-7">
          <div class="subscribe-content text-sm-center text-md-left text-lg-left ">
            <h3 class="mb-1">Best Agency to Grow Your Business</h3>
            <p>Rapidiously engage fully tested e-commerce with progressive architectures.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="action-btn text-lg-right text-sm-center text-center">
            <a href="{{ url('contact') }}" class="btn secondary-solid-btn">Get in touch with us</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--call to action section end-->

</div>
<!--body content wrap end-->

@endsection