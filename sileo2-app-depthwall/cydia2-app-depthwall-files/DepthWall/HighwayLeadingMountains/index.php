<!DOCTYPE html>
<html lang="en">

<head>

  <!-- Basic Page Needs
  ================================================== -->
  <meta charset="utf-8">
  <META NAME="robots" CONTENT="noindex,nofollow">
  <title>Small Apps | Bootstrap App Landing Template</title>

  <!-- Mobile Specific Metas
  ================================================== -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Bootstrap App Landing Template">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="author" content="Themefisher">
  <meta name="generator" content="Themefisher Small Apps Template v1.0">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />

  <!-- PLUGINS CSS STYLE -->
  <link rel="stylesheet" href="../../plugins/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="../../plugins/themify-icons/themify-icons.css">
  <link rel="stylesheet" href="../../plugins/slick/slick.css">
  <link rel="stylesheet" href="../../plugins/slick/slick-theme.css">
  <link rel="stylesheet" href="../../plugins/fancybox/jquery.fancybox.min.css">
  <link rel="stylesheet" href="../../plugins/aos/aos.css">

  <!-- CUSTOM CSS -->
  <link href="../../css/style.css" rel="stylesheet">

  <style>
    .login-box {
      position: absolute;
      top: 50%;
      left: 50%;
      /* width: 400px; */
      padding: 40px;
      transform: translate(-50%, -50%);
      background: rgba(0, 0, 0, .5);
      box-sizing: border-box;
      box-shadow: 0 15px 25px rgba(0, 0, 0, .6);
      border-radius: 10px;
      background: linear-gradient(#141e30, #243b55);
    }

    .login-box h2 {
      margin: 0 0 30px;
      padding: 0;
      color: #fff;
      text-align: center;
    }

    .login-box .user-box {
      position: relative;
    }

    .login-box .user-box input {
      width: 100%;
      padding: 10px 0;
      font-size: 16px;
      color: #fff;
      margin-bottom: 30px;
      border: none;
      border-bottom: 1px solid #fff;
      outline: none;
      background: transparent;
    }

    .login-box .user-box label {
      position: absolute;
      top: 0;
      left: 0;
      padding: 10px 0;
      font-size: 16px;
      color: #fff;
      pointer-events: none;
      transition: .5s;
    }

    .login-box .user-box input:focus~label,
    .login-box .user-box input:valid~label {
      top: -20px;
      left: 0;
      color: #03e9f4;
      font-size: 12px;
    }

    .login-box form a {
      position: relative;
      display: inline-block;
      padding: 10px 20px;
      color: #03e9f4;
      font-size: 16px;
      text-decoration: none;
      text-transform: uppercase;
      overflow: hidden;
      transition: .5s;
      margin-top: 40px;
      letter-spacing: 4px
    }

    .login-box a:hover {
      background: #03e9f4;
      color: #fff;
      border-radius: 5px;
      box-shadow: 0 0 5px #03e9f4,
        0 0 25px #03e9f4,
        0 0 50px #03e9f4,
        0 0 100px #03e9f4;
    }

    .login-box a span {
      position: absolute;
      display: block;
    }

    .login-box a span:nth-child(1) {
      top: 0;
      left: -100%;
      width: 100%;
      height: 2px;
      background: linear-gradient(90deg, transparent, #03e9f4);
      animation: btn-anim1 1s linear infinite;
    }

    @keyframes btn-anim1 {
      0% {
        left: -100%;
      }

      50%,
      100% {
        left: 100%;
      }
    }

    .login-box a span:nth-child(2) {
      top: -100%;
      right: 0;
      width: 2px;
      height: 100%;
      background: linear-gradient(180deg, transparent, #03e9f4);
      animation: btn-anim2 1s linear infinite;
      animation-delay: .25s
    }

    @keyframes btn-anim2 {
      0% {
        top: -100%;
      }

      50%,
      100% {
        top: 100%;
      }
    }

    .login-box a span:nth-child(3) {
      bottom: 0;
      right: -100%;
      width: 100%;
      height: 2px;
      background: linear-gradient(270deg, transparent, #03e9f4);
      animation: btn-anim3 1s linear infinite;
      animation-delay: .5s
    }

    @keyframes btn-anim3 {
      0% {
        right: -100%;
      }

      50%,
      100% {
        right: 100%;
      }
    }

    .login-box a span:nth-child(4) {
      bottom: -100%;
      left: 0;
      width: 2px;
      height: 100%;
      background: linear-gradient(360deg, transparent, #03e9f4);
      animation: btn-anim4 1s linear infinite;
      animation-delay: .75s
    }

    @keyframes btn-anim4 {
      0% {
        bottom: -100%;
      }

      50%,
      100% {
        bottom: 100%;
      }
    }
  </style>

</head>

<body class="body-wrapper" data-spy="scroll" data-target=".privacy-nav">


  <div class="login-box">
    <form id="loginForm" onsubmit="return checkPassword();">
      <div class="user-box">
        <input type="password" id="passwordInput" name="password" required>
        <label>Password</label>
      </div>
      <a href="#" onclick="checkPassword();">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        Done
      </a>
    </form>
  </div>


  <!--====================================
=            Hero Section            =
=====================================-->
  <section class="section gradient-banner" style="display: none;" id="page-content">
    <div class="shapes-container" style="background-color: #5b6366 !important">
      <div class="shape" data-aos="fade-down-left" data-aos-duration="1500" data-aos-delay="100"></div>
      <div class="shape" data-aos="fade-down" data-aos-duration="1000" data-aos-delay="100"></div>
      <div class="shape" data-aos="fade-up-right" data-aos-duration="1000" data-aos-delay="200"></div>
      <div class="shape" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200"></div>
      <div class="shape" data-aos="fade-down-left" data-aos-duration="1000" data-aos-delay="100"></div>
      <div class="shape" data-aos="fade-down-left" data-aos-duration="1000" data-aos-delay="100"></div>
      <div class="shape" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="300"></div>
      <div class="shape" data-aos="fade-down-right" data-aos-duration="500" data-aos-delay="200"></div>
      <div class="shape" data-aos="fade-down-right" data-aos-duration="500" data-aos-delay="100"></div>
      <div class="shape" data-aos="zoom-out" data-aos-duration="2000" data-aos-delay="500"></div>
      <div class="shape" data-aos="fade-up-right" data-aos-duration="500" data-aos-delay="200"></div>
      <div class="shape" data-aos="fade-down-left" data-aos-duration="500" data-aos-delay="100"></div>
      <div class="shape" data-aos="fade-up" data-aos-duration="500" data-aos-delay="0"></div>
      <div class="shape" data-aos="fade-down" data-aos-duration="500" data-aos-delay="0"></div>
      <div class="shape" data-aos="fade-up-right" data-aos-duration="500" data-aos-delay="100"></div>
      <div class="shape" data-aos="fade-down-left" data-aos-duration="500" data-aos-delay="0"></div>
    </div>
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 order-2 order-md-1 text-center text-md-left">
          <h1 class="text-white font-weight-bold mb-4">A Highway Leading to a Mountains</h1>
          <img id="myImageHLM" src="https://appv2.cydia2.com/p8cydiav2app/hdonev2/cydia2-app-depthwall/depthwallpapers/depthWallpapersForLockScreen/HighwayLeadingMountains.JPG" alt="Downloadable Image" style=display:none> 
				<button class="btn btn-main-md" onclick="downloadImage()"><b>Download Now</b></button>
        </div>
        <div class="col-md-6 text-center order-1 order-md-2">
          <img class="img-fluid" src="../../images/depthlock/HighwayLeadingMountains.png" alt="screenshot">
        </div>
      </div>
    </div>
  </section>
  <!--====  End of Hero Section  ====-->





  <!-- JAVASCRIPTS -->
  <script src="../../plugins/jquery/jquery.min.js"></script>
  <script src="../../plugins/bootstrap/bootstrap.min.js"></script>
  <script src="../../plugins/slick/slick.min.js"></script>
  <script src="../../plugins/fancybox/jquery.fancybox.min.js"></script>
  <script src="../../plugins/syotimer/jquery.syotimer.min.js"></script>
  <script src="../../plugins/aos/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- google map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAgeuuDfRlweIs7D6uo4wdIHVvJ0LonQ6g"></script>
  <script src="../../plugins/google-map/gmap.js"></script>

  <script>
    function checkPassword() {
      // Replace 'yourCorrectPassword' with the actual correct password
      var correctPassword = "cydia2@HLM";

      // Get the entered password
      var enteredPassword = document.getElementById("passwordInput").value;

      // Check if the entered password is correct
      if (enteredPassword === correctPassword) {
        // Show the hidden content
        document.getElementById("page-content").style.display = "block";
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Incorrect Password',
          text: 'Password is incorrect. Please add Depth wallpapers Repo to cydia app and try again.'
        });
      }

      return false; // Prevent default form submission
    }
    function downloadImage() {
    // Get the image source URL
    var imageUrl = document.getElementById('myImageHLM').src;

    // Fetch the image using the fetch API
    fetch(imageUrl)
        .then(response => response.blob())
        .then(blob => {
            // Create a link element
            var link = document.createElement('a');

            // Set the link's href attribute to the Blob URL
            link.href = window.URL.createObjectURL(blob);

            // Set the link's download attribute to specify the filename
            link.download = 'HighwayLeadingMountains.JPG';

            // Append the link to the body
            document.body.appendChild(link);

            // Trigger a click on the link element
            link.click();

            // Remove the link from the body
            document.body.removeChild(link);
        })
        .catch(error => {
            console.error('Error downloading image:', error);
        });
}
  </script>

  <script src="../../js/script.js"></script>
</body>

</html>