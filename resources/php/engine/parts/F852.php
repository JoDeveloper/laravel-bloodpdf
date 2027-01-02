<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F852 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
$l18 = 0.0;
if (((($l6 & 1) === 0))) { goto B2; }
F844::run($l0, $l2, $l3, $l4, $l5, 0, 1);
B2:
if (((($l7 & 1) === 0))) { goto B7; }
$t2 = F455::run($l0);
$t3 = namespace\__loadF64($l0 + 3376);
$l5 = $t2 + $t3;
if (((($l12 & 255) === 0))) { goto B13; }
$l18 = (namespace\__loadF64($l0 + 3368));
if ((($l18 < $l5))) { goto B16; }
if ((($l5 != $l5))) { goto B16; }
if ((($l18 != $l5))) { goto B13; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l18))[1]))))[1];
goto B13;
B16:
$l5 = $l18;
B13:
F685::run($l0, $l1, $l4, $l8, $l9, $l5, $l10, $l11, 0);
B7:
if (((((F452::run($l12)) & 1) === 0))) { goto B33; }
F631::run($l0, $l12);
goto B32;
B33:
F453::run($l0);
B32:
$t11 = namespace\__loadI6432U($l0 + 3448);
F456::run($l0, $l13, $l14, $l15, $l16, $l17, $t11);
}
}
