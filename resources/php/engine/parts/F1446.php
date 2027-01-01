<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1446 {
public static function run($l0, $l1, $l2) {
$l4 = 0.0;
$l3 = (($l2 > (0.5))) ? $l2 : (0.5);
$l1 = $l1 & 255;
if ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 999)) { goto B3; }
if ((($l1 !== 3))) { goto B2; }
$l4 = $l3 + $l3;
$l1 = (int)(($l2 >= (2.25)));
F1453::run($l0, ($l1) ? $l4 : ($l3 * (3.0)), ($l1) ? $l2 : $l4);
return;
B3:
namespace\f98($l0, 1094797, 7);
return;
B2:
if (((((int)(($l2 > (1.5)))) === 0))) { goto B17; }
namespace\f98($l0, 1093632, 7);
F729::run($l0, $l3 + $l3);
namespace\f98($l0, 1094798, 6);
return;
B17:
F1453::run($l0, $l3, $l3);
}
}
