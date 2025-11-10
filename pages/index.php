<?php
// contact.php
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Tuyển dụng - Hệ thống tuyển dụng trực tuyến</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Mẫu website tuyển dụng, hệ thống quản lý tuyển dụng" name="keywords" />
    <meta
      content="Mẫu website tuyển dụng miễn phí, hệ thống quản lý ứng viên và nhà tuyển dụng"
      name="description"
    />

    <!-- Favicon -->
    <link href="../img/favicon.ico" rel="icon" />

    <!-- Google Font -->
    <link
      href="https://fonts.googleapis.com/css2?family=Lato&family=Oswald:wght@200;300;400&display=swap"
      rel="stylesheet"
    />

    <!-- CSS Libraries -->
    <link
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />
    <link href="../lib/animate/animate.min.css" rel="stylesheet" />
    <link href="../lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="../css/style.css" rel="stylesheet" />
  </head>

  <body>
    <!-- Nav Bar Start -->
    <div class="navbar navbar-expand-lg bg-dark navbar-dark">
      <div class="container-fluid">
        <a href="../index.php" class="navbar-brand">Tuyển dụng</a>
        <button
          type="button"
          class="navbar-toggler"
          data-toggle="collapse"
          data-target="#navbarCollapse"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div
          class="collapse navbar-collapse justify-content-between"
          id="navbarCollapse"
        >
          <div class="navbar-nav ml-auto">
            <a href="index.php" class="nav-item nav-link">Trang chủ</a>
            <a href="about.php" class="nav-item nav-link">Giới thiệu</a>
            <a href="service.php" class="nav-item nav-link">Dịch vụ</a>
            <a href="feature.php" class="nav-item nav-link">Tính năng</a>
            <a href="advisor.php" class="nav-item nav-link">Cố vấn</a>
            <a href="review.php" class="nav-item nav-link">Đánh giá</a>
            <div class="nav-item dropdown">
              <a
                href="#"
                class="nav-link dropdown-toggle"
                data-toggle="dropdown"
                >Pages</a>
              <div class="dropdown-menu">
                <a href="blog.php" class="dropdown-item">Trang Blog</a>
                <a href="single.php" class="dropdown-item">Bài viết</a>
              </div>
            </div>
            <a href="contact.php" class="nav-item nav-link active">Liên hệ</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Nav Bar End -->

    <!-- Carousel Start -->
    <div class="carousel">
      <div class="container-fluid">
        <div class="owl-carousel">
          <div class="carousel-item">
            <div class="carousel-img">
              <img src="../img/carousel-1.jpg" alt="Image" />
            </div>
            <div class="carousel-text">
              <h1>Tìm việc làm theo mông muốn của bạn</h1>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus ut mollis mauris.
                Vivamus egestas eleifend dui ac consequat at lectus in malesuada
              </p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="carousel-img">
              <img src="../img/carousel-2.jpg" alt="Image" />
            </div>
            <div class="carousel-text">
              <h1>Your Success Our Achievement</h1>
              <p>
                Morbi sagittis turpis id suscipit feugiat. Suspendisse eu augue
                urna. Morbi sagittis, orci sodales varius fermentum, tortor
              </p>
            </div>
          </div>
          <div class="carousel-item">
            <div class="carousel-img">
              <img src="../img/carousel-3.jpg" alt="Image" />
            </div>
            <div class="carousel-text">
              <h1>Your Business Our Effort</h1>
              <p>
                Sed ultrices, est eget feugiat accumsan, dui nibh egestas
                tortor, ut rhoncus nibh ligula euismod quam. Proin pellentesque
                odio
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Carousel End -->
    <!-- Video Modal Start-->
    <div
      class="modal fade"
      id="videoModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="exampleModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body">
            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
            <!-- 16:9 aspect ratio -->
            <div class="embed-responsive embed-responsive-16by9">
              <iframe
                class="embed-responsive-item"
                src=""
                id="video"
                allowscriptaccess="always"
                allow="autoplay"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Video Modal End -->
    <!-- Fact Start -->
    <div class="fact">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-3 col-md-6">
            <div class="fact-item">
              <img src="../img/icon-4.png" alt="Icon" />
              <h2>Qualified Team</h2>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="fact-item">
              <img src="../img/icon-1.png" alt="Icon" />
              <h2>Individual Approach</h2>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="fact-item">
              <img src="../img/icon-8.png" alt="Icon" />
              <h2>100% Success</h2>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="fact-item">
              <img src="../img/icon-6.png" alt="Icon" />
              <h2>100% Satisfaction</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Fact Start -->

    <!-- About Start -->
    <div class="about">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6">
            <div class="about-img">
              <div class="about-img-1">
                <img src="../img/about-2.jpg" alt="Image" />
              </div>
              <div class="about-img-2">
                <img src="../img/about-1.jpg" alt="Image" />
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="section-header">
              <p>Tìm hiểu về chúng tôi</p>
              <h2>25 Years Experience</h2>
            </div>
            <div class="about-text">
              <p>
                Con người cần duy trì sự cân bằng trong cuộc sống để đạt được hiệu quả cao nhất.
                Khi biết đặt ra giới hạn phù hợp, chúng ta sẽ dễ dàng xây dựng thói quen tốt và phát 
                triển bản thân bền vững. Mỗi lựa chọn đúng đắn đều góp phần tạo nên giá trị, giúp chúng 
                ta trưởng thành và vững vàng hơn trong mọi hoàn cảnh.
              </p>
              <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Phasellus nec pretium mi. Curabitur facilisis ornare velit non
                vulputate. Aliquam metus tortor, auctor id gravida condimentum,
                viverra quis sem. Curabitur non nisl nec nisi scelerisque
                maximus. Aenean consectetur convallis porttitor. Aliquam
                interdum at lacus non blandit.
              </p>
              <a class="btn" href="">Learn More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- About End -->

    <!-- Service Start -->
    <div class="service">
      <div class="container">
        <div class="section-header">
          <p>Consulting Services</p>
          <h2>Our Best Consulting Services</h2>
        </div>
        <div class="row">
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-1.png" alt="Icon" />
              <h3>Chiến lược kinh doanh</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-2.png" alt="Icon" />
              <h3>Quản lý dự án</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-3.png" alt="Icon" />
              <h3>Nghiên cứu thị trường</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-4.png" alt="Icon" />
              <h3>Nhân sự</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-5.png" alt="Icon" />
              <h3>Kinh doanh trực tuyến</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-6.png" alt="Icon" />
              <h3>Quản lý vốn</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-7.png" alt="Icon" />
              <h3>Bảo hiểm kinh doanh</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="service-item">
              <img src="../img/icon-8.png" alt="Icon" />
              <h3>Marketing trực tuyến</h3>
              <p>
                Lorem ipsum dolor sit amet elit. Phasellus nec pretium ornare
                velit non
              </p>
              <a href="">Xem thêm</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Service End -->

    <!-- Feature Start -->
    <div class="feature">
      <div class="container">
        <div class="row align-items-end">
          <div class="col-md-6">
            <div class="feature-img">
              <img src="../img/business-man.png" alt="Image" />
            </div>
          </div>
          <div class="col-md-6">
            <div class="section-header">
              <p>Our Feature</p>
              <h2>Why Choose Us?</h2>
            </div>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
              nec pretium mi. Curabitur facilisis ornare velit non vulputate.
              Aliquam metus tortor, auctor id gravida condimentum, viverra quis
              sem. Curabitur non nisl nec nisi scelerisque maximus
            </p>
            <div class="row counters">
              <div class="col-6">
                <i class="fa fa-user"></i>
                <div class="counters-text">
                  <h2 data-toggle="counter-up">100</h2>
                  <p>Our Staffs</p>
                </div>
              </div>
              <div class="col-6">
                <i class="fa fa-users"></i>
                <div class="counters-text">
                  <h2 data-toggle="counter-up">200</h2>
                  <p>Our Clients</p>
                </div>
              </div>
              <div class="col-6">
                <i class="fa fa-check"></i>
                <div class="counters-text">
                  <h2 data-toggle="counter-up">300</h2>
                  <p>Completed Projects</p>
                </div>
              </div>
              <div class="col-6">
                <i class="fa fa-running"></i>
                <div class="counters-text">
                  <h2 data-toggle="counter-up">400</h2>
                  <p>Running Projects</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Feature End -->

    <!-- Testimonial Start -->
    <div class="testimonial">
      <div class="container">
        <div class="section-header">
          <p>Testimonial Carousel</p>
          <h2>100% Positive Customer Reviews</h2>
        </div>
        <div class="owl-carousel testimonials-carousel">
          <div class="testimonial-item">
            <img src="../img/testimonial-1.jpg" alt="Image" />
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
              ut mollis mauris. Vivamus egestas eleifend dui ac consequat
            </p>
            <h2>Client Name</h2>
            <h3>Profession</h3>
          </div>
          <div class="testimonial-item">
            <img src="../img/testimonial-2.jpg" alt="Image" />
            <p>
              Phasellus pellentesque tempus pretium. Quisque in enim sit amet
              purus venenatis porttitor sed non velit. Vivamus vehicula finibus
            </p>
            <h2>Client Name</h2>
            <h3>Profession</h3>
          </div>
          <div class="testimonial-item">
            <img src="../img/testimonial-3.jpg" alt="Image" />
            <p>
              Sed in lectus eu eros tincidunt cursus. Aliquam eleifend velit
              nisl. Sed et posuere urna, ut vestibulum massa. Integer quis magna
            </p>
            <h2>Client Name</h2>
            <h3>Profession</h3>
          </div>
          <div class="testimonial-item">
            <img src="../img/testimonial-4.jpg" alt="Image" />
            <p>
              Sed in lectus eu eros tincidunt cursus. Aliquam eleifend velit
              nisl. Sed et posuere urna, ut vestibulum massa. Integer quis magna
            </p>
            <h2>Client Name</h2>
            <h3>Profession</h3>
          </div>
        </div>
      </div>
    </div>
    <!-- Testimonial End -->

    <!-- Team Start -->
    <div class="team">
      <div class="container">
        <div class="section-header">
          <p>Meet Our Advisors</p>
          <h2>Our Professional Consulting Team</h2>
        </div>
        <div class="row">
          <div class="col-lg-3 col-md-6">
            <div class="team-item">
              <div class="team-img">
                <img src="../img/team-1.jpg" alt="Team Image" />
              </div>
              <div class="team-text">
                <h2>Donald John</h2>
                <p>Founder & CEO</p>
                <div class="team-social">
                  <a href=""><i class="fab fa-twitter"></i></a>
                  <a href=""><i class="fab fa-facebook-f"></i></a>
                  <a href=""><i class="fab fa-linkedin-in"></i></a>
                  <a href=""><i class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="team-item">
              <div class="team-img">
                <img src="../img/team-2.jpg" alt="Team Image" />
              </div>
              <div class="team-text">
                <h2>Adam Phillips</h2>
                <p>Chef Executive</p>
                <div class="team-social">
                  <a href=""><i class="fab fa-twitter"></i></a>
                  <a href=""><i class="fab fa-facebook-f"></i></a>
                  <a href=""><i class="fab fa-linkedin-in"></i></a>
                  <a href=""><i class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="team-item">
              <div class="team-img">
                <img src="../img/team-3.jpg" alt="Team Image" />
              </div>
              <div class="team-text">
                <h2>Thomas Olsen</h2>
                <p>Chef Advisor</p>
                <div class="team-social">
                  <a href=""><i class="fab fa-twitter"></i></a>
                  <a href=""><i class="fab fa-facebook-f"></i></a>
                  <a href=""><i class="fab fa-linkedin-in"></i></a>
                  <a href=""><i class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="team-item">
              <div class="team-img">
                <img src="../img/team-4.jpg" alt="Team Image" />
              </div>
              <div class="team-text">
                <h2>James Alien</h2>
                <p>Advisor</p>
                <div class="team-social">
                  <a href=""><i class="fab fa-twitter"></i></a>
                  <a href=""><i class="fab fa-facebook-f"></i></a>
                  <a href=""><i class="fab fa-linkedin-in"></i></a>
                  <a href=""><i class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Team End -->

    <!-- Contact Start -->
    <div class="contact">
      <div class="container">
        <div class="section-header">
          <p>Get In Touch</p>
          <h2>Get In Touch For Any Query</h2>
        </div>
        <div class="row align-items-center">
          <div class="col-md-5">
            <div class="contact-info">
              <div class="contact-icon">
                <i class="fa fa-map-marker-alt"></i>
              </div>
              <div class="contact-text">
                <h3>Our Head Office</h3>
                <p>123 Street, New York, USA</p>
              </div>
            </div>
            <div class="contact-info">
              <div class="contact-icon">
                <i class="fa fa-phone-alt"></i>
              </div>
              <div class="contact-text">
                <h3>Call for Help</h3>
                <p>+012 345 6789</p>
              </div>
            </div>
            <div class="contact-info">
              <div class="contact-icon">
                <i class="fa fa-envelope"></i>
              </div>
              <div class="contact-text">
                <h3>Email for Information</h3>
                <p>info@example.com</p>
              </div>
            </div>
          </div>
          <div class="col-md-7">
            <div class="contact-form">
              <div id="success"></div>
              <form name="sentMessage" id="contactForm" novalidate="novalidate">
                <div class="control-group">
                  <input
                    type="text"
                    class="form-control"
                    id="name"
                    placeholder="Tên của bạn"
                    required="required"
                    data-validation-required-message="Please enter your name"
                  />
                  <p class="help-block text-danger"></p>
                </div>
                <div class="control-group">
                  <input
                    type="email"
                    class="form-control"
                    id="email"
                    placeholder="Email của bạn"
                    required="required"
                    data-validation-required-message="Please enter your email"
                  />
                  <p class="help-block text-danger"></p>
                </div>
                <div class="control-group">
                  <input
                    type="text"
                    class="form-control"
                    id="subject"
                    placeholder="Tiêu đề"
                    required="required"
                    data-validation-required-message="Please enter a subject"
                  />
                  <p class="help-block text-danger"></p>
                </div>
                <div class="control-group">
                  <textarea
                    class="form-control"
                    id="message"
                    placeholder="Tin nhắn"
                    required="required"
                    data-validation-required-message="Please enter your message"
                  ></textarea>
                  <p class="help-block text-danger"></p>
                </div>
                <div>
                  <button class="btn" type="submit" id="sendMessageButton">
                    Gửi tin nhắn
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Contact End -->

    <!-- Blog Start -->
    <div class="blog">
      <div class="container">
        <div class="section-header">
          <p>Consulting Blog</p>
          <h2>Latest From Our Consulting Blog</h2>
        </div>
        <div class="owl-carousel blog-carousel">
          <div class="blog-item">
            <div class="blog-img">
              <img src="../img/blog-1.jpg" alt="Blog" />
            </div>
            <div class="blog-content">
              <h2 class="blog-title">Lorem ipsum dolor sit amet</h2>
              <div class="blog-meta">
                <i class="fa fa-list-alt"></i>
                <a href="">Danh mục</a>
                <i class="fa fa-calendar-alt"></i>
                <p>01-Jan-2045</p>
              </div>
              <div class="blog-text">
                <p>
                  Lorem ipsum dolor sit amet elit. Neca pretim miura bitur
                  facili ornare velit non vulpte liqum metus tortor. Lorem ipsum
                  dolor sit amet elit. Neca pretim miura bitur facili ornare
                  velit non vulpte liqum metus tortor
                </p>
                <a class="btn" href="">Xem thêm</a>
              </div>
            </div>
          </div>
          <div class="blog-item">
            <div class="blog-img">
              <img src="../img/blog-2.jpg" alt="Blog" />
            </div>
            <div class="blog-content">
              <h2 class="blog-title">Lorem ipsum dolor sit amet</h2>
              <div class="blog-meta">
                <i class="fa fa-list-alt"></i>
                <a href="">Danh mục</a>
                <i class="fa fa-calendar-alt"></i>
                <p>01-Jan-2045</p>
              </div>
              <div class="blog-text">
                <p>
                  Lorem ipsum dolor sit amet elit. Neca pretim miura bitur
                  facili ornare velit non vulpte liqum metus tortor. Lorem ipsum
                  dolor sit amet elit. Neca pretim miura bitur facili ornare
                  velit non vulpte liqum metus tortor
                </p>
                <a class="btn" href="">Xem thêm</a>
              </div>
            </div>
          </div>
          <div class="blog-item">
            <div class="blog-img">
              <img src="../img/blog-3.jpg" alt="Blog" />
            </div>
            <div class="blog-content">
              <h2 class="blog-title">Lorem ipsum dolor sit amet</h2>
              <div class="blog-meta">
                <i class="fa fa-list-alt"></i>
                <a href="">Danh mục</a>
                <i class="fa fa-calendar-alt"></i>
                <p>01-Jan-2045</p>
              </div>
              <div class="blog-text">
                <p>
                  Lorem ipsum dolor sit amet elit. Neca pretim miura bitur
                  facili ornare velit non vulpte liqum metus tortor. Lorem ipsum
                  dolor sit amet elit. Neca pretim miura bitur facili ornare
                  velit non vulpte liqum metus tortor
                </p>
                <a class="btn" href="">Xem thêm</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Blog End -->

    <!-- Footer Start -->
    <div class="footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-7">
            <div class="row">
              <div class="col-md-6">
                <div class="footer-contact">
                  <h2>Our Head Office</h2>
                  <p>
                    <i class="fa fa-map-marker-alt"></i>123 Street, New York,
                    USA
                  </p>
                  <p><i class="fa fa-phone-alt"></i>+012 345 67890</p>
                  <p><i class="fa fa-envelope"></i>info@example.com</p>
                  <div class="footer-social">
                    <a href=""><i class="fab fa-twitter"></i></a>
                    <a href=""><i class="fab fa-facebook-f"></i></a>
                    <a href=""><i class="fab fa-youtube"></i></a>
                    <a href=""><i class="fab fa-instagram"></i></a>
                    <a href=""><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="footer-link">
                  <h2>Quick Links</h2>
                  <a href="">Terms of use</a>
                  <a href="">Privacy policy</a>
                  <a href="">Cookies</a>
                  <a href="">Help</a>
                  <a href="">FQAs</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="footer-newsletter">
              <h2>Newsletter</h2>
              <p>
                Lorem ipsum dolor sit amet elit. Quisque eu lectus a leo dictum
                nec non quam. Tortor eu placerat rhoncus, lorem quam iaculis
                felis, sed lacus neque id eros.
              </p>
              <div class="form">
                <input class="form-control" placeholder="Email goes here" />
                <button class="btn">Submit</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container copyright">
        <div class="row">
          <div class="col-md-6">
            <p>&copy; <a href="#">Your Site Name</a>, All Right Reserved.</p>
          </div>
          <div class="col-md-6">
            <p>Designed By <a href="https://htmlcodex.com">HTML Codex</a></p>
          </div>
        </div>
      </div>
    </div>
    <!-- Footer End -->

    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="../js/main.js"></script>
  </body>
</html>
