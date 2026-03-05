<!-- ========================================= -->
<!--============Source Adding Page=============-->
<!-- ========================================= -->
<template>
   <div class="page page-home">
      <div class="page-content" style="padding-bottom: 20%;" id="MainContent" >
         <!-- ========================================= -->
         <!-- =============Black Overlay=============== -->
         <!-- ========================================= -->
         <div class="popup GetPopup" style="background:black;">
            <div class="popup-header row">
               <!-- ========================================= -->
               <!-- ============overlay navbar=============== -->
               <!-- ========================================= -->
               <div class="navbar" style="background-color:white !important">
                  <div class="navbar-bg" style="background-color:white !important"></div>
                  <div class="navbar-inner sliding">
                     <a class="link back text-color-blue">
                     </a>
                     <div class="title1" style="margin-right: 113px; color:white;">Updating Sources</div>
                  </div>
               </div>
            </div>
         </div>
         <div style=" height:12%; position: sticky; top:0; z-index: 20;background-color: white !important;">
            <div class="row"
               style="transparent;position: relative;top: 40%;width: 95%; margin-left: auto; margin-right: auto;">
               <div class="col-33">
                  <!-- ========================================= -->
                  <!-- =================Edit================= -->
                  <!-- ========================================= -->
                  <a href="#" id="hideshowRefresh" class="link icon-only"
                     style="color:#0db0b0;font-weight: bold;font-size: initial;padding-left: 20px;padding-right: 20px;position: absolute;top: 12px;left: 0;">
                  </a>
                  <!-- ========================================= -->
                  <!-- =================Done===================== -->
                  <!-- ========================================= -->
                  <a href="#" id="hideshowDone" @click=${ShowHideDone} class="link  icon-only"
                     style="color:#0db0b0; font-weight: bold;padding-left: 20px;padding-right: 35px;position: absolute;top: 12px;left: 0;font-size: 23px;">
                  Done
                  </a>
               </div>
               <div class="col-33">
                  <!-- ========================================= -->
                  <!-- =================source================== -->
                  <!-- ========================================= -->
                  <p
                     style="position: absolute;right: 45%;top: 2%;margin-bottom: 8%;font-size: 16px;font-weight: bold;margin-right:-15px">
                  </p>
               </div>
               <!-- ========================================= -->
               <!-- ==================Plus icon=================== -->
               <!-- ========================================= -->
               <div class="col-33">
                  <a href="#" id="hideshowAdd" @click=${AddSource} class="link f7-icons icon-only"
                     style="color:#0db0b0 ;padding-left: 35px;padding-right: 35px;position: absolute;top: 12px;right: 0; font-size:24px !important;">
                  plus
                  </a>
                  <!-- ========================================= -->
                  <!-- ============== done ===================== -->
                  <!-- ========================================= -->
                  <a href="#" id="hideshowEdit" @click=${openShowHideEdit} class="link icon-only"
                     style="color:#0db0b0;font-weight: bold;font-size: 23px;padding-left: 20px;padding-right: 20px;position: absolute;top: 12px;left: 0;">
                  Edit
                  </a>
               </div>
            </div>
         </div>
         <h3 class="sticky-heading sub-heading">Repositories</h3>
         <div class="page-content" style="padding-bottom: 50%;">
         
            <div class="list list-outline-ios list-strong-ios list-dividers-ios" style="padding-left:3%; padding-right:2%;">
               <ul>
                  <!---------------------------------------------------- Loading Sparkle ----------------------------------------------------------->
                  <li id="loadingsparkle" style="display: none;">
                     <a href="/sparkle_theme/" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/sparkle_themes/sparkle_theme.jpg" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Sparkle Themes
                              <div class="item-header" style="color:gray">https://sparkletheme.ela-themes.com/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Sparkle" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Metawu ----------------------------------------------------------->
                  <li id="loadingMetawu" style="display: none;">
                     <a href="/Metawu/" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Metaw/metaw.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Metawu
                              <div class="item-header" style="color:gray">https://wallrepo.metawu.com/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Metawu" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Cydia ----------------------------------------------------------->
                  <li id="loadingCydia" style="display: none;">
                     <a href="/Cydia/" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/cydia/cydiaIcon.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Cydia
                              <div class="item-header" style="color:gray">https://repo.iextras/cydia</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Cydia" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Cydia2 ----------------------------------------------------------->
                  <li id="loadingCydia2" style="display: none;">
                     <a href="" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/cydiacolorimg.webp" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Cydia2
                              <div class="item-header" style="color:gray">https://cydia2.com/installer/repo</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Cydia2" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Cydia Black Edition ----------------------------------------------------------->
                  <li id="loadingCydiaBlackEdition" style="display: none;">
                     <a href="" class="item-content" style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media">
                           <img src="img/Sources/cydia/cydiaBlack_icon.webp" style="width:40px;border-radius:10px;"/>
                        </div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Cydia Black Edition
                              <div class="item-header" style="color:gray">https://cydia2.com/blackedition/repo</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-CydiaBlackEdition" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Ela ----------------------------------------------------------->
                  <li id="loadingEla" style="display: none;">
                     <a href="/Ela/" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Ela/ela.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Ela Theme
                              <div class="item-header" style="color:gray">https://getrepo.ela-themes.com/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Ela" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Flemino ----------------------------------------------------------->
                  <li id="loadingFlemino" style="display: none;">
                     <a href="/Flemino/" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/flemino/flemino.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Flemino
                              <div class="item-header" style="color:gray">https://flemino.com/os/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Flemino" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading ios Launches ----------------------------------------------------------->
                  <li id="loadingIosLaunches" style="display: none;">
                     <a href="/Flemino/" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/ios_launches/ios_launches.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              iOS Launches 
                              <div class="item-header" style="color:gray">https://dream-themes.com/lunches/repos/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-IosLaunches" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading depth wallpapers ----------------------------------------------------------->
                  <li id="loadingDepthWallpapers" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Depth/DepthWallpapers.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Depth Wallpapers
                              <div class="item-header" style="color:gray">https://iextras.org/depthwall/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-DepthWallpapers" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading inifty ----------------------------------------------------------->
                  <li id="loadingInfinity" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/inifty/inifty.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Inifty
                              <div class="item-header" style="color:gray">https://iextras.org/inifty-theme/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Infinity" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Emulator ----------------------------------------------------------->
                  <li id="loadingEmulator" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Emulator/Emulator.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Emulator
                              <div class="item-header" style="color:gray">https://iextras.org/emulator/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Emulator" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Tools ----------------------------------------------------------->
                  <li id="loadingTools" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Tools/Tools.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Tools
                              <div class="item-header" style="color:gray">https://iextras.org/tools/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Tools" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Loading Apple Hub ----------------------------------------------------------->
                  <li id="loadingAppleHub" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/AppleHub/Apple-hub.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Apple Hub
                              <div class="item-header" style="color:gray">https://iextras.org/Apple-hub/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-AppleHub" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- KFD ----------------------------------------------------------->
                  <li id="loadingKfd" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/KFD/KFD.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              KFD
                              <div class="item-header" style="color:gray">https://silzee.com/kfd/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Kfd" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- 3rd Party apps ----------------------------------------------------------->
                  <li id="loading3rdPartyApps" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/3rd-party-apps/3rdPartyApps.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              3rd Party Apps
                              <div class="item-header" style="color:gray">https://iextras.org/thirdparty/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-3rdPartyApps" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Online Games ----------------------------------------------------------->
                  <li id="loadingOnlineGames" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/onlineGames/onlineGames.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Online Games
                              <div class="item-header" style="color:gray">https://iextras.org/onlinegame/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-OnlineGames" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Live Themes ----------------------------------------------------------->
                  <li id="loadingLiveThemes" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/showlivethemes/showlivethemes.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Show Live Themes
                              <div class="item-header" style="color:gray">https://repo-showlivethemes.ela-themes.com/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-LiveThemes" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Zebra ----------------------------------------------------------->
                  <li id="loadingZebra" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Zebra/Zebra.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Zebra
                              <div class="item-header" style="color:gray">https://iextras.org/zebra/repo/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Zebra" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Altlist  ----------------------------------------------------------->
                  <li id="loadingAltlist" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Altlist/Altlist.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Altlist 
                              <div class="item-header" style="color:gray">https://repo.silzee.com/altlist/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Altlist" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Troll Apps   ----------------------------------------------------------->
                  <li id="loadingTrollApps" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/TrollApps/TrollApps.jpg" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Troll Apps  
                              <div class="item-header" style="color:gray">https://repo.silzee.com/trollapp/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-TrollApps" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Modmyiphone    ----------------------------------------------------------->
                  <li id="loadingModmyiphone" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Modmyiphone/Modmyiphone.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Modmyiphone    
                              <div class="item-header" style="color:gray">https://repo.silzee.com/dev-modmyiphone/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Modmyiphone" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Dynamic Wallpaper  ----------------------------------------------------------->
                  <li id="loadingDynamicWallpaper" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/DynamicWP/dynamic_wp.webp" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Dynamic Wallpaper    
                              <div class="item-header" style="color:gray">https://repo.metawu.com/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-DynamicWallpaper" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Misaka   ----------------------------------------------------------->
                  <li id="loadingMisaka" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/Misaka/misaka.jpeg" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Misaka    
                              <div class="item-header" style="color:gray">https://repo.silzee.com/misaka/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Misaka" style="margin-top: -1% !important"></p>
                  </li>
                  <!---------------------------------------------------- Theme Creator   ----------------------------------------------------------->
                  <li id="loadingThemeCreator" style="display: none;">
                     <a href="//" class="item-content"  style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media"><img src="img/Sources/ThemeCreator/theme_creator.png" style="width:40px;border-radius:10px;"/></div>
                        <div class="item-inner">
                           <div class="item-title" style="font-weight:600">
                              Theme Creator    
                              <div class="item-header" style="color:gray">https://repo.kecilo.com/</div>
                           </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-ThemeCreator" style="margin-top: -1% !important"></p>
                  </li>
                  
                  <!---------------------------------------------------- Themes   ----------------------------------------------------------->
                  <li id="loadingThemes" style="display: none;">
                     <a href="//" class="item-content" style="margin-left: -1% !important; color:black !important;">
                        <div class="item-media">
                              <img src="img/Sources/Themes/Theme_main_icon.png" style="width:40px;border-radius:10px;" />
                        </div>
                        <div class="item-inner">
                              <div class="item-title" style="font-weight:600">
                                 Themes
                                 <div class="item-header" style="color:gray">https://repo.kecilo.com/themes</div>
                              </div>
                        </div>
                     </a>
                     <p id="demo-determinate-container-Themes" style="margin-top: -1% !important"></p>
                  </li>

               </ul>
            </div>
            <div class="list media-list">
               <ul>
                  <!-- ========================================= -->
                  <!-- ========== sparkle theme repo =========== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenSparkle" data-source="sparkletheme.ela-themes.com/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconSparkle" @click=${deleteSparkle}>minus_circle_fill</i><img src="img/Sources/sparkle_themes/sparkle_theme.jpg" width="40" style="border-radius:10px" /> </div>
                        <a href="/sparkle_theme/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Sparkle Themes
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://sparkletheme.ela-themes.com/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteSparkle}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============== Metawu =================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenMetawu" data-source="wallrepo.metawu.com/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconMetawu" @click=${deleteMetawu}>minus_circle_fill</i><img src="img/Sources/Metaw/metaw.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Metawu/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Metawu
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://wallrepo.metawu.com/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteSparkle}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============== Cydia =================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenCydia" data-source="repo.iextras/cydia" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconCydia" @click=${deleteCydia}>minus_circle_fill</i><img src="img/Sources/cydia/cydiaIcon.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Cydia/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Cydia
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.iextras/cydia</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteCydia}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============== Cydia2 =================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenCydia2" data-source="cydia2.com/installer/repo" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconCydia2" @click=${deleteCydia2}>minus_circle_fill</i><img src="img/cydiacolorimg.webp" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Cydia2/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Cydia2
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://cydia2.com/installer/repo</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteCydia}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =============== Cydia Black =================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenCydiaBlackEdition" data-source="cydia2.com/blackedition/repo" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconCydiaBlackEdition" @click=${deleteCydiaBlackEdition}>minus_circle_fill</i><img src="img/Sources/cydia/cydiaBlack_icon.webp" width="40" /> </div>
                        <a href="/CydiaBlack/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Cydia Black Edition
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://cydia2.com/blackedition/repo</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteCydiaBlackEdition}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =============== Ela ===================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenEla" data-source="getrepo.ela-themes.com/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconEla" @click=${deleteEla}>minus_circle_fill</i><img src="img/Sources/Ela/ela.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Ela/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Ela theme
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://getrepo.ela-themes.com/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteEla}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =============== Flemino ================= -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenFlemino" data-source="inifty/repo/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconFlemino" @click=${deleteFlemino}>minus_circle_fill</i><img src="img/Sources/flemino/flemino.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Flemino/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Flemino
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://flemino.com/os/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteFlemino}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =========== ios Launches ================ -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenLaunches" data-source="dream-themes.com/lunches/repos/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconLaunches" @click=${deleteLaunches}>minus_circle_fill</i><img src="img/Sources/ios_launches/ios_launches.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/iosLaunches/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">iOS Launches
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://dream-themes.com/lunches/repos/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteLaunches}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============ depth wallpapers =========== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenDepthwallpapers" data-source="iextras.org/depthwall/repo/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconDepthwallpapers" @click=${deleteDepthWallpapers}>minus_circle_fill</i><img src="img/Sources/Depth/DepthWallpapers.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/DepthWall/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Depth Wallpapers
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/depthwall/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteDepthWallpapers}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =============== inifty ================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenInifty" data-source="iextras.org/inifty-theme/repo/" style="display: none;">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconInifty" @click=${deleteInifty}>minus_circle_fill</i><img src="img/Sources/inifty/inifty.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/inifty/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Inifty
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/inifty-theme/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteInifty}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ===============Emulator================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenEmulator" data-source="iextras.org/emulator/repo/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconEmulator" @click=${deleteEmulator}>minus_circle_fill</i><img src="img/Sources/Emulator/Emulator.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Emulator/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Emulator
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/emulator/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteEmulator}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =================Tools=================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenTools" data-source="iextras.org/tools/repo/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconTools" @click=${deleteTools}>minus_circle_fill</i><img src="img/Sources/Tools/Tools.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Tools/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Tools
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/tools/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteTools}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ===============Apple Hub================= -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenAppleHub" data-source="iextras.org/Apple-hub/repo/" style="display:none" >
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconAppleHub" @click=${deleteAppleHub}>minus_circle_fill</i><img src="img/Sources/AppleHub/Apple-hub.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/apple-hub/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Apple Hub
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/Apple-hub/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteAppleHub}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =================KFD===================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenKFD" data-source="silzee.com/kfd/repo/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconKFD" @click=${deleteKFD}>minus_circle_fill</i><img src="img/Sources/KFD/KFD.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/KFD/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">KFD
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://silzee.com/kfd/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteKFD}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============ 3rd party apps ============= -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hidden3rdPartyApps" data-source="iextras.org/thirdparty/repo/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="redicon3rdPartyApps" @click=${deleteThirdPartyApps}>minus_circle_fill</i><img src="img/Sources/3rd-party-apps/3rdPartyApps.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/3rdParty/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Third Party Apps
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/thirdparty/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteThirdPartyApps}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============= Online games ============== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenOnlineGames" data-source="iextras.org/onlinegame/repo/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconOnlineGames" @click=${deleteOnlineGames}>minus_circle_fill</i><img src="img/Sources/onlineGames/onlineGames.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/OnlineGames/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Online Games
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/onlinegame/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteOnlineGames}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =========== Showlive themes ============= -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenLiveThemes" data-source="repo-showlivethemes.ela-themes.com/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconLiveThemes" @click=${deleteLiveThemes}>minus_circle_fill</i><img src="img/Sources/showlivethemes/showlivethemes.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/ShowLiveThemes/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Show Live Themes
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo-showlivethemes.ela-themes.com/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteLiveThemes}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============== Zebra ==================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenZebra" data-source="iextras.org/zebra/repo/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconZebra" @click=${deleteZebra}>minus_circle_fill</i><img src="img/Sources/Zebra/Zebra.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Zebra/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Zebra
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://iextras.org/zebra/repo/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteZebra}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =============== Altlist ================= -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenAltlist" data-source="repo.silzee.com/altlist/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconAltlist" @click=${deleteAltlist}>minus_circle_fill</i><img src="img/Sources/Altlist/Altlist.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Altlist/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Altlist
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.silzee.com/altlist/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteAltlist}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============== Troll Apps =============== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenTrollApps" data-source="repo.silzee.com/trollapp/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconTrollApps" @click=${deleteTrollApps}>minus_circle_fill</i><img src="img/Sources/TrollApps/TrollApps.jpg" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Trollapps/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Troll Apps
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.silzee.com/trollapp/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteTrollApps}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- =========== Modemyiphone ================ -->
                  <!-- ========================================= --> 
                  <li class="swipeout hidelist redicon" id="hiddenModmyiphone" data-source="repo.silzee.com/dev-modmyiphone/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconModmyiphone" @click=${deleteModmyiphone}>minus_circle_fill</i><img src="img/Sources/Modmyiphone/Modmyiphone.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Modmyiphone/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Modmyiphone
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.silzee.com/dev-modmyiphone/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteModmyiphone}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ========= Dynamic wallpapers ============ -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenDynamicWallpaper" data-source="repo.metawu.com/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconDynamicWallpaper" @click=${deleteDynamicWallpaper}>minus_circle_fill</i><img src="img/Sources/DynamicWP/dynamic_wp.webp" width="40" style="border-radius:10px;" /> </div>
                        <a href="/DynamicWp/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Dynamic Wallpapers
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.metawu.com/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteDynamicWallpaper}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============== Misaka =================== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenMisaka" data-source="repo.silzee.com/misaka/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconMisaka" @click=${deleteMisaka}>minus_circle_fill</i><img src="img/Sources/Misaka/misaka.jpeg" width="40" style="border-radius:10px;" /> </div>
                        <a href="/Misaka/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Misaka
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.silzee.com/misaka/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteMisaka}>Remove</a>
                     </div>
                  </li>
                  <!-- ========================================= -->
                  <!-- ============ Theme Creator ============== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenThemeCreator" data-source="repo.kecilo.com/" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media"><i class="icon f7-icons color-red" id="rediconThemeCreator" @click=${deleteThemeCreator}>minus_circle_fill</i><img src="img/Sources/ThemeCreator/theme_creator.png" width="40" style="border-radius:10px;" /> </div>
                        <a href="/ThemeCreator/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Theme Creator
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.kecilo.com/</div>
                     </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteThemeCreator}>Remove</a>
                     </div>
                  </li>

                  <!-- ========================================= -->
                  <!-- ============ Themes ============== -->
                  <!-- ========================================= -->
                  <li class="swipeout hidelist redicon" id="hiddenThemes" data-source="repo.kecilo.com/themes" style="display:none">
                     <div class="item-link item-content">
                        <div class="item-media">
                           <i class="icon f7-icons color-red" id="rediconThemes" @click=${deleteThemes}>minus_circle_fill</i>
                           <img src="img/Sources/Themes/Theme_main_icon.png" width="40" style="border-radius:10px;" />
                        </div>
                        <a href="/Themes/" class="item-inner item-link item-content">
                           <div class="item-title-row">
                              <div class="item-title">Themes
                              </div>
                           </div>
                           <div class="item-subtitle smallFont">https://repo.kecilo.com/themes</div>
                           </div>
                     <div class="item-after">
                     <i class="f7-icons icon-after">chevron_right</i>
                     </div>
                     </a>
                     <div class="swipeout-actions-right">
                        <a class="color-green" id="reloadButton" @click=${reloadPage}>Refresh</a>
                        <a class="swipeout-delete" @click=${deleteThemes}>Remove</a>
                     </div>
                  </li>

               </ul>
            </div>
         </div>
      </div>
      <div class="page-content" id="landscape"
         style="position:absolute !important; width:80% !important;height:80% !important;top:10% !important;left:10%!important;">
         <p style="text-align: center; margin-top: 12%;">
         <div class="item-media">
            <img src="img/app/rotate-sileo.gif" style=" width:200px;" />
         </div>
         </p>
      </div>
   </div>
</template>
<style>
   .item-title-row:before {
   display: none !important;
   }
   #load {
   display: block;
   }
   /* Return to cydia button styling */
   #addCydiaBtn {
   background-color: black;
   border-color: white !important;
   color: white;
   font-size: 20px;
   position: fixed;
   bottom: 0;
   left: 50%;
   transform: translateX(-50%);
   margin-bottom: 25px;
   }
   .demo-swiper .swiper-slide {
   font-size: 25px;
   font-weight: 300;
   display: flex;
   justify-content: center;
   align-items: center;
   background: #fff;
   color: #000;
   }
   .demo-swiper .swiper-slide {
   box-sizing: border-box;
   border: 1px solid #ddd;
   background: #fff;
   }
   .demo-swiper {
   margin: 0px 0 35px;
   font-size: 18px;
   height: 120px;
   }
   .demo-swiper.demo-swiper-auto .swiper-slide {
   width: 100%;
   }
   .demo-swiper.demo-swiper-auto .swiper-slide:nth-child(2n) {
   width: 100%;
   }
   .demo-swiper.demo-swiper-auto .swiper-slide:nth-child(3n) {
   width: 100%;
   }
   .dialog-button { color: #049b99 !important; }
</style>
<script>
   export default (props, { $f7, $el, $onMounted, $onBeforeUnmount }) => {
   let determinateLoading = false;
   let infiniteLoading = false;
   
   const setInlineProgressSparkle = (value) => {
     $f7.progressbar.set('#demo-inline-progressbar-Sparkle', value);
   };
   
   const showDeterminate = (inline) => {
     if (determinateLoading) return;
     determinateLoading = true;
     let progressBarEl;
     if (inline) {
       progressBarEl = $f7.progressbar.show('#demo-determinate-container-Sparkle', 0);
     } else {
       progressBarEl = $f7.progressbar.show(0);
     }
     let progress = 0;
   
     function simulateLoading() {
       setTimeout(function () {
         const progressBefore = progress;
         progress += Math.random() * 20;
         $f7.progressbar.set(progressBarEl, progress);
   
         if (progress < 100) {
            document.getElementById('loadingsparkle').style.display = 'block';
           simulateLoading(); // keep "loading"
         } else {
           determinateLoading = false;
         $f7.progressbar.hide(progressBarEl); // hide progress bar
         document.getElementById('loadingsparkle').style.display = 'none';
           document.getElementById('hiddenSparkle').style.display = 'block';
           document.getElementById('rediconSparkle').style.display = 'none';
         }
       }, Math.random() * 200 + 200);
     }
     simulateLoading();
   };
   
   // ====================================================================================================
   
   let determinateLoadingMetawu = false;
   
   const showDeterminateForMetawu = (inline) => {
   if (determinateLoadingMetawu) return;
   determinateLoadingMetawu = true;
   let progressBarEl;
   
   if (inline) {
    progressBarEl = $f7.progressbar.show('#demo-determinate-container-Metawu', 0);
   } else {
    progressBarEl = $f7.progressbar.show(0);
   }
   
   let progress = 0;
   
   function simulateLoadingMetawu() {
    setTimeout(function () {
      const progressBefore = progress;
      progress += Math.random() * 20;
      $f7.progressbar.set(progressBarEl, progress);
   
      if (progress < 100) {
        document.getElementById('loadingMetawu').style.display = 'block';
        simulateLoadingMetawu(); // continue loading
      } else {
        determinateLoadingMetawu = false;
        $f7.progressbar.hide(progressBarEl); // hide progress bar
        document.getElementById('loadingMetawu').style.display = 'none';
        document.getElementById('hiddenMetawu').style.display = 'block';
        document.getElementById('rediconMetawu').style.display = 'none';
      }
    }, Math.random() * 200 + 200);
   }
   
   simulateLoadingMetawu();
   };
   
   
   // New function to show progress bar for Cydia URL
   const showDeterminateForCydia = (inline) => {
    let determinateLoadingCydia = false;
    if (determinateLoadingCydia) return;
    determinateLoadingCydia = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Cydia', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingCydia() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingCydia').style.display = 'block';
                simulateLoadingCydia(); // Continue loading
            } else {
                determinateLoadingCydia = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingCydia').style.display = 'none';
                document.getElementById('hiddenCydia').style.display = 'block';
                document.getElementById('rediconCydia').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingCydia();
   };
   
   
   // New function to show progress bar for Cydia2 URL
   
   const showDeterminateForCydia2 = (inline) => {
    let determinateLoadingCydia2 = false;
    if (determinateLoadingCydia2) return;
    determinateLoadingCydia2 = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Cydia2', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingCydia2() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingCydia2').style.display = 'block';
                simulateLoadingCydia2(); // Continue loading
            } else {
                determinateLoadingCydia = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingCydia2').style.display = 'none';
                document.getElementById('hiddenCydia2').style.display = 'block';
                document.getElementById('rediconCydia2').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingCydia2();
   };
   
   // New function to show progress bar for Cydia Black Edition URL
   
   const showDeterminateForCydiaBlackEdition = (inline) => {
    let determinateLoadingCydiaBlackEdition = false;
    if (determinateLoadingCydiaBlackEdition) return;
    determinateLoadingCydiaBlackEdition = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-CydiaBlackEdition', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingCydiaBlackEdition() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingCydiaBlackEdition').style.display = 'block';
                simulateLoadingCydiaBlackEdition(); // Continue loading
            } else {
                determinateLoadingCydiaBlackEdition = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingCydiaBlackEdition').style.display = 'none';
                document.getElementById('hiddenCydiaBlackEdition').style.display = 'block';
                document.getElementById('rediconCydiaBlackEdition').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingCydiaBlackEdition();
   };
   
   
   
   // =============================== Ela =============================================
   
   const showDeterminateForEla = (inline) => {
    let determinateLoadingEla = false;
    if (determinateLoadingEla) return;
    determinateLoadingEla = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Ela', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingEla() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingEla').style.display = 'block';
                simulateLoadingEla(); // Continue loading
            } else {
                determinateLoadingEla = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingEla').style.display = 'none';
                document.getElementById('hiddenEla').style.display = 'block';
                document.getElementById('rediconEla').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingEla();
   };
   
   
   
   
   // New function to show progress bar for Flemino URL
   const showDeterminateForFlemino = (inline) => {
    let determinateLoadingFlemino = false;
    if (determinateLoadingFlemino) return;
    determinateLoadingFlemino = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Flemino', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingFlemino() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingFlemino').style.display = 'block';
                simulateLoadingFlemino(); // Continue loading
            } else {
                determinateLoadingFlemino = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingFlemino').style.display = 'none';
                document.getElementById('hiddenFlemino').style.display = 'block';
                document.getElementById('rediconFlemino').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingFlemino();
   };
   
   
   
   // New function to show progress bar for iosLaunches URL
   const showDeterminateForIosLaunches = (inline) => {
    let determinateLoadingIosLaunches = false;
    if (determinateLoadingIosLaunches) return;
    determinateLoadingIosLaunches = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-IosLaunches', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingIosLaunches() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingIosLaunches').style.display = 'block';
                simulateLoadingIosLaunches(); // Continue loading
            } else {
                determinateLoadingIosLaunches = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingIosLaunches').style.display = 'none';
                document.getElementById('hiddenLaunches').style.display = 'block';
                document.getElementById('rediconLaunches').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingIosLaunches();
   };
   
   
   // New function to show progress bar for depthWallpapers URL
   const showDeterminateForDepthWallpapers = (inline) => {
    let determinateLoadingDepthWallpapers = false;
    if (determinateLoadingDepthWallpapers) return;
    determinateLoadingDepthWallpapers = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-DepthWallpapers', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingDepthWallpapers() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingDepthWallpapers').style.display = 'block';
                simulateLoadingDepthWallpapers(); // Continue loading
            } else {
                determinateLoadingDepthWallpapers = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingDepthWallpapers').style.display = 'none';
                document.getElementById('hiddenDepthwallpapers').style.display = 'block';
                document.getElementById('rediconDepthwallpapers').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingDepthWallpapers();
   };
   
   
   
   // New function to show progress bar for infinity URL
   const showDeterminateForInfinity = (inline) => {
    let determinateLoadingInfinity = false;
    if (determinateLoadingInfinity) return;
    determinateLoadingInfinity = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Infinity', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingInfinity() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingInfinity').style.display = 'block';
                simulateLoadingInfinity(); // Continue loading
            } else {
                determinateLoadingInfinity = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingInfinity').style.display = 'none';
                document.getElementById('hiddenInifty').style.display = 'block';
                document.getElementById('rediconInifty').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingInfinity();
   };
   
   // New function to show progress bar for emulator URL
   const showDeterminateForEmulator = (inline) => {
    let determinateLoadingEmulator = false;
    if (determinateLoadingEmulator) return;
    determinateLoadingEmulator = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Emulator', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingEmulator() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingEmulator').style.display = 'block';
                simulateLoadingEmulator(); // Continue loading
            } else {
                determinateLoadingEmulator = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingEmulator').style.display = 'none';
                document.getElementById('hiddenEmulator').style.display = 'block';
                document.getElementById('rediconEmulator').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingEmulator();
   };
   
   
   // New function to show progress bar for tools URL
   const showDeterminateForTools = (inline) => {
    let determinateLoadingTools = false;
    if (determinateLoadingTools) return;
    determinateLoadingTools = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Tools', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingTools() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingTools').style.display = 'block';
                simulateLoadingTools(); // Continue loading
            } else {
                determinateLoadingTools = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingTools').style.display = 'none';
                document.getElementById('hiddenTools').style.display = 'block';
                document.getElementById('rediconTools').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingTools();
   };
   
   
   // New function to show progress bar for AppleHub URL
   const showDeterminateForAppleHub = (inline) => {
    let determinateLoadingAppleHub = false;
    if (determinateLoadingAppleHub) return;
    determinateLoadingAppleHub = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-AppleHub', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingAppleHub() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingAppleHub').style.display = 'block';
                simulateLoadingAppleHub(); // Continue loading
            } else {
                determinateLoadingAppleHub = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingAppleHub').style.display = 'none';
                document.getElementById('hiddenAppleHub').style.display = 'block';
                document.getElementById('rediconAppleHub').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingAppleHub();
   };
   
   
   
   // New function to show progress bar for Kfd URL
   const showDeterminateForKfd = (inline) => {
    let determinateLoadingKfd = false;
    if (determinateLoadingKfd) return;
    determinateLoadingKfd = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Kfd', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingKfd() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingKfd').style.display = 'block';
                simulateLoadingKfd(); // Continue loading
            } else {
                determinateLoadingKfd = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingKfd').style.display = 'none';
                document.getElementById('hiddenKFD').style.display = 'block';
                document.getElementById('rediconKFD').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingKfd();
   };
   
   // New function to show progress bar for 3rd Party Apps URL
   const showDeterminateFor3rdPartyApps = (inline) => {
    let determinateLoading3rdPartyApps = false;
    if (determinateLoading3rdPartyApps) return;
    determinateLoading3rdPartyApps = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-3rdPartyApps', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoading3rdPartyApps() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loading3rdPartyApps').style.display = 'block';
                simulateLoading3rdPartyApps(); // Continue loading
            } else {
                determinateLoading3rdPartyApps = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loading3rdPartyApps').style.display = 'none';
                document.getElementById('hidden3rdPartyApps').style.display = 'block';
                document.getElementById('redicon3rdPartyApps').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoading3rdPartyApps();
   };
   
   // New function to show progress bar for Online Games URL
   const showDeterminateForOnlineGames = (inline) => {
    let determinateLoadingOnlineGames = false;
    if (determinateLoadingOnlineGames) return;
    determinateLoadingOnlineGames = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-OnlineGames', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingOnlineGames() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingOnlineGames').style.display = 'block';
                simulateLoadingOnlineGames(); // Continue loading
            } else {
                determinateLoadingOnlineGames = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingOnlineGames').style.display = 'none';
                document.getElementById('hiddenOnlineGames').style.display = 'block';
                document.getElementById('rediconOnlineGames').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingOnlineGames();
   };
   
   
   // New function to show progress bar for Live Themes URL
   const showDeterminateForLiveThemes = (inline) => {
    let determinateLoadingLiveThemes = false;
    if (determinateLoadingLiveThemes) return;
    determinateLoadingLiveThemes = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-LiveThemes', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingLiveThemes() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingLiveThemes').style.display = 'block';
                simulateLoadingLiveThemes(); // Continue loading
            } else {
                determinateLoadingLiveThemes = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingLiveThemes').style.display = 'none';
                document.getElementById('hiddenLiveThemes').style.display = 'block';
                document.getElementById('rediconLiveThemes').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingLiveThemes();
   };
   
   
   // New function to show progress bar for Zebra URL
   const showDeterminateForZebra = (inline) => {
    let determinateLoadingZebra = false;
    if (determinateLoadingZebra) return;
    determinateLoadingZebra = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Zebra', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingZebra() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingZebra').style.display = 'block';
                simulateLoadingZebra(); // Continue loading
            } else {
                determinateLoadingZebra = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingZebra').style.display = 'none';
                document.getElementById('hiddenZebra').style.display = 'block';
                document.getElementById('rediconZebra').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingZebra();
   };
   
   
   // New function to show progress bar for Altlist URL
   const showDeterminateForAltlist = (inline) => {
    let determinateLoadingAltlist = false;
    if (determinateLoadingAltlist) return;
    determinateLoadingAltlist = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Altlist', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingAltlist() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingAltlist').style.display = 'block';
                simulateLoadingAltlist(); // Continue loading
            } else {
                determinateLoadingAltlist = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingAltlist').style.display = 'none';
                document.getElementById('hiddenAltlist').style.display = 'block';
                document.getElementById('rediconAltlist').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingAltlist();
   };
   
   // New function to show progress bar for TrollApps URL
   const showDeterminateForTrollApps = (inline) => {
    let determinateLoadingTrollApps = false;
    if (determinateLoadingTrollApps) return;
    determinateLoadingTrollApps = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-TrollApps', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingTrollApps() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingTrollApps').style.display = 'block';
                simulateLoadingTrollApps(); // Continue loading
            } else {
                determinateLoadingTrollApps = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingTrollApps').style.display = 'none';
                document.getElementById('hiddenTrollApps').style.display = 'block';
                document.getElementById('rediconTrollApps').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingTrollApps();
   };
   
   
   // New function to show progress bar for Modmyiphone URL
   const showDeterminateForModmyiphone = (inline) => {
    let determinateLoadingModmyiphone = false;
    if (determinateLoadingModmyiphone) return;
    determinateLoadingModmyiphone = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Modmyiphone', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingModmyiphone() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingModmyiphone').style.display = 'block';
                simulateLoadingModmyiphone(); // Continue loading
            } else {
                determinateLoadingModmyiphone = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingModmyiphone').style.display = 'none';
                document.getElementById('hiddenModmyiphone').style.display = 'block';
                document.getElementById('rediconModmyiphone').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingModmyiphone();
   };
   
   
   // New function to show progress bar for DynamicWallpaper URL
   const showDeterminateForDynamicWallpaper = (inline) => {
    let determinateLoadingDynamicWallpaper = false;
    if (determinateLoadingDynamicWallpaper) return;
    determinateLoadingDynamicWallpaper = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-DynamicWallpaper', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingDynamicWallpaper() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingDynamicWallpaper').style.display = 'block';
                simulateLoadingDynamicWallpaper(); // Continue loading
            } else {
                determinateLoadingDynamicWallpaper = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingDynamicWallpaper').style.display = 'none';
                document.getElementById('hiddenDynamicWallpaper').style.display = 'block';
                document.getElementById('rediconDynamicWallpaper').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingDynamicWallpaper();
   };
   
   
   // New function to show progress bar for Misaka URL
   const showDeterminateForMisaka = (inline) => {
    let determinateLoadingMisaka = false;
    if (determinateLoadingMisaka) return;
    determinateLoadingMisaka = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Misaka', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingMisaka() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingMisaka').style.display = 'block';
                simulateLoadingMisaka(); // Continue loading
            } else {
                determinateLoadingMisaka = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingMisaka').style.display = 'none';
                document.getElementById('hiddenMisaka').style.display = 'block';
                document.getElementById('rediconMisaka').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingMisaka();
   };
   
   
   // New function to show progress bar for ThemeCreator URL
   const showDeterminateForThemeCreator = (inline) => {
    let determinateLoadingThemeCreator = false;
    if (determinateLoadingThemeCreator) return;
    determinateLoadingThemeCreator = true;
   
    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-ThemeCreator', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }
   
    let progress = 0;
   
    function simulateLoadingThemeCreator() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);
   
            if (progress < 100) {
                document.getElementById('loadingThemeCreator').style.display = 'block';
                simulateLoadingThemeCreator(); // Continue loading
            } else {
                determinateLoadingThemeCreator = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingThemeCreator').style.display = 'none';
                document.getElementById('hiddenThemeCreator').style.display = 'block';
                document.getElementById('rediconThemeCreator').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }
   
    simulateLoadingThemeCreator();
   };

   // New function to show progress bar for Themes URL
const showDeterminateForThemes = (inline) => {
    let determinateLoadingThemes = false;
    if (determinateLoadingThemes) return;
    determinateLoadingThemes = true;

    let progressBarEl;
    if (inline) {
        progressBarEl = $f7.progressbar.show('#demo-determinate-container-Themes', 0);
    } else {
        progressBarEl = $f7.progressbar.show(0);
    }

    let progress = 0;

    function simulateLoadingThemes() {
        setTimeout(function () {
            progress += Math.random() * 20;
            $f7.progressbar.set(progressBarEl, progress);

            if (progress < 100) {
                document.getElementById('loadingThemes').style.display = 'block';
                simulateLoadingThemes(); // Continue loading
            } else {
                determinateLoadingThemes = false;
                $f7.progressbar.hide(progressBarEl); // Hide progress bar
                document.getElementById('loadingThemes').style.display = 'none';
                document.getElementById('hiddenThemes').style.display = 'block';
                document.getElementById('rediconThemes').style.display = 'none';
            }
        }, Math.random() * 200 + 200);
    }

    simulateLoadingThemes();
};

   
   
   // =======================================================================================================================================
   // ======================================= if URL is not equal showing error msg gunctions ===============================================
   // =======================================================================================================================================
   
   
         // inputValue !== URL (Error message)
         const openCustomDialogError = () => {
            $f7.dialog.create({
               title: 'Error',
               text: 'Invalid URL. Please enter a valid Sileo URL.',
               buttons: [{
                  text: 'OK',
                  onClick: function () {
                     getid(this.id);
                  }
               }]
            }).open();
         };
   
        
   
      
   
   
   
   
   
   
   
   
   
   
   // =======================================================================================================================================
   // ========================================== show red icons when click on edit button ===================================================
   // =======================================================================================================================================
   
   
         const openShowHideEdit = () => {
            console.log("Click on Edit Btn");
            document.getElementById('hideshowEdit').style.display = "none";
            // document.getElementById('hideshowRefresh').style.display = "none";
   
   
            document.getElementById('hideshowDone').style.display = "block";
            document.getElementById('hideshowAdd').style.display = "block";
   
            // Show red icons when click on edit button
            document.getElementById('rediconSparkle').style.display = "block";
            document.getElementById('rediconMetawu').style.display = "block";
            document.getElementById('rediconCydia').style.display = "block";
            document.getElementById('rediconCydia2').style.display = "block";
            document.getElementById('rediconEla').style.display = "block";
            document.getElementById('rediconFlemino').style.display = "block";
            document.getElementById('rediconLaunches').style.display = "block";
            document.getElementById('rediconDepthwallpapers').style.display = "block";
            document.getElementById('rediconInifty').style.display = "block";
            document.getElementById('rediconEmulator').style.display = "block";
            document.getElementById('rediconTools').style.display = "block";
            document.getElementById('rediconAppleHub').style.display = "block";
            document.getElementById('rediconKFD').style.display = "block";
            document.getElementById('redicon3rdPartyApps').style.display = "block";
            document.getElementById('rediconOnlineGames').style.display = "block";
            document.getElementById('rediconLiveThemes').style.display = "block";
            document.getElementById('rediconZebra').style.display = "block";
            document.getElementById('rediconAltlist').style.display = "block";
            document.getElementById('rediconTrollApps').style.display = "block";
            document.getElementById('rediconModmyiphone').style.display = "block";
            document.getElementById('rediconDynamicWallpaper').style.display = "block";
            document.getElementById('rediconMisaka').style.display = "block";
            document.getElementById('rediconThemeCreator').style.display = "block";
            document.getElementById('rediconCydiaBlackEdition').style.display = "block";
            document.getElementById('rediconThemes').style.display = "block";
         }
   
   // *******************************************************************************************************************************************
   // *******************************************************************************************************************************************
   // *******************************************************************************************************************************************
   
   
   
   
   // ===========================================================================================================================================
   // ============================================ Hide red icons when click on done button =====================================================
   // ===========================================================================================================================================
   
   
   
         const ShowHideDone = () => {
            console.log("Click on Done Btn");
            document.getElementById('hideshowEdit').style.display = "block";
            document.getElementById('hideshowAdd').style.display = "block";
   
   
            document.getElementById('hideshowDone').style.display = "none";
            // document.getElementById('hideshowAdd').style.display = "none";
   
            // hide red icons when click on done button
            document.getElementById('rediconSparkle').style.display = "none";
            document.getElementById('rediconMetawu').style.display = "none";
            document.getElementById('rediconCydia').style.display = "none";
            document.getElementById('rediconCydia2').style.display = "none";
            document.getElementById('rediconEla').style.display = "none";
            document.getElementById('rediconFlemino').style.display = "none";
            document.getElementById('rediconLaunches').style.display = "none";
            document.getElementById('rediconDepthwallpapers').style.display = "none";
            document.getElementById('rediconInifty').style.display = "none";
            document.getElementById('rediconEmulator').style.display = "none";
            document.getElementById('rediconTools').style.display = "none";
            document.getElementById('rediconAppleHub').style.display = "none";
            document.getElementById('rediconKFD').style.display = "none";
            document.getElementById('redicon3rdPartyApps').style.display = "none";
            document.getElementById('rediconOnlineGames').style.display = "none";
            document.getElementById('rediconLiveThemes').style.display = "none";
            document.getElementById('rediconZebra').style.display = "none";
            document.getElementById('rediconAltlist').style.display = "none";
            document.getElementById('rediconTrollApps').style.display = "none";
            document.getElementById('rediconModmyiphone').style.display = "none";
            document.getElementById('rediconDynamicWallpaper').style.display = "none";
            document.getElementById('rediconMisaka').style.display = "none";
            document.getElementById('rediconThemeCreator').style.display = "none";
            document.getElementById('rediconCydiaBlackEdition').style.display = "none";
            document.getElementById('rediconThemes').style.display = "none";
         }
   
   
         document.addEventListener("DOMContentLoaded", function () {
            const shouldShowHiddenItem = checkShouldShowHiddenItem();
   
            if (shouldShowHiddenItem) {
               document.getElementById('hiddenSparkle').style.display = "block";
            }
         });
   
         function checkShouldShowHiddenItem() {
            // Implement the logic for shouldShowHiddenItem
            return shouldShowHiddenItem;
         }
   
         function showHiddenItemIfNeeded() {
            if (checkShouldShowHiddenItem()) {
               document.getElementById('hiddenSparkle').style.display = "block";
            }
         }
   
         document.addEventListener('DOMContentLoaded', function () {
            showHiddenItemIfNeeded();
         });
   
   // *******************************************************************************************************************************************
   // *******************************************************************************************************************************************
   // *******************************************************************************************************************************************
   
   
   
   
   
   // ===========================================================================================================================================
   // ===================================== check if entered URL is equal to repo URL & send that added URL to local storage ====================
   // ===========================================================================================================================================
   
   
   const sources = [
    { url1: 'https://sparkletheme.ela-themes.com/', listItemId: 'hiddenSparkle', iconId: 'rediconSparkle' },
    { url2: 'https://wallrepo.metawu.com/', listItemId: 'hiddenMetawu', iconId: 'rediconMetawu' },
    { url3: 'https://repo.iextras/cydia', listItemId: 'hiddenCydia', iconId: 'rediconCydia' },
    { url4: 'https://getrepo.ela-themes.com/', listItemId: 'hiddenEla', iconId: 'rediconEla' },
    { url5: 'https://flemino.com/os/repo/', listItemId: 'hiddenFlemino', iconId: 'rediconFlemino' },
    { url6: 'https://dream-themes.com/lunches/repos/', listItemId: 'hiddenLaunches', iconId: 'rediconLaunches' },
    { url7: 'https://iextras.org/depthwall/repo/', listItemId: 'hiddenDepthwallpapers', iconId: 'rediconDepthwallpapers' },
    { url8: 'https://iextras.org/inifty-theme/repo/', listItemId: 'hiddenInifty', iconId: 'rediconInifty' },
    { url9: 'https://iextras.org/emulator/repo/', listItemId: 'hiddenEmulator', iconId: 'rediconEmulator' },
    { url10: 'https://iextras.org/tools/repo/', listItemId: 'hiddenTools', iconId: 'rediconTools' },
    { url11: 'https://iextras.org/Apple-hub/repo/', listItemId: 'hiddenAppleHub', iconId: 'rediconAppleHub' },
    { url12: 'https://silzee.com/kfd/repo/', listItemId: 'hiddenKFD', iconId: 'rediconKFD' },
    { url13: 'https://iextras.org/thirdparty/repo/', listItemId: 'hidden3rdPartyApps', iconId: 'redicon3rdPartyApps' },
    { url14: 'https://iextras.org/onlinegame/repo/', listItemId: 'hiddenOnlineGames', iconId: 'rediconOnlineGames' },
    { url15: 'https://repo-showlivethemes.ela-themes.com/', listItemId: 'hiddenLiveThemes', iconId: 'rediconLiveThemes' },
    { url16: 'https://iextras.org/zebra/repo/', listItemId: 'hiddenZebra', iconId: 'rediconZebra' },
    { url17: 'https://repo.silzee.com/altlist/', listItemId: 'hiddenAltlist', iconId: 'rediconAltlist' },
    { url18: 'https://repo.silzee.com/trollapp/', listItemId: 'hiddenTrollApps', iconId: 'rediconTrollApps' },
    { url19: 'https://repo.silzee.com/dev-modmyiphone/', listItemId: 'hiddenModmyiphone', iconId: 'rediconModmyiphone' },
    { url20: 'https://repo.metawu.com/', listItemId: 'hiddenDynamicWallpaper', iconId: 'rediconDynamicWallpaper' },
    { url21: 'https://repo.silzee.com/misaka/', listItemId: 'hiddenMisaka', iconId: 'rediconMisaka' },
    { url22: 'https://repo.kecilo.com/', listItemId: 'hiddenThemeCreator', iconId: 'rediconThemeCreator' },
    { url23: 'https://cydia2.com/installer/repo', listItemId: 'hiddenCydia2', iconId: 'rediconCydia2' },
    { url24: 'https://cydia2.com/blackedition/repo', listItemId: 'hiddenCydiaBlackEdition', iconId: 'rediconCydiaBlackEdition' },
    { url25: 'https://repo.kecilo.com/themes', listItemId: 'hiddenThemes', iconId: 'rediconThemes' },
   ];
   
   // Add Source function
   const AddSource = () => {
    let dialogContent = '<div class="dialog-input-field item-input" style="margin-bottom:5%;">' +
        '<div class="item-input-wrap">' +
        '<input type="text" class="dialog-input" placeholder="URL">' +
        '</div>' +
        '</div>' ;
        
   
    let dialog = $f7.dialog.create({
        title: "Add Source",
        text: '<span style="color: #0a7ffe; padding: 5px 10px; font-weight:500;font-size: 16px;text-decoration: underline; "><a href="/howto/" class="how-to-add-link">How To Get Repos</a></span>',
        content: dialogContent,
        buttons: [
            { text: "Cancel" },
            
            { 
                text: "Add Source", 
                bold: true,
                onClick(dialog, e) {
                    const inputValue = dialog.$el.find('.dialog-input').val();
   
                    // Check if the input matches any of the URLs in the sources array
                    const source = sources.find(item => item.url === inputValue);
   
                    const url1 = "https://sparkletheme.ela-themes.com/";
                    const url2 = "https://wallrepo.metawu.com/";
                    const url3 = "https://repo.iextras/cydia";
                    const url4 = "https://getrepo.ela-themes.com/";
                    const url5 = "https://flemino.com/os/repo/";
                    const url6 = "https://dream-themes.com/lunches/repos/";
                    const url7 = "https://iextras.org/depthwall/repo/";
                    const url8 = "https://iextras.org/inifty-theme/repo/";
                    const url9 = "https://iextras.org/emulator/repo/";
                    const url10 = "https://iextras.org/tools/repo/";
                    const url11 = "https://iextras.org/Apple-hub/repo/";
                    const url12 = "https://silzee.com/kfd/repo/";
                    const url13 = "https://iextras.org/thirdparty/repo/";
                    const url14 = "https://iextras.org/onlinegame/repo/";
                    const url15 = "https://repo-showlivethemes.ela-themes.com/";
                    const url16 = "https://iextras.org/zebra/repo/";
                    const url17 = "https://repo.silzee.com/altlist/";
                    const url18 = "https://repo.silzee.com/trollapp/";
                    const url19 = "https://repo.silzee.com/dev-modmyiphone/";
                    const url20 = "https://repo.metawu.com/";
                    const url21 = "https://repo.silzee.com/misaka/";
                    const url22 = "https://repo.kecilo.com/";
                    const url23 = "https://cydia2.com/installer/repo";
                    const url24 = "https://cydia2.com/blackedition/repo";
                    const url25 = "https://repo.kecilo.com/themes";
                    
   
                    if (inputValue === url1) {
                        localStorage.setItem('url1', 'sparkletheme.ela-themes.com/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminate(true);
                    
                    } else if (inputValue === url2) {
                        localStorage.setItem('url2', 'wallrepo.metawu.com/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForMetawu(true);
   
                    } else if (inputValue === url3) {
                        localStorage.setItem('url3', 'repo.iextras/cydia');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForCydia(true);
   
                    } else if (inputValue === url4) {
                        localStorage.setItem('url4', 'getrepo.ela-themes.com/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForEla(true);
   
                    } else if (inputValue === url5) {
                        localStorage.setItem('url5', 'flemino.com/os/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForFlemino(true);
   
                    } else if (inputValue === url6) {
                        localStorage.setItem('url6', 'dream-themes.com/lunches/repos/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForIosLaunches(true);
   
                    } else if (inputValue === url7) {
                        localStorage.setItem('url7', 'iextras.org/depthwall/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForDepthWallpapers(true);
   
                    } else if (inputValue === url8) {
                        localStorage.setItem('url8', 'iextras.org/inifty-theme/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForInfinity(true);
   
                    } else if (inputValue === url9) {
                        localStorage.setItem('url9', 'iextras.org/emulator/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForEmulator(true);
   
                    } else if (inputValue === url10) {
                        localStorage.setItem('url10', 'iextras.org/tools/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForTools(true);
   
                    } else if (inputValue === url11) {
                        localStorage.setItem('url11', 'iextras.org/Apple-hub/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForAppleHub(true);
   
                    } else if (inputValue === url12) {
                        localStorage.setItem('url12', 'silzee.com/kfd/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForKfd(true);
   
                    } else if (inputValue === url13) {
                        localStorage.setItem('url13', 'iextras.org/thirdparty/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateFor3rdPartyApps(true);
   
                    } else if (inputValue === url14) {
                        localStorage.setItem('url14', 'iextras.org/onlinegame/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForOnlineGames(true);
   
                    }else if (inputValue === url15) {
                        localStorage.setItem('url15', 'repo-showlivethemes.ela-themes.com/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForLiveThemes(true);
   
                    }else if (inputValue === url16) {
                        localStorage.setItem('url16', 'iextras.org/zebra/repo/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForZebra(true);
   
                    }else if (inputValue === url17) {
                        localStorage.setItem('url17', 'repo.silzee.com/altlist/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForAltlist(true);
   
                    }else if (inputValue === url18) {
                        localStorage.setItem('url18', 'repo.silzee.com/trollapp/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForTrollApps(true);
   
                    }else if (inputValue === url19) {
                        localStorage.setItem('url19', 'repo.silzee.com/dev-modmyiphone/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForModmyiphone(true);
   
                    }else if (inputValue === url20) {
                        localStorage.setItem('url20', 'repo.metawu.com/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForDynamicWallpaper(true);
   
                    }else if (inputValue === url21) {
                        localStorage.setItem('url21', 'repo.silzee.com/misaka/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForMisaka(true);
   
                    }else if (inputValue === url22) {
                        localStorage.setItem('url22', 'repo.kecilo.com/');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForThemeCreator(true);
   
                    }else if (inputValue === url23) {
                        localStorage.setItem('url23', 'cydia2.com/installer/repo');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForCydia2(true);
   
                    }else if (inputValue === url24) {
                        localStorage.setItem('url24', 'cydia2.com/blackedition/repo');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForCydiaBlackEdition(true);
   
                    }else if (inputValue === url25) {
                        localStorage.setItem('url25', 'repo.kecilo.com/themes');
                        const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
                        if (!existingSources.includes(inputValue)) {
                            existingSources.push(inputValue);
                            localStorage.setItem('sileoSources', JSON.stringify(existingSources));
                        }
   
                        showDeterminateForThemes(true);
   
                    } else {
                     
                        $f7.dialog.alert('Please enter a URL and try again', '');
                    }
                }
            },
        ],
        verticalButtons: true
   
    });
    dialog.open();
   
    $('.how-to-add-link').on('click', function() {
    dialog.close();
   });
   };
   
   
   
   
   
   
   
   // **************************************************************************************************************************************************
   // **************************************************************************************************************************************************
   // **************************************************************************************************************************************************
   
      
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start sparkle theme functions =====================================================
   // =====================================================================================================================================
         
   // General delete function
   const deleteItem = (event, urlKey, storageKey) => {
   const listItem = event.currentTarget.closest('.swipeout');
   const sourceURL = listItem.getAttribute('data-source');
   
   // Show the progress bar dialog
   const dialog = app.dialog.create({
    title: 'Deleting',
    content: `
      <p>
        <span class="progressbar-infinite color-blue"></span>
      </p>
    `,
    closeByBackdropClick: false, // Optional: Disable backdrop click to close
   }).open();
   
   // Retrieve existing sources from localStorage
   const existingSources = JSON.parse(localStorage.getItem('sileoSources')) || [];
   
   // Filter out the sourceURL to delete it from the array
   const updatedSources = existingSources.filter(url => url !== sourceURL);
   
   // Update the localStorage with the filtered sources
   localStorage.setItem('sileoSources', JSON.stringify(updatedSources));
   
   // Close the dialog and remove the item after 2 seconds
   setTimeout(() => {
    app.dialog.close();  // Close the dialog
    localStorage.removeItem(storageKey);  // Remove the specific URL key from localStorage
    listItem.remove();  // Remove the item from the DOM
   }, 2000); // Auto-close after 2 seconds
   };
   
   // Delete Sparkle Theme
   
   // Delete Cydia
   const deleteSparkle = (event) => {
   deleteItem(event, 'Sparkle', 'url1');
   };
   
   
   
   // Delete Metawu 
         
        // Delete Metawu
   const deleteMetawu = (event) => {
   deleteItem(event, 'Metawu', 'url2');
   };
   
   // Delete Cydia 
         
   // Delete Cydia
   const deleteCydia = (event) => {
   deleteItem(event, 'Cydia', 'url3');
   };
   
   
   // Delete Cydia2
   const deleteCydia2 = (event) => {
   deleteItem(event, 'Cydia2', 'url23');
   };
   
   // Delete Cydia Black Edition
   const deleteCydiaBlackEdition = (event) => {
   deleteItem(event, 'Cydia Black Edition', 'url24');
   };
   
   // Delete Ela
   const deleteEla = (event) => {
   deleteItem(event, 'Ela', 'url4');
   };
   
   // Delete Flemino
   const deleteFlemino = (event) => {
   deleteItem(event, 'Flemino', 'url5');
   };
   
   // Delete iOS Launches
   const deleteLaunches = (event) => {
   deleteItem(event, 'iOS Launches', 'url6');
   };
   
   // Delete Depth Wallpapers
   const deleteDepthWallpapers = (event) => {
   deleteItem(event, 'Depth Wallpapers', 'url7');
   };
   
   
   
        // Delete Inifty
   const deleteInifty = (event) => {
   deleteItem(event, 'Inifty', 'url8');
   };
   
   // Delete Emulator
   const deleteEmulator = (event) => {
   deleteItem(event, 'Emulator', 'url9');
   };
   
   // Delete Tools
   const deleteTools = (event) => {
   deleteItem(event, 'Tools', 'url10');
   };
   
   // Delete Apple Hub
   const deleteAppleHub = (event) => {
   deleteItem(event, 'Apple Hub', 'url11');
   };
   
   
   // Delete KFD
   const deleteKFD = (event) => {
   deleteItem(event,'KFD Theme', 'url12');
   };
   
   // Delete Third Party Apps
   const deleteThirdPartyApps = (event) => {
   deleteItem(event, '3rd Party Apps', 'url13');
   };
   
   // Delete Online Games
   const deleteOnlineGames = (event) => {
   deleteItem(event,'Online Games', 'url14');
   };
   
   // Delete Live Themes
   const deleteLiveThemes = (event) => {
   deleteItem(event,'Live Themes', 'url15');
   };
   
   // Delete Zebra
   const deleteZebra = (event) => {
   deleteItem(event,'Zebra', 'url16');
   };
   
   
   
   
        // Delete Altlist
   const deleteAltlist = (event) => {
   deleteItem(event,'Altlist', 'url17');
   };
   
   // Delete Troll Apps
   const deleteTrollApps = (event) => {
   deleteItem(event,'Troll Apps', 'url18');
   };
   
   // Delete Modmyiphone
   const deleteModmyiphone = (event) => {
   deleteItem(event,'Modmyiphone',  'url19');
   };
   
   // Delete Dynamic Wallpaper
   const deleteDynamicWallpaper = (event) => {
   deleteItem(event,'Dynamic Wallpaper', 'url20');
   };
   
   
   
   // Delete Misaka
   const deleteMisaka = (event) => {
   deleteItem(event,'Misaka', 'url21');
   };
   
   // Delete Theme Creator
   const deleteThemeCreator = (event) => {
   deleteItem(event,'Theme Creator', 'url22');
   };


   // Delete Theme Creator
   const deleteThemes = (event) => {
   deleteItem(event,'Themes', 'url25');
   };
   // =====================================================================================================================================
   // ================================================= start metawu functions ============================================================
   // =====================================================================================================================================
   
   
   
         // red icon7 (Metawu repo red icon)
   
         const deleteSourceMetawu = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url2');
             localStorage.removeItem('buttonText');
         };
   
         // delete url2 (metawu swipeout delete)
   
       
   
   
   
   
   
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start sileo  functions ============================================================
   // =====================================================================================================================================
   
   
   
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start Ela theme functions =========================================================
   // =====================================================================================================================================
   
   
   
            // red icon9 (Ela theme red icon)
   
            const deleteSourceEla = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url4');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url4 (ela theme swipeout delete)
         const deleteSource3 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            // Remove 'url4' from cydia sources
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            // Remove 'url4' key and 'www.sparkle-theme.com/repo' value from localStorage
   
            listItem.remove();
            localStorage.removeItem('url4');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start Flemino theme functions =====================================================
   // =====================================================================================================================================
   
   
          // red icon10 (Flemino repo red icon)
   
          const deleteSourceFlemino = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
           
   
            listItem.remove();
            localStorage.removeItem('url5');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url5 (flemino swipeout delete)
         const deleteSource4 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url5');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start iOS launches functions ======================================================
   // =====================================================================================================================================
   
   
         // red icon12 (ios Launches red icon)
   
         const deleteSourcered6 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url7');
             localStorage.removeItem('buttonText');
         };
   
   
          // delete url7 (iOS launces repo swipeout delete)
          const deleteSource6 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url7');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start depth wallpapers functions ==================================================
   // =====================================================================================================================================
   
   
   
         // red icon13 (depth wallpapers red icon)
   
         const deleteSourcered7 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url8');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url8 (depthwall repo swipeout delete)
         const deleteSource7 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url8');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start inifty functions ============================================================
   // =====================================================================================================================================
   
   
         // red icon14 (inifty red icon)
   
         const deleteSourcered8 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url9');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url9 (inifty theme repo swipeout delete)
         const deleteSource8 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url9');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start inifty functions ============================================================
   // =====================================================================================================================================
   
   
         // red icon15 (Emulator red icon)
   
         const deleteSourcered9 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url10');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url10 (emulator repo swipeout delete)
         const deleteSource9 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url10');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start inifty functions ============================================================
   // =====================================================================================================================================
   
   
         // red icon16 (Tools red icon)
   
         const deleteSourcered10 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url11');
             localStorage.removeItem('buttonText');
         };
   
         // delete url11 (tools repo swipeout delete)
            const deleteSource10 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
           
   
            listItem.remove();
            localStorage.removeItem('url11');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start Apple Hub functions =========================================================
   // =====================================================================================================================================
   
          // red icon17 (Apple Hub red icon)
   
          const deleteSourcered11 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url12');
             localStorage.removeItem('buttonText');
         };
   
         // delete url12 (apple hub repo swipeout delete)
         const deleteSource11 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
           
   
            listItem.remove();
            localStorage.removeItem('url12');
            localStorage.removeItem('buttonText');
         };
   
         
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start KFD functions ===============================================================
   // =====================================================================================================================================
   
   
          // red icon18 (KFD red icon)
   
          const deleteSourcered12 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url13');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url13 (kfd repo swipeout delete)
         const deleteSource12 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url13');
            localStorage.removeItem('buttonText');
         };
   
   
     
   // *************************************************************************************************************************************
   // *************************************************************************************************************************************
   // *************************************************************************************************************************************
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start third party apps functions ==================================================
   // =====================================================================================================================================
   
         // red icon19 (3rd party apps red icon)
   
         const deleteSourcered13 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
           
   
            listItem.remove();
            localStorage.removeItem('url14');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url14 (3rd party apps repo swipeout delete)
         const deleteSource13 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url14');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start online games functions ======================================================
   // =====================================================================================================================================
   
         // red icon20 (Online games red icon)
   
         const deleteSourcered14 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url15');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url15 (online games swipeout delete)
         const deleteSource14 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url15');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ================================================= start show live themes functions ==================================================
   // =====================================================================================================================================
   
   
         // red icon21 (Showlive themes red icon)
   
         const deleteSourcered15 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
           
   
            listItem.remove();
            localStorage.removeItem('url16');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url16 (show live themes swipeout delete)
         const deleteSource15 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url16');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   // =====================================================================================================================================
   // ===================================================== start zebra functions =========================================================
   // =====================================================================================================================================
   
   
         // red icon22 (zebra red icon)
   
         const deleteSourcered16 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url17');
             localStorage.removeItem('buttonText');
         };
   
   
          // delete url17 (zebra swipeout delete)
          const deleteSource16 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url17');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ===================================================== start altlist functions =======================================================
   // =====================================================================================================================================
   
   
         // red icon23 (altlist red icon)
   
         const deleteSourcered17 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url18');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url18 (Altlist swipeout delete)
         const deleteSource17 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url18');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ===================================================== start troll apps functions ====================================================
   // =====================================================================================================================================
   
         // red icon24 (troll app red icon)
   
         const deleteSourcered18 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url19');
             localStorage.removeItem('buttonText');
         };
   
   
   
         // delete url19 (troll apps swipeout delete)
         const deleteSource18 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url19');
            localStorage.removeItem('buttonText');
         };
   
         
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ===================================================== start modmyiphone functions ===================================================
   // =====================================================================================================================================
   
         // red icon25 (modmyiphone red icon)
   
         const deleteSourcered19 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url20');
             localStorage.removeItem('buttonText');
         };
   
         
         // delete url20 (modmyipone swipeout delete)
         const deleteSource19 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url20');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   // =====================================================================================================================================
   // ===================================================== start dynamic wp functions ====================================================
   // =====================================================================================================================================
   
   
         // red icon27 (dynamicWP red icon)
   
         const deleteSourcered21 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url22');
             localStorage.removeItem('buttonText');
         };
   
   
   
         // delete url22 (dynamicWP swipeout delete)
         const deleteSource21 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url22');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
   
   
   
   
   
   
   // =====================================================================================================================================
   // ===================================================== start misaka functions ========================================================
   // =====================================================================================================================================
   
   
         // red icon28 (Misaka red icon)
   
         const deleteSourcered22 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url23');
             localStorage.removeItem('buttonText');
         };
   
   
   
         // delete url23 (misaka)
         const deleteSource22 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url23');
            localStorage.removeItem('buttonText');
         };
   
   
   
   // =====================================================================================================================================
   // ===================================================== start theme creator functions =================================================
   // =====================================================================================================================================
   
   
         // red icon29 (Theme creator red icon)
   
         const deleteSourcered23 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.redicon');
            const sourceURL = listItem.getAttribute('data-source');
   
   
            
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
          
   
            listItem.remove();
            localStorage.removeItem('url24');
             localStorage.removeItem('buttonText');
         };
   
   
         // delete url25 (theme creator)
         const deleteSource24 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url25');
            localStorage.removeItem('buttonText');
         };
   
   
   
   
          // delete url24
          const deleteSource23 = (event) => {
            confirmDelete();
            const listItem = event.currentTarget.closest('.swipeout');
            const sourceURL = listItem.getAttribute('data-source');
   
   
           
            const existingSources = JSON.parse(localStorage.getItem('cydiaSources')) || [];
            const updatedSources = existingSources.filter(url => url === sourceURL);
            localStorage.setItem('cydiaSources', JSON.stringify(updatedSources));
   
            
   
            listItem.remove();
            localStorage.removeItem('url24');
            localStorage.removeItem('buttonText');
         };
   
          
         function reloadPage() {
    location.reload(); // This will reload the page
   }
   
   
         
   
         return $render;
      }; 
</script>