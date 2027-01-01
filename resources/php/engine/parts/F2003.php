<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2003 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l2;
if ((($l2 < $l3))) { goto B7; }
$l5 = $l2;
if ((($l3 != $l3))) { goto B7; }
$l5 = $l3;
if ((($l2 != $l3))) { goto B7; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B7:
$l6 = $l1;
if ((($l1 < $l5))) { goto B19; }
$l6 = $l1;
if ((($l5 != $l5))) { goto B19; }
if ((($l1 == $l5))) { goto B25; }
$l6 = $l5;
goto B19;
B25:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
B19:
$l5 = $l2;
if ((($l2 > $l3))) { goto B34; }
$l5 = $l2;
if ((($l3 != $l3))) { goto B34; }
$l5 = $l3;
if ((($l2 != $l3))) { goto B34; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B34:
$l7 = $l1;
if ((($l1 > $l5))) { goto B46; }
$l7 = $l1;
if ((($l5 != $l5))) { goto B46; }
if ((($l1 == $l5))) { goto B52; }
$l7 = $l5;
goto B46;
B52:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B46:
F2000::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$l3 = (namespace\__loadF64($l4 + 8));
namespace\__storeF64($l0 + 16, (1.0) - $l7);
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
