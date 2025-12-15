@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<!--body content wrap start-->
<div class="main pt-80">

  <!--banner section start-->
  <section class="ptb-70 gradient-bg">
    <div class="container">
      <div class="row align-items-center flex-column-reverse flex-md-row">
        <div class="col-md-6 col-lg-6 mb-4">
          <div class="hero-slider-content text-white">
            <h1 class="text-white">Explore #1 Website Company Portfolio</h1>
            <p class="lead">See for yourself why we’re the preferred vendor for many pharma and healthcare companies,
              retail businesses, professional service firms, backyard living dealerships, and home builders. Our
              portfolio will provide you with an inside look at how we create successful campaigns, exceptional
              websites, and memorable digital experiences.</p>
            <div class="action-btns mt-3"><a href="#designing" class="btn secondary-solid-btn"><span
                  class="blink"></span> EXPLORE NOW</a></div>
          </div>
        </div>
        <div class="col-md-6 col-lg-6 mb-4">
          <div class="wow fadeInRight animated" data-wow-duration="2s"><img src="{{ storage_url('/front/') }}/img/work2.svg"
              class="img-fluid float-ani" alt="hero"></div>
        </div>
      </div>
    </div>
  </section>
  <!--banner section end-->

  <!--btn 1 section start-->
  <section class="bg-light pt-4 main-proto pb-4">
    <div class="container">
      <div class="row">
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 mb-4">
          <a href="#designing" class="btn btn secondary-solid-btn pt-4 pb-3 w-100 h-100">
            <span class="ti-desktop icon-sm d-block mb-2"></span>
            WEBSITE <br> DESIGNING
          </a>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 mb-4 ">
          <a href="#development" class="btn btn secondary-solid-btn pt-4 pb-3 w-100 h-100">
            <span class="profile-icons d-block mb-2">
              <svg fill="#fff" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="30px" height="30px" viewBox="0 0 419.931 419.931" xml:space="preserve">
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
            <!-- <span class="ti-cup icon-sm d-block mb-2"></span> -->
            WEBSITE <br> DEVELOPMENT
          </a>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 mb-4 ">
          <a href="#app" class="btn btn secondary-solid-btn pt-4 pb-3 w-100 h-100">
            <span class="ti-mobile icon-sm d-block mb-2"></span>
            APP <br> DEVELOPMENT
          </a>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 mb-4 ">
          <a href="#digital" class="btn btn secondary-solid-btn pt-4 pb-3 w-100 h-100">
            <span class="ti-announcement icon-sm d-block mb-2"></span> DIGITAL <br> MARKETING
          </a>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 mb-4 ">
          <a href="#graphic" class="btn btn secondary-solid-btn pt-4 pb-3 w-100 h-100">
            <span class="profile-icons d-block mb-2">
              <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#fff" height="30px" width="30px" version="1.1" id="Layer_1" viewBox="0 0 491.52 491.52" xml:space="preserve">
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
            <!-- <span class="ti-brush icon-sm d-block mb-2"></span> -->
            GRAPHIC <br> DESIGN
          </a>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 mb-4 ">
          <a href="#other" class="btn btn secondary-solid-btn pt-4 pb-3 w-100 h-100">
            <span class="ti-settings icon-sm d-block mb-2"></span>
            OTHER <br> SERVICES
          </a>
        </div>
      </div>
    </div>
  </section>
  <!--btn 1 section end-->



  <!--contact us section start-->
  <section class="about-us-section ptb-100" id="designing">
    <div class="container">
      <div class="row align-items-center ">
        <div class="col-md-5 col-lg-5 mb-4">
          <div class="wow fadeInLeft animated" data-wow-duration="2s">
            <div class="custom-port-col-image w-anuimation-image4"><img alt=""
                src="{{ storage_url('/front/') }}/img/portfolios/website.jpg"></div>
          </div>
        </div>
        <div class="col-md-7 col-lg-7 mb-4">
          <div class="about-us-content-wrap">
            <h2 class="font-weight-bolder">Website <span class="color-secondary">Designing</span></h2>
            <p>The best website design company in Gurugram, Britannica Bots, is known for offering cutting-edge web
              design services to clients throughout the world while keeping in mind the most important characteristics
              of a website, such as its responsive design, quick loading time, and intuitive navigation.</p>
            <p>Get a website created that will assist you in increasing leads and sales for your company with an
              appealing and user-friendly design and powerful call-to-action tactics. To compete in the market, our
              primary goal is to offer strategic planning and the greatest product in the sector.</p>
            <a href="{{ url('website-designing-portfolio') }}" class="btn btn secondary-solid-btn"><span
                class="blink"></span> EXPLORE WORK</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bgimg" style=" background-image:url({{ storage_url('/front/') }}/img/portfolios/website-parallax.jpg)">
  </section>

  <section class="about-us-section ptb-100" id="development">
    <div class="container">
      <div class="row align-items-center flex-column-reverse flex-md-row">
        <div class="col-md-7 col-lg-7 mb-4">
          <div class="about-us-content-wrap">
            <h2 class="font-weight-bolder">Website <span class="color-secondary">Development</span></h2>
            <p>With experience in the agile development process and a user-friendly admin panel, Britannica Bots can
              help you maintain your website in the most straightforward way possible. For any of your web-related
              projects, use the best website development company in Gurugram. In order to give you a great return on
              investment from the system, we design websites and online portals using safe and cutting-edge
              technologies. Our professionals talk about and comprehend your business needs and provide you with the
              greatest website development option.</p>
            <a href="{{ url('website-development-portfolio') }}" class="btn btn secondary-solid-btn"><span
                class="blink"></span> EXPLORE
              WORK</a>
          </div>
        </div>
        <div class="col-md-5 col-lg-5 mb-4">
          <div class="wow fadeInRight animated" data-wow-duration="2s">
            <div class="custom-port-col-image w-anuimation-image4"><img alt=""
                src="{{ storage_url('/front/') }}/img/portfolios/development.jpg">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bgimg" style=" background-image:url({{ storage_url('/front/') }}/img/portfolios/development-parallax.jpg)">
  </section>

  <section class="about-us-section ptb-100" id="app">
    <div class="container">
      <div class="row d-flex align-items-center">
        <div class="col-md-5 col-lg-5">
          <div class="wow fadeInLeft animated" data-wow-duration="2s">
            <div class="custom-port-col-image w-anuimation-image4"><img alt=""
                src="{{ storage_url('/front/') }}/img/portfolios/app.jpg"></div>
          </div>
        </div>
        <div class="col-md-7 col-lg-7">
          <div class="about-us-content-wrap">
            <h2 class="font-weight-bolder">App <span class="color-secondary">Development</span></h2>
            <p>Britannica Bots is a leading Android and IOS app development firm that creates native, cross-platform,
              hybrid, and progressive applications. Your company deserves a well-performing and user-friendly mobile
              application because consumers are becoming more digitised and mobile-friendly. Every person now relies
              heavily on smartphone applications for a variety of tasks, including shopping, cab or taxi booking,
              magazine and newspaper subscriptions, food delivery, making healthcare appointments, engaging with friends
              on social media, and performing bank transactions.</p>
            <a href="{{ url('app-development-portfolio') }}" class="btn btn secondary-solid-btn"><span
                class="blink"></span> EXPLORE
              WORK</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bgimg" style=" background-image:url({{ storage_url('/front/') }}/img/portfolios/app-parallax.jpg)"></section>

  <section class="about-us-section ptb-100" id="digital">
    <div class="container">
      <div class="row align-items-center flex-column-reverse flex-md-row">
        <div class="col-md-7 col-lg-7 mb-4">
          <div class="about-us-content-wrap">
            <h2 class="font-weight-bolder">Digital <span class="color-secondary">Marketing</span></h2>
            <p>The best website design company in Gurugram, Britannica Bots, is known for offering cutting-edge web
              design services to clients throughout the world while keeping in mind the most important characteristics
              of a website, such as its responsive design, quick loading time, and intuitive navigation.</p>
            <p>Get a website created that will assist you in increasing leads and sales for your company with an
              appealing and user-friendly design and powerful call-to-action tactics. To compete in the market, our
              primary goal is to offer strategic planning and the greatest product in the sector.</p>
            <a href="{{ url('digital-marketing-portfolio') }}" class="btn btn secondary-solid-btn"><span
                class="blink"></span> EXPLORE
              WORK</a>
          </div>
        </div>
        <div class="col-md-5 col-lg-5 mb-4">
          <div class="wow fadeInRight animated" data-wow-duration="2s">
            <div class="custom-port-col-image w-anuimation-image4"><img alt=""
                src="{{ storage_url('/front/') }}/img/portfolios/digital.jpg"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bgimg" style=" background-image:url({{ storage_url('/front/') }}/img/portfolios/digital-parallax.jpg)">
  </section>

  <section class="about-us-section ptb-100" id="graphic">
    <div class="container">
      <div class="row align-items-center flex-column-reverse flex-md-row">
        <div class="col-md-7 col-lg-7 mb-4">
          <div class="about-us-content-wrap">
            <h2 class="font-weight-bolder">Graphic <span class="color-secondary">Designing</span></h2>
            <p>Britannica Bots creates amazing, ever-changing images that effectively communicate your company's
              identity and goal. Your visual must convey everything about your business, and our team of graphic design
              professionals is committed to providing services for branding. We conduct in-depth research on each design
              element to ensure that your company's graphics are seen favourably both locally and internationally.</p>
            <a href="{{ url('graphic-designing-portfolio') }}" class="btn btn secondary-solid-btn"><span
                class="blink"></span> EXPLORE
              WORK</a>
          </div>
        </div>
        <div class="col-md-5 col-lg-5 mb-4">
          <div class="wow fadeInRight animated" data-wow-duration="2s">
            <div class="custom-port-col-image w-anuimation-image4"><img alt=""
                src="{{ storage_url('/front/') }}/img/portfolios/graphic.jpg"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bgimg" style=" background-image:url({{ storage_url('/front/') }}/img/portfolios/graphic-parallax.jpg)">
  </section>

  <section class="about-us-section ptb-100" id="other">
    <div class="container">
      <div class="row d-flex align-items-center">
        <div class="col-md-5 col-lg-5">
          <div class="wow fadeInLeft animated" data-wow-duration="2s">
            <div class="custom-port-col-image w-anuimation-image4"><img alt=""
                src="{{ storage_url('/front/') }}/img/portfolios/other.jpg"></div>
          </div>
        </div>
        <div class="col-md-7 col-lg-7">
          <div class="mb-4">
            <div class="about-us-content-wrap">
              <h2 class="font-weight-bolder">Other <span class="color-secondary">Work</span></h2>
              <p>We are top Android & IOS App development company, designing and developing native applications,
                cross-platform applications, Hybrid applications and progressive applications. With consumers being more
                digitized & mobile friendly, your business deserves a excellent performimg & user friendly mobile
                applications. The mobile app has becomes one of the crucial part for every individual, whether it is
                shopping, booking cab or taxi, subscribe newspaper & magazines, order food, schedule an appointment with
                doctors, interacting with friends on social media or perform bank transactions, mobile apps have made
                everything easy.</p>
              <a href="{{ url('other-services-portfolio') }}" class="btn btn secondary-solid-btn"><span
                  class="blink"></span>
                EXPLORE
                WORK</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--contact us section end-->

</div>
<!--body content wrap end-->
@endsection