<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1040 {
public static function run($l0, $l1) {
$l6 = 0.0;
$l7 = 0.0;
$l2 = (namespace\__loadI328U($l1 + 2));
$l3 = (namespace\__loadI328U($l1 + 1));
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$l5 = (namespace\__loadI328U($l1));
$l4 = (($l4 > $l5)) ? $l4 : $l5;
if (($l4)) { goto B4; }
$l5 = 85;
$l3 = 85;
$l2 = 85;
goto B3;
B4:
$l6 = namespace\__fdiv(((float)$l4), (255.0));
$l7 = namespace\__fdiv((1.0), $l6);
$l6 = namespace\__fdiv(($l6 + (0.3333333333333333)), $l6);
if ((($l7 < $l6))) { goto B20; }
if ((($l6 != $l6))) { goto B20; }
if ((($l7 == $l6))) { goto B28; }
$l7 = $l6;
goto B20;
B28:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
B20:
$l6 = (namespace\f372(\floor((($l7 * ((float)$l5)) + (0.5))), 0.0, 255.0));
$l5 = (($l6 != $l6)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l6, (0.0))), (255.0)))));
$l6 = (namespace\f372(\floor((($l7 * ((float)$l3)) + (0.5))), 0.0, 255.0));
$l3 = (($l6 != $l6)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l6, (0.0))), (255.0)))));
$l7 = (namespace\f372(\floor((($l7 * ((float)$l2)) + (0.5))), 0.0, 255.0));
$l2 = (($l7 != $l7)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l7, (0.0))), (255.0)))));
B3:
namespace\__storeI328($l0 + 2, $l2);
namespace\__storeI328($l0 + 1, $l3);
namespace\__storeI328($l0, $l5);
namespace\__storeI328($l0 + 3, (namespace\__loadI328U($l1 + 3)));
}
}
