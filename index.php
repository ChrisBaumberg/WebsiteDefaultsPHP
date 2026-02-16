<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="stylesheet" href="css/style.css">-->
    <script defer src="scripts/main.js"></script>
    <title>Website-Defaults</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: rgba(255,180,20,0.1)
        }
        h1{
            text-align: center;
        }
                /* --- Hilfsklassen ---*/

        .standard-container{
            display: flex;

        }

        .spacer-big{
            height: 50px;

        }

        /* --- Top Line --- */

        .logo{
            display: flex;
            font-size: 24px;
            border-radius: 50%;
            border-style: solid;
            min-width: 24px;
            min-height: 24px;
            position: relative;
            float: left;
            padding: 8px;
            background-color: yellowgreen;
            color: white;
            align-items: center;
            justify-content: center;
        }
        .logo a{
            text-decoration: none;
            color: white;
        }
        .logo img{
            display: flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
        }
        .topline{
            background-color: orange;
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 80px;
            box-shadow: 2px 2px 2px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            
        }
        .topline h1{
            margin-left: 20px;
        }
        .description{
            font-weight: bold;
            font-size: 32px;
            text-align: center;
        }

        /* --- Navigation ---*/

        #main-nav{
            width: 8%;
            background-color: rgba(0,255,255);
            padding-top: 150px;
            height: 100vh;
        }
        

        
        #main-nav a{
            display: block;
            text-decoration: none;
            padding: 8px;
            display: flex;
            align-items: center;
            color: black;
        }
        #main-nav a:hover{
            background-color: rgba(0,0,0,0.5);
            color: rgba(0,255,255);
        }

        .currentpage{
            
            background-color: rgba(255,180,20,0.5);
        }
        #main-nav .currentpage a{
            color: green;
        }
        .subpage{
            display: block;
            padding: 8px;
            display: flex;
            align-items: center;
            
            background-color: rgba(255,180,20,0.5);
            color: black;
        }

        
        /*--- Content ---*/
        .content{
            width: 92%;
            padding: 32px;
            margin-top: 80px;
            background-color: rgba(55,255,255,0.1)
        }

        /*--- Main Page --- */
        #main-page{
        margin-bottom: 50px;
        }
        
        #products-main{
            
            
        
            align-items: center;
        }
        #products-main h3{
            text-align: center;
        }
        .linktoproducts{
            display: block;
            float: center;
            color: yellow;
            text-align: center;
            
            font-size: 24px;
            
            
            padding: 10px;
            padding-left:25vw;
        
        
        
        }
        .linktoproducts a{
            display: block;
            color: yellow;
            background-color: red;
            border: 1px solid;
            padding: 10px 15px;
            
            width: 500px;
            border-radius: 5px;
            text-align: center;
            align-items: center;
            
        }
        .linktoproducts a:hover{
            color: red;
            background-color: yellow;
            font-weight: bold;
            border: solid 1px;
            border-radius: 5px;
        }
        /*--- Contacts Page ---*/
        #contact-page{
            margin-bottom: 20px;
        }

        #contact-page p{
            font-size: 24px;
            margin-left: 0;
        }
        
        .contacts{
            display: block;
            float: left;
            width: 31%;
            height: 160px;
            border-radius: 8px;
            border-style: ridge;
            text-align: center;
            padding: 8px;
            margin: 4px;
        }
        .contacts a{
            text-decoration: none;
            color: black;
        }
        .contactbtns{
            margin-top: 8px;
        }
        .mailbtn{
            margin-top: 8px;
            padding: 4px;
            background-color: rgba(255,0,255,1);
            width: 300px;
            border-radius: 8px;
            border: 2px solid black;
        }
        .mailbtn:hover{
            background-color: rgba(255,0,255,0.1)
        }
        .phonebtn{
            margin-top: 8px;
            padding: 4px;
            background-color: rgba(0,255,0,1);
            width: 300px;
            border-radius: 8px;
            border: 2px solid black;
        }
        .phonebtn:hover{
            background-color: rgba(0,255,0,0.1)
        }

        .messagebtn{
            margin-top: 8px;
            padding: 4px;
            background-color: rgba(0,0,255,0.5);
            width: 300px;
            border-radius: 8px;
            border: 2px solid black;
        }
        .messagebtn:hover{
            background-color: rgba(0,0,255,0.1)
        }

        .city{
            font-weight: bold;
        }
        .place{
            margin: 8px;
            border: 1px solid black;
            border-radius: 2px;
        }
        /* --- About-Page ---*/

        #about-page{
            display: block;
        
        }

        .about-content{
            display: block;
            font-size: 32px;
            float: left;
            
        }

        .about-content ul{
            list-style:none;
            margin-left: 0;
            padding-left: 0;

            width: 75vw;
            float: left;
        }

        .about-content ul li{
            margin: 0;
            padding: 0;
        }

        .about-content a{
            font-size: 24px;
            color: red;
            text-decoration:none;
            margin: 0;
        }

        /* --- Products-Page---*/

        #products-list{
            
        
            display: flex;
            padding: 8px;
            /*float: left;*/
            
        }
        #products-list ul{
            list-style: none;
            float: left;
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            gap: 8px;
        }
        #products-list ul li{
            float: left;
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            width: 15%;
            height: 500px;
            border-radius: 8%;
            border-style:groove;
            padding: 8px;
        }
        
        .productImg{
            display: flex;
            height: 250px;
            justify-content: center;
            align-items: center;
            width: 250px;

            border-style: solid;
            border-radius: 20%;
            font-size: 50px;
            background-color: rgba(255,0,0,0.2);
        }

        .productImg img{
            display: flex;
            height: 250px;
            width: 250px;
            border-radius: 20%;
            align-items: center;
            justify-content: center;
        }
        .products-infos{
                display:block;
        
        }
        .product-price{
            text-align: center;
        }

        .shoplink{
            text-align: center;
        }
        .categoryList{
            
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            height: 200px;
        }
        .categoryList li{
            
            font-size: 18px;
            font-weight: normal;
            width: 18%;
            float: left;
            list-style-type: none;
            border: 1px solid black;
            
            border-radius: 10px;
            margin-right: 5px;
            
        }
        .categoryList li img{
            height: 50px;
            width: 50px;
        }
        /*--- Team Section ---*/
        .our-team{
            min-height: 56px;
            padding: 8px;
            margin: 8px;
            display: block;
        }

        .teamDetails{
            display: block;
            border: 1px solid red;
            border-radius: 8px;
            margin: 8px;
            padding: 8px;
            float: left;
        }

        .teamDetails summary{
            
            text-align: center;
            font-weight: bold;
            height: 30px;
            font-size: 20px;
            background-color: red;
        }
        .teamDetails summary:hover{
            cursor: pointer;
            
        }
        .teamimg{
            height: 300px;
            width: 90%;
            border: 1px solid red;
            border-radius: 20px;
            display: block;
            float: left;
            text-align: center;
            margin-top: 10px;
            margin-left: 50px;
        }
        .team-cards{
            width: calc((90vw/7)-(10vw/7));
            height: 200px;
            border: 1px solid red;
            border-radius: 20px;
            display: block;
            float: left;
            margin: 10px;
            text-align: center;
        }
        .teamImgCard{
            margin: 0px;
            border: 1px solid red;
            border-radius: 30px;
            width: 200px;
            height: 50px;
        }

            /*--- Location Section ---*/

        .location-table{
            display: block;
            border: 5px solid black;
            padding: 10px;
            text-align: center;
            min-width: 500px;
            justify-self: center;
            align-self: center;
        }

        .location-table thead{
            font-weight: bold;
            border-bottom: 1px solid red;
            
        }
        .location-table tr{
            padding: 2px;
        }
        .location-table tr:nth-child(even){
            background-color: lime;
        }


        /*--- Footer ---*/
        .footer{
            padding: 100px;
            text-align: center;
            background-color: yellowgreen;
            color: white;
            /*margin-top: 100vh;*/
                    
        }
        .footer a{
            text-decoration: none;
            color: white;
            
        }

        /*--- Media-Section ---*/
        @media screen and (max-width: 80vw) {
        
            .categoryList{
                display: flex;
                
                flex-wrap: wrap-reverse;
                flex-direction: column;
                text-align: center;
                font-weight: bold;
                font-size: 24px;
                width: 100vw;
                height: 100vh;
            }
            .categoryList h3{
                text-align: start;
            }
            .categoryList li{
            
                font-size: 18px;
                font-weight: normal;
                width: 75%;
                float: left;
                list-style-type: none;
                border: 1px solid var(---color_6);;
                
                border-radius: 10px;
                margin-right: 5px;
                
            }
            .linktoproducts{
                color: var(---color_6);;
                text-align: start;
                align-items: start;
                font-size: 24px;
                
                
                padding: 10px;
                
                
                
                
            }
            .linktoproducts a{
                display: block;
                color: var(---color_4);
                background-color: var(---color_1);
                border: 1px solid;
                padding: 10px 15px;
                
                width: 80vw;
                border-radius: 5px;
                text-align: start;
                align-items: start;
                
            }
            .linktoproducts a:hover{
                color: var(---color_1);
                background-color: var(---color_4);
            
                border: solid 1px;
                border-radius: 5px;
            } 
            #main-footer{
                position: static;
                display: fixed;
                float: left;
                height: 5vh;
                bottom: 0;

            }
            #main-footer ul{
                float: right;
                
            }
            #main-footer li{
                list-style: none;
                float: left;
                margin-left: 20px;
            }
            #main-footer p{
                text-align: center;
            }
            #main-footer a{
                color: var(---color_1);
            }
            #main-footer a:hover{
                color: var(---color_2);
                background-color: var(---color_1);
            }
            #main-footer .date{
                float: left;
                margin-top: 5px;
                text-align: center;
                width: 200px;
            
            }
        }
    </style>
</head>
<body>
    <!-- Definition of values -->
   <?php 
        $subpage = "";
        $company = "Supermarkt";
        $headline = 'Webseite';
        if($_GET['page'] =='home'){
            $headline = "Homepage";
            $description = "Willkommen auf der  ".$company." - Homepage";
        }
        if($_GET['page'] == 'contacts'){
            $headline = "Kontaktseite";
            $description = "Nehmen Sie noch heute Kontakt mit uns auf";
            

        }
        if($_GET['page']=="about"){
            $headline = "Über uns";
            $description = "Das sind wir";
        
        }
        if($_GET['page'] == "locations"){
            $headline = "Unsere Standorte";
            $description = "Hier finden Sie unsere Filiale(n)";
            $subpage = "Standorte";
        }
        if($_GET['page'] == "products"){
            $headline = "Unsere Produkte";
            $description = "Dies sind unsere Produkte";
            $subpage = "Produkte";
        }
        if($_GET['page'] == "team"){
            $headline = "Unser Team";
            $description = "Hier finden Sie unser Team";
            $subpage = "Team";
        }
    ?>
        
    <div class="topline">
        <!-- Firm image, if avaiable -->
         <!-- Save image in "img" folder -->
        <div class="logo">
            <a href="index.php?page=home"> <img src="" alt="Logo"></a>
        </div>
        <h1><?php echo $company.' - '.$headline;?></h1>
    </div>
  
    <div class="standard-container">
        <div id="main-nav">
            <!-- Navigation -->
        
            <a href="index.php?page=home" class="<?php if($_GET['page']== "home"){echo "currentpage";}?>">Home</a>
            <a href="index.php?page=contacts" class="<?php if($_GET['page']== "contacts"){echo "currentpage";}?>">Kontakte</a>
            <a href="index.php?page=about" class="<?php if($_GET['page']== "about"){echo "currentpage";}?>">Über uns</a>
            <?php if($subpage != ""){echo'<div class="subpage">'.$subpage.'</div>';}?>
        </div>
    
        <div class="content">
            <!-- Contact Data; phone, mail -->
            <?php 
                $phone= '0123456789';
                $email = 'das_ripchen@web.de';
                               
                echo '
                    <p class="description">'.$description.'</p>
                
                ';
                // Homepage
                if($_GET['page']=='home'){
                    echo '
                    <div id="products-main">
                        <h3>Eine Auswahl unserer Produkte</h3>
                        <div id="products-list">
                            <ul>
                                <li>
                                    <div class="productImg">
                                        <img src="img/camera_10103747.png" alt="Bild">
                                    </div>
                                    <div class="products-infos">
                                        <p class="product-name">Produktname</p>
                                        <p class="product-info">Beschreibung: Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque omnis iste magni sed aut ab.</p>
                                        <p class="product-price">Preis: xx,xx€</p>
                                        <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                                    </div>
                                </li>
                                
                                <li>
                                    <div class="productImg">
                                        <img src="img/camera_10103747.png" alt="Bild">
                                    </div>
                                    <div class="products-infos">
                                        <p class="product-name">Produktname</p>
                                        <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                                        <p class="product-price">Preis: xx,xx€</p>
                                        <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="productImg">
                                        <img src="img/camera_10103747.png" alt="Bild">
                                    </div>
                                    <div class="products-infos">
                                        <p class="product-name">Produktname</p>
                                        <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                                        <p class="product-price">Preis: xx,xx€</p>
                                        <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="productImg">
                                        <img src="img/camera_10103747.png" alt="Bild">
                                    </div>
                                    <div class="products-infos">
                                        <p class="product-name">Produktname</p>
                                        <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                                        <p class="product-price">Preis: xx,xx€</p>
                                        <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="productImg">
                                        <img src="img/camera_10103747.png" alt="Bild">
                                    </div>
                                    <div class="products-infos">
                                        <p class="product-name">Produktname</p>
                                        <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                                        <p class="product-price">Preis: xx,xx€</p>
                                        <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                      
                        <div class="linktoproducts"><a href="index.php?page=products">Zu den Produkten</a></div>
                    </div>';
                }
                // Contacts Page
                if($_GET['page'] == 'contacts'){
                    echo '
                    <div class="contact-page">
                        
                        <div class="contacts">
                
                            <p>Schreiben Sie uns:</p>
                            '.$email.'
                            <div class="contactbtns">
                                <a href = "mailto:.$email." class="mailbtn">EMail</a>
                            </div>
                        </div>
                        <div class="contacts">
                            <!-- Telefon Kontakt -->
                            <p>Rufen Sie uns an oder sende Sie uns eine SMS:</p>'
                            .$phone.'<br>
                            <div class="contactbtns">
                                <a href="tel:$phone" class="phonebtn">Anrufen</a>
                                <a href="sms:$phone" class="messagebtn">SMS schicken</a>
                            </div>
                        </div>
                        <div class="contacts">
                        <p>Besuchen Sie uns in unserer Filiale/einer unserer Filialen</p>
                            <select class="place" onchange="showLocation()">
                                <option value="none" >Standort wählen</option>
                                <option value="düsseldorf">Düsseldorf</option>
                                <option value="köln">Köln</option>
                                <option value="leverkusen">Leverkusen</option>
                            </select>
                            <div class="city"></div>
                            <div class="locationStreet"></div>
                            <div class="locationCity"></div>
                        </div>
                    </div>';
                }
                // About Page
                if($_GET['page'] == 'about'){
                    echo'
                    <div class="about-content">
                
                
                        <ul>
                            <!-- Firmengeschichte -->
                            <li><a href="#">Geschichte</a></li>
                            <!-- Filialstandorte -->
                            <li><a href="index.php?page=locations">Standorte</a></li>
                            <!-- Team/Mitarbeiter-->
                            <li><a href="index.php?page=team">Team</a></li>
                            <!-- Stellenangebote -->
                            <li><a href="#">Stellenangebote</a></li>
                            <!-- Zu den Produkten und zum Onlineshop -->
                            <li><a href="index.php?page=products">Produkte</a></li>
                        </ul>
                    </div>
                    ';
                }
                // Team Subpage
                if($_GET['page'] == "team"){
                    echo '
                    <div class="our-team">
                        <!-- Das Team -->
                        <details class="teamDetails">
                            <!-- In der Zentrale (wenn vorhanden)-->
                            <summary>Mitarbeiter in der Zentrale</summary>
                        
                        <!-- Gruppenbild -->
                        <img class="teamimg" src="" alt="Alle Bild">
                        <!-- einzelne Mitarbeiter mit Name, Bild und Station(en)-->
                        <div class="team-cards">
                            <p class="teamImgCard"><img src="" alt="Teambild"></p>
                            <h3>Name</h3>
                            <p>Station</p>
                        </div>
                            
                        <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                            <h3>Name</h3>
                            <p>Station</p>
                        </div>
                            
                        <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                            <h3>Name</h3>
                            <p>Station</p>
                        </div>
                            <div class="team-cards">
                                <p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p>
                            </div>
                                
                            <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p>
                            </div>
                                
                            <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p></div>   
                            <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p>
                            </div>
                            <br>
                        </details>
                        
                        <!-- Mitarbeiter in den Filialen (kann erweitert werden, wenn neue Filialen hinzukommen) -->
                        <details class="teamDetails">  
                            <summary>Mitarbeiter in der Filiale XY</summary>
                        
                        
                        <img class="teamimg" src="" alt="Alle Bild">
                        <div class="team-cards">
                            <p class="teamImgCard"><img src="" alt="Teambild"></p>
                            <h3>Name</h3>
                            <p>Station</p>
                        </div>
                        
                        <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                            <h3>Name</h3>
                            <p>Station</p>
                        </div>
                            
                        <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                            <h3>Name</h3>
                            <p>Station</p>
                        </div>
                            <div class="team-cards">
                                <p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p>
                            </div>
                                
                            <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p>
                            </div>
                                
                            <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p></div>   
                            <div class="team-cards"><p class="teamImgCard"><img src="" alt="Teambild"></p>
                                <h3>Name</h3>
                                <p>Station</p>
                            </div> 
                        
                        </details>
                    </div>
                    ';
                }
                // Locations Subpage
                if($_GET['page'] == "locations"){
                    echo '
                    <table class="location-table">
                        <!-- Tabelle der Standorte -->
                        <thead>
                            <td>Straße</td>
                            <td>Ort</td>
                            <!-- Einbindung von Google-Maps oder Apple-Maps möglich (kostenpflichtig!)-->
                        </thead>
                        <tr>
                            <td>Heinrich-Heine-Allee 45</td>
                            <td>40407 Düsseldorf</td>
                            <!--Hier mögliche Fotos vom Standort einfügen (innen und außen)-->
                        </tr>
                        <tr>
                            <td>Aachenere Straße 540</td>
                            <td>50478 Köln</td>
                            <!--Hier mögliche Fotos vom Standort einfügen (innen und außen)-->
                        </tr>
                        <tr>
                            <td>Bonner Straße 32</td>
                            <td>50217 Leverkusen</td>
                            <!--Hier mögliche Fotos vom Standort einfügen (innen und außen)-->
                        </tr>
                        <!-- weitere Standorte im selben Format einfügen -->

                    </table>
                    ';
                }
                // Products Subpage
                if($_GET['page'] == "products"){
                    echo '
                    <div id="products-list">
                
                <ul>
                    <li>
                        
                        <div class="productImg">
                            <img src="img/camera_10103747.png" alt="Bild">
                        </div>
                        <div class="products-infos">
                            <p class="product-name">Produktname</p>
                            <p class="product-info">Beschreibung: Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque omnis iste magni sed aut ab.</p>
                            <p class="product-price">Preis: xx,xx€</p>
                            <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                        </div>
                    </li>
                    <li>
                        <div class="productImg">
                            <img src="img/camera_10103747.png" alt="Bild">
                        </div>
                        <div class="products-infos">
                            <p class="product-name">Produktname</p>
                            <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                            <p class="product-price">Preis: xx,xx€</p>
                            <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                        </div>
                    </li>
                    <li>
                        <div class="productImg">
                            <img src="img/camera_10103747.png" alt="Bild">
                        </div>
                        <div class="products-infos">
                            <p class="product-name">Produktname</p>
                            <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                            <p class="product-price">Preis: xx,xx€</p>
                            <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                        </div>
                    </li>
                    <li>
                        <div class="productImg">
                            <img src="img/camera_10103747.png" alt="Bild">
                        </div>
                        <div class="products-infos">
                            <p class="product-name">Produktname</p>
                            <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                            <p class="product-price">Preis: xx,xx€</p>
                            <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                        </div>
                    </li>
                    <li>
                        <div class="productImg">
                            <img src="img/camera_10103747.png" alt="Bild">
                        </div>
                        <div class="products-infos">
                            <p class="product-name">Produktname</p>
                            <p class="product-info">Beschreibung: Lorem ipsum, dolor sit amet consectetur adipisicing elit. Deleniti, possimus?</p>
                            <p class="product-price">Preis: xx,xx€</p>
                            <p class="shoplink"><a href="#">Link zum Onlineshop</a></p>
                        </div>
                    </li>
                </ul>
            </div>
            <ul class="categoryList">
                
                <h3>Produktkategorien</h3>
                <a href="#"><li>Kategorie 1 <br> <img src="./img/photo_13691733.png" alt="Kategorienbild"></li></a>
                <a href="#"><li>Kategorie 2 <br> <img src="./img/photo_13691733.png" alt="Kategorienbild"></li></a>
                <a href="#"><li>Kategorie 3 <br> <img src="./img/photo_13691733.png" alt="Kategorienbild"></li></a>
                <a href="#"><li>Kategorie 4 <br> <img src="./img/photo_13691733.png" alt="Kategorienbild"></li></a>
                <a href="#"><li>Kategorie 5 <br> <img src="./img/photo_13691733.png" alt="Kategorienbild"></li></a>
            </ul>';
            // Categories: Change Category Name; Add more Categories, if necessary
                }
            ?>
        </div>
    </div>
    <div class="footer">
        &#169 2025 Chris Web Development
        <br>
        <a href="#">Impressum</a> |
        <a href="#">Datenschutz</a>
    </div>
</body>
</html>