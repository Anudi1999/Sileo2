var routes = [
  // Index page
  // {
  //   path: '/',
  //   //componentUrl: './pages/home.html',
  //   componentUrl: './newpages/home.html',
  //   name: 'home',
  //   master(f7) {
  //     return f7.theme === 'aurora';
  //   },

  //   options: {
  //     transition: 'f7-dive',
  //   },
  // },
  


  {
    path: '/',
    componentUrl: './newpages/home.html',
    name: 'home',
    master(f7) {
      return f7.theme === 'aurora';
    },

    options: {
      transition: 'f7-dive',
    },
  },


  // repo page

  {
    path: '/repos/',
    url: './newpages/repos.html',
    options: {
      transition: 'f7-dive',
    },

  },

// how to
  {
    path: '/howto/',
    componentUrl: './newpages/howto.html',
    options: {
      transition: 'f7-dive',
    },

  },




  // About page
  {
    path: '/about/',
    url: './pages/about.html',
    name: 'about',
  },
  // Right Panel pages
  {
    path: '/panel-right-1/',
    content: `
      <div class="page">
        <div class="navbar">
          <div class="navbar-bg"></div>
          <div class="navbar-inner sliding">
            <div class="left">
              <a href="#" class="link back">
                <i class="icon icon-back"></i>
                <span class="if-not-md">Back</span>
              </a>
            </div>
            <div class="title">Panel Page 1</div>
          </div>
        </div>
        <div class="page-content">
          <div class="block">
            <p>This is a right panel page 1</p>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quo saepe aspernatur inventore dolorum voluptates consequatur tempore ipsum! Quia, incidunt, aliquam sit veritatis nisi aliquid porro similique ipsa mollitia eaque ex!</p>
          </div>
        </div>
      </div>
    `,
  },
  {
    path: '/panel-right-2/',
    content: `
      <div class="page">
        <div class="navbar">
          <div class="navbar-bg"></div>
          <div class="navbar-inner sliding">
            <div class="left">
              <a href="#" class="link back">
                <i class="icon icon-back"></i>
                <span class="if-not-md">Back</span>
              </a>
            </div>
            <div class="title">Panel Page 2</div>
          </div>
        </div>
        <div class="page-content">
          <div class="block">
            <p>This is a right panel page 2</p>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quo saepe aspernatur inventore dolorum voluptates consequatur tempore ipsum! Quia, incidunt, aliquam sit veritatis nisi aliquid porro similique ipsa mollitia eaque ex!</p>
          </div>
        </div>
      </div>
    `,
  },

  // ====================
  // ==== Added path ====
  //=====================
  {
    path: '/MYcategoryies/',
    componentUrl: './newpages/mycategoryies.html',
    options: {
      transition: 'f7-dive',
    },

  },


  {
    path: '/News/',
    componentUrl: './newpages/news.html',
    options: {
      transition: 'f7-dive',
    },

    on: {
      pageInit: function (event, page) {
        
      },
    },
  },
  // ===================
  // Home Page Groups
  // ===================



  //3rd party Appstore with list

  {
    path: '/thirdpartyAppstore/',
    componentUrl: './newpages/category/thirdpartyapps.html',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/TweakBox/',
    url: './newpages/category/thirdPartyApps/TweakBox.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Appbox/',
    url: './newpages/category/thirdPartyApps/Appbox.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/AppInstaller/',
    url: './newpages/category/thirdPartyApps/AppInstaller.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Trollhub/',
    url: './newpages/category/thirdPartyApps/Trollhub.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/NoCodeHub/',
    url: './newpages/category/thirdPartyApps/NoCodeHub.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/TopIPAs/',
    url: './newpages/category/thirdPartyApps/TopIPAs.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Bunnyinject/',
    url: './newpages/category/thirdPartyApps/Bunnyinject.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/CokernutX/',
    url: './newpages/category/thirdPartyApps/CokernutX.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Eonhubapp/',
    url: './newpages/category/thirdPartyApps/Eonhubapp.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/DragOnos/',
    url: './newpages/category/thirdPartyApps/DragOnos.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Freebox/',
    url: './newpages/category/thirdPartyApps/Freebox.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/HydrogenStore/',
    url: './newpages/category/thirdPartyApps/HydrogenStore.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iOSGods/',
    url: './newpages/category/thirdPartyApps/iOSGods.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/iPABox/',
    url: './newpages/category/thirdPartyApps/iPABox.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ProjectApollo/',
    url: './newpages/category/thirdPartyApps/ProjectApollo.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/RocketStore/',
    url: './newpages/category/thirdPartyApps/RocketStore.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Tweakhome/',
    url: './newpages/category/thirdPartyApps/Tweakhome.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Cyrushub/',
    url: './newpages/category/thirdPartyApps/Cyrushub.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/VisionStore/',
    url: './newpages/category/thirdPartyApps/VisionStore.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zeus/',
    url: './newpages/category/thirdPartyApps/Zeus.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/SideloadStore/',
    url: './newpages/category/thirdPartyApps/SideloadStore.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Appvalley/',
    url: './newpages/category/thirdPartyApps/Appvalley.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/TutuAppLite/',
    url: './newpages/category/thirdPartyApps/TutuAppLite.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iOSHaven/',
    url: './newpages/category/thirdPartyApps/iOSHaven.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/FtOS/',
    url: './newpages/category/thirdPartyApps/FtOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Flekstore/',
    url: './newpages/category/thirdPartyApps/Flekstore.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/TopStore/',
    url: './newpages/category/thirdPartyApps/TopStore.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Pandahelperlite/',
    url: './newpages/category/thirdPartyApps/Pandahelperlite.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Emus4u/',
    url: './newpages/category/thirdPartyApps/Emus4u.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/TweakDoor/',
    url: './newpages/category/thirdPartyApps/TweakDoor.html',
    options: {
      transition: 'f7-cover',
    },
  },

  //Applehub with list

  {
    path: '/applehub/',
    componentUrl: './newpages/category/applehub.html',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/IconGen/',
    url: './newpages/category/applehub/IconGen.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/IPSWdown/',
    url: './newpages/category/applehub/IPSWdown.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BetaProfiles/',
    url: './newpages/category/applehub/BetaProfiles.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/IPSWBetadev/',
    url: './newpages/category/applehub/IPSWBetadev.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/AppleDB/',
    url: './newpages/category/applehub/AppleDB.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Airport/',
    url: './newpages/category/applehub/Airport.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Calculator/',
    url: './newpages/category/applehub/Calculator.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // addblockers with list

  {
    path: '/adgaurd/',
    url: './newpages/category/adblockers/adguard.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/adblock/',
    url: './newpages/category/adblockers/adblock.html',
    options: {
      transition: 'f7-cover',
    },
  },



  //computerOs with list
  {
    path: '/computerOs/',
    componentUrl: './newpages/category/computerOs.html',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/Ubuntu/',
    url: './newpages/category/computerOs/Ubuntu.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Maclion/',
    url: './newpages/category/computerOs/Maclion.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/OSJS/',
    url: './newpages/category/computerOs/OSJS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Webfig/',
    url: './newpages/category/computerOs/Webfig.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MacintoshOS8/',
    url: './newpages/category/computerOs/MacintoshOS8.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MacintoshOS9/',
    url: './newpages/category/computerOs/MacintoshOS9.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MacintoshOS10/',
    url: './newpages/category/computerOs/MacintoshOS10.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Windows95a/',
    url: './newpages/category/computerOs/Windows95a.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Windows95c/',
    url: './newpages/category/computerOs/Windows95c.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Windows98/',
    url: './newpages/category/computerOs/Windows98.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Windows98SE/',
    url: './newpages/category/computerOs/Windows98SE.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WindowsME/',
    url: './newpages/category/computerOs/WindowsME.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WindowsNT4/',
    url: './newpages/category/computerOs/WindowsNT4.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Windows2000/',
    url: './newpages/category/computerOs/Windows2000.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WindowsXp/',
    url: './newpages/category/computerOs/WindowsXp.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WindowsXpPro/',
    url: './newpages/category/computerOs/WindowsXpPro.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ios Launches

  {
    path: '/iosLaunches/',
    componentUrl: './newpages/sources/ios_launches.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // Emulator

  {
    path: '/gba/',
    url: './newpages/category/emulator/gba.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/aurora/',
    url: './newpages/category/emulator/aurora.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/eclipsmeeu/',
    url: './newpages/category/emulator/eclipsmeeu.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/dsplayer/',
    url: './newpages/category/emulator/dsplayer.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // tools

  {
    path: '/stopwatch/',
    url: './newpages/category/tools/stopwatch.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/2fa/',
    url: './newpages/category/tools/2fa.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/qrsnapper/',
    url: './newpages/category/tools/qrsnapper.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/pixlr/',
    url: './newpages/category/tools/pixlr.html',
    options: {
      transition: 'f7-cover',
    },
  },





  //iOS Launchers with list

  {
    path: '/iOSLaunchers/',
    componentUrl: './newpages/category/iOSLaunchers.html',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/Winmobia/',
    url: './newpages/category/iosLaunchers/Winmobia.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Raizer/',
    url: './newpages/category/iosLaunchers/Raizer.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/PearlEffect/',
    url: './newpages/category/iosLaunchers/pearleffect.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Iceburg/',
    url: './newpages/category/iosLaunchers/Iceburg.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Pointview/',
    url: './newpages/category/iosLaunchers/Pointview.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iOrange/',
    url: './newpages/category/iosLaunchers/iOrange.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/RainyDrops/',
    url: './newpages/category/iosLaunchers/RainyDrops.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/autumn/',
    url: './newpages/sources/iosLainches/autumn.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/bubble/',
    url: './newpages/sources/iosLainches/bubble.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/popit/',
    url: './newpages/sources/iosLainches/popit.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/slumper/',
    url: './newpages/sources/iosLainches/slumper.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/winter/',
    url: './newpages/sources/iosLainches/winter.html',
    options: {
      transition: 'f7-cover',
    },
  },

  //=================
  // ==Online Game ==
  //=================

  {
    path: '/onlinegame/',
    componentUrl: './newpages/category/onlinegame.html',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/TableTennis/',
    url: './newpages/category/onlinegames/TableTennis.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/trucktrials/',
    url: './newpages/category/onlinegames/trucktrials.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/motofury/',
    url: './newpages/category/onlinegames/motofury.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BoatBattles/',
    url: './newpages/category/onlinegames/BoatBattles.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/JungleRoller/',
    url: './newpages/category/onlinegames/JungleRoller.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/EightBallClassic/',
    url: './newpages/category/onlinegames/EightBallClassic.html',
    options: {
      transition: 'f7-cover',
    },
  },






  //=================
  // ====Other ======
  //=================
  {
    path: '/sources-tooltip/',
    componentUrl: './newpages/sources-tooltip.php',
    options: {
      transition: 'f7-dive',
    },
    on: {
      pageInit: function (event, page) {
        // do something after page gets into the view
        // showHiddenItemIfNeeded();
        document.getElementById('hideshowAdd').style.display = "block";

// Check if any of the URL items in localStorage are not null
var allItemsEmpty = true;
for (var i = 1; i <= 22; i++) {
  if (localStorage.getItem('url' + i)) {
    allItemsEmpty = false;
    break; // Exit the loop if at least one item is found
  }
}

// If all items are empty, perform some action (e.g., trigger a click)
if (allItemsEmpty) {
  document.getElementById('hideshowAdd').click();
}
        

        var item1 = localStorage.getItem('url1');
        var item2 = localStorage.getItem('url2');
        var item3 = localStorage.getItem('url3');
        var item4 = localStorage.getItem('url4');
        var item5 = localStorage.getItem('url5');
        var item6 = localStorage.getItem('url6');
        var item7 = localStorage.getItem('url7');
        var item8 = localStorage.getItem('url8');
        var item9 = localStorage.getItem('url9');
        var item10 = localStorage.getItem('url10');
        var item11 = localStorage.getItem('url11');
        var item12 = localStorage.getItem('url12');
        var item13 = localStorage.getItem('url13');
        var item14 = localStorage.getItem('url14');
        var item15 = localStorage.getItem('url15');
        var item16 = localStorage.getItem('url16');
        var item17 = localStorage.getItem('url17');
        var item18 = localStorage.getItem('url18');
        var item19 = localStorage.getItem('url19');
        var item20 = localStorage.getItem('url20');
        var item21 = localStorage.getItem('url21');
        var item22 = localStorage.getItem('url22');
        var item23 = localStorage.getItem('url23');
        var item24 = localStorage.getItem('url24');
        var item25 = localStorage.getItem('url25');

        if (item1 === 'sparkletheme.ela-themes.com/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenSparkle').style.display = "block";
          document.getElementById('rediconSparkle').style.display = "none";
        } else {
          document.getElementById('hiddenSparkle').style.display = "none";
        }



        if (item2 === 'wallrepo.metawu.com/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenMetawu').style.display = "block";
          document.getElementById('rediconMetawu').style.display = "none";
        } else {
          document.getElementById('hiddenMetawu').style.display = "none";
        }



        if (item3 === 'repo.iextras/cydia') {
          // Show an alert if the condition is true
          document.getElementById('hiddenCydia').style.display = "block";
          document.getElementById('rediconCydia').style.display = "none";
        } else {
          document.getElementById('hiddenCydia').style.display = "none";
        }



        if (item4 === 'getrepo.ela-themes.com/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenEla').style.display = "block";
          document.getElementById('rediconEla').style.display = "none";
        } else {
          document.getElementById('hiddenEla').style.display = "none";
        }



        if (item5 === 'flemino.com/os/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenFlemino').style.display = "block";
          document.getElementById('rediconFlemino').style.display = "none";
        } else {
          document.getElementById('hiddenFlemino').style.display = "none";
        }




        if (item6 === 'dream-themes.com/lunches/repos/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenLaunches').style.display = "block";
          document.getElementById('rediconLaunches').style.display = "none";
        } else {
          document.getElementById('hiddenLaunches').style.display = "none";
        }



        if (item7 === 'iextras.org/depthwall/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenDepthwallpapers').style.display = "block";
          document.getElementById('rediconDepthwallpapers').style.display = "none";
        } else {
          document.getElementById('hiddenDepthwallpapers').style.display = "none";
        }



        if (item8 === 'iextras.org/inifty-theme/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenInifty').style.display = "block";
          document.getElementById('rediconInifty').style.display = "none";
        } else {
          document.getElementById('hiddenInifty').style.display = "none";
        }



        if (item9 === 'iextras.org/emulator/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenEmulator').style.display = "block";
          document.getElementById('rediconEmulator').style.display = "none";
        } else {
          document.getElementById('hiddenEmulator').style.display = "none";
        }



        if (item10 === 'iextras.org/tools/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenTools').style.display = "block";
          document.getElementById('rediconTools').style.display = "none";
        } else {
          document.getElementById('hiddenTools').style.display = "none";
        }




        if (item11 === 'iextras.org/Apple-hub/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenAppleHub').style.display = "block";
          document.getElementById('rediconAppleHub').style.display = "none";
        } else {
          document.getElementById('hiddenAppleHub').style.display = "none";
        }




        if (item12 === 'silzee.com/kfd/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenKFD').style.display = "block";
          document.getElementById('rediconKFD').style.display = "none";
        } else {
          document.getElementById('hiddenKFD').style.display = "none";
        }




        if (item13 === 'iextras.org/thirdparty/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hidden3rdPartyApps').style.display = "block";
          document.getElementById('redicon3rdPartyApps').style.display = "none";
        } else {
          document.getElementById('hidden3rdPartyApps').style.display = "none";
        }



        if (item14 === 'iextras.org/onlinegame/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenOnlineGames').style.display = "block";
          document.getElementById('rediconOnlineGames').style.display = "none";
        } else {
          document.getElementById('hiddenOnlineGames').style.display = "none";
        }




        if (item15 === 'repo-showlivethemes.ela-themes.com/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenLiveThemes').style.display = "block";
          document.getElementById('rediconLiveThemes').style.display = "none";
        } else {
          document.getElementById('hiddenLiveThemes').style.display = "none";
        }
        if (item16 === 'iextras.org/zebra/repo/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenZebra').style.display = "block";
          document.getElementById('rediconZebra').style.display = "none";
        } else {
          document.getElementById('hiddenZebra').style.display = "none";
        }
        if (item17 === 'repo.silzee.com/altlist/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenAltlist').style.display = "block";
          document.getElementById('rediconAltlist').style.display = "none";
        } else {
          document.getElementById('hiddenAltlist').style.display = "none";
        }


        if (item18 === 'repo.silzee.com/trollapp/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenTrollApps').style.display = "block";
          document.getElementById('rediconTrollApps').style.display = "none";
        } else {
          document.getElementById('hiddenTrollApps').style.display = "none";
        }

        if (item19 === 'repo.silzee.com/dev-modmyiphone/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenModmyiphone').style.display = "block";
          document.getElementById('rediconModmyiphone').style.display = "none";
        } else {
          document.getElementById('hiddenModmyiphone').style.display = "none";
        }

        if (item20 === 'repo.metawu.com/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenDynamicWallpaper').style.display = "block";
          document.getElementById('rediconDynamicWallpaper').style.display = "none";
        } else {
          document.getElementById('hiddenDynamicWallpaper').style.display = "none";
        }

        if (item21 === 'repo.silzee.com/misaka/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenMisaka').style.display = "block";
          document.getElementById('rediconMisaka').style.display = "none";
        } else {
          document.getElementById('hiddenMisaka').style.display = "none";
        }


        if (item22 === 'repo.kecilo.com/') {
          // Show an alert if the condition is true
          document.getElementById('hiddenThemeCreator').style.display = 'block';
          document.getElementById('rediconThemeCreator').style.display = "none";
        } else {
          document.getElementById('hiddenThemeCreator').style.display = "none";
        }


        if (item23 === 'cydia2.com/installer/repo') {
          // Show an alert if the condithiddenCydia2ion is true
          document.getElementById('hiddenCydia2').style.display = 'block';
          document.getElementById('rediconCydia2').style.display = "none";
        } else {
          document.getElementById('hiddenCydia2').style.display = "none";
        }


        if (item24 === 'cydia2.com/blackedition/repo') {
          // Show an alert if the condition is true
          document.getElementById('hiddenCydiaBlackEdition').style.display = 'block';
          document.getElementById('rediconCydiaBlackEdition').style.display = "none";
        } else {
          document.getElementById('hiddenCydiaBlackEdition').style.display = "none";
        }


        if (item25 === 'repo.kecilo.com/themes') {
          // Show an alert if the condition is true
          document.getElementById('hiddenThemes').style.display = 'block';
          document.getElementById('rediconThemes').style.display = "none";
        } else {
          document.getElementById('hiddenThemes').style.display = "none";
        }


      },
    },

  },


  {
    path: '/BackToCydia/',
    url: './newpages/sources-tooltip.php',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/sparkle_theme/',
    componentUrl: './newpages/sources/sparkle_theme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/support/',
    url: './newpages/support.html',
    options: {
      transition: 'f7-dive',
    },
  },

  {
    path: '/search-searchbar-expandable/',
    url: './newpages/search.html',
    options: {
      transition: 'f7-dive',
    },
    on: {
      pageInit: function (page) {
        // Initialize the searchbar
        var searchbar = app.searchbar.create({
          el: '.searchbar',
          searchContainer: '.list',
          searchIn: '.list-title',
          on: {
            search: function (sb, query) {
              // Check if there is a search query
              if (query.trim() !== "") {
                // Show the list container
                $$('.list').css('display', 'block');

                // Filter each item based on query
                $$('.list li').each(function () {
                  var itemTitle = $$(this).find('.list-title').text().toLowerCase();
                  if (itemTitle.includes(query.toLowerCase())) {
                    $$(this).show(); // Show matching items
                  } else {
                    $$(this).hide(); // Hide non-matching items
                  }
                });
              } else {
                // Hide the list if search query is cleared
                $$('.list').css('display', 'none');
              }
            },
            clear: function () {
              // Hide the list when search is cleared
              $$('.list').css('display', 'none');
            }
          }
        });

        // Initially hide the list
        $$('.list').css('display', 'none');
      }
    }
  },



  // ===========Tweaks app list ===================

  {
    path: '/3x3imagesplitter/',
    url: './newpages/tweaks/3x3imagesplitter.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/quickweather/',
    url: './newpages/tweaks/quickweather.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/randomwallpaper/',
    url: './newpages/tweaks/randomwallpaper.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/separateaudio/',
    url: './newpages/tweaks/seperateaudio.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/photolocation/',
    url: './newpages/tweaks/photolocation.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/ShowBoard/',
    url: './newpages/tweaks/showboard.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Wetr/',
    url: './newpages/tweaks/wetr.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ClassicaLS15/',
    url: './newpages/tweaks/classicaLS15.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ClassicaLS14/',
    url: './newpages/tweaks/classicaLS14.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Vertiblur/',
    url: './newpages/tweaks/vertiblur.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ShowDock/',
    url: './newpages/tweaks/showDock.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ShowCase/',
    url: './newpages/tweaks/showCase.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/OPTear/',
    url: './newpages/tweaks/OPTear.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ShowAE/',
    url: './newpages/tweaks/show_ae.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WeatherHTML/',
    url: './newpages/tweaks/wetherHtml.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/yoorweather/',
    url: './newpages/tweaks/yoorweather.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/HTMLSandbox/',
    url: './newpages/tweaks/html_sndbox.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ExportJBIcons/',
    url: './newpages/tweaks/exportJBIcons.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/AutoFlooder/',
    url: './newpages/tweaks/AutoFlooder.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/SetasWallpaper/',
    url: './newpages/tweaks/setaswallpaper.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BlurredBGFrame/',
    url: './newpages/tweaks/blurred-bg-frame.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/JBTools/',
    url: './newpages/tweaks/jbTool.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/OverlayXR/',
    url: './newpages/tweaks/OverlayXR.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WaterEject/',
    url: './newpages/tweaks/WaterEject.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ============Sparkle Theme ===========

  {
    path: '/AreoBlend/',
    url: '././newpages/sources/sparkle_themes/AeroBlend.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Aquaflect/',
    url: '././newpages/sources/sparkle_themes/Aquaflect.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Aura/',
    url: '././newpages/sources/sparkle_themes/Aura.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Esso/',
    url: '././newpages/sources/sparkle_themes/Esso.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Evoglide/',
    url: '././newpages/sources/sparkle_themes/Evoglide.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Gladient/',
    url: '././newpages/sources/sparkle_themes/Gladient.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Harmony/',
    url: '././newpages/sources/sparkle_themes/Harmony.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iOS_Nova/',
    url: '././newpages/sources/sparkle_themes/iOS_Nova.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Lollipop/',
    url: '././newpages/sources/sparkle_themes/Lollipop.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Lumina_Touch/',
    url: '././newpages/sources/sparkle_themes/Lumina_Touch.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Matrix/',
    url: '././newpages/sources/sparkle_themes/Matrix.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/pixelios/',
    url: '././newpages/sources/sparkle_themes/pixelios.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Proton_Pulse/',
    url: '././newpages/sources/sparkle_themes/Proton_Pulse.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== Inifty ================

  {
    path: '/inifty/',
    componentUrl: '././newpages/sources/inifty.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/inifty-sub/',
    url: '././newpages/sources/inifty/inifty.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SideBox3D/',
    url: '././newpages/sources/inifty/SideBox3D.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Craven/',
    url: '././newpages/sources/inifty/Craven.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Windows8/',
    url: '././newpages/sources/inifty/Windows8.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/AndoiOS/',
    url: '././newpages/sources/inifty/AndoiOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/AceNiOStheme/',
    url: '././newpages/sources/inifty/AceNiOStheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/CirtangleShadow/',
    url: '././newpages/sources/inifty/CirtangleShadow.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/UnPivotforiOS/',
    url: '././newpages/sources/inifty/UnPivotforiOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/StockQettoHD/',
    url: '././newpages/sources/inifty/StockQettoHD.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MetroBlue/',
    url: '././newpages/sources/inifty/MetroBlue.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/CircleBee/',
    url: '././newpages/sources/inifty/CircleBee.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Bluevelvet/',
    url: '././newpages/sources/inifty/Bluevelvet.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/GreenAndroid/',
    url: '././newpages/sources/inifty/GreenAndroid.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/PinkMoon/',
    url: '././newpages/sources/inifty/PinkMoon.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Muze3/',
    url: '././newpages/sources/inifty/Muze3.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/LonShtheme/',
    url: '././newpages/sources/inifty/LonShtheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/CircleIconsExtreme/',
    url: '././newpages/sources/inifty/CircleIconsExtreme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Zuko/',
    url: '././newpages/sources/inifty/Zuko.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BoxGreen/',
    url: '././newpages/sources/inifty/BoxGreen.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iKitPack/',
    url: '././newpages/sources/inifty/iKitPack.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ShinyPurple/',
    url: '././newpages/sources/inifty/ShinyPurple.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Simply&Cute/',
    url: '././newpages/sources/inifty/Simply&Cute.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/POPBlueHD/',
    url: '././newpages/sources/inifty/POPBlueHD.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/PurpleArt/',
    url: '././newpages/sources/inifty/PurpleArt.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/PenguinWorld/',
    url: '././newpages/sources/inifty/PenguinWorld.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/DarkMoon/',
    url: '././newpages/sources/inifty/DarkMoon.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/OrangeLight/',
    url: '././newpages/sources/inifty/OrangeLight.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/GreenLantern/',
    url: '././newpages/sources/inifty/GreenLantern.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Desa1/',
    url: '././newpages/sources/inifty/Desa1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/HelloKitty/',
    url: '././newpages/sources/inifty/HelloKitty.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/lanting/',
    url: '././newpages/sources/inifty/lanting.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Dark_Glow3D/',
    url: '././newpages/sources/inifty/Dark_Glow3D.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ProjectZero/',
    url: '././newpages/sources/inifty/ProjectZero.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/RediShadow/',
    url: '././newpages/sources/inifty/RediShadow.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/CirtangleShadow/',
    url: '././newpages/sources/inifty/CirtangleShadow.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/RedAttract3D/',
    url: '././newpages/sources/inifty/RedAttract3D.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Blueprint/',
    url: '././newpages/sources/inifty/Blueprint.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Metallicsupernova/',
    url: '././newpages/sources/inifty/Metallicsupernova.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Woodfusion/',
    url: '././newpages/sources/inifty/Woodfusion.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BlackBoom/',
    url: '././newpages/sources/inifty/BlackBoom.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/B7acknGr4y/',
    url: '././newpages/sources/inifty/B7acknGr4y.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/CaricatureiOS/',
    url: '././newpages/sources/inifty/app-new/newpages/sources/inifty/CaricatureiOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/GreeniOS/',
    url: '././newpages/sources/inifty/GreeniOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Coedo/',
    url: '././newpages/sources/inifty/Coedo.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MetrosilverHD/',
    url: '././newpages/sources/inifty/MetrosilverHD.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/SeawavesTheme/',
    url: '././newpages/sources/inifty/SeawavesTheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iAtomic/',
    url: '././newpages/sources/inifty/iAtomic.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Dreams/',
    url: '././newpages/sources/inifty/Dreams.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/LightMetallic-iOS/',
    url: '././newpages/sources/inifty/LightMetallic-iOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Oyster/',
    url: '././newpages/sources/inifty/Oyster.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/SmoothPurple/',
    url: '././newpages/sources/inifty/SmoothPurple.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Magicwoodman/',
    url: '././newpages/sources/inifty/Magicwoodman.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Neon/',
    url: '././newpages/sources/inifty/Neon.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Sharpeye/',
    url: '././newpages/sources/inifty/Sharpeye.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WhiteDrawn/',
    url: '././newpages/sources/inifty/WhiteDrawn.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Emojis/',
    url: '././newpages/sources/inifty/Emojis.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/RetrofitiOS/',
    url: '././newpages/sources/inifty/RetrofitiOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ShinyPink/',
    url: '././newpages/sources/inifty/ShinyPink.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Hexstar/',
    url: '././newpages/sources/inifty/Hexstar.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iClassicPower/',
    url: '././newpages/sources/inifty/iClassicPower.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BlueWorld/',
    url: '././newpages/sources/inifty/BlueWorld.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Candy/',
    url: '././newpages/sources/inifty/Candy.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Wording/',
    url: '././newpages/sources/inifty/Wording.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/GreenonPink/',
    url: '././newpages/sources/inifty/GreenonPink.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Dent/',
    url: '././newpages/sources/inifty/Dent.html',
    options: {
      transition: 'f7-cover',
    },
  },



  // ===========Metawu ================

  {
    path: '/Metawu/',
    componentUrl: '././newpages/sources/metawu.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Metawu-sub/',
    url: '././newpages/sources/metawu/metawu.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== Zebra ================

  {
    path: '/Zebra/',
    componentUrl: '././newpages/sources/zebra.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Zebra-sub/',
    url: '././newpages/sources/Zebra/Zebra.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ===========Cydia ================

  {
    path: '/Cydia/',
    componentUrl: '././newpages/sources/cydia.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Cydia-sub/',
    url: '././newpages/sources/cydia/cydia.html',
    options: {
      transition: 'f7-cover',
    },
  },


    // ===========Cydia2 ================

    {
      path: '/Cydia2/',
      componentUrl: '././newpages/sources/cydia2.html',
      options: {
        transition: 'f7-cover',
      },
    },


    // ===========Cydia2 ================

    {
      path: '/CydiaBlack/',
      componentUrl: '././newpages/sources/cydiaBlack.html',
      options: {
        transition: 'f7-cover',
      },
    },


  // ===========Altlist ================

  {
    path: '/Altlist/',
    componentUrl: '././newpages/sources/Altlist.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Altlist-sub/',
    url: '././newpages/sources/Altlist/Altlist.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ===========Troll Apps ================

  {
    path: '/Trollapps/',
    componentUrl: '././newpages/sources/trollapps.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Trollapps-sub/',
    url: '././newpages/sources/TrollApps/Trollapps.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ===========Modmyiphone ================

  {
    path: '/Modmyiphone/',
    componentUrl: '././newpages/sources/Modmyiphone.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Modmyiphone-sub/',
    url: '././newpages/sources/Modmyiphone/Modmyiphone.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // ===========Misaka ================

  {
    path: '/Misaka/',
    componentUrl: '././newpages/sources/misaka.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/misaka-sub/',
    url: '././newpages/sources/Misaka/misaka.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // =========== Coolstore ================

  {
    path: '/Coolstore/',
    url: '././newpages/sources/coolstore.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Coolstore-sub/',
    url: '././newpages/sources/Coolstore/Coolstore.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== Theme Creator ================

  {
    path: '/ThemeCreator/',
    componentUrl: '././newpages/sources/ThemeCreator.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/kelico/',
    url: '././newpages/sources/ThemeCreator/kelico.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/luminaa/',
    url: '././newpages/sources/ThemeCreator/lumina.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/zyra/',
    url: '././newpages/sources/ThemeCreator/zyra.html',
    options: {
      transition: 'f7-cover',
    },
  },


// ========= themes ===================


{
  path: '/Themes/',
  componentUrl: '././newpages/sources/Themes.html',
  options: {
    transition: 'f7-cover',
  },
},



  // =========== Dynamic Wp ================

  {
    path: '/DynamicWp/',
    url: '././newpages/sources/DynamicWp.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/3dSH/',
    url: '././newpages/sources/DynamicWp/3DSpiderHanging.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Birdman/',
    url: '././newpages/sources/DynamicWp/BirdMan.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Cybelle/',
    url: '././newpages/sources/DynamicWp/Cybelle.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/BananaBonanza/',
    url: '././newpages/sources/DynamicWp/BananaBonanza.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BloodlustDrive/',
    url: '././newpages/sources/DynamicWp/BloodlustDrive.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/MiniMarvels/',
    url: '././newpages/sources/DynamicWp/MiniMarvels.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/Catcanvas/',
    url: '././newpages/sources/DynamicWp/Catcanvas.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/BlurryBliss/',
    url: '././newpages/sources/DynamicWp/BlurryBliss.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/FearFlick/',
    url: '././newpages/sources/DynamicWp/FearFlick.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/LunaLullaby/',
    url: '././newpages/sources/DynamicWp/LunaLullaby.html',
    options: {
      transition: 'f7-cover',
    },
  },



  // ===========Metawu ================

  {
    path: '/XColorDock/',
    url: '././newpages/sources/metawu/XColorDock.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Dye/',
    url: '././newpages/sources/metawu/Dye.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SoX/',
    url: '././newpages/sources/metawu/SoX.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SuperRed/',
    url: '././newpages/sources/metawu/SuperRed.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/BlackBrilliance/',
    url: '././newpages/sources/metawu/BlackBrilliance.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/WetPaintX/',
    url: '././newpages/sources/metawu/WetPaintX.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/WholeWhiteWalls2/',
    url: '././newpages/sources/metawu/WholeWhiteWalls2.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/ZenX/',
    url: '././newpages/sources/metawu/ZenX.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/MagicDockPretty/',
    url: '././newpages/sources/metawu/MagicDockPretty.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/ColorfulDock/',
    url: '././newpages/sources/metawu/ColorfulDock.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/ColorfulDock/',
    url: '././newpages/sources/metawu/ColorfulDock.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Xmoniwall/',
    url: '././newpages/sources/metawu/Xmoniwall.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/XdocCwall/',
    url: '././newpages/sources/metawu/XdocCwall.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Xdbwall/',
    url: '././newpages/sources/metawu/Xdbwall.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Harder/',
    url: '././newpages/sources/metawu/Harder.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Smoothy/',
    url: '././newpages/sources/metawu/Smoothy.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Laser/',
    url: '././newpages/sources/metawu/Laser.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Power/',
    url: '././newpages/sources/metawu/Power.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Lumina/',
    url: '././newpages/sources/metawu/Lumina.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Serenity/',
    url: '././newpages/sources/metawu/Serenity.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Transparent/',
    url: '././newpages/sources/metawu/Transparent.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Ray/',
    url: '././newpages/sources/metawu/Ray.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Absolute/',
    url: '././newpages/sources/metawu/Absolute.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Spring/',
    url: '././newpages/sources/metawu/Spring.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Darker/',
    url: '././newpages/sources/metawu/Darker.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Light/',
    url: '././newpages/sources/metawu/Light.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Outline/',
    url: '././newpages/sources/metawu/Outline.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Linear/',
    url: '././newpages/sources/metawu/Linear.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Modern/',
    url: '././newpages/sources/metawu/Modern.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Sky/',
    url: '././newpages/sources/metawu/Sky.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Magic/',
    url: '././newpages/sources/metawu/Magic.html',
    options: {
      transition: 'f7-cover',
    },
  },



  // =========== Ela ================

  {
    path: '/Ela/',
    componentUrl: '././newpages/sources/ela.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/thilini/',
    url: '././newpages/sources/Ela/thilini.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/redflower/',
    url: '././newpages/sources/Ela/redflower.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Megaos/',
    url: '././newpages/sources/Ela/Megaos.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Flat10/',
    url: '././newpages/sources/Ela/Flat10.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ColorTheme/',
    url: '././newpages/sources/Ela/ColorTheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BlackOrsi/',
    url: '././newpages/sources/Ela/BlackOrsi.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/BlackFlat/',
    url: '././newpages/sources/Ela/BlackFlat.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/Blackapple/',
    url: '././newpages/sources/Ela/Blackapple.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Atomic/',
    url: '././newpages/sources/Ela/Atomic.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/14Dark/',
    url: '././newpages/sources/Ela/14Dark.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/christmasred/',
    url: '././newpages/sources/Ela/christmasred.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/goldbar/',
    url: '././newpages/sources/Ela/goldbar.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/darkerbaloon/',
    url: '././newpages/sources/Ela/darkerbaloon.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/jusel/',
    url: '././newpages/sources/Ela/jusel.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/darkmetal/',
    url: '././newpages/sources/Ela/darkmetal.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/googlepixel2black/',
    url: '././newpages/sources/Ela/googlepixel2black.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/ikitcat/',
    url: '././newpages/sources/Ela/ikitcat.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/gradiento/',
    url: '././newpages/sources/Ela/gradiento.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/lumiya/',
    url: '././newpages/sources/Ela/lumiya.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/smilepink/',
    url: '././newpages/sources/Ela/smilepink.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Android/',
    url: '././newpages/sources/Ela/Android.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Black&Gold/',
    url: '././newpages/sources/Ela/black&gold.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/BirdyTheme/',
    url: '././newpages/sources/Ela/BirdyTheme.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/CircularIconTheme/',
    url: '././newpages/sources/Ela/CircularIconTheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BlackEight/',
    url: '././newpages/sources/Ela/BlackEight.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ClassGold/',
    url: '././newpages/sources/Ela/ClassGold.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Eos/',
    url: '././newpages/sources/Ela/Eos.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Econy/',
    url: '././newpages/sources/Ela/Econy.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/GooglePixelWhite/',
    url: '././newpages/sources/Ela/GooglePixelWhite.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/outlineok/',
    url: '././newpages/sources/Ela/outlineok.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/outlineok/',
    url: '././newpages/sources/Ela/outlineok.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/colorfacetheme/',
    url: '././newpages/sources/Ela/colorfacetheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/bigsur/',
    url: '././newpages/sources/Ela/bigsur.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/cinnatheme/',
    url: '././newpages/sources/Ela/cinnatheme.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ========== Depth Wallpapers =======

  {
    path: '/DepthWall/',
    url: '././newpages/sources/DepthWallpapersHome.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/DepthWallp/',
    url: '././newpages/sources/DepthWallpapers.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/DepthWallpLS/',
    url: '././newpages/sources/DepthWallpapersLS.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/TheKingCastle/',
    url: '././newpages/sources/DepthWallpapers/TheKingCastle.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/SleepingintheClouds/',
    url: '././newpages/sources/DepthWallpapers/SleepingintheClouds.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/RangeRover/',
    url: '././newpages/sources/DepthWallpapers/RangeRover.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SnowCoveredMountains/',
    url: '././newpages/sources/DepthWallpapers/SnowCoveredMountains.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MajesticBalloon/',
    url: '././newpages/sources/DepthWallpapers/MajesticBalloon.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ClassicMotorcycle/',
    url: '././newpages/sources/DepthWallpapers/ClassicMotorcycle.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Barbenheimer/',
    url: '././newpages/sources/DepthWallpapers/Barbenheimer.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/ModernArchitecture/',
    url: '././newpages/sources/DepthWallpapers/ModernArchitecture.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/PisaTower/',
    url: '././newpages/sources/DepthWallpapers/PisaTower.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Building/',
    url: '././newpages/sources/DepthWallpapers/Building.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // ========== Depth Wallpapers lock screen =======


  {
    path: '/HighwayLeading/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/HighwayLeading.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Lighthouse/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/Lighthouse.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Orange&WhiteBuilding/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/Orange&WhiteBuilding.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/RusticBuilding/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/RusticBuilding.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Snow-Capped/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/Snow-Capped.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SpacemanWallpaper/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/SpacemanWallpaper.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Batman/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/Batman.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/CoolYellow/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/CoolYellow.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/NarutoAnim/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/NarutoAnime.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/MinimaliOS/',
    url: '././newpages/sources/DepthWallpapers/DepthLock/MinialIos16.html',
    options: {
      transition: 'f7-cover',
    },
  },



  // =========== Flemino ================

  {
    path: '/Flemino/',
    componentUrl: '././newpages/sources/flemino.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // =========== Tools ================

  {
    path: '/tools/',
    componentUrl: '././newpages/sources/tools.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== Apple Hub ================

  {
    path: '/apple-hub/',
    componentUrl: '././newpages/sources/apple-hub.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== Emulator ================

  {
    path: '/Emulator/',
    componentUrl: '././newpages/sources/Emulator.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== KFD ================

  {
    path: '/KFD/',
    componentUrl: '././newpages/sources/kfd.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Cluckabunga/',
    url: '././newpages/sources/kfd/Cluckabunga.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Posi0nKFDA16/',
    url: '././newpages/sources/kfd/Posi0nKFD_A16.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Posi0nKFD/',
    url: '././newpages/sources/kfd/Posi0nKFD.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/PureKFD/',
    url: '././newpages/sources/kfd/PureKFD.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/SimpleKFD/',
    url: '././newpages/sources/kfd/SimpleKFD.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/SimpleKFD15/',
    url: '././newpages/sources/kfd/SimpleKFD15.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/KFD12mini/',
    url: '././newpages/sources/kfd/KFD12mini.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/KFDFontOverwrite/',
    url: '././newpages/sources/kfd/KFDFontOverwrite.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/KFDFontOverwritenon14Pro/',
    url: '././newpages/sources/kfd/KFDFontOverwritenon14Pro.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/KFDiPhone13/',
    url: '././newpages/sources/kfd/KFDiPhone13.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/KFDiPhone13Pro/',
    url: '././newpages/sources/kfd/KFDiPhone13Pro.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/KFDiPhone14Pro/',
    url: '././newpages/sources/kfd/KFDiPhone14Pro.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/KFDKanna14ProMax/',
    url: '././newpages/sources/kfd/KFDKanna14Promax.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/KFDKannaFontDestro/',
    url: '././newpages/sources/kfd/KFDKannaFontDestro.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Misaka-kfd/',
    url: '././newpages/sources/kfd/Misaka.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =========== 3rd party apps ================

  {
    path: '/3rdParty/',
     componentUrl: '././newpages/sources/3rd-party-apps.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // =========== online games ================

  {
    path: '/OnlineGames/',
    componentUrl: '././newpages/sources/OnlineGames.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // =========== show live themes ================

  {
    path: '/ShowLiveThemes/',
    componentUrl: '././newpages/sources/showlivethemes.html',
    options: {
      transition: 'f7-cover',
    },
  },



  // =========== Acutus ================

  {
    path: '/Acutus/',
    url: '././newpages/sources/acutus.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Acutus-sub/',
    url: '././newpages/sources/Acutus/acutus.html',
    options: {
      transition: 'f7-cover',
    },
  },





  // ===========Themes app ================


  {
    path: '/0Ground/',
    url: './newpages/themes/0Ground.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/NF3RR3D/',
    url: './newpages/themes/NF3RR3D.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/leven/',
    url: './newpages/themes/leven.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Aurai/',
    url: './newpages/themes/Aurai.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BlackLegum/',
    url: './newpages/themes/BlackLegum.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/blackors3/',
    url: './newpages/themes/black_ors3.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/1984/',
    url: './newpages/themes/1984.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/BigSur/',
    url: './newpages/themes/BigSur.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ChristmasSpecial/',
    url: './newpages/themes/ChristmasSpecial.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/ClassyGold/',
    url: './newpages/themes/ClassyGold.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Convergence/',
    url: './newpages/themes/Convergence.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Darken/',
    url: './newpages/themes/Darken.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Ecru/',
    url: './newpages/themes/Ecru.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Felicity/',
    url: './newpages/themes/Felicity.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Gold_V2/',
    url: './newpages/themes/Gold_V2.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/iOS7Classic/',
    url: './newpages/themes/iOS7Classic.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/justAdaRkTh3me/',
    url: './newpages/themes/justAdaRkTh3me.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Juwel/',
    url: './newpages/themes/Juwel.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Kotex/',
    url: './newpages/themes/Kotex.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/LotusRevised/',
    url: './newpages/themes/LotusRevised.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Lumi/',
    url: './newpages/themes/Lumi.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Mandolino/',
    url: './newpages/themes/Mandolino.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Milkshake/',
    url: './newpages/themes/Milkshake.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Nightlight/',
    url: './newpages/themes/Nightlight.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/NookPhone/',
    url: './newpages/themes/NookPhone.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Oreo/',
    url: './newpages/themes/Oreo.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/OutlineOS/',
    url: './newpages/themes/OutlineOS.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Oyster/',
    url: './newpages/themes/Oyster.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/PandemoniumCandy/',
    url: './newpages/themes/PandemoniumCandy.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Pavo/',
    url: './newpages/themes/Pavo.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Phosphorus/',
    url: './newpages/themes/Phosphorus.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Pollux/',
    url: './newpages/themes/Pollux.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Raketa/',
    url: './newpages/themes/Raketa.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Redboss/',
    url: './newpages/themes/Redboss.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Satina/',
    url: './newpages/themes/Satina.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Serendipity/',
    url: './newpages/themes/Serendipity.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Skeuo/',
    url: './newpages/themes/Skeuo.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Slushi/',
    url: './newpages/themes/Slushi.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Thine/',
    url: './newpages/themes/Thine.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Yumru/',
    url: './newpages/themes/Yumru.html',
    options: {
      transition: 'f7-cover',
    },
  },

  // =============================================
  // ==========show live themes===================
  // =======Lock screen themes====================

  {
    path: '/lstheme/',
    componentUrl: './newpages/category/showlivetheme/lockscreen/lockscreentheme.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/sk_LockRock_ls/',
    url: './newpages/category/showlivetheme/lockscreen/sk_LockRock_ls.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini42/',
    url: './newpages/category/showlivetheme/lockscreen/Zoomini42.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB189_evynw2/',
    url: './newpages/category/showlivetheme/lockscreen/JB189_evynw2.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/EliseSpark/',
    url: './newpages/category/showlivetheme/lockscreen/EliseSpark.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini65/',
    url: './newpages/category/showlivetheme/lockscreen/Zoomini65.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/sk_Zen_v1.8/',
    url: './newpages/category/showlivetheme/lockscreen/sk_Zen_v1.8.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini46/',
    url: './newpages/category/showlivetheme/lockscreen/Zoomini46.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/BKs_Simple_LS/',
    url: './newpages/category/showlivetheme/lockscreen/BKs_Simple_LS.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini13_ls/',
    url: './newpages/category/showlivetheme/lockscreen/Zoomini13_ls.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini52/',
    url: './newpages/category/showlivetheme/lockscreen/Zoomini52.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB169_ls/',
    url: './newpages/category/showlivetheme/lockscreen/JB169_ls.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // =============================================
  // ==========show live themes===================
  // =======Home screen themes====================

  {
    path: '/hstheme/',
    componentUrl: './newpages/category/showlivetheme/homescreen/homescreenthemes.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi51/',
    url: './newpages/category/showlivetheme/homescreen/Asmi51.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB111/',
    url: './newpages/category/showlivetheme/homescreen/JB111.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB170_FAlhmma/',
    url: './newpages/category/showlivetheme/homescreen/JB170_FAlhmma.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi58/',
    url: './newpages/category/showlivetheme/homescreen/Asmi58.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/EliseComfort/',
    url: './newpages/category/showlivetheme/homescreen/EliseComfort.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi86Light/',
    url: './newpages/category/showlivetheme/homescreen/Asmi86Light.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB145/',
    url: './newpages/category/showlivetheme/homescreen/JB145.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi87/',
    url: './newpages/category/showlivetheme/homescreen/Asmi87.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/CurtSWA48/',
    url: './newpages/category/showlivetheme/homescreen/CurtSWA48.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SWA46/',
    url: './newpages/category/showlivetheme/homescreen/SWA46.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini70/',
    url: './newpages/category/showlivetheme/homescreen/Zoomini70.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/EliseFluo_hs/',
    url: './newpages/category/showlivetheme/homescreen/EliseFluo_hs.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/skMapD_2/',
    url: './newpages/category/showlivetheme/homescreen/skMapD_2.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB150_FAlhmma/',
    url: './newpages/category/showlivetheme/homescreen/JB150_FAlhmma.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/EliseHM_Theme_HS/',
    url: './newpages/category/showlivetheme/homescreen/EliseHM_Theme_HS.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB209_tonielevisa/',
    url: './newpages/category/showlivetheme/homescreen/JB209_tonielevisa.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/CurtSWA27/',
    url: './newpages/category/showlivetheme/homescreen/CurtSWA27.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB211_ppickCH/',
    url: './newpages/category/showlivetheme/homescreen/JB211_ppickCH.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/ElisePrivate-Theme_HS/',
    url: './newpages/category/showlivetheme/homescreen/ElisePrivate-Theme_HS.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB147_hs/',
    url: './newpages/category/showlivetheme/homescreen/JB147_hs.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi85w/',
    url: './newpages/category/showlivetheme/homescreen/Asmi85w.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB159_daddykool/',
    url: './newpages/category/showlivetheme/homescreen/JB159_daddykool.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB2_simonjap63/',
    url: './newpages/category/showlivetheme/homescreen/JB2_simonjap63.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi49 Dark/',
    url: './newpages/category/showlivetheme/homescreen/Asmi49 Dark.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB113/',
    url: './newpages/category/showlivetheme/homescreen/JB113.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Asmi60/',
    url: './newpages/category/showlivetheme/homescreen/Asmi60.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB208_tonielevisa/',
    url: './newpages/category/showlivetheme/homescreen/JB208_tonielevisa.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB136/',
    url: './newpages/category/showlivetheme/homescreen/JB136.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB189_SK2/',
    url: './newpages/category/showlivetheme/homescreen/JJB189_SK2.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB202_tonielevisa/',
    url: './newpages/category/showlivetheme/homescreen/JB202_tonielevisa.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/JB203_ppickCH/',
    url: './newpages/category/showlivetheme/homescreen/JB203_ppickCH.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB215_ppickCH2/',
    url: './newpages/category/showlivetheme/homescreen/JB215_ppickCH2.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SWA55JEN/',
    url: './newpages/category/showlivetheme/homescreen/SWA55JEN.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB216_DaddyKool/',
    url: './newpages/category/showlivetheme/homescreen/JB216_DaddyKool.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB191_SK/',
    url: './newpages/category/showlivetheme/homescreen/JB191_SK.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Jsk_Falh_SK/',
    url: './newpages/category/showlivetheme/homescreen/sk_Falh_SK.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/sk_film/',
    url: './newpages/category/showlivetheme/homescreen/sk_film.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SWA63/',
    url: './newpages/category/showlivetheme/homescreen/SWA63.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SWA24mod/',
    url: './newpages/category/showlivetheme/homescreen/SWA24mod.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/JB71/',
    url: './newpages/category/showlivetheme/homescreen/JB71.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Swa65/',
    url: './newpages/category/showlivetheme/homescreen/Swa65.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini45/',
    url: './newpages/category/showlivetheme/homescreen/Zoomini45.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/SWA67/',
    url: './newpages/category/showlivetheme/homescreen/SWA67.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini40/',
    url: './newpages/category/showlivetheme/homescreen/Zoomini40.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Zoomini51/',
    url: './newpages/category/showlivetheme/homescreen/Zoomini51.html',
    options: {
      transition: 'f7-cover',
    },
  },





  // =============================================
  // =============Shortcuts Categories============
  // =============================================

  {
    path: '/ShortcutTweak/',
    componentUrl: './newpages/shortcuts/ShortcutTweaks.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/popular/',
    componentUrl: './newpages/shortcuts/popular.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/photos/',
    componentUrl: './newpages/shortcuts/photos.html',
    options: {
      transition: 'f7-cover',
    },
  },



  {
    path: '/entertainment/',
    componentUrl: './newpages/shortcuts/entertainment.html',
    options: {
      transition: 'f7-cover',
    },
  },


  {
    path: '/Medical/',
    componentUrl: './newpages/shortcuts/medical.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Travel/',
    componentUrl: './newpages/shortcuts/Travel.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/DevTool/',
    componentUrl: './newpages/shortcuts/DevTool.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/widgets/',
    componentUrl: './newpages/shortcuts/widgets.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/shortcutGames/',
    componentUrl: './newpages/shortcuts/shortcutGames.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Productivity/',
    componentUrl: './newpages/shortcuts/Productivity.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Education/',
    componentUrl: './newpages/shortcuts/Education.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/GDesigns/',
    componentUrl: './newpages/shortcuts/GDesigns.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Kids/',
    componentUrl: './newpages/shortcuts/Kids.html',
    options: {
      transition: 'f7-cover',
    },
  },



  // =============================
  // =============Menu============
  // =============================

  {
    path: '/checkVersion/',
    url: './newpages/menus/checkversions.html',

    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/otaBlocker/',
    url: './newpages/menus/otaBlocker.html',

    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Privacy/',
    url: './newpages/menus/Privacy.html',

    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/TermsCon/',
    url: './newpages/menus/TermsCon.html',

    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/Disclaimer/',
    url: './newpages/menus/Disclaimer.html',

    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/AboutCydia/',
    url: './newpages/menus/AboutCydia.html',

    options: {
      transition: 'f7-cover',
    },
  },






























































































  // changes app list

  {
    path: '/changesapp-1/',
    url: './newpages/changeslist/changesapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/changesapp-2/',
    url: './newpages/changesapp2.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/changesapp-3/',
    componentUrl: './newpages/changeslist/changesapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/changesapp-4/',
    componentUrl: './newpages/changeslist/changesapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/changesapp-5/',
    componentUrl: './newpages/changeslist/changesapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/changesapp-6/',
    componentUrl: './newpages/changeslist/changesapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/changesapp-7/',
    componentUrl: './newpages/changeslist/changesapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },

  {
    path: '/userapp1/',
    url: './newpages/userapp1.html',
    options: {
      transition: 'f7-cover',
    },
  },


  // F7 Components

  {
    path: '/accordion/',
    url: './pages/accordion.html',
  },
  {
    path: '/action-sheet/',
    componentUrl: './pages/action-sheet.html',
  },
  {
    path: '/appbar/',
    componentUrl: './pages/appbar.html',
  },
  {
    path: '/area-chart/',
    componentUrl: './pages/area-chart.html',
  },
  {
    path: '/autocomplete/',
    componentUrl: './pages/autocomplete.html',
  },
  {
    path: '/badge/',
    url: './pages/badge.html',
  },
  {
    path: '/buttons/',
    componentUrl: './pages/buttons.html',
  },
  {
    path: '/calendar/',
    componentUrl: './pages/calendar.html',
  },
  {
    path: '/calendar-page/',
    componentUrl: './pages/calendar-page.html',
  },
  {
    path: '/cards/',
    url: './pages/cards.html',
  },
  {
    path: '/cards-expandable/',
    url: './pages/cards-expandable.html',
  },
  {
    path: '/checkbox/',
    componentUrl: './pages/checkbox.html',
  },
  {
    path: '/chips/',
    componentUrl: './pages/chips.html',
  },
  {
    path: '/color-picker/',
    componentUrl: './pages/color-picker.html',
  },
  {
    path: '/contacts-list/',
    url: './pages/contacts-list.html',
  },
  {
    path: '/content-block/',
    url: './pages/content-block.html',
  },
  {
    path: '/data-table/',
    componentUrl: './pages/data-table.html',
  },
  {
    path: '/dialog/',
    componentUrl: './pages/dialog.html',
  },
  {
    path: '/elevation/',
    url: './pages/elevation.html',
  },
  {
    path: '/fab/',
    url: './pages/fab.html',
  },
  {
    path: '/fab-morph/',
    url: './pages/fab-morph.html',
  },
  {
    path: '/form-storage/',
    url: './pages/form-storage.html',
  },
  {
    path: '/gauge/',
    componentUrl: './pages/gauge.html',
  },
  {
    path: '/grid/',
    url: './pages/grid.html',
  },
  {
    path: '/icons/',
    componentUrl: './pages/icons.html',
  },
  {
    path: '/infinite-scroll/',
    componentUrl: './pages/infinite-scroll.html',
  },
  {
    path: '/inputs/',
    url: './pages/inputs.html',
  },
  {
    path: '/lazy-load/',
    url: './pages/lazy-load.html',
  },
  {
    path: '/list/',
    url: './pages/list.html',
  },
  {
    path: '/list-index/',
    componentUrl: './pages/list-index.html',
  },
  {
    path: '/login-screen/',
    componentUrl: './pages/login-screen.html',
  },
  {
    path: '/login-screen-page/',
    componentUrl: './pages/login-screen-page.html',
  },
  {
    path: '/menu/',
    componentUrl: './pages/menu.html',
  },
  {
    path: '/menu-list/',
    componentUrl: './pages/menu-list.html',
  },
  {
    path: '/messages/',
    componentUrl: './pages/messages.html',
  },
  {
    path: '/navbar/',
    url: './pages/navbar.html',
  },
  {
    path: '/navbar-hide-scroll/',
    url: './pages/navbar-hide-scroll.html',
  },
  {
    path: '/notifications/',
    componentUrl: './pages/notifications.html',
  },
  {
    path: '/panel/',
    url: './pages/panel.html',
  },
  {
    path: '/photo-browser/',
    componentUrl: './pages/photo-browser.html',
  },
  {
    path: '/picker/',
    componentUrl: './pages/picker.html',
  },
  {
    path: '/pie-chart/',
    componentUrl: './pages/pie-chart.html',
  },
  {
    path: '/popup/',
    componentUrl: './pages/popup.html',
  },
  {
    path: '/popover/',
    url: './pages/popover.html',
  },
  {
    path: '/preloader/',
    componentUrl: './pages/preloader.html',
  },
  {
    path: '/progressbar/',
    componentUrl: './pages/progressbar.html',
  },
  {
    path: '/pull-to-refresh/',
    componentUrl: './pages/pull-to-refresh.html',
  },
  {
    path: '/radio/',
    url: './pages/radio.html',
  },
  {
    path: '/range/',
    componentUrl: './pages/range.html',
  },
  {
    path: '/searchbar/',
    url: './pages/searchbar.html',
  },
  {
    path: '/searchbar-expandable/',
    url: './pages/searchbar-expandable.html',
  },
  {
    path: '/sheet-modal/',
    componentUrl: './pages/sheet-modal.html',
  },
  {
    path: '/skeleton/',
    componentUrl: './pages/skeleton.html',
  },
  {
    path: '/smart-select/',
    url: './pages/smart-select.html',
  },
  {
    path: '/sortable/',
    url: './pages/sortable.html',
  },
  {
    path: '/stepper/',
    componentUrl: './pages/stepper.html',
  },
  {
    path: '/subnavbar/',
    url: './pages/subnavbar.html',
  },
  {
    path: '/subnavbar-title/',
    url: './pages/subnavbar-title.html',
  },
  {
    path: '/swiper/',
    url: './pages/swiper.html',
    routes: [
      {
        path: 'swiper-horizontal/',
        url: './pages/swiper-horizontal.html',
      },
      {
        path: 'swiper-vertical/',
        url: './pages/swiper-vertical.html',
      },
      {
        path: 'swiper-space-between/',
        url: './pages/swiper-space-between.html',
      },
      {
        path: 'swiper-multiple/',
        url: './pages/swiper-multiple.html',
      },
      {
        path: 'swiper-nested/',
        url: './pages/swiper-nested.html',
      },
      {
        path: 'swiper-loop/',
        url: './pages/swiper-loop.html',
      },
      {
        path: 'swiper-3d-cube/',
        url: './pages/swiper-3d-cube.html',
      },
      {
        path: 'swiper-3d-coverflow/',
        url: './pages/swiper-3d-coverflow.html',
      },
      {
        path: 'swiper-3d-flip/',
        url: './pages/swiper-3d-flip.html',
      },
      {
        path: 'swiper-fade/',
        url: './pages/swiper-fade.html',
      },
      {
        path: 'swiper-scrollbar/',
        url: './pages/swiper-scrollbar.html',
      },
      {
        path: 'swiper-gallery/',
        componentUrl: './pages/swiper-gallery.html',
      },
      {
        path: 'swiper-custom-controls/',
        url: './pages/swiper-custom-controls.html',
      },
      {
        path: 'swiper-parallax/',
        url: './pages/swiper-parallax.html',
      },
      {
        path: 'swiper-lazy/',
        url: './pages/swiper-lazy.html',
      },
      {
        path: 'swiper-pagination-progress/',
        url: './pages/swiper-pagination-progress.html',
      },
      {
        path: 'swiper-pagination-fraction/',
        url: './pages/swiper-pagination-fraction.html',
      },
      {
        path: 'swiper-zoom/',
        url: './pages/swiper-zoom.html',
      },
    ],
  },
  {
    path: '/swipeout/',
    componentUrl: './pages/swipeout.html',
  },
  {
    path: '/tabs/',
    url: './pages/tabs.html',
  },
  {
    path: '/tabs-static/',
    url: './pages/tabs-static.html',
  },
  {
    path: '/tabs-animated/',
    url: './pages/tabs-animated.html',
  },
  {
    path: '/tabs-swipeable/',
    url: './pages/tabs-swipeable.html',
  },
  {
    path: '/tabs-routable/',
    url: './pages/tabs-routable.html',
    tabs: [
      {
        path: '/',
        id: 'tab1',
        content: `
        <div class="block">
          <p>Tab 1 content</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ullam enim quia molestiae facilis laudantium voluptates obcaecati officia cum, sit libero commodi. Ratione illo suscipit temporibus sequi iure ad laboriosam accusamus?</p>
          <p>Saepe explicabo voluptas ducimus provident, doloremque quo totam molestias! Suscipit blanditiis eaque exercitationem praesentium reprehenderit, fuga accusamus possimus sed, sint facilis ratione quod, qui dignissimos voluptas! Aliquam rerum consequuntur deleniti.</p>
          <p>Totam reprehenderit amet commodi ipsum nam provident doloremque possimus odio itaque, est animi culpa modi consequatur reiciendis corporis libero laudantium sed eveniet unde delectus a maiores nihil dolores? Natus, perferendis.</p>
        </div>
        `,
      },
      {
        path: '/tab2/',
        id: 'tab2',
        content: `
        <div class="block">
          <p>Tab 2 content</p>
          <p>Suscipit, facere quasi atque totam. Repudiandae facilis at optio atque, rem nam, natus ratione cum enim voluptatem suscipit veniam! Repellat, est debitis. Modi nam mollitia explicabo, unde aliquid impedit! Adipisci!</p>
          <p>Deserunt adipisci tempora asperiores, quo, nisi ex delectus vitae consectetur iste fugiat iusto dolorem autem. Itaque, ipsa voluptas, a assumenda rem, dolorum porro accusantium, officiis veniam nostrum cum cumque impedit.</p>
          <p>Laborum illum ipsa voluptatibus possimus nesciunt ex consequatur rem, natus ad praesentium rerum libero consectetur temporibus cupiditate atque aspernatur, eaque provident eligendi quaerat ea soluta doloremque. Iure fugit, minima facere.</p>
        </div>
        `,
      },
      {
        path: '/tab3/',
        id: 'tab3',
        content: `
        <div class="block">
          <p>Tab 3 content</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ullam enim quia molestiae facilis laudantium voluptates obcaecati officia cum, sit libero commodi. Ratione illo suscipit temporibus sequi iure ad laboriosam accusamus?</p>
          <p>Deserunt adipisci tempora asperiores, quo, nisi ex delectus vitae consectetur iste fugiat iusto dolorem autem. Itaque, ipsa voluptas, a assumenda rem, dolorum porro accusantium, officiis veniam nostrum cum cumque impedit.</p>
          <p>Laborum illum ipsa voluptatibus possimus nesciunt ex consequatur rem, natus ad praesentium rerum libero consectetur temporibus cupiditate atque aspernatur, eaque provident eligendi quaerat ea soluta doloremque. Iure fugit, minima facere.</p>
        </div>
        `,
      },
    ],
  },
  {
    path: '/text-editor/',
    componentUrl: './pages/text-editor.html',
  },
  {
    path: '/toast/',
    componentUrl: './pages/toast.html',
  },
  {
    path: '/toggle/',
    url: './pages/toggle.html',
  },
  {
    path: '/toolbar-tabbar/',
    componentUrl: './pages/toolbar-tabbar.html',
    routes: [
      {
        path: 'tabbar/',
        componentUrl: './pages/tabbar.html',
      },
      {
        path: 'tabbar-labels/',
        componentUrl: './pages/tabbar-labels.html',
      },
      {
        path: 'tabbar-scrollable/',
        componentUrl: './pages/tabbar-scrollable.html',
      },
      {
        path: 'toolbar-hide-scroll/',
        url: './pages/toolbar-hide-scroll.html',
      },
    ],
  },
  {
    path: '/tooltip/',
    componentUrl: './pages/tooltip.html',
  },
  {
    path: '/treeview/',
    componentUrl: './pages/treeview.html',
  },
  {
    path: '/timeline/',
    url: './pages/timeline.html',
  },
  {
    path: '/timeline-vertical/',
    url: './pages/timeline-vertical.html',
  },
  {
    path: '/timeline-horizontal/',
    url: './pages/timeline-horizontal.html',
  },
  {
    path: '/timeline-horizontal-calendar/',
    url: './pages/timeline-horizontal-calendar.html',
  },
  {
    path: '/virtual-list/',
    componentUrl: './pages/virtual-list.html',
  },
  {
    path: '/virtual-list-vdom/',
    componentUrl: './pages/virtual-list-vdom.html',
  },
  {
    path: '/vi/',
    componentUrl: './pages/vi.html',
  },

  // Color Themes
  {
    path: '/color-themes/',
    componentUrl: './pages/color-themes.html',
  },

  // Effects
  {
    path: '/page-transitions/',
    componentUrl: './pages/page-transitions.html',
  },
  {
    path: '/page-transitions/:effect',
    componentUrl: './pages/page-transitions-effect.html',
  },

  // Page Loaders
  {
    path: '/page-loader-component/:user/:userId/:posts/:postId/',
    componentUrl: './pages/page-loader-component.html',
  },
  {
    path: '/master-detail/',
    url: './pages/master-detail-master.html',
    master: true,
    detailRoutes: [
      {
        path: '/master-detail/:id/',
        componentUrl: './pages/master-detail-detail.html',
      },
    ],
  },

  // Default route (404 page). MUST BE THE LAST
  {
    path: '(.*)',
    url: './pages/404.html',
  },
];
