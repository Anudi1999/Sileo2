
function InstallNowApp(DownAppID){
    var DownID =DownAppID;

    var AppData = [

    // =====================
    // ====Tweaks apps======
    // =====================

        {
        //ShowBoard
            AppId: 1,
            DownLink: 'https://www.icloud.com/shortcuts/bd48457dbc114682b815eb90ce0c21b1'

        },

        {
        //Wetr
            AppId: 2,
            DownLink: 'https://www.icloud.com/shortcuts/f6dbbb467d524fd68e7e921f3ba0f78d'

        },

        {
        //ClassicaLS 15
            AppId: 3,
            DownLink: 'https://www.icloud.com/shortcuts/7224c650724d48548ec40133e60f924c'

        },

        {
        //ClassicaLS 14
            AppId: 4,
            DownLink: 'https://www.icloud.com/shortcuts/51a8c49b73ab48d5a916db4c244ab1d4'
    
        },

        {
        //Vertiblur
            AppId: 5,
            DownLink: 'https://www.icloud.com/shortcuts/d17f4584ba9d4318bdf05db39eb14b78'
        
        },

        {
        //Showdock
            AppId: 6,
            DownLink: 'https://www.icloud.com/shortcuts/4ff3b1807e5d454c91b88f4e6c48875f'
            
        },

        {
        //Showcase
            AppId: 7,
            DownLink: 'https://www.icloud.com/shortcuts/6d3c83b50e3844b98584a79130836119'
                
        },

        {
        //OPTear
            AppId: 8,
            DownLink: 'https://www.icloud.com/shortcuts/f03e4ea2fa6d455e80c24b306ec10fd0'
                    
        },

        {
        //ShowAE
            AppId: 9,
            DownLink: 'https://www.icloud.com/shortcuts/fc80fe34459d4cd4840c017fc0ec3011'
                        
        },

        {
        //WeatherHTML
            AppId: 10,
            DownLink: 'https://www.icloud.com/shortcuts/f3c3106dcd304abc85fb7104824833d0'
                            
        },

        {
        //YoorWeather
            AppId: 11,
            DownLink: 'https://www.icloud.com/shortcuts/c252c899ffd74792b07277ef8390f544'
                                
        },

        {
        //HTMLSandbox
            AppId: 12,
            DownLink: 'https://www.icloud.com/shortcuts/6b5e74c744b04df38610c95044ee9e61'
                                    
        },

        {
        //ExportJBIcons
            AppId: 13,
            DownLink: 'https://www.icloud.com/shortcuts/1933bebdc7294d929e8f22418e9b97db'
                                        
        },

        {
        //AutoFlooder
            AppId: 14,
            DownLink: 'https://www.icloud.com/shortcuts/9388ed9cb8914f98922a2e3d9269abdc'
                                            
        },

        {
        //SetasWallpaper
            AppId: 15,
            DownLink: 'https://www.icloud.com/shortcuts/8da5f2ac9b3241179892651bba7d55ec'
                                                
        },

        {
        //BlurredBGFrame
            AppId: 16,
            DownLink: 'https://www.icloud.com/shortcuts/2619dea39a584bde95825ce7283d880a'
                                                    
        },

        {
        //JBTools
            AppId: 17,
            DownLink: 'https://www.icloud.com/shortcuts/c085ae8111e042209c5f887146e352d3'
                                                        
        },

        {
        //OverlayXR
            AppId: 18,
            DownLink: 'https://www.icloud.com/shortcuts/c085ae8111e042209c5f887146e352d3'
                                                            
        },


    // =====================
    // ====Themes apps======
    // =====================

        {
        //black_ors3
            AppId: 19,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Black_Ors_3.mobileconfig'
                                                                
        },

        {
        //1984
            AppId: 20,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/1984.mobileconfig'
                                                                    
        },

        {
        //BigSur
            AppId: 21,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Big_Sur.mobileconfig'
                                                                        
        },

        {
        //Christmas Special
            AppId: 22,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Christmas_Special_Red.mobileconfig'
                                                                            
        },

        {
        //ClassyGold
            AppId: 23,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/ClassyGold.mobileconfig'
                                                                                
        },

        {
        //Convergence
            AppId: 24,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Convergence.mobileconfig'
                                                                                    
        },

        {
        //Darken
            AppId: 25,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Darken.mobileconfig'
                                                                                        
        },

        {
        //Ecru
            AppId: 26,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Ecru.mobileconfig'
                                                                                            
        },

        {
        //Felicity
            AppId: 27,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Felicity.mobileconfig'
                                                                                                
        },

        {
        //Gold_V2
            AppId: 28,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Gold_V2.mobileconfig'
                                                                                                    
        },

        {
        //iOS 7 Classic
            AppId: 29,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/iOS_7_Classic.mobileconfig'
                                                                                                        
        },

        {
        //justAdaRkTh3me
            AppId: 30,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/justAdaRkTh3me.mobileconfig'
                                                                                                            
        },

        {
        //Juwel
            AppId: 31,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Juwel.mobileconfig'
                                                                                                                
        },

        {
        //Kotex
            AppId: 32,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/kotex.mobileconfig'
                                                                                                                    
        },

        {
        //LotusRevised
            AppId: 33,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Lotus_Revised.mobileconfig'
                                                                                                                        
        },

        {
        //Lumi
            AppId: 34,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Lumi.mobileconfig'
                                                                                                                            
        },

        {
        //Mandolino
            AppId: 35,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Mandolino.mobileconfig'
                                                                                                                                
        },

        {
        //Milkshake
            AppId: 36,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Milkshake.mobileconfig'
                                                                                                                                    
        },

        {
        //Nightlight
            AppId: 37,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Nightlight.mobileconfig'
                                                                                                                                        
        },

        {
        //NookPhone
            AppId: 38,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/NookPhone.mobileconfig'
                                                                                                                                            
        },

        {
        //Oreo
            AppId: 39,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Oreo.mobileconfig'
                                                                                                                                                
        },

        {
        //OutlineOS
            AppId: 40,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/OutlineOS.mobileconfig'
                                                                                                                                                    
        },

        {
        //Oyster
            AppId: 41,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Oyster.mobileconfig'
                                                                                                                                                        
        },

        {
        //PandemoniumCandy
            AppId: 42,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Pandemonium_Candy.mobileconfig'
                                                                                                                                                            
        },

        {
        //Pavo
            AppId: 43,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Pavo.mobileconfig'
                                                                                                                                                                
        },

        {
        //Phosphorus
            AppId: 44,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Phosphorus.mobileconfig'
                                                                                                                                                                    
        },

        {
        //Pollux
            AppId: 45,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Pollux.mobileconfig'
                                                                                                                                                                        
        },

        {
        //Raketa
            AppId: 46,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Raketa.mobileconfig'
                                                                                                                                                                            
        },

        {
        //Redboss
            AppId: 47,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Redboss.mobileconfig'
                                                                                                                                                                                
        },

        {
        //Satina
            AppId: 48,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Satina.mobileconfig'
                                                                                                                                                                                    
        },

        {
        //Serendipity
            AppId: 49,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Serendipity.mobileconfig'
                                                                                                                                                                                        
        },

        {
        //Skeuo
            AppId: 50,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Skeuo.mobileconfig'
                                                                                                                                                                                            
        },

        {
        //Slushi
            AppId: 51,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Slushi.mobileconfig'
                                                                                                                                                                                                
        },

        {
        //Thine
            AppId: 52,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Thine.mobileconfig'
                                                                                                                                                                                                    
        },

        {
        //Yumru
            AppId: 53,
            DownLink: 'https://cydia2.com/installprofile/themeinstall/Yumru.mobileconfig'
                                                                                                                                                                                                        
        },

    // ========================
    // ====Jb app Manages======
    // ========================

        {
        //Zeon
            AppId: 54,
            DownLink: 'http://zeon-app.xyz/app/secure/zeonfree.mobileconfig'
                                                                                                                                                                                                            
        },
        {

        //Hexxa Plus
        AppId: 55,
        DownLink: 'http://install.zjailbreak.com/app/zjailbreak/14/zf/secure/repoextractor.mobileconfig'
                                                                                                                                                                                                        
        },

        {

        //zJailbreak Pro
        AppId: 56,
        DownLink: 'https://install.zjailbreak.com/app/zjailbreak/secure/pro/zf.mobileconfig'
                                                                                                                                                                                                            
        },

        {

        //Bregxi Full
        AppId: 57,
        DownLink: 'http://xn--49s43ec10b3on.com/files/bregxi/secure/bregxi.mobileconfig'
                                                                                                                                                                                                                
        },

        {

        //Zylon
        AppId: 58,
        DownLink: 'http://zylonapp.com/zylon/app/secure/zf.mobileconfig'
                                                                                                                                                                                                                    
        },

    // ========================
    // =========3rd apps=======
    // ========================
        
        {

        //TweakBox
        AppId: 59,
        DownLink: 'https://cydia2.com/installprofile/third-party/TweakBox.mobileconfig'
                                                                                                                                                                                                                        
        },

        {

        //Appvalley
        AppId: 60,
        DownLink: 'https://cydia2.com/installprofile/third-party/appvalley.mobileconfig'
                                                                                                                                                                                                                            
        },

        {

        //TutuApp-Lite
        AppId: 61,
        DownLink: 'https://cydia2.com/installprofile/third-party/signTutuAppLite_en.mobileconfig'
                                                                                                                                                                                                                                
        },

        //{

        //iOSHaven
        //AppId: 62,
        //DownLink: 'https://cydia2.com/installprofile/third-party/'
                                                                                                                                                                                                                                    
        //},

        {

        //FtOS
        AppId: 63,
        DownLink: 'https://cydia2.com/installprofile/third-party/ftos12vn.mobileconfig'
                                                                                                                                                                                                                                        
        },

        {

        //Flekstore
        AppId: 64,
        DownLink: 'https://flekstore.com/client/index/'
                                                                                                                                                                                                                                            
        },

        {

        //TopStore
        AppId: 65,
        DownLink: 'https://cydia2.com/installprofile/third-party/TopStore-1.mobileconfig'
                                                                                                                                                                                                                                                
        },

        {

        //Pandahelperlite
        AppId: 66,
        DownLink: 'https://cydia2.com/installprofile/third-party/panda-helperlite.mobileconfig'
                                                                                                                                                                                                                                                    
        },

        {

        //Emus4u
        AppId: 67,
        DownLink: 'https://cydia2.com/installprofile/third-party/Emus4u.mobileconfig'
                                                                                                                                                                                                                                                        
        },

        {

        //TweakDoor
        AppId: 68,
        DownLink: 'https://cydia2.com/installprofile/third-party/Tweakdoor.mobileconfig'
                                                                                                                                                                                                                                                            
        },

    // ========================
    // ======iOS Launchers=====
    // ========================

        {

        //Winmobia
        AppId: 69,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/winmobia.mobileconfig'
                                                                                                                                                                                                                                                            
        },

        {

        //Raizer
        AppId: 70,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/raizer.mobileconfig'
                                                                                                                                                                                                                                                                
        },

        {

        //Pearl Effect
        AppId: 71,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/pearleffect.mobileconfig'
                                                                                                                                                                                                                                                                    
        },

        {
        //Iceburg
        AppId: 72,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/iceburg.mobileconfig'
                                                                                                                                                                                                                                                                    
        },

        {
        //Pointview
        AppId: 73,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/pointview.mobileconfig'
                                                                                                                                                                                                                                                                        
        },

        {
        //iOrange
        AppId: 74,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/iorange.mobileconfig'
                                                                                                                                                                                                                                                                            
        },

        {
        //RainyDrops
        AppId: 75,
        DownLink: 'http://files.iextras.org/app/12/dreamstore/secure/rainydrops.mobileconfig'
                                                                                                                                                                                                                                                                                
        },

    // ===========================
    // =========Computer OS=======
    // ===========================

        {
        //Ubuntu
        AppId: 76,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/ubuntu.mobileconfig'
                                                                                                                                                                                                                                                                                
        },

        {
        //Mac lion
        AppId: 77,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/mac-lion.mobileconfig'
                                                                                                                                                                                                                                                                                    
        },

        {
        //OSJS
        AppId: 78,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/os-js.mobileconfig'
                                                                                                                                                                                                                                                                                        
        },

        {
        //Webfig
        AppId: 79,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/webfig.mobileconfig'
                                                                                                                                                                                                                                                                                            
        },

        {
        //MacintoshOS 8.6
        AppId: 80,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/mac-os8.mobileconfig'
                                                                                                                                                                                                                                                                                                
        },

        {
        //MacintoshOS 9.2
        AppId: 81,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/mac-os9.mobileconfig'
                                                                                                                                                                                                                                                                                                    
        },

        {
        //MacintoshOS X
        AppId: 82,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/mac-osx104.mobileconfig'
                                                                                                                                                                                                                                                                                                        
        },

        {
        //Windows 95a
        AppId: 83,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-95a.mobileconfig'
                                                                                                                                                                                                                                                                                                            
        },

        {
        //Windows 95c
        AppId: 84,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-95c.mobileconfig'
                                                                                                                                                                                                                                                                                                                
        },

        {
        //Windows98
        AppId: 85,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-98.mobileconfig'
                                                                                                                                                                                                                                                                                                                    
        },

        {
        //Windows98SE
        AppId: 86,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-98-se.mobileconfig'
                                                                                                                                                                                                                                                                                                                        
        },

        {
        //Windows ME
        AppId: 87,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-me.mobileconfig'
                                                                                                                                                                                                                                                                                                                            
        },

        {
        //Windows NT4
        AppId: 88,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-nt4.mobileconfig'
                                                                                                                                                                                                                                                                                                                                
        },

        {
        //Windows2000
        AppId: 89,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-2000.mobileconfig'
                                                                                                                                                                                                                                                                                                                                    
        },

        {
        //Windows Xp
        AppId: 90,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-xp.mobileconfig'
                                                                                                                                                                                                                                                                                                                                        
        },

        {
        //Windows Xp Pro
        AppId: 91,
        DownLink: 'http://iextras.org/zjailbreak/apps/secure/os/windows-xp-sp2.mobileconfig'
                                                                                                                                                                                                                                                                                                                                            
        },

    // ============================
    // =========Online Games=======
    // ============================

        {
        //TableTennis
        AppId: 92,
        DownLink: 'https://games.cdn.famobi.com/html5games/t/table-tennis-world-tour/v240/?fg_domain=play.famobi.com&fg_aid=A1000-1&fg_uid=8c8e5fc6-7e38-47ab-96eb-150276e79ef8&fg_pid=4638e320-4444-4514-81c4-d80a8c662371&fg_beat=478&original_ref=https%3A%2F%2Fhtml5games.com%2F'
                                                                                                                                                                                                                                                                                                                                            
        },

        {
        //trucktrials
        AppId: 93,
        DownLink: 'https://games.cdn.famobi.com/html5games/t/truck-trials/v500/?fg_domain=play.famobi.com&fg_aid=A1000-1&fg_uid=e56b8aaa-86e9-4d9f-9ea1-3822a3021716&fg_pid=4638e320-4444-4514-81c4-d80a8c662371&fg_beat=502&original_ref=https%3A%2F%2Fhtml5games.com%2F'
                                                                                                                                                                                                                                                                                                                                                
        },

        {
        //motofury
        AppId: 94,
        DownLink: 'https://games.cdn.famobi.com/html5games/m/moto-fury/v060/?fg_domain=play.famobi.com&fg_aid=A1000-1&fg_uid=7c0efd17-b355-4e57-935e-7661b109a98c&fg_pid=4638e320-4444-4514-81c4-d80a8c662371&fg_beat=493&original_ref=https%3A%2F%2Fhtml5games.com%2F'
                                                                                                                                                                                                                                                                                                                                                    
        },

        {
        //BoatBattles
        AppId: 95,
        DownLink: 'https://games.cdn.famobi.com/html5games/b/boat-battles/v070/?fg_domain=play.famobi.com&fg_aid=A1000-1&fg_uid=79fb2d91-3c76-4850-aa23-c03b1c94a27a&fg_pid=4638e320-4444-4514-81c4-d80a8c662371&fg_beat=498&original_ref=https%3A%2F%2Fhtml5games.com%2F'
                                                                                                                                                                                                                                                                                                                                                        
        },

        {
        //JungleRoller
        AppId: 96,
        DownLink: 'https://games.cdn.famobi.com/html5games/j/jungle-roller/v070/?fg_domain=play.famobi.com&fg_aid=A1000-1&fg_uid=b0d51f40-1a02-4c45-93d1-8d7fb564d301&fg_pid=4638e320-4444-4514-81c4-d80a8c662371&fg_beat=343&original_ref=https%3A%2F%2Fhtml5games.com%2F'
                                                                                                                                                                                                                                                                                                                                                            
        },

        {
        //EightBallClassic
        AppId: 97,
        DownLink: 'https://games.cdn.famobi.com/html5games/0/8-ball-billiards-classic/v240/?fg_domain=play.famobi.com&fg_aid=A1000-1&fg_uid=82038e98-d4e1-46dd-8de9-1460d1395eab&fg_pid=4638e320-4444-4514-81c4-d80a8c662371&fg_beat=382&original_ref=https%3A%2F%2Fhtml5games.com%2F'
                                                                                                                                                                                                                                                                                                                                                                
        },


    //homeTop App

        {
        //Water Eject
        AppId: 98,
        DownLink: 'https://www.icloud.com/shortcuts/4cf3c997994047349d124ef1f8273edb'
                                                                                                                                                                                                                                                                                                                                                                
        },


    // menu app

        {
        //OTA Blocker
        AppId: 99,
        DownLink: 'https://cydia2.com/installprofile/otablocker/OTA-Blocker.mobileconfig'
                                                                                                                                                                                                                                                                                                                                                                
        },


            
        
 

    ];


    for (var z = 0; z < AppData.length; z++) {

        if (DownID==AppData[z].AppId) {
            
            window.open(AppData[z].DownLink);
            //window.location.href = 'AppData[z].DownLink';
            break;
        }
    }

}


