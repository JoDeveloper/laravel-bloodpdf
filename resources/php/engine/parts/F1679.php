<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1679 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F59::run($l5, $l1);
$t0 = __loadI64($l5 + 16);
$l6 = $t0;
__storeI64($l5 + 72, $l6);
$t1 = __loadI64($l5 + 8);
$l7 = $t1;
__storeI64($l5 + 64, $l7);
$t2 = __loadI32($l5 + 4);
__storeI32($l5 + 60, $t2);
$t3 = __loadI32($l5);
$l1 = $t3;
__storeI32($l5 + 56, $l1);
do {
do {
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = __add64((($l8) ? ((__shru64($l6, 56)) & 31) : $l7), -5);
$t4 = __ltu64(6, $l7);
if ($t4) { break 1; }
$l1 = ($l8) ? (($l5 + 56) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
do {
do {
$t5 = ($l7 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 5; } elseif ($t5 === 2) { break 7; } elseif ($t5 === 3) { break 7; } elseif ($t5 === 4) { break 7; } elseif ($t5 === 5) { break 4; } elseif ($t5 === 6) { break 2; } else { break 1; }
} while (false);
$t6 = F20::run($l1, 269094, 5);
$t7 = ($t6 === 0);
if ($t7) { break 2; }
break 6;
} while (false);
$t8 = F20::run($l1, 269695, 11);
$t9 = $t8;
if ($t9) { break 5; }
} while (false);
$l8 = 1;
do {
$t10 = ($l6 < 1);
if ($t10) { break 1; }
F61::run(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$l3 = $l2;
break 5;
} while (false);
$t11 = F20::run($l1, 269664, 10);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
break 3;
} while (false);
$t13 = F20::run($l1, 264658, 6);
$t14 = $t13;
if ($t14) { break 2; }
} while (false);
do {
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F61::run(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$l8 = 1;
$l1 = 0;
$t16 = $l4 & 1;
if ($t16) { break 2; }
break 3;
} while (false);
F74::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F61::run(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
$t18 = __loadI328U($l5 + 24);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadI328U($l5 + 48);
$t21 = (($t20 & 255) !== 1);
if ($t21) { break 1; }
$t22 = __loadF64($l5 + 32);
$l3 = $t22;
break 2;
} while (false);
$l1 = 0;
break 2;
} while (false);
__storeI328($l0 + 16, $l8);
__storeF64($l0 + 8, $l3);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
