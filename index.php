<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <META NAME="robots" CONTENT="noindex,nofollow">
  <meta name="viewport"
    content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no, viewport-fit=cover">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="theme-color" content="#fff">
  <meta http-equiv="Content-Security-Policy" content="default-src * 'self' 'unsafe-inline' 'unsafe-eval' data: gap:">
  <title>Sileo</title>
  <link rel="stylesheet" href="css/framework7-bundle.min.css">
  <link rel="stylesheet" href="css/app.css">
  <link rel="stylesheet" href="css/sileo.css">
  <link rel="apple-touch-icon" href="img/Icon_Sileo.png">
  <link rel="icon" href="img/Icon_Sileo.png">

  <style>

.item-inner:after{
  display:none !important;
}

.list-outline-ios ul:before{
  display:none !important;
}

.list-outline-ios ul:after{
  display:none !important;
}

.progressbar span {
    background-color: #009b9b !important;
    height: 35% !important;
}

.progressbar, .progressbar-infinite{
  background: none !important;
}




    .rotate-icon {
      transform: rotate(90deg);
    }

    #hideshowDone,
    #hideshowAdd,
    #redicon1,
    #redicon2,
    #cydiaRedicon,
    #redicon3,
    #redicon4,
    #redicon5 {
      display: none;
    }

    #preloadImg1 {
      width: 18px;
      height: 18px;
      position: absolute;
      top: 1px;
      left: 22px;
    }

    .size-50 {
      font-size: 50px
    }

    .size-27 {
      font-size: 27px
    }


    .toolbar-inner a.tab-link.tab-link-active,
.toolbar-inner a.tab-link.tab-link-active i,
.toolbar-inner a.tab-link.tab-link-active .tab-label {
    color: #25bdc8 !important; /* Forces the color change */
}


    .borderLine {
      border-bottom: #0db0b0 ridge !important;
      width: 93% !important;
      margin-left: auto !important;
      margin-right: auto !important;
    }

    .list ul:before {
      background: none;
    }

    .color-brown {
      color: #0db0b0 !important;
    }

    .smallFont {
      font-size: x-small !important;
    }


    /* ============ */

    #load {
      position: absolute;
      width: 600px;
      height: 36px;
      left: 50%;
      bottom: 10%;
      margin-left: -300px;
      overflow: visible;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      cursor: default;
    }

    #load div {
      position: absolute;
      width: 20px;
      height: 36px;
      opacity: 0;
      font-family: Helvetica, Arial, sans-serif;
      animation: move 2s linear infinite;
      -o-animation: move 2s linear infinite;
      -moz-animation: move 2s linear infinite;
      -webkit-animation: move 2s linear infinite;
      transform: rotate(180deg);
      -o-transform: rotate(180deg);
      -moz-transform: rotate(180deg);
      -webkit-transform: rotate(180deg);
      color: #35C4F0;
    }

    #load div:nth-child(2) {
      animation-delay: 0.2s;
      -o-animation-delay: 0.2s;
      -moz-animation-delay: 0.2s;
      -webkit-animation-delay: 0.2s;
    }

    #load div:nth-child(3) {
      animation-delay: 0.4s;
      -o-animation-delay: 0.4s;
      -webkit-animation-delay: 0.4s;
      -webkit-animation-delay: 0.4s;
    }

    #load div:nth-child(4) {
      animation-delay: 0.6s;
      -o-animation-delay: 0.6s;
      -moz-animation-delay: 0.6s;
      -webkit-animation-delay: 0.6s;
    }

    #load div:nth-child(5) {
      animation-delay: 0.8s;
      -o-animation-delay: 0.8s;
      -moz-animation-delay: 0.8s;
      -webkit-animation-delay: 0.8s;
    }

    #load div:nth-child(6) {
      animation-delay: 1s;
      -o-animation-delay: 1s;
      -moz-animation-delay: 1s;
      -webkit-animation-delay: 1s;
    }

    #load div:nth-child(7) {
      animation-delay: 1.2s;
      -o-animation-delay: 1.2s;
      -moz-animation-delay: 1.2s;
      -webkit-animation-delay: 1.2s;
    }

    #load div:nth-child(8) {
      animation-delay: 1.3s;
      -o-animation-delay: 1.3s;
      -moz-animation-delay: 1.3s;
      -webkit-animation-delay: 1.3s;
    }

    #load div:nth-child(9) {
      animation-delay: 1.4s;
      -o-animation-delay: 1.4s;
      -moz-animation-delay: 1.4s;
      -webkit-animation-delay: 1.4s;
    }

    #load div:nth-child(10) {
      animation-delay: 1.5s;
      -o-animation-delay: 1.5s;
      -moz-animation-delay: 1.5s;
      -webkit-animation-delay: 1.5s;
    }

    @keyframes move {
      0% {
        left: 0;
        opacity: 0;
      }

      35% {
        left: 41%;
        -moz-transform: rotate(0deg);
        -webkit-transform: rotate(0deg);
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      65% {
        left: 59%;
        -moz-transform: rotate(0deg);
        -webkit-transform: rotate(0deg);
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      100% {
        left: 100%;
        -moz-transform: rotate(-180deg);
        -webkit-transform: rotate(-180deg);
        -o-transform: rotate(-180deg);
        transform: rotate(-180deg);
        opacity: 0;
      }
    }

    @-moz-keyframes move {
      0% {
        left: 0;
        opacity: 0;
      }

      35% {
        left: 41%;
        -moz-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      65% {
        left: 59%;
        -moz-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      100% {
        left: 100%;
        -moz-transform: rotate(-180deg);
        transform: rotate(-180deg);
        opacity: 0;
      }
    }

    @-webkit-keyframes move {
      0% {
        left: 0;
        opacity: 0;
      }

      35% {
        left: 41%;
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      65% {
        left: 59%;
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      100% {
        left: 100%;
        -webkit-transform: rotate(-180deg);
        transform: rotate(-180deg);
        opacity: 0;
      }
    }

    @-o-keyframes move {
      0% {
        left: 0;
        opacity: 0;
      }

      35% {
        left: 41%;
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      65% {
        left: 59%;
        -o-transform: rotate(0deg);
        transform: rotate(0deg);
        opacity: 1;
      }

      100% {
        left: 100%;
        -o-transform: rotate(-180deg);
        transform: rotate(-180deg);
        opacity: 0;
      }
    }

    /* --------------- */

    .loader {
      position: absolute;
      top: calc(50% - 32px);
      left: calc(50% - 32px);
      width: 64px;
      height: 64px;
      border-radius: 50%;
      perspective: 800px;
    }

    .inner {
      position: absolute;
      box-sizing: border-box;
      width: 100%;
      height: 100%;
      border-radius: 50%;
    }

    .inner.one {
      left: 0%;
      top: 0%;
      animation: rotate-one 1s linear infinite;
      border-bottom: 3px solid #a5472a;
    }

    .inner.two {
      right: 0%;
      top: 0%;
      animation: rotate-two 1s linear infinite;
      border-right: 3px solid #a5472a;
    }

    .inner.three {
      right: 0%;
      bottom: 0%;
      animation: rotate-three 1s linear infinite;
      border-top: 3px solid #a5472a;
    }

    @keyframes rotate-one {
      0% {
        transform: rotateX(35deg) rotateY(-45deg) rotateZ(0deg);
      }

      100% {
        transform: rotateX(35deg) rotateY(-45deg) rotateZ(360deg);
      }
    }

    @keyframes rotate-two {
      0% {
        transform: rotateX(50deg) rotateY(10deg) rotateZ(0deg);
      }

      100% {
        transform: rotateX(50deg) rotateY(10deg) rotateZ(360deg);
      }
    }

    @keyframes rotate-three {
      0% {
        transform: rotateX(35deg) rotateY(55deg) rotateZ(0deg);
      }

      100% {
        transform: rotateX(35deg) rotateY(55deg) rotateZ(360deg);
      }
    }

    /* Check version loader */


    .checkloader {
      position: absolute;
      top: calc(55% - 32px);
      left: calc(53% - 32px);
      width: 34px;
      height: 34px;
      border-radius: 50%;
      perspective: 800px;
      z-index: 2;
    }

    .checkinner {
      position: absolute;
      box-sizing: border-box;
      width: 100%;
      height: 100%;
      border-radius: 50%;
    }

    .checkinner.checkone {
      left: 0%;
      top: 0%;
      animation: rotate-one 1s linear infinite;
      border-bottom: 3px solid #e28585;
    }

    .checkinner.checktwo {
      right: 0%;
      top: 0%;
      animation: rotate-two 1s linear infinite;
      border-right: 3px solid #e28585;
    }

    .checkinner.checkthree {
      right: 0%;
      bottom: 0%;
      animation: rotate-three 1s linear infinite;
      border-top: 3px solid #e28585;
    }

    @keyframes rotate-one {
      0% {
        transform: rotateX(35deg) rotateY(-45deg) rotateZ(0deg);
      }

      100% {
        transform: rotateX(35deg) rotateY(-45deg) rotateZ(360deg);
      }
    }

    @keyframes rotate-two {
      0% {
        transform: rotateX(50deg) rotateY(10deg) rotateZ(0deg);
      }

      100% {
        transform: rotateX(50deg) rotateY(10deg) rotateZ(360deg);
      }
    }

    @keyframes rotate-three {
      0% {
        transform: rotateX(35deg) rotateY(55deg) rotateZ(0deg);
      }

      100% {
        transform: rotateX(35deg) rotateY(55deg) rotateZ(360deg);
      }
    }



    /* ======Terminal Effect=========== */

    .css-typing p {
      font-family: "Courier";
      text-align: left;
      color: #a5472a;
      line-height: 100%;
      opacity: 0.9;
      overflow: hidden;
      width: 90%;
      margin-left: auto;
      margin-right: auto;
      word-break: break-all;
    }

    .Ef-hide1,
    .Ef-hide2,
    .Ef-hide3,
    .Ef-hide4,
    .Ef-hide5,
    .Ef-hide6,
    .Ef-hide7,
    .Ef-hide8,
    .Ef-hide9,
    .Ef-hide10,
    .Ef-hide11,
    .Ef-hide12 {
      display: none;
    }

    .Ef-Show1,
    .Ef-Show2,
    .Ef-Show3,
    .Ef-Show4,
    .Ef-Show5,
    .Ef-Show6,
    .Ef-Show7,
    .Ef-Show8,
    .Ef-Show9,
    .Ef-Show10,
    .Ef-Show11,
    .Ef-Show12 {
      display: show;
    }

    .hideInfo, .hideInfoLoder{
      display: none;
    }
    .showInfo,showInfoLoder, .showInfoLoder1, .showInfoLoder2, .showInfoLoder3{
      display: block;
    }

    #landscape{
      display: none !important;
    }



    @media (min-width: 1024px) and (min-device-width: 1280px) {
      #MainContent,#MainToolBar{
        display: none !important;
      }

      .dialog-buttons-vertical{
        display: none !important;
      }

      #landscape{
      display: block !important;
      }

      .tabbar{
        display : none !important;
      }

      .rotate-sileo{
        display: block !important;
      }
      
    }


  @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: landscape) {
  #MainContent, #MainToolBar {
    display: none !important;
  }

  .dialog-buttons-vertical {
    display: none !important;
  }

  #landscape {
    display: block !important;
  }

  .tabbar {
    display: none !important;
  }

  .rotate-sileo {
    display: block !important;
  }
}





    /* Hide scrollbar for iPads */
@media only screen and (min-width: 768px) and (max-width: 1366px) {
    /* For WebKit browsers (Safari, Chrome) */
    ::-webkit-scrollbar {
        display: none;
    }

    /* For Firefox */
    html {
        scrollbar-width: none;
    }

    /* For Edge, IE (just in case) */
    body {
        -ms-overflow-style: none;
    }
}


.home-item-list {
    width: 100% !important;
    padding-top: 12% !important;
}

.home-item-list li {
  width: 85% !important;
  margin-left: 10% !important;
}

.swiper-pagination-horizontal{
  display : none !important;
}



.repo-list-ul {
  width: 85% !important;
    padding-bottom: 5% !important;
    padding-top: 10% !important;
    display: flex !important;
    align-items: center !important;
    flex-direction: row !important;
    justify-content: space-evenly !important;
}

.repo-list-ul li {
  width: 85% !important;
}


.sileo-popup
{
  width: 100% !important;
  --f7-safe-area-top: 0px !important;
  --f7-safe-area-bottom: 0px !important;
  width: 100% !important;
  height: 100% !important;
  left: 0 !important;
  top: 0 !important;
  margin-left: 0 !important;
  margin-top: 0 !important;

}
    

#done-btn {
  bottom: 17 !important;
  left: 41% !important;
}
    
    /* AccessLayer Style*/
    
    #AccessLayer{
        width:100%;
        height:100%;
        position:absolute;
        top:0;
        left:0;
        z-index:50;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 0px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }



  </style>
  
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-J2LG9FPQGH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-J2LG9FPQGH');
</script>
</head>

<body onload="preloadimgshowHide()" style="overflow: hidden;">
  <div id="app">
    <div class="panel panel-left panel-cover panel-resizable panel-init">
      <div class="page">
        <div class="page-content"
          style="background-image: linear-gradient(to right bottom, #e0b99e, #d3a98c, #c7997b, #bb896a, #ae7959 #ece7e4);">

          <p style="text-align: center;">
            <img src="img/homecydia.png" style="width: 100px;padding-top: 24%;opacity: 0.6;">
          </p>

          <div class="block-title">Cydia 2 : V 2.0.0</div>
          <div class="list links-list">
            <ul>
              <li>
                <a href="/checkVersion/" class="panel-close">Check for updates</a>
              </li>

              <!-- <li>
                <a href="/otaBlocker/" class="panel-close">OTA Blocker</a>
              </li> -->

              <li>
                <a href="/Privacy/" class="panel-close">Privacy policy</a>
              </li>
              <li>
                <a href="/TermsCon/" class="panel-close">Terms and conditions</a>
              </li>

              <li>
                <a href="/Disclaimer/" class="panel-close">Disclaimer </a>
              </li>
              
              <li>
                <a href="/AboutCydia/" class="panel-close">About</a>
              </li>
            </ul>
          </div>

        </div>
      </div>
    </div>

    <div class="view view-main view-init safe-areas" data-master-detail-breakpoint="768" data-url="/">

      <!-- <div id="MainToolBar" class="toolbar tabbar-labels toolbar-bottom"> -->
      <div class="toolbar toolbar-bottom tabbar">
   <div class="toolbar-inner">
      <a href="/" class="tab-link tab-link-active">
         <i class="f7-icons">star_fill</i>
         <span class="tab-label">Featured</span>
      </a>
      <a href="/sources-tooltip/" class="tab-link">
         <i class="f7-icons">globe</i>
         <span class="tab-label">Sources</span>
      </a>
      <a href="/repos/" class="tab-link">
         <i class="f7-icons">exclamationmark_octagon_fill</i>
         <span class="tab-label">Repos</span>
      </a>
      
    
      <a href="/support/" class="tab-link">
         <i class="f7-icons">person_crop_circle_badge_exclam</i>
         <span class="tab-label">support</span>
      </a>
   </div>
</div>

      <!-- </div> -->
      
      
      <!--Access layer Block-->
      
      <!-- <div id="AccessLayer">
          
      </div> -->




    </div>
  </div>
  <script src="js/framework7-bundle.min.js"></script>
  <script src="js/routes.js"></script>
  <script src="js/store.js"></script>
  <script src="js/app.js"></script>
  <!--<script src="js/myinstall.js"></script>-->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="js/mobile.js"></script>
  <script src="js/browser.js"></script>


  <script>
  
  $(document).ready(function(){
        
        if( navigator.userAgent.match(/iPhone/i) || navigator.userAgent.match(/iPad/i) || navigator.userAgent.match(/iPod/i) ){
            
            // iOS web app full screen hacks.
            if(window.navigator.standalone == true) {
                            
            // add you want to do after add to home screen

                document.getElementById("AccessLayer").style.display = "none";
                document.getElementById("MainToolBar").style.display = "block";
                
            }
            else{
                document.getElementById("AccessLayer").style.display = "block";
                document.getElementById("MainToolBar").style.display = "none";
                
            }
            
        }
    
 });
  


    // function preloadimgshowHide() {

    //   app.dialog.preloader('Reloading Data');
    //   setTimeout(function () {
    //     app.dialog.close();
    //   }, 1000);

    //   setTimeout(function () {
    //     // Hide PopularApp and ThemeApp
    //     document.getElementById("PopularApp").style.display = "none";
    //     document.getElementById("ThemeApp").style.display = "none";
    //     document.getElementById("preloadImg1").style.display = "none";

    //   }, 3000);

    // }

    //hideall app 

    function LetHideall() {
      console.log("Hideme");
      document.getElementById("ForYouApp").style.display = "block";
      document.getElementById("PopularApp").style.display = "none";
      document.getElementById("ThemeApp").style.display = "none";

    }


    // Onclick reload()
    function reload() {
      location.reload();

      app.dialog.preloader('Reloading Data');
      setTimeout(function () {
        app.dialog.close();
      }, 1000);

    }



    // Toolbar Cydia home
    function toolbarFunCydia() {
             //location.reload();
        // Get the button element by its ID
        // var button = document.getElementById('homebutton');
            
        //     // Check if the button text is 'Add Source'
        //     if (button.innerText.trim() === 'Add Source') {
        //         // If it is, change the button text to 'View Sources'
        //         button.innerText = 'View Sources';
        //     } else {
        //         // If it's not 'Add Source', change it back to 'Add Source'
        //         button.innerText = 'Add Source';
        //     }

        var button = document.getElementById('homebutton');

    // Define the list of URLs to check against
    var repoUrls = [
        'ela-themes.com/sparkletheme/repo/',
        'metawu.com/repo/',
        'silzee.com/getsileo.app/repo/',
        'ela-themes.com/repo/',
        'flemino.com/os/repo/',
        'dream-themes.com/lunches/repos/',
        'iextras.org/depthwall/repo/',
        'iextras.org/inifty-theme/repo/',
        'iextras.org/emulator/repo/',
        'iextras.org/tools/repo/',
        'iextras.org/Apple-hub/repo/',
        'silzee.com/kfd/repo/',
        'iextras.org/thirdparty/repo/',
        'iextras.org/onlinegame/repo/',
        'ela-themes.com/showlivethemes/repo/',
        'iextras.org/zebra/repo/'
    ];

    // Check if any of the URLs exist in local storage
    // var found = repoUrls.some(function(url) {
    //     return localStorage.getItem(url);
    // });

    // Check if any of the URLs exist in local storage
    // if (found) {
        // If any URL is found, change the button text to 'View Sources'
        // button.innerText = 'View Sources';
    // } else {
        // If no URL is found, change the button text to 'Add Source'
    //     button.innerText = 'Add Source';
    // }


       var element = document.getElementById("cydiaHome");
       element.classList.add("tab-link-active1");


       var element1 = document.getElementById("Sources");
       element1.classList.remove("tab-link-active1");

       var element2 = document.getElementById("Changes");
       element2.classList.remove("tab-link-active1");

       var element3 = document.getElementById("Installed");
       element3.classList.remove("tab-link-active1");

       var element4 = document.getElementById("ToolSearch");
       element4.classList.remove("tab-link-active1");


    }

    // Toolbar Source
    function toolbarFuncSource() {
      var element = document.getElementById("Sources");
      element.classList.add("tab-link-active1");


      var element1 = document.getElementById("cydiaHome");
      element1.classList.remove("tab-link-active1");

      var element2 = document.getElementById("Changes");
      element2.classList.remove("tab-link-active1");

      var element3 = document.getElementById("Installed");
      element3.classList.remove("tab-link-active1");

      var element4 = document.getElementById("ToolSearch");
      element4.classList.remove("tab-link-active1");
    }

    // Toolbar Categories
    function toolbarFuncChanges() {

      var element = document.getElementById("Changes");
      element.classList.add("tab-link-active1");


      var element1 = document.getElementById("cydiaHome");
      element1.classList.remove("tab-link-active1");

      var element2 = document.getElementById("Sources");
      element2.classList.remove("tab-link-active1");

      var element3 = document.getElementById("Installed");
      element3.classList.remove("tab-link-active1");

      var element4 = document.getElementById("ToolSearch");
      element4.classList.remove("tab-link-active1");
    }


    // Toolbar Popular
    function toolbarFuncInstalled() {
      var element = document.getElementById("Installed");
      element.classList.add("tab-link-active1");

      var element1 = document.getElementById("cydiaHome");
      element1.classList.remove("tab-link-active1");

      var element2 = document.getElementById("Sources");
      element2.classList.remove("tab-link-active1");

      var element3 = document.getElementById("Changes");
      element3.classList.remove("tab-link-active1");

      var element4 = document.getElementById("ToolSearch");
      element4.classList.remove("tab-link-active1");

    }

    // Toolbar Search
    function toolbarFuncSearch() {
      var element = document.getElementById("ToolSearch");
      element.classList.add("tab-link-active1");

      var element1 = document.getElementById("cydiaHome");
      element1.classList.remove("tab-link-active1");

      var element2 = document.getElementById("Sources");
      element2.classList.remove("tab-link-active1");

      var element3 = document.getElementById("Changes");
      element3.classList.remove("tab-link-active1");

      var element4 = document.getElementById("Installed");
      element4.classList.remove("tab-link-active1");
    }

    //========================
    // == installation part ==
    //========================

    function getid(clicked_id) {
      var appId = clicked_id;

      window.scrollTo(0, 20);

      setTimeout(function () {
        var element = document.getElementById("p1");
        element.classList.add("Ef-Show1");
        element.classList.remove("Ef-hide1");

      }, 500);

      setTimeout(function () {
        var element = document.getElementById("p2");
        element.classList.add("Ef-Show2");
        element.classList.remove("Ef-hide2");

      }, 1000);

      setTimeout(function () {
        var element = document.getElementById("p3");
        element.classList.add("Ef-Show3");
        element.classList.remove("Ef-hide3");

      }, 2000);

      setTimeout(function () {
        var element = document.getElementById("p4");
        element.classList.add("Ef-Show4");
        element.classList.remove("Ef-hide4");

      }, 3000);

      setTimeout(function () {
        var element = document.getElementById("p5");
        element.classList.add("Ef-Show5");
        element.classList.remove("Ef-hide5");

      }, 4000);

      setTimeout(function () {
        var element = document.getElementById("p6");
        element.classList.add("Ef-Show6");
        element.classList.remove("Ef-hide6");

      }, 5000);

      setTimeout(function () {
        var element = document.getElementById("p7");
        element.classList.add("Ef-Show7");
        element.classList.remove("Ef-hide7");

      }, 6000);

      setTimeout(function () {
        var element = document.getElementById("p8");
        element.classList.add("Ef-Show8");
        element.classList.remove("Ef-hide8");

      }, 7000);

      setTimeout(function () {
        var element = document.getElementById("p9");
        element.classList.add("Ef-Show9");
        element.classList.remove("Ef-hide9");

      }, 8000);

      setTimeout(function () {
        var element = document.getElementById("p10");
        element.classList.add("Ef-Show10");
        element.classList.remove("Ef-hide10");

      }, 9000);

      setTimeout(function () {
        var element = document.getElementById("p11");
        element.classList.add("Ef-Show11");
        element.classList.remove("Ef-hide11");

      }, 10000);

      setTimeout(function () {
        var element = document.getElementById("p12");
        element.classList.add("Ef-Show12");
        element.classList.remove("Ef-hide12");

      }, 11000);

      setTimeout(function () {
        callPreloadDialog(appId);
      }, 11000);


    }

    function callPreloadDialog(PassId) {
      app.dialog.preloader('Reloading Data');
      setTimeout(function () {
        app.dialog.close();

        var myPassId = PassId;

        app.popup.close();

        activeDisableBtn(myPassId);

        PassidwithInstallLink(myPassId);

      }, 1000);
    }

    function activeDisableBtn(GetPassId){
      var GetMyPassId = GetPassId;
      var element = document.getElementById("DisInstall"+GetMyPassId);
        element.classList.remove("disabled");

        disabeleDownBtn(GetMyPassId);
   
    }

    function disabeleDownBtn(NowPassId){
      var getNowPassID= NowPassId;

      var element = document.getElementById(getNowPassID);
      element.classList.add("disabled");

    }


    function PassidwithInstallLink(GetPassId) {
      var GetMyPassId = GetPassId;
      setTimeout(function () {
        console.log(GetMyPassId);
        InstallNowApp(GetMyPassId);
      }, 1000);
    }


    function checkMyDeviceVersion(){
        var element = document.getElementById("hideInfoLoder1");
        element.classList.add("showInfoLoder1");
        element.classList.remove("hideInfoLoder");
      
        var element = document.getElementById("hideInfoLoder2");
        element.classList.add("showInfoLoder2");
        element.classList.remove("hideInfoLoder");

        var element = document.getElementById("hideInfoLoder3");
        element.classList.add("showInfoLoder3");
        element.classList.remove("hideInfoLoder");

        var element = document.getElementById("Detecting");
        element.classList.add("showInfo");
        element.classList.remove("hideInfo");

        setTimeout(function () {
          document.getElementById("showNow").style.display="none";
          yourVersion();
      }, 80); 
    }

    function yourVersion(){

      setTimeout(function () {

      var element = document.getElementById("Detecting");
      element.classList.add("hideInfo");
      element.classList.remove("showInfo");
        
      }, 1000); 


      setTimeout(function () {
        var element = document.getElementById("TextVersion");
        element.classList.add("showInfo");
        element.classList.remove("hideInfo");

        var element = document.getElementById("myVersionArea");
        element.classList.add("showInfo");
        element.classList.remove("hideInfo");

        iOSVersion();
          
      },1100); 
    }

    function iOSVersion() {
             var match = (navigator.appVersion).match(/OS (\d+)_(\d+)_?(\d+)?/), version;
         
             if (match !== undefined && match !== null) {
                 version = [
                     parseInt(match[1], 10),
                     parseInt(match[2], 10),
                     parseInt(match[3] || 0, 10)
                 ];

                 var returnMyversion= document.getElementById("myVersion").innerHTML= version[0] + '.' + version[1] + '.' +  version[2];

                 return returnMyversion;
             }
             return null;
         }
         
         
         
         
        //  Disable right-click
        document.addEventListener('contextmenu', (e) => e.preventDefault());
        
        function ctrlShiftKey(e, keyCode) {
          return e.ctrlKey && e.shiftKey && e.keyCode === keyCode.charCodeAt(0);
        }
        
        document.onkeydown = (e) => {
          // Disable F12, Ctrl + Shift + I, Ctrl + Shift + J, Ctrl + U
          if (
            event.keyCode === 123 ||
            ctrlShiftKey(e, 'I') ||
            ctrlShiftKey(e, 'J') ||
            ctrlShiftKey(e, 'C') ||
            (e.ctrlKey && e.keyCode === 'U'.charCodeAt(0))
          )
            return false;
        };


        document.querySelectorAll('.tab-link').forEach(tab => {
    tab.addEventListener('click', () => {
        // Remove active class from all tabs
        document.querySelectorAll('.tab-link').forEach(t => t.classList.remove('tab-link-active'));
        
        // Add active class to clicked tab
        tab.classList.add('tab-link-active');
    });
});



        function copyText(id) {
            var textInput = document.getElementById("textInput" + id);
            var message = document.getElementById("message" + id);

            var tempTextarea = document.createElement("textarea");
            tempTextarea.value = textInput.value;
            document.body.appendChild(tempTextarea);

            tempTextarea.select();
            document.execCommand("copy");

            message.textContent = "Copied!";
            message.style.color = "green";

            document.body.removeChild(tempTextarea);

            setTimeout(() => {
                message.textContent = "";
            }, 2000);
        }


  </script>

  


</html>