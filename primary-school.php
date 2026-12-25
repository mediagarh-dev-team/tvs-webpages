<?php
/*
Template Name: TVS Junior Page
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
                  <li aria-current="page">Primary School</li>
                </ul>
              </nav>
              <p class="jr-sub">Primary School (Classes I to V)</p>
              <h1>Building strong<br />foundations for a<br />brighter tomorrow</h1>
              <a class="jr-btn" href="/contact">Register for Admission</a>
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
                    srcset="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-banner-img.webp"
                  />
                  <img
                    class="jr-group"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-banner-img.webp"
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
            <h2>Everyday Learning Objectives</h2>
            <p>
              We at The Venkateshwar School, the best primary school in Gurgaon, put our focus on nurturing young minds
              by balancing theoretical learning with physical and social skills development.
            </p>
          </div>

          <div class="row jr-ex-row">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-down">
                <div class="jr-ex-half jr-ex-text">
                  <img
                    class="jr-ex-small"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-book-img.webp"
                    alt=""
                  />
                  <h3>Academic Growth</h3>
                  <p>
                    Building the perfect foundation in languages, mathematics, science, computer education, and science.
                  </p>
                </div>
                <div class="jr-ex-half jr-ex-photo">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-learning-img-1.webp"
                    alt="Learning toys on a blue table"
                  />
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-up">
                <div class="jr-ex-half jr-ex-yellow">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-chat-img.webp"
                    alt=""
                  />
                </div>
                <div class="jr-ex-half jr-ex-text">
                  <h3>Communication & Collaboration</h3>
                  <p>
                    Developing confidence, teamwork, and interpersonal skills that help children at every stage of their
                    lives.
                  </p>
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-down">
                <div class="jr-ex-half jr-ex-text">
                  <img
                    class="jr-ex-small"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-ball-img.webp"
                    alt=""
                  />
                  <h3>Physical Fitness</h3>
                  <p>
                    Making them accustomed to an active lifestyle filled with discipline, coordination, and resilience
                    through indoor and outdoor sports.
                  </p>
                </div>
                <div class="jr-ex-half jr-ex-photo">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-learning-img-2.webp"
                    alt="Activity books and blocks on a red table"
                  />
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-up">
                <div class="jr-ex-half jr-ex-yellow">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-heart-img.webp"
                    alt=""
                  />
                </div>
                <div class="jr-ex-half jr-ex-text">
                  <h3>Social Development</h3>
                  <p>Building empathy, respect, independence, leadership, and a sense of responsibility.</p>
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
                >Core Subjects <br class="jr-gr-br" /><img
                  src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/heading-img.webp"
                  alt=""
              /></span>
            </h2>
            <p>
              Our primary classes in Gurgaon for students in Classes 1 to 5 follow a CBSE curriculum that supports
              conceptual understanding, practical application of those concepts, and necessary skill development,
              alongside general knowledge and current affairs.
            </p>
          </div>

          <div class="jr-gr-grid">
            <div class="jr-gr-photo">
              <img
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-center-img.webp"
                alt="A Junior School girl roller skating"
              />
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-a">
              <span class="jr-gr-icon"
                ><img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/ball.webp" alt=""
              /></span>
              <div>
                <h3>Languages</h3>
                <p>Vocabulary, grammar, reading, writing, and communication in English and Hindi.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-r jr-gr-a">
              <span class="jr-gr-icon"
                ><img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Group-1-1.webp" alt=""
              /></span>
              <div>
                <h3>Mathematics</h3>
                <p>Calculation, patterns, geometry, fractions, mensuration, data, and graphs.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-b">
              <span class="jr-gr-icon"
                ><img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Group-1-1.webp" alt=""
              /></span>
              <div>
                <h3>Environmental Studies (EVS)</h3>
                <p>Nature, surroundings, communities, earth, plants, animals, etc.</p>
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

            <ul class="jr-teach-list">
              <li>
                <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/compass.webp" alt="" />
                <h3>Personalized Guidance</h3>
                <p>Guidance at every stage of growth.</p>
              </li>
              <li>
                <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/sprout.webp" alt="" />
                <h3>Building Creativity</h3>
                <p>Learning creatively by doing everything one can imagine.</p>
              </li>
              <li>
                <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/check.webp" alt="" />
                <h3>Assessments</h3>
                <p>Regular assessments to test their learning.</p>
              </li>
              <li>
                <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/sprout.webp" alt="" />
                <h3>Life Skills</h3>
                <p>Focus on good habits, ethics, and discipline.</p>
              </li>
            </ul>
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