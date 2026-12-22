<?php include("header.php"); ?>

  <script type="text/javascript" src="https://maps.google.com/maps/api/js?v=quarterly&language=es&key=AIzaSyCQT41mg8-Nsi0GnIqhEMuihr7Fq30bKt8"></script>
  <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
  <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
  <script type="text/javascript" src="../map.js?v=<?=$version?>"></script>

  <script type="text/javascript">
    const translation = {
      "code": "Código",
      "family": "Familia",
      "language": "Lengua",
    };
  </script>

</head>
<body onload="initialize(translation)">
<?php include("title.php"); ?>
<?php include("nav-languages.php"); ?>
		
</div>


<main id="main" tabindex="-1">
<div id="langinfo"></div> 
<div id="map"></div> 
<div id="tooltip"></div>

</main>
</body>
</html>
