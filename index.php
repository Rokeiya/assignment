<?php
include_once "config/database.php";
include_once "controllers/controller.php";

$controller = new AssignmentController($conn);
$packages = $controller->packages();
$reviews = $controller->reviews();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Assignment</title>

    <link href="assets/css/style.css" rel="stylesheet" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
      rel="stylesheet"
    />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </head>

  <body>
    <!------ navbar start ------>
    <nav class="navbar navbar-expand-lg fixed-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">
          <img
            src="assets/images/logo/logo.png"
            alt="Logo"
            width="80"
            height="80"
            class="me-0"
          />
        </a>
        <button
          class="navbar-toggler text-white border-white"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link active" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#packages">Packages</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#reviews">Reviews</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#contact">Contact</a>
            </li>
          </ul>

          <form
            class="d-flex ms-lg-3 mt-3 mt-lg-0"
            action="index.php"
            method="GET"
          >
            <input
              class="form-control me-2"
              type="search"
              name="search"
              placeholder="Search destinations..."
              aria-label="Search"
            />
            <button class="btn btn-outline-light" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>
    <!------ navbar end ------>

    <div style="margin-top: 80px"></div>

    <!------ slider start ------>
    <div class="carousel-header">
      <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
        <ol style="list-style-type: none" class="carousel-indicators">
          <li
            data-bs-target="#carouselId"
            data-bs-slide-to="0"
            class="active"
          ></li>
          <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
          <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
        </ol>

        <div class="carousel-inner" role="listbox">
          <div class="carousel-item active">
            <img
              src="assets/images/slider1.jpg"
              class="img-fluid w-100"
              alt="Image"
            />
            <div class="carousel-caption">
              <div class="text-center p-4" style="max-width: 1200px">
                <h1 class="text-white mb-3 mb-md-4">
                  Discover Breathtaking Destinations
                </h1>
                <h2 class="display-5 text-white mb-3 mb-md-4">
                  Your Adventure Starts Here
                </h2>
                <p class="text-white mb-4 fs-5">
                  Explore the world’s most beautiful places with curated
                  packages and seamless experiences.
                </p>
                <a
                  class="btn bg-secondary custom-control-icon border-0 rounded-pill text-white py-3 px-5"
                  href="#"
                  >Explore Now</a
                >
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <img
              src="assets/images/slider2.jpg"
              class="img-fluid w-100"
              alt="Image"
            />
            <div class="carousel-caption">
              <div class="text-center p-4" style="max-width: 1200px">
                <h1 class="text-white fw-bold mb-3 mb-md-4">
                  Unforgettable Experiences Await
                </h1>
                <h2 class="display-5 text-capitalize text-white mb-3 mb-md-4">
                  Plan Your Perfect Getaway
                </h2>
                <p class="text-white mb-4 fs-5">
                  Whether it’s beaches, mountains, or cities — find the best
                  travel deals today!
                </p>
                <a
                  class="btn bg-secondary custom-control-icon border-0 rounded-pill text-white py-3 px-5"
                  href="#"
                  >View Packages</a
                >
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <img
              src="assets/images/slider3.jpg"
              class="img-fluid w-100"
              alt="Image"
            />
            <div class="carousel-caption">
              <div class="text-center p-4" style="max-width: 1200px">
                <h1 class="text-white fw-bold mb-3 mb-md-4">
                  Explore, Dream, Discover
                </h1>
                <h2 class="display-5 text-capitalize text-white mb-3 mb-md-4">
                  Travel Beyond Limits
                </h2>
                <p class="text-white mb-4 fs-5">
                  Adventure awaits — discover your next destination with us.
                </p>
                <a
                  class="btn bg-secondary custom-control-icon border-0 rounded-pill text-white py-3 px-5"
                  href="#"
                  >Start Exploring</a
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!------- slider end --------->

    <!------- Packages start ------->
    <div class="container-fluid packages py-5 bg-light">
      <div id="search" class="container py-5">
        <div
          class="text-center mx-auto pb-5 wow fadeInUp"
          data-wow-delay="0.1s"
          style="max-width: 800px"
        >
          <h1 class="display-5 text-capitalize mb-3 fw-bold">
            Explore <span class="text-primary">Travel Packages</span>
          </h1>
          <p class="mb-0 text-muted">
            Discover handpicked destinations and curated packages for every kind
            of traveler — adventure, relaxation, luxury, or culture.
          </p>
        </div>

        <div id="search" class="search-bar wow fadeInUp" data-wow-delay="0.2s">
         <form action="" method="GET" class="d-flex">
           <div style="height: 50px; width: 100%" class="seacr_bar12 d-flex">
            <input
               type="text"
               class="form-control"
               name="search"
               placeholder="Search destinations or packages..."
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
            />
            <button type="submit" class="btn btn-search d-flex align-items-center text-white" formaction="#search"><i class="fa fa-search me-2"></i> Search
            </button>
          </div>
         </form>
        </div>


        <div class="row g-4">
          <?php if (empty($packages)): ?>
             <div class="text-center py-5 text-muted">
               <h5>No travel packages found for "<strong><?php echo htmlspecialchars($_GET['search'] ?? ''); ?></strong>"</h5>
             </div>
          <?php endif; ?>

          <?php foreach ($packages as $pkg): ?>
          <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
            <div
              class="package-item bg-white shadow-sm rounded-4 overflow-hidden h-100 border-0 transition"
            >
              <div class="package-img position-relative">
                <img
                  src="assets/<?php echo htmlspecialchars($pkg['image']); ?>"
                  class="img-fluid w-100"
                  alt="<?php echo htmlspecialchars($pkg['name']); ?>"
                />
                <div
                  class="price-tag position-absolute top-0 start-0 bg-primary text-white px-3 py-1 rounded-end"
                >
                  ₹<?php echo number_format($pkg['price'], 2); ?>
                  / Person
                </div>
              </div>

              <div class="p-4">
                <h5 class="fw-bold mb-2">
                  <?php echo htmlspecialchars($pkg['name']); ?>
                </h5>

                <ul class="list-unstyled mb-3">
                  <?php if (!empty($pkg['package_contains'])): ?>
                  <?php foreach ($pkg['package_contains'] as $detail): ?>
                  <li class="mb-2">
                    <i class="fa fa-check-circle text-primary me-2"></i>
                    <?php echo htmlspecialchars($detail); ?>
                  </li>
                  <?php endforeach; ?>
                  <?php endif; ?>
                </ul>

                <div
                  class="d-flex justify-content-between small text-muted mb-3"
                >
                  <span>
                    <i class="fa fa-map-marker-alt text-primary me-1"></i>
                    <?php echo htmlspecialchars($pkg['country']); ?>
                  </span>
                  <span>
                    <i class="fa fa-clock text-primary me-1"></i>
                    <?php echo htmlspecialchars($pkg['days']); ?>
                    Days
                  </span>
                </div>

                <a href="#" class="btn btn-gradient w-100 fw-semibold"
                  >Book Now</a
                >
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <!--------package end -------->

    <!------- testimonial start ------->
 <section class="py-5 bg-light">
  <div class="container py-5">
    <div class="text-center mb-5">
      <h1 class="display-5 fw-bold mb-3">
        What Our <span class="text-primary">Travelers Say</span>
      </h1>
      <p class="text-muted mx-auto" style="max-width: 700px">
        Real experiences from our happy customers who explored the world
        with us. Your journey could be next!
      </p>
    </div>

    <div class="row g-4">
      <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
          <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100 p-4 bg-white">
              <div class="d-flex align-items-center mb-3">
                <img
                  src="assets/images/<?php echo htmlspecialchars($review['image']); ?>"
                  class="rounded-circle me-3"
                  width="60"
                  height="60"
                  alt="<?php echo htmlspecialchars($review['traveler_name']); ?>"
                />
                <div>
                  <h5 class="mb-0 fw-bold"><?php echo htmlspecialchars($review['traveler_name']); ?></h5>
                  <small class="text-muted"><?php echo htmlspecialchars($review['location']); ?></small>
                </div>
              </div>
              <p class="text-secondary mb-3">
                “<?php echo htmlspecialchars($review['review_text']); ?>”
              </p>

              <div class="text-warning">
                <?php
                  // Display stars based on rating (max 5)
                  $rating = round($review['rating']);
                  for ($i = 1; $i <= 5; $i++) {
                      if ($i <= $rating) {
                          echo '<i class="fa fa-star"></i>';
                      } else {
                          echo '<i class="fa fa-star-o"></i>';
                      }
                  }
                ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No reviews available yet.</p>
      <?php endif; ?>
    </div>
  </div>
 </section>

    <!------- testimonial end -------->

    <!-------- contact start --------->
    <section class="py-1 bg-light" id="contact">
      <div class="container py-5">
        <div class="text-center mb-5">
          <h1 class="display-5 fw-bold mb-3">
            Get in <span class="text-primary">Touch</span> With Us
          </h1>
          <p class="text-muted mx-auto" style="max-width: 700px">
            Have questions, suggestions, or feedback? We’d love to hear from
            you. Fill out the form below or subscribe to stay updated with our
            latest travel offers.
          </p>
        </div>

        <div class="row g-5">
          <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4 p-4 bg-white">
              <form action="controllers/contact.php" method="post">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold"
                      >Your Name</label
                    >
                    <input
                      name="name"
                      type="text"
                      class="form-control rounded-3"
                      id="name"
                      placeholder="Enter your name"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold"
                      >Your Email</label
                    >
                    <input
                      name="email"
                      type="email"
                      class="form-control rounded-3"
                      id="email"
                      placeholder="Enter your email"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold"
                      >Phone Number</label
                    >
                    <input
                    name="phone"
                    type="text"
                    class="form-control rounded-3"
                    id="phone"
                    placeholder="Enter your phone number"
                    maxlength="10"
                    pattern="[6-9][0-9]{9}"
                    title="Enter a valid 10-digit mobile number starting with 6-9"
                    required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="subject" class="form-label fw-semibold"
                      >Subject</label
                    >
                    <input
                      name="subject"
                      type="text"
                      class="form-control rounded-3"
                      id="subject"
                      placeholder="Enter subject" required
                    />
                  </div>
                  <div class="col-12">
                    <label for="message" class="form-label fw-semibold"
                      >Message</label
                    >
                    <textarea
                      name="message"
                      class="form-control rounded-3"
                      id="message"
                      rows="5"
                      placeholder="Write your message..."
                      required
                    ></textarea>
                  </div>
                  <div class="col-12 text-center mt-3">
                    <button
                      name="submit"
                      type="submit"
                      class="btn btn-primary px-5 py-2 rounded-pill fw-semibold"
                    >
                      Send Message
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="col-lg-5">
            <div
              class="bg-primary text-white rounded-4 p-4 shadow-sm h-100 d-flex flex-column justify-content-center"
            >
              <h3 class="fw-bold mb-3">Subscribe to Our Newsletter</h3>
              <p class="mb-4">
                Stay updated with exclusive offers, new destinations, and travel
                inspiration directly to your inbox.
              </p>
              <form class="d-flex mb-3">
                <input
                  type="email"
                  class="form-control me-2 rounded-pill"
                  placeholder="Enter your email"
                  required
                />
                <button
                  class="btn btn-light rounded-pill px-4 fw-semibold"
                  type="submit"
                >
                  Subscribe
                </button>
              </form>
              <div class="mt-4">
                <div class="contact-info text-white">
                  <h6 class="fw-bold mb-2">
                    <i class="fa-solid fa-location-dot me-2 text-warning"></i>
                    Address
                  </h6>
                  <p class="mb-3">Santragachi, 1 No Sultanpur, Howrah</p>

                  <h6 class="fw-bold mb-2">
                    <i class="fa-solid fa-phone me-2 text-warning"></i> Phone
                  </h6>
                  <p class="mb-3">+91 XXXXXXXXXX</p>

                  <h6 class="fw-bold mb-2">
                    <i class="fa-solid fa-envelope me-2 text-warning"></i> Email
                  </h6>
                  <p class="mb-0">info@travelworld.com</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-------- contact end --------->



    <!--------- footer start ------>
    <div
      class="container-fluid footer text-light py-5 wow fadeIn"
      data-wow-delay="0.2s"
      style="background: linear-gradient(135deg, #081727, #153c60, #071a2b)"
    >
      <div class="container py-5">
        <div class="row g-5">
          <div class="col-md-6 col-lg-6 col-xl-3">
            <div class="footer-item">
              <h4 class="text-white mb-4 fw-semibold">About Us</h4>
              <p class="text-light opacity-75 mb-3">
                Discover amazing destinations and exclusive travel experiences.
                Your perfect journey starts here.
              </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-6 col-xl-3">
            <div class="footer-item">
              <h4 class="text-white mb-4 fw-semibold">Quick Links</h4>
              <ul class="list-unstyled">
                <li>
                  <a href="#" class="footer-link"
                    ><i class="fa-solid fa-angle-right me-2 text-info"></i
                    >About</a
                  >
                </li>
                <li>
                  <a href="#" class="footer-link"
                    ><i class="fa-solid fa-angle-right me-2 text-info"></i
                    >Cars</a
                  >
                </li>
                <li>
                  <a href="#" class="footer-link"
                    ><i class="fa-solid fa-angle-right me-2 text-info"></i>Car
                    Types</a
                  >
                </li>
                <li>
                  <a href="#" class="footer-link"
                    ><i class="fa-solid fa-angle-right me-2 text-info"></i
                    >Team</a
                  >
                </li>
                <li>
                  <a href="#" class="footer-link"
                    ><i class="fa-solid fa-angle-right me-2 text-info"></i
                    >Contact Us</a
                  >
                </li>
                <li>
                  <a href="#" class="footer-link"
                    ><i class="fa-solid fa-angle-right me-2 text-info"></i>Terms
                    & Conditions</a
                  >
                </li>
              </ul>
            </div>
          </div>

          <div class="col-md-6 col-lg-6 col-xl-3">
            <div class="footer-item">
              <h4 class="text-white mb-4 fw-semibold">Business Hours</h4>
              <div class="mb-3">
                <h6 class="text-info mb-0">Mon - Fri:</h6>
                <p class="mb-0">09.00 AM - 07.00 PM</p>
              </div>
              <div class="mb-3">
                <h6 class="text-info mb-0">Saturday:</h6>
                <p class="mb-0">10.00 AM - 05.00 PM</p>
              </div>
              <div class="mb-3">
                <h6 class="text-info mb-0">Vacation:</h6>
                <p class="mb-0">Sunday (Closed)</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-6 col-xl-3">
            <div class="footer-item">
              <h4 class="text-white mb-4 fw-semibold">Contact Info</h4>
              <p>
                <i class="fa-solid fa-location-dot text-info me-2"></i
                >Santragachi, 1 No Sultanpur, Howrah
              </p>
              <p>
                <i class="fa-solid fa-envelope text-info me-2"></i>
                info@travelworld.com
              </p>
              <p>
                <i class="fa-solid fa-phone text-info me-2"></i> +91 XXXXXXXXXX
              </p>
              <p class="mb-4">
                <i class="fa-solid fa-print text-info me-2"></i> +91 XXXXXXXXXX
              </p>
              <div class="d-flex">
                <a
                  class="btn btn-info btn-md-square rounded-circle me-3 shadow-sm"
                  href="#"
                  ><i class="fab fa-facebook-f text-white"></i
                ></a>
                <a
                  class="btn btn-info btn-md-square rounded-circle me-3 shadow-sm"
                  href="#"
                  ><i class="fab fa-twitter text-white"></i
                ></a>
                <a
                  class="btn btn-info btn-md-square rounded-circle me-3 shadow-sm"
                  href="#"
                  ><i class="fab fa-instagram text-white"></i
                ></a>
                <a
                  class="btn btn-info btn-md-square rounded-circle shadow-sm"
                  href="#"
                  ><i class="fab fa-linkedin-in text-white"></i
                ></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!---footer end ----->


  </body>
</html>
