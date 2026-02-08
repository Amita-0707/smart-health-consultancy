<html>
<head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

      <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
      <link rel="stylesheet" type="text/css" href="css/bootstrap-grid.min.css">

      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="keywords" content="">
      <script type="application/x-javascript">
      addEventListener("load", function() {
            setTimeout(hideURLbar, 0);
      }, false);

      function hideURLbar() {
            window.scrollTo(0, 1);
      }
      </script>
      <!--//meta tags ends here-->
      <!--booststrap-->
      <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all">

      <!--//booststrap end-->

      <!-- font-awesome icons -->
      <link href="css/font-awesome.css" rel="stylesheet">
      <!-- //font-awesome icons -->
      <link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen">
      <!-- gallery-->
      <link rel="stylesheet" href="css/slide2.webp" type="text/css" media="all">
      <!-- clients-->

      <link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen">
      <!-- banner text slider-->
      <!--stylesheets-->
      <link href="css/style.css" rel="stylesheet" type="text/css" media="all">
      <!-- banner text slider-->

      <link href="file://fonts.googleapis.com/css?family=Barlow+Condensed:300,400,500,600" rel="stylesheet">
      <!--//style sheet end here-->
      <script type="text/javascript" src="js/bootsrap.min.js"></script>
      <script type="text/javascript" src="css/bootstrap.bundle.js.download"></script>


      <title>Smart Health Care</title>
      <style>
      body {
            background-image: url('images/Slide1.webp');
            background-size: 100% 100%;
            background-repeat: no-repeat;
      }

      .create {
            font-family: cambria;
            font-size: 14px;
            font-style: italic;
            color: 000000;
            padding: 10px;
            margin: 20px;
      }

      .create:hover {
            color: #006699;
            text-decoration: none;
      }

      :root {
            /* color type A */
            --line_color: #663300;
            --back_color: #99ddff;

            /* color type B */
            /* --line_color : #1b1919 ;
    --back_color : #E9ECFF  ; */

            /* color type C */
            /* --line_color : #00135C ;
    --back_color : #DEFFFA  ; */
      }

      .button {

            position: relative;
            z-index: 0;
            width: 240px;
            height: 56px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            color: #990000;
            letter-spacing: 2px;
            transition: all .3s ease;
      }

      .button__text {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
      }

      .button::before,
      .button::after,
      .button__text::before,
      .button__text::after {
            content: '';
            position: absolute;
            height: 3px;
            border-radius: 2px;
            background: black;
            transition: all .5s ease;
      }

      .button::before {
            top: 0;
            left: 54px;
            width: calc(100% - 56px * 2 - 16px);
      }

      .button::after {
            top: 0;
            right: 54px;
            width: 8px;
      }

      .button__text::before {
            bottom: 0;
            right: 54px;
            width: calc(100% - 56px * 2 - 16px);
      }

      .button__text::after {
            bottom: 0;
            left: 54px;
            width: 8px;
      }

      .button__line {
            position: absolute;
            top: 0;
            width: 56px;
            height: 100%;
            overflow: hidden;
      }

      .button__line::before {
            content: '';
            position: absolute;
            top: 0;
            width: 150%;
            height: 100%;
            box-sizing: border-box;
            border-radius: 300px;
            border: solid 3px var(--line_color);
      }

      .button__line:nth-child(1),
      .button__line:nth-child(1)::before {
            left: 0;
      }

      .button__line:nth-child(2),
      .button__line:nth-child(2)::before {
            right: 0;
      }

      .button:hover {
            letter-spacing: 6px;
      }

      .button:hover::before,
      .button:hover .button__text::before {
            width: 8px;
      }

      .button:hover::after,
      .button:hover .button__text::after {
            width: calc(100% - 56px * 2 - 16px);
      }

      .button__drow1,
      .button__drow2 {
            position: absolute;
            z-index: -1;
            border-radius: 16px;
            transform-origin: 16px 16px;
      }

      .button__drow1 {
            top: -16px;
            left: 40px;
            width: 32px;
            height: 0;
            transform: rotate(30deg);
      }

      .button__drow2 {
            top: 44px;
            left: 77px;
            width: 32px;
            height: 0;
            transform: rotate(-127deg);
      }

      .button__drow1::before,
      .button__drow1::after,
      .button__drow2::before,
      .button__drow2::after {
            content: '';
            position: absolute;
      }

      .button__drow1::before {
            bottom: 0;
            left: 0;
            width: 0;
            height: 32px;
            border-radius: 16px;
            transform-origin: 16px 16px;
            transform: rotate(-60deg);
      }

      .button__drow1::after {
            top: -10px;
            left: 45px;
            width: 0;
            height: 32px;
            border-radius: 16px;
            transform-origin: 16px 16px;
            transform: rotate(69deg);
      }

      .button__drow2::before {
            bottom: 0;
            left: 0;
            width: 0;
            height: 32px;
            border-radius: 16px;
            transform-origin: 16px 16px;
            transform: rotate(-146deg);
      }

      .button__drow2::after {
            bottom: 26px;
            left: -40px;
            width: 0;
            height: 32px;
            border-radius: 16px;
            transform-origin: 16px 16px;
            transform: rotate(-262deg);
      }

      .button__drow1,
      .button__drow1::before,
      .button__drow1::after,
      .button__drow2,
      .button__drow2::before,
      .button__drow2::after {
            background: var(--back_color);
      }

      .button:hover .button__drow1 {
            animation: drow1 ease-in .06s;
            animation-fill-mode: forwards;
      }

      .button:hover .button__drow1::before {
            animation: drow2 linear .08s .06s;
            animation-fill-mode: forwards;
      }

      .button:hover .button__drow1::after {
            animation: drow3 linear .03s .14s;
            animation-fill-mode: forwards;
      }

      .button:hover .button__drow2 {
            animation: drow4 linear .06s .2s;
            animation-fill-mode: forwards;
      }

      .button:hover .button__drow2::before {
            animation: drow3 linear .03s .26s;
            animation-fill-mode: forwards;
      }

      .button:hover .button__drow2::after {
            animation: drow5 linear .06s .32s;
            animation-fill-mode: forwards;
      }

      @keyframes drow1 {
            0% {
                  height: 0;
            }

            100% {
                  height: 100px;
            }
      }

      @keyframes drow2 {
            0% {
                  width: 0;
                  opacity: 0;
            }

            10% {
                  opacity: 0;
            }

            11% {
                  opacity: 1;
            }

            100% {
                  width: 120px;
            }
      }

      @keyframes drow3 {
            0% {
                  width: 0;
            }

            100% {
                  width: 80px;
            }
      }

      @keyframes drow4 {
            0% {
                  height: 0;
            }

            100% {
                  height: 120px;
            }
      }

      @keyframes drow5 {
            0% {
                  width: 0;
            }

            100% {
                  width: 124px;
            }
      }
      .container {
            width: 100%;
            height: 85px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
      }

      </style>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/7.jpg') !important; background-size:100% 100%; min-height:100%;">
      <?php
		require_once('header.php');
	  ?>
      </div>
      <div class="container" style="margin-top:-100px;">

            <a href="download.php" class="button">
                  <div class="button__line"></div>
                  <div class="button__line"></div>
                  <span class="button__text" style="color:Orangered; font-weight:bold; font-size:14px;">Click To Download</span>
                  <div class="button__drow1"></div>
                  <div class="button__drow2"></div>
            </a>

      </div>
      <!--<div class="agileits-banner-grids text-center">
            <div class="banner-bottom-girds">
                  <div class="col-md-4  col-sm-4 clr1 agileits-banner-grid">
                        <span class="fa fa-heart banner-icon" aria-hidden="true"></span>
                        <h4>Fitness</h4>
                        <p>There are plenty of workout videos available in this app which helps you to maintain a good
                              health.</p>

                  </div>
                  <div class="col-md-4 col-sm-4 clr2 agileits-banner-grid">
                        <span class="fa fa-ambulance banner-icon" aria-hidden="true"></span>
                        <h4>Near by hospital</h4>
                        <p>It gives you a list of near by hospitals which save your time of finding hospitals in case of
                              emergency. </p>

                  </div>
                  <div class=" col-md-4 col-sm-4 clr3 agileits-banner-grid">
                        <span class="fa fa-heartbeat banner-icon" aria-hidden="true"></span>
                        <h4>Client Care</h4>
                        <p>Instead of visting a doctor now you can easily consult a doctor through video call this save
                              your time.</p>

                  </div>
            </div>
      </div>-->
</body>

</html>
