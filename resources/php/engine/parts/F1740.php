<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1740 {
public static function run($l0, $l1) {
$l7 = 0;
$l8 = 0;
$l2 = (namespace\__loadF64($l0));
$l3 = (namespace\__loadF64($l1));
$l4 = (namespace\__loadF64($l0 + 24));
$l5 = (namespace\__loadF64($l1 + 16));
$l6 = $l4 + $l5;
if ((($l3 > $l6))) { goto B5; }
if ((($l6 != $l6))) { goto B5; }
if ((($l3 == $l6))) { goto B17; }
$l3 = $l6;
goto B5;
B17:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B5:
if ((($l2 > $l3))) { goto B25; }
if ((($l3 != $l3))) { goto B25; }
if ((($l2 == $l3))) { goto B30; }
$l2 = $l3;
goto B25;
B30:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B25:
namespace\__storeF64($l0, $l2);
$l7 = (namespace\__loadI328U($l0 + 32));
if ((($l7 !== 1))) { goto B39; }
$t12 = namespace\__loadF64($l0 + 16);
namespace\__storeF64($l0 + 16, $l5 + $t12);
B39:
$l8 = (namespace\__loadI328U($l1 + 32));
namespace\__storeI328($l0 + 32, $l8 & $l7);
$l3 = (namespace\__loadF64($l1 + 24));
namespace\__storeF64($l0 + 24, ($l8) ? ($l4 + $l3) : $l3);
}
}
