<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1213 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = (namespace\__loadF64($l4));
$t1 = namespace\__loadF64($l0 + 8);
$t2 = F700::run($l0, $l1, $t1);
$l7 = (namespace\__loadF64($l3));
$l8 = $t2 + $l7;
if ((($l6 > $l8))) { goto B1; }
if ((($l8 != $l8))) { goto B1; }
if ((($l6 == $l8))) { goto B13; }
$l6 = $l8;
goto B1;
B13:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B1:
namespace\__storeF64($l4, $l6);
$l8 = (namespace\__loadF64($l0 + 24));
$l4 = (int)(($l8 > (0.0)));
$t8 = namespace\__loadI328U($l5);
namespace\__storeI328($l5, $l4 | $t8);
if (($l4)) { goto B28; }
if ((((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) === 0))) { goto B27; }
B28:
namespace\__storeF64($l3, $l2 + ($l7 + $l8));
B27:
}
}
