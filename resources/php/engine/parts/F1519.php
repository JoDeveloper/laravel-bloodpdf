<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1519 {
public static function run($l0, $l1, $l2) {
$l4 = 0.0;
$l3 = (($l2 > (0.5))) ? $l2 : (0.5);
$l1 = $l1 & 255;
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 999)) { goto B3; }
if ((($l1 !== 3))) { goto B2; }
$l4 = $l3 + $l3;
$l1 = (int)(($l2 >= (2.25)));
F1526::run($l0, ($l1) ? $l4 : ($l3 * (3.0)), ($l1) ? $l2 : $l4);
return;
B3:
namespace\f94($l0, 1095738, 7);
return;
B2:
if (((((int)(($l2 > (1.5)))) === 0))) { goto B17; }
namespace\f94($l0, 1094573, 7);
F741::run($l0, $l3 + $l3);
namespace\f94($l0, 1095739, 6);
return;
B17:
F1526::run($l0, $l3, $l3);
}
}
