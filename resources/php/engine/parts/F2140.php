<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2140 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F833::run(($l6 + 120) & 0xFFFFFFFF, $l2);
$l2 = 0;
do {
$t0 = __loadI328U($l6 + 120);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l6 + 128);
$l7 = $t2;
$t3 = __loadI328U($l6 + 136);
$l8 = $t3;
F833::run(($l6 + 96) & 0xFFFFFFFF, $l3);
$t4 = __loadI328U($l6 + 96);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadF64($l6 + 104);
$l9 = $t6;
$l3 = $l1 & 1;
$t7 = __loadI328U($l6 + 112);
$l10 = $t7;
do {
do {
$t8 = (($l1 & 255) >= 2);
if ($t8) { break 1; }
$t9 = F375::run(($l8 & 1) ? (__fdiv($l7, (100.0))) : $l7, 0.0, 1.0);
$l7 = $t9;
break 2;
} while (false);
$t10 = F375::run($l7, 0.0, 100.0);
$l7 = $t10;
} while (false);
do {
do {
do {
do {
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
F830::run(($l6 + 56) & 0xFFFFFFFF, $l4);
$t12 = __loadI64($l6 + 56);
$t13 = ($t12 !== 1);
if ($t13) { break 6; }
$t14 = __loadF64($l6 + 64);
$l11 = $t14;
do {
$t15 = (($l10 & 1) === 0);
if ($t15) { break 1; }
do {
$t16 = (($l1 & 255) > 1);
if ($t16) { break 1; }
$l9 = __fdiv(($l9 * (0.4)), (100.0));
break 2;
} while (false);
$l9 = $l9 * (1.5);
} while (false);
$t17 = F152::run(0.0, $l9);
$l12 = $t17;
$l11 = __fdiv(($l11 * (3.141592653589793)), (180.0));
$t18 = F220::run($l11);
$l9 = $l12 * $t18;
$t19 = F221::run($l11);
$l11 = $l12 * $t19;
break 2;
} while (false);
F833::run(($l6 + 72) & 0xFFFFFFFF, $l4);
$t20 = __loadI328U($l6 + 72);
$t21 = ($t20 !== 1);
if ($t21) { break 5; }
$t22 = __loadF64($l6 + 80);
$l11 = $t22;
$t23 = __loadI328U($l6 + 88);
$l2 = $t23;
do {
do {
do {
$t24 = (($l10 & 1) === 0);
if ($t24) { break 1; }
do {
$t25 = (($l1 & 255) >= 2);
if ($t25) { break 1; }
$l9 = __fdiv(($l9 * (0.4)), (100.0));
$t26 = $l2 & 1;
if ($t26) { break 3; }
break 7;
} while (false);
$l9 = $l9 * (1.25);
$t27 = (($l2 & 1) === 0);
if ($t27) { break 5; }
break 3;
} while (false);
$t28 = (($l2 & 1) === 0);
if ($t28) { break 3; }
$t29 = (($l1 & 255) > 1);
if ($t29) { break 2; }
} while (false);
$l11 = __fdiv(($l11 * (0.4)), (100.0));
break 4;
} while (false);
$l11 = $l11 * (1.25);
break 2;
} while (false);
$t30 = (($l1 & 255) <= 1);
if ($t30) { break 2; }
} while (false);
F1967::run(($l6 + 32) & 0xFFFFFFFF, $l7, $l9, $l11);
$t31 = __loadF64($l6 + 48);
$l7 = $t31;
$t32 = __loadF64($l6 + 40);
$l9 = $t32;
$t33 = __loadF64($l6 + 32);
$l11 = $t33;
break 2;
} while (false);
F1624::run(($l6 + 8) & 0xFFFFFFFF, $l7, $l9, $l11);
$t34 = __loadF64($l6 + 24);
$l7 = $t34;
$t35 = __loadF64($l6 + 16);
$l9 = $t35;
$t36 = __loadF64($l6 + 8);
$l11 = $t36;
} while (false);
__storeI328($l0 + 40, 0);
__storeF64($l0 + 32, $l5);
__storeF64($l0 + 8, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 24, $l7);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
}
}
