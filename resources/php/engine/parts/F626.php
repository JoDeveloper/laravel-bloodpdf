<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F626 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 664, 0);
__storeI64($l7 + 656, 4);
__storeI32($l7 + 652, 0);
__storeI32($l7 + 648, 263330);
F297::run(($l7 + 592) & 0xFFFFFFFF, $l2, ($l7 + 648) & 0xFFFFFFFF);
$t0 = __loadI328U($l7 + 592);
$l8 = $t0;
$t1 = __loadI328U($l7 + 600);
$l9 = ((int)(($l8 !== 1))) | $t1;
do {
$t2 = ($l8 < 2);
if ($t2) { break 1; }
F292::run(($l7 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
__storeI64($l7 + 584, 0);
__storeI64($l7 + 576, 9);
__storeI32($l7 + 572, 0);
__storeI32($l7 + 568, 268375);
F297::run(($l7 + 696) & 0xFFFFFFFF, $l2, ($l7 + 568) & 0xFFFFFFFF);
__storeI64($l7 + 560, 0);
__storeI64($l7 + 552, 4);
__storeI32($l7 + 548, 0);
__storeI32($l7 + 544, 263330);
F297::run(($l7 + 488) & 0xFFFFFFFF, ($l7 + 696) & 0xFFFFFFFF, ($l7 + 544) & 0xFFFFFFFF);
$t4 = __loadI328U($l7 + 488);
$l2 = $t4;
$t5 = __loadI328U($l7 + 496);
$l8 = ((int)(($l2 !== 1))) | $t5;
do {
$t6 = ($l2 < 2);
if ($t6) { break 1; }
F292::run(($l7 + 488) & 0xFFFFFFFF);
} while (false);
do {
do {
$t7 = $l8 & 1;
if ($t7) { break 1; }
$t8 = __loadI328U($l7 + 696);
$t9 = ($t8 < 2);
if ($t9) { break 3; }
break 2;
} while (false);
__storeI64($l7 + 480, 0);
__storeI64($l7 + 472, 9);
__storeI32($l7 + 468, 0);
__storeI32($l7 + 464, 266274);
F297::run(($l7 + 408) & 0xFFFFFFFF, ($l7 + 696) & 0xFFFFFFFF, ($l7 + 464) & 0xFFFFFFFF);
__storeI64($l7 + 388, 0);
__storeI32($l7 + 384, 309776);
__storeI64($l7 + 396, 0);
__storeI32($l7 + 404, 0);
__storeI64($l7 + 364, 0);
__storeI32($l7 + 360, 309776);
__storeI64($l7 + 372, 0);
__storeI32($l7 + 380, 0);
F306::run($l7, ($l7 + 408) & 0xFFFFFFFF, ($l7 + 384) & 0xFFFFFFFF, $l4, $l4, ($l7 + 360) & 0xFFFFFFFF);
$t10 = __loadI64($l7 + 16);
__storeI64($l7 + 688, $t10);
$t11 = __loadI64($l7 + 8);
__storeI64($l7 + 680, $t11);
$t12 = __loadI64($l7);
__storeI64($l7 + 672, $t12);
do {
$t13 = __loadI328U($l7 + 408);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F292::run(($l7 + 408) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 352, 0);
__storeI64($l7 + 344, 6);
__storeI32($l7 + 340, 0);
__storeI32($l7 + 336, 267382);
F297::run(($l7 + 280) & 0xFFFFFFFF, ($l7 + 696) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF);
$t15 = F302::run(($l7 + 280) & 0xFFFFFFFF, 8.0);
$l10 = $t15;
do {
$t16 = __loadI328U($l7 + 280);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F292::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 272, 0);
__storeI64($l7 + 264, 8);
__storeI32($l7 + 260, 0);
__storeI32($l7 + 256, 269864);
F297::run(($l7 + 120) & 0xFFFFFFFF, ($l7 + 696) & 0xFFFFFFFF, ($l7 + 256) & 0xFFFFFFFF);
__storeI64($l7 + 248, 0);
__storeI64($l7 + 240, 8);
__storeI32($l7 + 236, 0);
__storeI32($l7 + 232, 269864);
F297::run(($l7 + 176) & 0xFFFFFFFF, $l3, ($l7 + 232) & 0xFFFFFFFF);
$t18 = F302::run(($l7 + 176) & 0xFFFFFFFF, 12.0);
$l11 = $t18;
do {
$t19 = __loadI328U($l7 + 176);
$t20 = ($t19 < 2);
if ($t20) { break 1; }
F292::run(($l7 + 176) & 0xFFFFFFFF);
} while (false);
$t21 = F302::run(($l7 + 120) & 0xFFFFFFFF, $l11);
$l11 = $t21;
do {
$t22 = __loadI328U($l7 + 120);
$t23 = ($t22 < 2);
if ($t23) { break 1; }
F292::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
do {
$t24 = $l6 & 1;
if ($t24) { break 1; }
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, 3);
__storeI32($l7 + 52, 0);
__storeI32($l7 + 48, 271677);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, 7);
__storeI32($l7 + 28, 0);
__storeI32($l7 + 24, 301302);
$t25 = __loadF64($l1);
F324::run($l0, ($l7 + 672) & 0xFFFFFFFF, $t25 - $l10, $l5, ($l7 + 48) & 0xFFFFFFFF, ($l7 + 696) & 0xFFFFFFFF, $l3, 12.0, ($l7 + 24) & 0xFFFFFFFF);
do {
$t26 = __loadI64($l7 + 688);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F61::run(($l7 + 672) & 0xFFFFFFFF);
} while (false);
$t28 = __loadI328U($l7 + 696);
$t29 = ($t28 >= 2);
if ($t29) { break 2; }
break 3;
} while (false);
__storeI64($l7 + 112, 0);
__storeI64($l7 + 104, 6);
__storeI32($l7 + 100, 0);
__storeI32($l7 + 96, 270936);
__storeI64($l7 + 88, 0);
__storeI64($l7 + 80, 7);
__storeI32($l7 + 76, 0);
__storeI32($l7 + 72, 301302);
$t30 = __loadF64($l1 + 8);
$t31 = __loadF64($l1 + 24);
F324::run($l0, ($l7 + 672) & 0xFFFFFFFF, $l5, ($l11 * (0.5)) + ($l10 + ($t30 + $t31)), ($l7 + 96) & 0xFFFFFFFF, ($l7 + 696) & 0xFFFFFFFF, $l3, 12.0, ($l7 + 72) & 0xFFFFFFFF);
do {
$t32 = __loadI64($l7 + 688);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F61::run(($l7 + 672) & 0xFFFFFFFF);
} while (false);
$t34 = __loadI328U($l7 + 696);
$t35 = ($t34 < 2);
if ($t35) { break 2; }
} while (false);
F292::run(($l7 + 696) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 752) & 0xFFFFFFFF;
}
}
