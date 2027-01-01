<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2181 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l0 + 8);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$l6 = $t2;
$l7 = ($l6 + 424) & 0xFFFFFFFF;
$l8 = 1.0E+18;
$l9 = -1.0E+18;
$l10 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l10 === 0);
if ($t3) { break 2; }
$t4 = __loadF64((($l7 + 4294967280) & 0xFFFFFFFF));
$l11 = $t4;
$l8 = (($l11 < $l8)) ? $l11 : $l8;
$t5 = __loadF64($l7);
$l11 = $l11 + $t5;
$l9 = (($l11 > $l9)) ? $l11 : $l9;
$l10 = __add64($l10, -1);
$l7 = ($l7 + 464) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0.0;
do {
do {
do {
$t6 = F63::run(1244088, $l1);
$t7 = $t6;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } else { break 3; }
} while (false);
$l11 = $l2 + (($l9 + $l8) * (-0.5));
break 2;
} while (false);
$l11 = $l2 - $l9;
} while (false);
$l10 = $l5;
$l7 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l10 === 0);
if ($t8) { break 2; }
__copy($__bloodpdfEngineM, $l4, $l7, 464);
F1513::run($l4);
$t9 = __loadF64($l4 + 408);
__storeF64($l4 + 408, $l11 + $t9);
$t10 = __loadF64($l4 + 216);
$t11 = __loadF64($l4 + 400);
__storeF64($l4 + 216, $t10 + ($l11 * $t11));
$t12 = F74::run($l3, 464, 3296430151);
__copy($__bloodpdfEngineM, $t12, $l4, 464);
$l10 = __add64($l10, -1);
$l7 = ($l7 + 464) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l5 === 0);
if ($t13) { break 2; }
$l5 = __add64($l5, -1);
F1514::run($l6);
$l6 = ($l6 + 464) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 8, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 464) & 0xFFFFFFFF;
}
}
