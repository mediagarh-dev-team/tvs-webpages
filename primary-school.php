<?php
/*
Template Name: Primary School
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

      <div class="jr-gr-grid jr-l2 jr-r1">
        <div class="jr-gr-photo">
          <img
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-center-img.webp"
            alt="A Junior School girl roller skating"
          />
        </div>
        <div class="jr-gr-item jr-gr-l jr-gr-a">
          <span class="jr-gr-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56" fill="none">
              <path
                d="M6.125 7.875H36.75V29.75H20.125L10.5 38.5V29.75H6.125V7.875Z"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
              <path
                d="M42 20.125H49.875V41.125H45.5V49L35.875 41.125H23.625V35M13.125 16.625H29.75M13.125 22.75H23.625"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
            </svg>
          </span>
          <div>
            <h3>Languages</h3>
            <p>Vocabulary, grammar, reading, writing, and communication in English and Hindi.</p>
          </div>
        </div>
        <div class="jr-gr-item jr-gr-r jr-gr-a">
          <span class="jr-gr-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56" fill="none">
              <path
                d="M16 8V24M8 16H24M34 16H50M10 34L22 46M22 34L10 46M34 40H50M42 33V33.5M42 46.5V47"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
            </svg>
          </span>
          <div>
            <h3>Mathematics</h3>
            <p>Calculation, patterns, geometry, fractions, mensuration, data, and graphs.</p>
          </div>
        </div>
        <div class="jr-gr-item jr-gr-l jr-gr-b">
          <span class="jr-gr-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56" fill="none">
              <path
                d="M28 49.875V31.5M28 49.875H15.75M28 49.875H40.25M28 31.5V26.25M28 31.5C28 21 20.125 15.75 8.75 15.75C8.75 27.125 16.625 32.375 28 31.5ZM28 26.25C28 14.875 35 7.875 47.25 7.875C47.25 20.125 39.375 27.125 28 26.25Z"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
            </svg>
          </span>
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
          <h2>Interactive Teaching Approach</h2>
          <p>
            The teachers at our CBSE primary school in Gurgaon work with an interactive teaching approach that makes
            learning meaningful as well as memorable for children of all ages.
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
          <p class="jr-teach-quote">“meaningful as well as memorable.”</p>
        </div>

        <div class="jr-teach-icons">
          <ul class="jr-teach-list">
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path d="M42 24C42 33.9411 33.9411 42 24 42C14.0589 42 6 33.9411 6 24C6 14.0589 14.0589 6 24 6C33.9411 6 42 14.0589 42 24Z" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                  <path d="M31.5 16.5L27 27L16.5 31.5L21 21L31.5 16.5Z" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                  <path d="M24 6V9.75M24 38.25V42M6 24H9.75M38.25 24H42" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                </svg>
              </div>
              <h3>Experiential Learning</h3>
              <p>Concepts are taught with their practical applications.</p>
            </li>
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path d="M5.25 6.75H31.5V25.5H17.25L9 33V25.5H5.25V6.75Z" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                  <path d="M36 17.25H42.75V35.25H39V42L30.75 35.25H20.25V30M11.25 14.25H25.5M11.25 19.5H20.25" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                </svg>
              </div>
              <h3>Interactive Classrooms</h3>
              <p>Discussions and storytelling make students more active.</p>
            </li>
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path d="M32.25 15.75C32.25 20.3063 28.5563 24 24 24C19.4437 24 15.75 20.3063 15.75 15.75C15.75 11.1937 19.4437 7.5 24 7.5C28.5563 7.5 32.25 11.1937 32.25 15.75Z" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                  <path d="M9 42C9 32.25 15.75 27 24 27C32.25 27 39 32.25 39 42" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                  <path d="M39 10.4997C40.5 7.49973 45.75 8.99973 44.25 12.7497L39 17.9997L33.75 12.7497C32.25 8.99973 37.5 7.49973 39 10.4997Z" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                </svg>
              </div>
              <h3>Individual Attention</h3>
              <p>Learning abilities and challenges of every child are recognized and addressed.</p>
            </li>
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path d="M15 9H9V43.5H39V9H33M15 23.25L18 26.25L23.25 20.25M15 34.5L18 37.5L23.25 31.5M27.75 24.75H33.75M27.75 36H33.75M16.5 5.25H31.5V12.75H16.5V5.25Z" stroke-width="1.875" stroke-linecap="round" stroke-linejoin="round" stroke="#081349"/>
                </svg>
              </div>
              <h3>Continuous Assessment</h3>
              <p>Academics are tested through regular oral and written tests.</p>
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
        Give Your Child the Foundation <br />
        to Excellence
      </h2>
      <p>
        Give your child an environment where learning inspires confidence and opens doors to greater possibilities.
        Enroll them at The Venkateshwar School, the best school for primary education in Gurgaon!
      </p>
      <a class="jr-btn" href="/contact">Register for Admission</a>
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
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/primary-faq.webp"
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
                How does the school make learning interesting for students?
              </button>
            </h3>
            <div id="jrFaq1" class="accordion-collapse collapse show" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Our faculty makes learning interesting for students by giving them exposure to interactive classroom
                activities, storytelling, and projects.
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
                What co-curricular activities are available for primary school students?
              </button>
            </h3>
            <div id="jrFaq2" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Students at our school can participate in numerous co-curricular activities such as music, dance,
                theatre, art, craft, sports, etc.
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
                How does the school monitor the academic progress of students?
              </button>
            </h3>
            <div id="jrFaq3" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Students’ progress is monitored through continuous assessments and classroom participation.
                Appropriate feedback is given to them and their parents based on this evaluation.
              </div>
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
                Does the school encourage independent learning?
              </button>
            </h3>
            <div id="jrFaq4" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Yes, we encourage independent learning for all students by encouraging them to ask questions,
                participate in classroom discussions, complete assignments, and explore concepts practically.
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
                Does the school focus on the overall development of children?
              </button>
            </h3>
            <div id="jrFaq5" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                The school balances academic learning with sports and creative activities for the overall
                development of children
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php get_footer(); ?>