<?php
/*
Template Name: Senior School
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
              <li aria-current="page">Senior School</li>
            </ul>
          </nav>
          <p class="jr-sub">Senior School (Classes IX to XII)</p>
          <h1>Driving board results that lead to success</h1>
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
                srcset="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/senior-main-banner.webp"
              />
              <img
                class="jr-group"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/senior-main-banner.webp"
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
        <h2>Learning Objectives</h2>
        <p>
          At The Venkateshwar School, the best CBSE senior secondary school in Gurgaon, we aim to equip students
          with the skills and capabilities they need to succeed in higher education and their professional careers.
        </p>
      </div>

      <div class="row jr-ex-row">
        <div class="col-12 col-sm-6 col-xl-3">
          <article class="jr-ex-card jr-ex-down">
            <div class="jr-ex-half jr-ex-text">
              <img
                class="jr-ex-small"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/bulb-1.webp"
                alt=""
              />
              <h3>Academic & Career Readiness</h3>
              <p>Building subject expertise with awareness of higher education and career opportunities.</p>
            </div>
            <div class="jr-ex-half jr-ex-photo">
              <img
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/senior-leader-img-2.webp"
                alt="Learning toys on a blue table"
              />
            </div>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <article class="jr-ex-card jr-ex-up">
            <div class="jr-ex-half jr-ex-yellow">
              <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/compass-1.webp" alt="" />
            </div>
            <div class="jr-ex-half jr-ex-text">
              <h3>Competitive Exam Preparation</h3>
              <p>Chasing excellence in preparation for exams like JEE, NEET, and CUET.</p>
            </div>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <article class="jr-ex-card jr-ex-down">
            <div class="jr-ex-half jr-ex-text">
              <img
                class="jr-ex-small"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/team.webp"
                alt=""
              />
              <h3>Professional & Life Skills</h3>
              <p>
                Building communication, collaboration, learning capabilities, leadership, time management, and
                presentation skills.
              </p>
            </div>
            <div class="jr-ex-half jr-ex-photo">
              <img
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/senior-leader-img-1.webp"
                alt="Activity books and blocks on a red table"
              />
            </div>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
          <article class="jr-ex-card jr-ex-up">
            <div class="jr-ex-half jr-ex-yellow">
              <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/check-1.webp" alt="" />
            </div>
            <div class="jr-ex-half jr-ex-text">
              <h3>Social Ethics</h3>
              <p>
                Developing values, empathy, teamwork, and leadership through collaborative activities and events.
              </p>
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
            >Subjects <br class="jr-gr-br" />
            <img
              src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/heading-img.webp"
              alt=""
          />
        </span>
        </h2>
        <p>
          Our CBSE curriculum prepares students for board exams, higher education, and competitive exams, alongside
          areas where their future could lie. The following are all the subjects offered at our schools.
        </p>
      </div>

      <div class="jr-gr-grid jr-l3 jr-r3">
        <div class="jr-gr-photo">
          <img
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/senior-center-img.webp"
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
            <p>Advanced writing, comprehension, reading, communication, and vocabulary development.</p>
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
            <p>
              Algebra, geometry, trigonometry, sets & trig, calculus, stats, relations & matrices, vectors,
              probability, etc.
            </p>
          </div>
        </div>
        <div class="jr-gr-item jr-gr-l jr-gr-b">
          <span class="jr-gr-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="35" height="43" viewBox="0 0 35 43" fill="none">
              <path
                d="M11.3627 1.05005H23.3627M13.3627 1.05005V15.05L1.36267 37.05C0.36267 39.55 1.86267 41.05 4.36267 41.05H30.3627C32.8627 41.05 34.3627 39.55 33.3627 37.05L21.3627 15.05V1.05005M7.36267 27.05H27.3627"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
            </svg>
          </span>
          <div>
            <h3>Science</h3>
            <p>Advanced concepts of physics, chemistry, botany, zoology, and biotechnology.</p>
          </div>
        </div>
        <div class="jr-gr-item jr-gr-r jr-gr-b">
          <span class="jr-gr-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56" fill="none">
              <path
                d="M48 28C48 39.0457 39.0457 48 28 48C16.9543 48 8 39.0457 8 28C8 16.9543 16.9543 8 28 8C39.0457 8 48 16.9543 48 28Z"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
              <path
                d="M37 28C37 39.0457 32.9706 48 28 48C23.0294 48 19 39.0457 19 28C19 16.9543 23.0294 8 28 8C32.9706 8 37 16.9543 37 28Z"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
              <path d="M8 28H48" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" stroke="black" />
            </svg>
          </span>
          <div>
            <h3>Social Science</h3>
            <p>Different areas of history, geography, political science, and economics.</p>
          </div>
        </div>
        <div class="jr-gr-item jr-gr-l jr-gr-c">
          <span class="jr-gr-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56" fill="none">
              <path d="M13 42.5H43" stroke-width="2.1" stroke-linecap="round" stroke="black" />
              <path
                d="M17 42.5V33.5H22V42.5M26 42.5V28.5H31V42.5M35 42.5V23.5H40V42.5"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
              <path
                d="M15 25.5L23 19.5L29 22.5L40 13.5M40 19.5V13.5H33.5"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
            </svg>
          </span>
          <div>
            <h3>Commerce</h3>
            <p>
              Fundamentals of accountancy, records, ledger, bookkeeping, economics, finance, trade, and management.
            </p>
          </div>
        </div>
        <div class="jr-gr-item jr-gr-r jr-gr-c">
          <span class="jr-gr-icon"
            ><svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56" fill="none">
              <path
                d="M28 14.5V40.5M20 41.5H36M16 18.5C21 18.5 23 16.5 28 16.5C33 16.5 35 18.5 40 18.5"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
              <path
                d="M16 18.5L12 30.5C12 35.5 20 35.5 20 30.5L16 18.5ZM40 18.5L36 30.5C36 35.5 44 35.5 44 30.5L40 18.5Z"
                stroke-width="2.1"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke="black"
              />
            </svg>
          </span>
          <div>
            <h3>Humanities/Arts</h3>
            <p>Social sciences, psychology, laws, sociology, and related areas.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="jr-teach">
    <div class="container-fluid jr-container">
      <div class="jr-teach-grid">
        <div class="jr-teach-intro">
          <h2>Our Teaching Approach</h2>
          <p>
            At The Venkateshwar School, the teaching approach followed at our best senior secondary school in
            Gurgaon is adopted to build mastery in theoretical and practical concepts of all industries while
            getting guidance for a greater future.
          </p>
        </div>

        <div class="jr-teach-media">
          <img
            class="jr-teach-photo"
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/senior-teacher-img.webp"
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
          <p class="jr-teach-quote">“guidance for a greater future.”</p>
        </div>

        <div class="jr-teach-icons">
          <ul class="jr-teach-list">
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path
                    d="M29.1426 10.2854C29.1426 13.1258 26.8401 15.4283 23.9998 15.4283C21.1595 15.4283 18.8569 13.1258 18.8569 10.2854C18.8569 7.44511 21.1595 5.14258 23.9998 5.14258C26.8401 5.14258 29.1426 7.44511 29.1426 10.2854Z"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                  <path
                    d="M15.4284 35.9998C15.4284 38.8401 13.1259 41.1426 10.2856 41.1426C7.44524 41.1426 5.1427 38.8401 5.1427 35.9998C5.1427 33.1595 7.44524 30.8569 10.2856 30.8569C13.1259 30.8569 15.4284 33.1595 15.4284 35.9998Z"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                  <path
                    d="M42.857 35.9998C42.857 38.8401 40.5545 41.1426 37.7141 41.1426C34.8738 41.1426 32.5713 38.8401 32.5713 35.9998C32.5713 33.1595 34.8738 30.8569 37.7141 30.8569C40.5545 30.8569 42.857 33.1595 42.857 35.9998Z"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                  <path
                    d="M21.4284 14.9998L12.8569 31.2855M26.5712 14.9998L35.1426 31.2855M15.4284 35.9998H32.5712"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                </svg>
              </div>
              <h3>Blend of Theory & Practicals</h3>
              <p>Focusing equally on classroom learning and laboratory & project work.</p>
            </li>
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path
                    d="M32.5715 19.7143C32.5715 26.8151 26.8151 32.5715 19.7143 32.5715C12.6135 32.5715 6.85718 26.8151 6.85718 19.7143C6.85718 12.6135 12.6135 6.85718 19.7143 6.85718C26.8151 6.85718 32.5715 12.6135 32.5715 19.7143Z"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                  <path
                    d="M29.1431 29.1431L40.2859 40.2859"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                </svg>
              </div>
              <h3>Stream-Specific Mentorship</h3>
              <p>
                Providing subject-specific guidance to all students for making better academic decisions in the
                future.
              </p>
            </li>
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path
                    d="M5.25 6.75H31.5V25.5H17.25L9 33V25.5H5.25V6.75Z"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                  <path
                    d="M36 17.25H42.75V35.25H39V42L30.75 35.25H20.25V30M11.25 14.25H25.5M11.25 19.5H20.25"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                </svg>
              </div>
              <h3>Board & Competitive Exam Preparation</h3>
              <p>Incorporating preparation practices that help students ace their board and competitive exams.</p>
            </li>
            <li>
              <div class="jr-tech-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                  <path
                    d="M24 40.4999C29.25 35.9999 36.75 35.9999 42.75 38.2499V9.74989C36.75 7.49989 29.25 7.49989 24 11.9999C18.75 7.49989 11.25 7.49989 5.25 9.74989V38.2499C11.25 35.9999 18.75 35.9999 24 40.4999ZM24 11.9999V40.4999M10.5 17.2499C13.5 16.4999 16.5 16.4999 19.5 17.9999M10.5 23.9999C13.5 23.2499 16.5 23.2499 19.5 24.7499M28.5 17.9999C31.5 16.4999 34.5 16.4999 37.5 17.2499M28.5 24.7499C31.5 23.2499 34.5 23.2499 37.5 23.9999"
                    stroke-width="1.875"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="#081349"
                  />
                </svg>
              </div>
              <h3>Regular Assessments</h3>
              <p>
                Tracking academic progress through assessments, personalized feedback, and teacher-student
                mentoring.
              </p>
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
      <h2>Choose The Venkateshwar School For Your Child’s Future</h2>
      <p>
        Give your child the best learning experience that prepares them for exams, college, and their career by
        enrolling them in The Venkateshwar School.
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
            src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/seniro-faq-img.webp"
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
                Which streams are available for students in Classes 11 and 12?
              </button>
            </h3>
            <div id="jrFaq1" class="accordion-collapse collapse show" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                In Classes 11 and 12, the science, commerce, and humanities or arts streams are offered for
                students.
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
                Does the school help students choose the right stream?
              </button>
            </h3>
            <div id="jrFaq2" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Yes, teachers at our school do provide personalized guidance to all children by evaluating their
                future interests and helping them select the right stream in Class 11.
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
                What is the pass rate of students?
              </button>
            </h3>
            <div id="jrFaq3" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                The Venkateshwar School has a pass rate of 100% for students in Classes 9 to 12.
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
                Does the school provide support for competitive exams?
              </button>
            </h3>
            <div id="jrFaq4" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Yes, we also help students prepare for competitive exams like JEE, NEET, and CUET alongside the
                board exams.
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
                What practical learning opportunities are available for students?
              </button>
            </h3>
            <div id="jrFaq5" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
              <div class="accordion-body">
                Modern physics, chemistry, biology, and computer laboratories are available at our school for
                students to learn practically. Additionally, project work is also given to students.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php get_footer(); ?>