<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1415 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = $l2 & 1;
$t0 = F152::run(0.1, ($l10) ? ($l6 + $l6) : ($l7 + $l8));
$l8 = $t0;
do {
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$l11 = ($l10) ? 6 : 4;
$l1 = ($l10) ? 1094218 : 1094232;
$l12 = ($l10) ? $l6 : $l7;
$l7 = $l4 + (-0.001);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = (((int)(($l3 < $l7))) === 0);
if ($t2) { break 3; }
$t3 = ($l10 > 4095);
if ($t3) { break 3; }
do {
$t4 = F157::run($l12, $l4 - $l3);
$l13 = $t4;
$t5 = (((int)(($l13 > (0.001)))) === 0);
if ($t5) { break 1; }
__storeI64($l9 + 24, 0);
__storeI64($l9 + 16, $l11);
__storeI32($l9 + 12, 0);
__storeI32($l9 + 8, $l1);
F1409::run($l0, $l3, $l5, $l13, $l6, ($l9 + 8) & 0xFFFFFFFF);
$t6 = __loadI64($l9 + 24);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l9 + 8) & 0xFFFFFFFF);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l3 = $l8 + $l3;
continue 1;
}
} while (false);
do {
$t8 = $l10;
if ($t8) { break 1; }
$l12 = $l4 + (0.001);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = (((int)(($l3 > $l12))) === 0);
if ($t9) { break 3; }
$t10 = ($l10 > 4095);
if ($t10) { break 3; }
do {
$t11 = F157::run($l7, $l3 - $l4);
$l13 = $t11;
$t12 = (((int)(($l13 > (0.001)))) === 0);
if ($t12) { break 1; }
F1409::run($l0, $l5, $l3 - $l13, $l6, $l13, 1239864);
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l3 = $l3 - $l8;
continue 1;
}
} while (false);
$l3 = ($l3 + ($l6 * (-0.5))) + (0.001);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = (((int)((($l6 + $l4) <= $l3))) === 0);
if ($t13) { break 2; }
$t14 = ($l10 > 4095);
if ($t14) { break 2; }
F1409::run($l0, $l5, $l4, $l6, $l6, 1239480);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l4 = $l8 + $l4;
continue 1;
}
} while (false);
do {
$t15 = $l2 & 1;
if ($t15) { break 1; }
F98::run($l0, 1094222, 2);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
