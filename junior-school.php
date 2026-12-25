<?php
/*
Template Name:  Junior School
*/
add_action( 'wp_enqueue_scripts', function () {
    $uri = get_stylesheet_directory_uri() . '/assets';

    wp_enqueue_style( 'jr-font', 'https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&display=swap', array(), null );
    wp_enqueue_style( 'jr-grid', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-grid.min.css', array(), null );
    wp_enqueue_style( 'jr-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css', array(), null );
    wp_enqueue_style( 'jr-style', $uri . '/css/style.css', array( 'jr-grid', 'jr-swiper' ), '1.1' );
    wp_enqueue_script( 'jr-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), null, true );
    wp_enqueue_script( 'jr-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js', array(), null, true );
    wp_enqueue_script( 'jr-script', $uri . '/js/main.js', array( 'jr-swiper' ), '1.1', true );
}, 30 );

get_header();
?>
 <div class="jr-page">
      <section class="jr-hero">
        <div class="container-fluid jr-container">
          <div class="row align-items-center">
            <div class="col-12 jr-hero-text">
              <nav aria-label="Breadcrumb">
                <ul class="jr-crumb">
                  <li><a href="/">Home</a></li>
                  <li><a href="/academics">Academics</a></li>
                  <li aria-current="page">Junior School</li>
                </ul>
              </nav>
              <p class="jr-sub">Junior School (Nursery to UKG)</p>
              <h1>Where every<br />child’s<br />growth begins</h1>
              <a class="jr-btn" href="/contact">Enroll Now</a>
            </div>

            <div class="col-12 jr-hero-media">
              <div class="jr-gallery">
                <img
                  class="jr-plane"
                  src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/paper-plan-img.webp"
                  alt=""
                />
                <img
                  class="jr-bulb"
                  src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/bulb-img.webp"
                  alt=""
                />
                <picture>
                  <source
                    media="(max-width: 575px)"
                    srcset="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/junior-hero-banner.webp"
                  />
                  <img
                    class="jr-group"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/junior-hero-banner.webp"
                    alt="Junior School classroom, children and quiz time"
                  />
                </picture>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="jr-explore">
        <div class="container-fluid jr-container">
          <div class="jr-ex-head">
            <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/suraj-img.webp" alt="" />
            <h2>Learning Through Exploration</h2>
            <p>
              Holistic development happens best when you take steps at the earliest stage of a child’s learning at a
              junior school in Gurgaon.
            </p>
          </div>

          <div class="row jr-ex-row">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-down">
                <div class="jr-ex-half jr-ex-text">
                  <img
                    class="jr-ex-small"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/blocks.webp"
                    alt=""
                  />
                  <h3>Learning Through Play</h3>
                  <p>Making discovery and exploration enjoyable through games and activities.</p>
                </div>
                <div class="jr-ex-half jr-ex-photo">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/exploration-img-1.webp"
                    alt="Learning toys on a blue table"
                  />
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-up">
                <div class="jr-ex-half jr-ex-yellow">
                  <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/book.webp" alt="" />
                </div>
                <div class="jr-ex-half jr-ex-text">
                  <h3>
                    Academics Made<br />
                    Interesting
                  </h3>
                  <p>Introducing basic concepts through creative and interactive learning.</p>
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-down">
                <div class="jr-ex-half jr-ex-text">
                  <img
                    class="jr-ex-small"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/abc.webp"
                    alt=""
                  />
                  <h3>
                    Language &amp; Numeracy<br />
                    Readiness
                  </h3>
                  <p>Building early communication, reading, counting, and number recognition skills.</p>
                </div>
                <div class="jr-ex-half jr-ex-photo">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/exploration-img-2.webp"
                    alt="Activity books and blocks on a red table"
                  />
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-up">
                <div class="jr-ex-half jr-ex-yellow">
                  <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Group.webp" alt="" />
                </div>
                <div class="jr-ex-half jr-ex-text">
                  <h3>
                    Individual Attention<br />
                    to All
                  </h3>
                  <p>Supporting each child’s unique learning pace and abilities.</p>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>
      <section class="jr-growth">
        <img
          class="jr-gr-pencil"
          src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/pancil-img.webp"
          alt=""
        />
        <img
          class="jr-gr-globe"
          src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/globe-img.webp"
          alt=""
        />

        <div class="container-fluid jr-container">
          <div class="jr-gr-head">
            <h2>
              <span
                >World of <br class="jr-gr-br" />Early Growth<img
                  src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/heading-img.webp"
                  alt=""
              /></span>
            </h2>
            <p>
              Children aged 3 to 5 years need to focus not only on academics but also on practical activities and
              connection with others of their age. The following is what our CBSE curriculum at the best junior school
              in Gurgaon offers to them.
            </p>
          </div>

          <div class="jr-gr-grid jr-l2 jr-r2">
            <div class="jr-gr-photo">
              <img
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/center-girl-img.webp"
                alt="A Junior School girl roller skating"
              />
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-a">
              <span class="jr-gr-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M36.0938 21C36.0938 29.336 29.336 36.0938 21 36.0938C12.664 36.0938 5.90625 29.336 5.90625 21C5.90625 12.664 12.664 5.90625 21 5.90625C29.336 5.90625 36.0938 12.664 36.0938 21Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M5.90625 21H36.0938M21 5.90625V36.0938M10.5 10.5C16.4062 16.4062 16.4062 25.5938 10.5 31.5M31.5 10.5C25.5938 16.4062 25.5938 25.5938 31.5 31.5"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>Physical Growth</h3>
                <p>Necessary motor skills are cultivated through regular physical activities.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-r jr-gr-a">
              <span class="jr-gr-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M4.59375 5.90625H27.5625V22.3125H15.0938L7.875 28.875V22.3125H4.59375V5.90625Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M31.5 15.0938H37.4062V30.8438H34.125V36.75L26.9062 30.8438H17.7188V26.25M9.84375 12.4688H22.3125M9.84375 17.0625H17.7188"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>
                  Language and<br />
                  Communication
                </h3>
                <p>Every student learns the power of expressing themselves and doing so in a proper manner.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-b">
              <span class="jr-gr-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M21 5.25C11.8125 5.25 4.59375 11.8125 4.59375 20.3438C4.59375 28.875 11.8125 36.0938 21 36.0938C24.2812 36.0938 24.9375 33.4688 23.625 31.5C22.3125 29.5312 23.625 26.25 26.9062 26.25H31.5C34.7812 26.25 37.4062 23.625 37.4062 20.3438C37.4062 11.8125 30.1875 5.25 21 5.25Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M14.7656 18.375C14.7656 19.6435 13.7373 20.6719 12.4688 20.6719C11.2002 20.6719 10.1719 19.6435 10.1719 18.375C10.1719 17.1065 11.2002 16.0781 12.4688 16.0781C13.7373 16.0781 14.7656 17.1065 14.7656 18.375Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M21.3281 12.4688C21.3281 13.7373 20.2998 14.7656 19.0312 14.7656C17.7627 14.7656 16.7344 13.7373 16.7344 12.4688C16.7344 11.2002 17.7627 10.1719 19.0312 10.1719C20.2998 10.1719 21.3281 11.2002 21.3281 12.4688Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M29.8594 13.7812C29.8594 15.0498 28.831 16.0781 27.5625 16.0781C26.294 16.0781 25.2656 15.0498 25.2656 13.7812C25.2656 12.5127 26.294 11.4844 27.5625 11.4844C28.831 11.4844 29.8594 12.5127 29.8594 13.7812Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M16.0781 26.9062C16.0781 28.1748 15.0498 29.2031 13.7812 29.2031C12.5127 29.2031 11.4844 28.1748 11.4844 26.9062C11.4844 25.6377 12.5127 24.6094 13.7812 24.6094C15.0498 24.6094 16.0781 25.6377 16.0781 26.9062Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>
                  Writing, Art,<br />
                  Numbers, and More
                </h3>
                <p>Every aspect of academics, including numbers, shapes, literature, writing, and more, is explored.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-r jr-gr-b">
              <span class="jr-gr-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M21 36.0938C11.1562 29.5312 4.59375 22.9688 4.59375 15.75C4.59375 11.1562 8.53125 7.21875 13.125 7.21875C16.4062 7.21875 19.6875 9.1875 21 12.4688C22.3125 9.1875 25.5938 7.21875 28.875 7.21875C33.4688 7.21875 37.4062 11.1562 37.4062 15.75C37.4062 22.9688 30.8438 29.5312 21 36.0938Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M14.4375 19.0312C17.7188 23.625 24.2812 23.625 27.5625 19.0312"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>Social &amp; Emotional Growth</h3>
                <p>Encouraging empathy, cooperation, respect, and positive relationships.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="jr-teach">
        <div class="container-fluid jr-container">
          <div class="jr-teach-grid">
            <div class="jr-teach-intro">
              <h2>Teaching Approach</h2>
              <p>
                TVS stands up to its vision of being “a school that cares.” This care in our approach to teaching is
                what drives the holistic development of students in junior classes in Gurgaon.
              </p>
            </div>

            <div class="jr-teach-media">
              <img
                class="jr-teach-photo"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/teacher-img.webp"
                alt="A teacher helping students in the computer lab"
              />
              <img
                class="jr-teach-star"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/star-img-approach.webp"
                alt=""
              />
              <img
                class="jr-teach-arrow"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/arrow-img.webp"
                alt=""
              />
              <p class="jr-teach-quote">“a school<br />that cares.”</p>
            </div>

            <div class="jr-teach-icons">
              <ul class="jr-teach-list">
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M31.5 18C31.5 25.4558 25.4558 31.5 18 31.5C10.5442 31.5 4.5 25.4558 4.5 18C4.5 10.5442 10.5442 4.5 18 4.5C25.4558 4.5 31.5 10.5442 31.5 18Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M23.625 12.375L20.25 20.25L12.375 23.625L15.75 15.75L23.625 12.375Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M18 4.5V7.3125M18 28.6875V31.5M4.5 18H7.3125M28.6875 18H31.5"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Personalized Guidance</h3>
                  <p>Guidance at every stage of growth.</p>
                </li>
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M18 26.4375H23.0625V23.0625C25.875 20.8125 27.5625 18 27.5625 14.625C27.5625 9 23.0625 4.5 18 4.5C12.9375 4.5 8.4375 9 8.4375 14.625C8.4375 18 10.125 20.8125 12.9375 23.0625V26.4375H18ZM18 26.4375V18.5625M14.0625 29.8125H21.9375M15.75 32.625H20.25M15.1875 15.1875L18 18.5625M18 18.5625L20.8125 15.1875"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Building Creativity</h3>
                  <p>Learning creatively by doing everything one can imagine.</p>
                </li>
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="31" viewBox="0 0 24 31" fill="none">
                      <path
                        d="M5.20312 3.51562H0.703125V29.3906H23.2031V3.51562H18.7031M5.20312 14.2031L7.45312 16.4531L11.3906 11.9531M5.20312 22.6406L7.45312 24.8906L11.3906 20.3906M14.7656 15.3281H19.2656M14.7656 23.7656H19.2656M6.32812 0.703125H17.5781V6.32812H6.32812V0.703125Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Assessments</h3>
                  <p>Regular assessments to test their learning.</p>
                </li>
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M18 32.0625V20.25M18 32.0625H10.125M18 32.0625H25.875M18 20.25V16.875M18 20.25C18 13.5 12.9375 10.125 5.625 10.125C5.625 17.4375 10.6875 20.8125 18 20.25ZM18 16.875C18 9.5625 22.5 5.0625 30.375 5.0625C30.375 12.9375 25.3125 17.4375 18 16.875Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Life Skills</h3>
                  <p>Focus on good habits, ethics, and discipline.</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </section>
      <section class="jr-cta2">
        <div class="jr-cta2-content">
          <img
            class="jr-cta2-left"
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/left-star-img.webp"
            alt=""
          />
          <img
            class="jr-cta2-stars"
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/multiple-start-group.webp"
            alt=""
          />
          <h2>
            Give Your Child the Best Start<br />
            to Education
          </h2>
          <p>
            Visit The Venkateshwar School for your child’s admission and witness everything that gives the perfect
            foundation for their academics.
          </p>
          <a class="jr-btn" href="/contact">Enroll Now</a>
        </div>
        <div class="jr-cta2-photo">
          <img
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/school-img.webp"
            alt="The Venkateshwar School building"
          />
        </div>
      </section>
      <section class="jr-faq">
        <div class="container-fluid jr-container">
          <div class="jr-faq-grid">
            <img
              class="jr-faq-star"
              src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/single-star.webp"
              alt=""
            />

            <div>
              <h2>
                Frequently Asked<br />
                Questions
              </h2>
              <img
                class="jr-faq-photo"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/classroom-img.webp"
                alt="Students in a classroom"
              />
            </div>

            <div class="accordion" id="jrFaqList">
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button
                    class="accordion-button"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#jrFaq1"
                    aria-expanded="true"
                    aria-controls="jrFaq1"
                  >
                    How do you keep my child safe at school?
                  </button>
                </h3>
                <div id="jrFaq1" class="accordion-collapse collapse show" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    We prioritize the safety of children, and for that, we offer a campus with complete CCTV
                    surveillance, trustworthy faculty, and a strict visitor policy.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button
                    class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#jrFaq2"
                    aria-expanded="false"
                    aria-controls="jrFaq2"
                  >
                    Can I visit the campus before admission?
                  </button>
                </h3>
                <div id="jrFaq2" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    Yes, parents and guardians are allowed to visit The Venkateshwar School campus before their child’s
                    admission.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button
                    class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#jrFaq3"
                    aria-expanded="false"
                    aria-controls="jrFaq3"
                  >
                    Does the school offer transport facilities?
                  </button>
                </h3>
                <div id="jrFaq3" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">Yes, we do offer transportation facilities for all students.</div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button
                    class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#jrFaq4"
                    aria-expanded="false"
                    aria-controls="jrFaq4"
                  >
                    How to take admission at The Venkateshwar School?
                  </button>
                </h3>
                <div id="jrFaq4" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    You can contact the school administration, visit the campus, or fill out the registration form
                    online to take admission at our school.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button
                    class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#jrFaq5"
                    aria-expanded="false"
                    aria-controls="jrFaq5"
                  >
                    How do you handle a child who is unwell?
                  </button>
                </h3>
                <div id="jrFaq5" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    An infirmary and trained medical professionals are always available at our school to take care of
                    children who are unwell.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
</div>

<?php get_footer(); ?>