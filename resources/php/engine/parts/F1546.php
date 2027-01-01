<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1546 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0.0;
$t0 = $l1 & 255;
if ($t0 === 0) { goto B5; } elseif ($t0 === 1) { goto B6; } elseif ($t0 === 2) { goto B5; } elseif ($t0 === 3) { goto B7; } else { goto B5; }
B7:
$t1 = F1919::run($l6, $l3 - $l5);
$l3 = $l2 + $t1;
$l1 = 0;
goto B3;
B6:
$l7 = \floor((namespace\__fdiv(($l3 + (0.001)), $l5)));
if (((((int)(($l7 >= (2.0)))) === 0))) { goto B4; }
$l7 = $l5 + (namespace\__fdiv(($l3 - ($l5 * $l7)), ($l7 + (-1.0))));
$l3 = $l2 + ($l7 * (\floor((namespace\__fdiv((($l4 - $l2) + (0.005)), $l7)))));
$l2 = $l4 + (0.01);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((($l5 + $l3) <= $l2))) === 0))) { goto B22; }
$l3 = $l7 + $l3;
continue 1;
}
B22:
$l1 = 1;
$l5 = $l7;
goto B3;
B5:
$t4 = F1919::run($l6, $l3 - $l5);
$l3 = $l2 + $t4;
$l3 = $l3 + ($l5 * (\floor((namespace\__fdiv((($l4 - $l3) + (0.005)), $l5)))));
$l1 = 1;
goto B3;
B4:
$t5 = F1919::run($l6, $l3 - $l5);
$l3 = $l2 + $t5;
$l1 = 0;
B3:
namespace\__storeI328($l0 + 16, $l1);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
}
}
