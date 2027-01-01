<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1903 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 1.0E+18;
do {
$t0 = ($l5 >= 32);
if ($t0) { break 1; }
do {
$t1 = __loadI328U($l0 + 102);
$t2 = ($t1 !== 3);
if ($t2) { break 1; }
F413::run($l6, $l0, $l1, $l3, $l4);
$t3 = __loadF64($l6);
$l7 = $t3;
break 2;
} while (false);
$l7 = 1.0E+18;
do {
$t4 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l8 = $t4;
$t5 = ($l8 !== 0);
if ($t5) { break 1; }
$t6 = __loadI6416U($l0 + 100);
$l9 = $t6;
$t7 = ($l9 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 96);
$l10 = $t8;
$l7 = 1.0E+18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l9 === 0);
if ($t9) { break 2; }
$t10 = F519::run($l2, $l10);
$l11 = $t10;
$l7 = (($l11 < $l7)) ? $l11 : $l7;
$l9 = __add64($l9, -1);
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$l12 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l8 === 0);
if ($t11) { break 2; }
$t12 = __loadI32($l0 + 32);
$t13 = F1903::run(($t12 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l12);
$l11 = $t13;
$l7 = (($l11 < $l7)) ? $l11 : $l7;
$l8 = __add64($l8, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l7;
}
}
