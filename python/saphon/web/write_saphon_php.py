# Release version of the site. Also appended to stylesheet links as ?v=VERSION
# so browsers fetch fresh CSS after each release.
VERSION = "2.1.2"

def write(saphonData, htmlDir):
  fo = open(htmlDir + '/saphon.php', 'w')
  fo.write("""<?php
$version = "%s";
$n_lang = "%d";
?>""" % (VERSION, len(saphonData.lang_)))
  fo.close()
