<?php
/*
Template Name: Middle School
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
                  <li aria-current="page">Middle School</li>
                </ul>
              </nav>
              <p class="jr-sub">Middle School (Classes VI to VIII)</p>
              <h1>
                Shaping the future <br />
                through meaningful <br />
                teaching
              </h1>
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
                    srcset="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Group-186.webp"
                  />
                  <img
                    class="jr-group"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Group-186.webp"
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
            <h2>What Does Your Child Explore?</h2>
            <p>
              Enrolling your child in The Venkateshwar School, the best grades 6-8 school in Gurgaon, helps them focus
              on their academics as well as practical skills development that define their present interests and their
              future lifestyle.
            </p>
          </div>

          <div class="row jr-ex-row">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-down">
                <div class="jr-ex-half jr-ex-text">
                  <img
                    class="jr-ex-small"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/doodle-bulb.svg"
                    alt=""
                  />
                  <h3>Understanding With Applications</h3>
                  <p>
                    Connecting theoretical concepts with real situations through experiments, projects, and practicals.
                  </p>
                </div>
                <div class="jr-ex-half jr-ex-photo">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Photo-–-understanding.webp"
                    alt="Learning toys on a blue table"
                  />
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-up">
                <div class="jr-ex-half jr-ex-yellow">
                  <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/doodle-compass.svg" alt="" />
                </div>
                <div class="jr-ex-half jr-ex-text">
                  <h3>Exploration of Interests</h3>
                  <p>Discovering interests by getting a greater view into science, maths, arts, and other areas.</p>
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-down">
                <div class="jr-ex-half jr-ex-text">
                  <img
                    class="jr-ex-small"
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/doodle-team.svg"
                    alt=""
                  />
                  <h3>Leadership & Teamwork</h3>
                  <p>
                    Taking initiative and working in collaboration during group projects, house activities, sports,
                    debates, and competitions.
                  </p>
                </div>
                <div class="jr-ex-half jr-ex-photo">
                  <img
                    src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Photo-mask.webp"
                    alt="Activity books and blocks on a red table"
                  />
                </div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="jr-ex-card jr-ex-up">
                <div class="jr-ex-half jr-ex-yellow">
                  <img src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/doodle-check.svg" alt="" />
                </div>
                <div class="jr-ex-half jr-ex-text">
                  <h3>Discipline</h3>
                  <p>Building values, responsibilities, self-awareness, and respect for opinions.</p>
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
                >Curriculum<img
                  src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/heading-img.webp"
                  alt=""
              /></span>
            </h2>
            <p>
              The CBSE curriculum followed at our middle school in Gurgaon offers a balanced combination of theoretical
              and practical learning, along with skill and interest development through arts and physical activities.
            </p>
          </div>

          <div class="jr-gr-grid jr-l3 jr-r2">
            <div class="jr-gr-photo">
              <img
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Photo-–-curriculum.webp"
                alt="A Junior School girl roller skating"
              />
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-a">
              <span class="jr-gr-icon"
                ><svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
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
                <h3>Languages</h3>
                <p>
                  Reading, grammar, vocabulary, creative writing, and communication in English, Hindi, and Sanskrit.
                </p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-r jr-gr-a">
              <span class="jr-gr-icon"
                ><svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M12 6V18M6 12H18M25.5 12H37.5M7.5 25.5L16.5 34.5M16.5 25.5L7.5 34.5M25.5 30H37.5M31.5 24.75V25.125M31.5 34.875V35.25"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>Mathematics</h3>
                <p>Algebra, patterns, data, equations, exponent laws, percentages, geometry, probability, etc.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-b">
              <span class="jr-gr-icon"
                ><svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M16.5001 6H25.5001M18.0001 6V16.5L9.00006 33C8.25006 34.875 9.37506 36 11.2501 36H30.7501C32.6251 36 33.7501 34.875 33.0001 33L24.0001 16.5V6M13.5001 25.5H28.5001"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>Science</h3>
                <p>Basic or foundational concepts of chemistry, physics, and biology.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-r jr-gr-b">
              <span class="jr-gr-icon"
                ><svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M36 21C36 29.2843 29.2843 36 21 36C12.7157 36 6 29.2843 6 21C6 12.7157 12.7157 6 21 6C29.2843 6 36 12.7157 36 21Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M27.75 21C27.75 29.2843 24.7279 36 21 36C17.2721 36 14.25 29.2843 14.25 21C14.25 12.7157 17.2721 6 21 6C24.7279 6 27.75 12.7157 27.75 21Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                  <path
                    d="M6 21H36"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>Social Science</h3>
                <p>Foundational concepts of history, geography, civics, and political science.</p>
              </div>
            </div>
            <div class="jr-gr-item jr-gr-l jr-gr-c">
              <span class="jr-gr-icon"
                ><svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42" fill="none">
                  <path
                    d="M21 28.5V35.25M14.25 35.25H27.75M16.5 14.25L12.75 18L16.5 21.75M25.5 14.25L29.25 18L25.5 21.75M7.5 7.5H34.5V28.5H7.5V7.5Z"
                    stroke-width="1.575"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke="black"
                  />
                </svg>
              </span>
              <div>
                <h3>Computer</h3>
                <p>Operating systems, Microsoft Office tools, logic & coding, web, and cyber security.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="jr-teach">
        <div class="container-fluid jr-container">
          <div class="jr-teach-grid">
            <div class="jr-teach-intro">
              <h2>Our Engaging Teaching Approach</h2>
              <p>
                At our upper primary school in Gurgaon, we implement a teaching approach that encourages students to
                become active participants in the learning process.
              </p>
            </div>

            <div class="jr-teach-media">
              <img
                class="jr-teach-photo"
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Photo-–-teaching.webp"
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
              <p class="jr-teach-quote">“active participants in the learning process.”</p>
            </div>

            <div class="jr-teach-icons">
              <ul class="jr-teach-list">
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M21.8569 7.71456C21.8569 9.84481 20.13 11.5717 17.9997 11.5717C15.8695 11.5717 14.1426 9.84481 14.1426 7.71456C14.1426 5.58432 15.8695 3.85742 17.9997 3.85742C20.13 3.85742 21.8569 5.58432 21.8569 7.71456Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M11.5712 26.9997C11.5712 29.13 9.84432 30.8569 7.71408 30.8569C5.58384 30.8569 3.85693 29.13 3.85693 26.9997C3.85693 24.8695 5.58384 23.1426 7.71408 23.1426C9.84432 23.1426 11.5712 24.8695 11.5712 26.9997Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M32.1428 26.9997C32.1428 29.13 30.4159 30.8569 28.2856 30.8569C26.1554 30.8569 24.4285 29.13 24.4285 26.9997C24.4285 24.8695 26.1554 23.1426 28.2856 23.1426C30.4159 23.1426 32.1428 24.8695 32.1428 26.9997Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M16.0712 11.25L9.64258 23.4643M19.9283 11.25L26.3569 23.4643M11.5711 27H24.4283"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Concept-Based Instruction</h3>
                  <p>Building a deeper understanding of subjects through interconnected concepts.</p>
                </li>
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M24.4288 14.7854C24.4288 20.111 20.1115 24.4283 14.7859 24.4283C9.46032 24.4283 5.14307 20.111 5.14307 14.7854C5.14307 9.45983 9.46032 5.14258 14.7859 5.14258C20.1115 5.14258 24.4288 9.45983 24.4288 14.7854Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M21.8574 21.8574L30.2146 30.2146"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Learning With Curiosity</h3>
                  <p>Includes scientific experiments, assignments, and different subject-based projects.</p>
                </li>
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M3.9375 5.0625H23.625V19.125H12.9375L6.75 24.75V19.125H3.9375V5.0625Z"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                      <path
                        d="M27 12.9375H32.0625V26.4375H29.25V31.5L23.0625 26.4375H15.1875V22.5M8.4375 10.6875H19.125M8.4375 14.625H15.1875"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Discussion-Led Classrooms</h3>
                  <p>
                    Involve debates, presentations, and group discussions to develop analytical and communication
                    skills.
                  </p>
                </li>
                <li>
                  <div class="jr-tech-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                      <path
                        d="M18 30.375C21.9375 27 27.5625 27 32.0625 28.6875V7.31254C27.5625 5.62504 21.9375 5.62504 18 9.00004C14.0625 5.62504 8.4375 5.62504 3.9375 7.31254V28.6875C8.4375 27 14.0625 27 18 30.375ZM18 9.00004V30.375M7.875 12.9375C10.125 12.375 12.375 12.375 14.625 13.5M7.875 18C10.125 17.4375 12.375 17.4375 14.625 18.5625M21.375 13.5C23.625 12.375 25.875 12.375 28.125 12.9375M21.375 18.5625C23.625 17.4375 25.875 17.4375 28.125 18"
                        stroke-width="1.40625"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke="#081349"
                      />
                    </svg>
                  </div>
                  <h3>Independent Learning</h3>
                  <p>
                    Students are encouraged to take responsibility for their studies and develop effective learning
                    habits.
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
          <h2>Start Your Child’s Journey to the Next Stage of Learning</h2>
          <p>Give your child the opportunity to study at our best upper primary CBSE school in Gurgaon.</p>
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
                src="https://thevenkateshwarschool.com/wp-content/uploads/2026/12/Photo-–-FAQ.webp"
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
                    What co-curricular activities are available for middle school students?
                  </button>
                </h3>
                <div id="jrFaq1" class="accordion-collapse collapse show" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    The co-curricular activities that students can pursue at our school include art & craft, music,
                    dance, drama, as well as sports such as cricket, football, tennis, badminton, basketball,
                    volleyball, etc.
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
                    How do you assess the academic performance of students?
                  </button>
                </h3>
                <div id="jrFaq2" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    Students’ academic progress is monitored through regular written and oral tests, results of which
                    are also shared with the parents.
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
                    Does the school organise science exhibitions and project-based activities?
                  </button>
                </h3>
                <div id="jrFaq3" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    Yes, TVS does organize science exhibitions and various project-based activities throughout the
                    academic year.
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
                    How are students encouraged to develop reading habits?
                  </button>
                </h3>
                <div id="jrFaq4" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    Students are encouraged to develop reading habits and comprehension during classroom study sessions
                    and through our library.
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
                    What are the middle school results at The Venkateshwar School?
                  </button>
                </h3>
                <div id="jrFaq5" class="accordion-collapse collapse" data-bs-parent="#jrFaqList">
                  <div class="accordion-body">
                    The Venkateshwar School’s results for classes 6 to 8 show a 100% passing rate.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
</div>

<?php get_footer(); ?>