<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F321 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 440, 0);
__storeI64($l4 + 432, 3);
__storeI32($l4 + 428, 0);
__storeI32($l4 + 424, 267378);
F297::run(($l4 + 504) & 0xFFFFFFFF, $l1, ($l4 + 424) & 0xFFFFFFFF);
__storeI64($l4 + 416, 0);
__storeI64($l4 + 408, 3);
__storeI32($l4 + 404, 0);
__storeI32($l4 + 400, 263278);
F297::run(($l4 + 448) & 0xFFFFFFFF, $l1, ($l4 + 400) & 0xFFFFFFFF);
__storeI64($l4 + 392, 0);
__storeI64($l4 + 384, 11);
__storeI32($l4 + 380, 0);
__storeI32($l4 + 376, 267043);
F297::run(($l4 + 320) & 0xFFFFFFFF, $l1, ($l4 + 376) & 0xFFFFFFFF);
$t0 = __loadI328U($l4 + 320);
$l5 = $t0;
$t1 = __loadI328U($l4 + 328);
$l6 = ((int)(($l5 === 1))) & $t1;
do {
$t2 = ($l5 < 2);
if ($t2) { break 1; }
F292::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = F318::run($l2, 0.0);
$l2 = $t4;
$t5 = F319::run($l3, 0.0);
$l3 = $t5;
} while (false);
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 12);
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 267476);
F297::run(($l4 + 240) & 0xFFFFFFFF, $l1, ($l4 + 296) & 0xFFFFFFFF);
$t6 = F302::run(($l4 + 240) & 0xFFFFFFFF, $l2);
$l7 = $t6;
do {
$t7 = __loadI328U($l4 + 240);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F292::run(($l4 + 240) & 0xFFFFFFFF);
} while (false);
$t9 = F318::run($l2, $l7);
$l2 = $t9;
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 12);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, 263282);
F297::run(($l4 + 160) & 0xFFFFFFFF, $l1, ($l4 + 216) & 0xFFFFFFFF);
$t10 = F302::run(($l4 + 160) & 0xFFFFFFFF, $l3);
$l7 = $t10;
do {
$t11 = __loadI328U($l4 + 160);
$t12 = ($t11 < 2);
if ($t12) { break 1; }
F292::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
$t13 = F319::run($l3, $l7);
$l7 = $t13;
$t14 = F302::run(($l4 + 504) & 0xFFFFFFFF, $l2);
$l3 = $t14;
do {
$t15 = F302::run(($l4 + 448) & 0xFFFFFFFF, $l7);
$l2 = $t15;
$t16 = (((int)(($l2 <= $l3))) === 0);
if ($t16) { break 1; }
$t17 = F319::run(1.0, (\abs($l3)) * (0.05));
$l7 = $t17;
$t18 = __loadI328U($l4 + 448);
$l5 = $t18;
do {
do {
do {
$t19 = __loadI328U($l4 + 504);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = $l5 & 255;
if ($t21) { break 2; }
$l2 = $l3;
break 3;
} while (false);
$t22 = (($l5 & 255) === 0);
if ($t22) { break 1; }
$l3 = $l2 - $l7;
break 3;
} while (false);
$l3 = (($l3 != (0.0))) ? ($l3 - $l7) : $l3;
} while (false);
$l2 = $l7 + $l2;
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 11);
__storeI32($l4 + 140, 0);
__storeI32($l4 + 136, 266705);
F297::run(($l4 + 80) & 0xFFFFFFFF, $l1, ($l4 + 136) & 0xFFFFFFFF);
$t23 = F302::run(($l4 + 80) & 0xFFFFFFFF, 5.0);
$l7 = $t23;
do {
$t24 = __loadI328U($l4 + 80);
$t25 = ($t24 < 2);
if ($t25) { break 1; }
F292::run(($l4 + 80) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 8);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 268392);
F297::run($l4, $l1, ($l4 + 56) & 0xFFFFFFFF);
$l8 = $l2 - $l3;
$t26 = F704::run($l8, (($l7 < (1.0))) ? (1.0) : ((($l7 > (511.0))) ? (511.0) : $l7));
$l9 = $t26;
$t27 = F302::run($l4, $l9);
$l7 = $t27;
do {
$t28 = __loadI328U($l4);
$t29 = ($t28 < 2);
if ($t29) { break 1; }
F292::run($l4);
} while (false);
$l7 = (($l7 <= (0.0))) ? $l9 : ((((__fdiv($l8, $l7)) > (511.0))) ? $l9 : $l7);
do {
do {
$t30 = __loadI328U($l4 + 504);
$l1 = $t30;
$t31 = ($l1 < 2);
if ($t31) { break 1; }
F292::run(($l4 + 504) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = $l1;
if ($t32) { break 1; }
$l3 = $l7 * (\floor((__fdiv($l3, $l7))));
} while (false);
do {
do {
$t33 = __loadI328U($l4 + 448);
$l1 = $t33;
$t34 = ($l1 < 2);
if ($t34) { break 1; }
F292::run(($l4 + 448) & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = $l1;
if ($t35) { break 1; }
$l2 = $l7 * (\ceil((__fdiv($l2, $l7))));
} while (false);
__storeF64($l0 + 16, $l7);
__storeF64($l0 + 8, $l2);
__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 560) & 0xFFFFFFFF;
}
}
