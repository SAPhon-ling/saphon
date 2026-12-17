def write(saphonData, htmlDir):
  fo = open(htmlDir + '/saphon.php', 'w')
  fo.write("""<?php
$version = "2.1.1";
$n_lang = "%d";
?>""" % len(saphonData.lang_))
  fo.close()
