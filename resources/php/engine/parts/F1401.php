<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1401 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = __loadF64($l1 + 16);
$l8 = $t1;
$t2 = ($l8 <= (0.0));
if ($t2) { break 1; }
$t3 = __loadF64($l1 + 24);
$l9 = $t3;
$t4 = ($l9 <= (0.0));
if ($t4) { break 1; }
$t5 = __loadF64($l1);
$l10 = $t5;
$l11 = $l3 * (0.5);
$l12 = $l10 - $l11;
do {
$t6 = F1379::run($l2);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$l10 = $l11 + ($l8 + $l10);
$l8 = ($l12 + $l10) * (0.5);
$t8 = F157::run($l3 + $l12, $l8);
$l13 = $t8;
$t9 = F152::run($l10 - $l3, $l8);
$l14 = $t9;
$t10 = __loadF64($l1 + 8);
$l8 = $t10;
$l15 = $l6 - ($l8 - $l11);
$l8 = $l6 - ($l11 + ($l9 + $l8));
$l11 = ($l15 + $l8) * (0.5);
$t11 = F152::run($l15 - $l3, $l11);
$l6 = $t11;
$t12 = F157::run($l3 + $l8, $l11);
$l3 = $t12;
F1402::run($l0, $l4);
$l11 = $l10 - $l12;
F1409::run($l0, $l12, $l6, $l11, $l15 - $l6, 1240248);
F1402::run($l0, $l5);
F1409::run($l0, $l12, $l8, $l11, $l3 - $l8, 1240248);
F1398::run($l0, $l14, $l6, $l14, $l8, $l10, $l8, $l10, $l15, 1240080, 1239840, 1239504);
F1402::run($l0, $l4);
F1398::run($l0, $l12, $l15, $l12, $l8, $l13, $l3, $l13, $l15, 1240080, 1239840, 1239504);
break 2;
} while (false);
$t13 = __loadF64($l1 + 8);
$l13 = $t13;
$l15 = ($l6 - ($l13 - $l11)) + (2.0);
$l8 = ($l11 + ($l8 + $l10)) + (2.0);
$l10 = $l12 + (-2.0);
$l12 = ($l6 - ($l11 + ($l9 + $l13))) + (-2.0);
$t14 = F157::run($l8 - $l10, $l15 - $l12);
$l14 = $t14 * (0.5);
$l11 = $l15 - $l14;
$l9 = $l8 - $l14;
$l13 = $l14 + $l12;
$l14 = $l10 + $l14;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l16 === 2);
if ($t15) { break 2; }
F98::run($l0, 1094018, 2);
F1404::run($l0, $l10, $l12, 1240080);
do {
do {
$t16 = $l16;
if ($t16) { break 1; }
F1404::run($l0, $l10, $l15, 1239840);
F1404::run($l0, $l8, $l15, 1239840);
F1404::run($l0, $l9, $l11, 1239840);
F1404::run($l0, $l14, $l13, 1240128);
$l17 = $l4;
break 2;
} while (false);
F1404::run($l0, $l14, $l13, 1239840);
F1404::run($l0, $l9, $l11, 1239840);
F1404::run($l0, $l8, $l15, 1239840);
F1404::run($l0, $l8, $l12, 1240128);
$l17 = $l5;
} while (false);
$t17 = __loadI32($l17);
__storeI32($l7 + 12, $t17);
F1408::run($l0, ($l7 + 12) & 0xFFFFFFFF);
F668::run($l0, $l3);
F98::run($l0, 1094816, 10);
F1380::run($l0, $l1, $l2, $l6, 8);
F98::run($l0, 1094881, 4);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
