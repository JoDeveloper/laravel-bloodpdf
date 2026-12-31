<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F711 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 744, 0);
__storeI64($l7 + 736, 4);
__storeI32($l7 + 732, 0);
__storeI32($l7 + 728, 263330);
F297::run(($l7 + 672) & 0xFFFFFFFF, $l1, ($l7 + 728) & 0xFFFFFFFF);
$t0 = __loadI328U($l7 + 672);
$l8 = $t0;
$t1 = __loadI328U($l7 + 680);
$l9 = ((int)(($l8 !== 1))) | $t1;
do {
$t2 = ($l8 < 2);
if ($t2) { break 1; }
F292::run(($l7 + 672) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
__storeI64($l7 + 664, 0);
__storeI64($l7 + 656, 9);
__storeI32($l7 + 652, 0);
__storeI32($l7 + 648, 268375);
F297::run(($l7 + 776) & 0xFFFFFFFF, $l1, ($l7 + 648) & 0xFFFFFFFF);
__storeI64($l7 + 640, 0);
__storeI64($l7 + 632, 4);
__storeI32($l7 + 628, 0);
__storeI32($l7 + 624, 263330);
F297::run(($l7 + 568) & 0xFFFFFFFF, ($l7 + 776) & 0xFFFFFFFF, ($l7 + 624) & 0xFFFFFFFF);
$t4 = __loadI328U($l7 + 568);
$l1 = $t4;
$t5 = __loadI328U($l7 + 576);
$l8 = ((int)(($l1 !== 1))) | $t5;
do {
$t6 = ($l1 < 2);
if ($t6) { break 1; }
F292::run(($l7 + 568) & 0xFFFFFFFF);
} while (false);
do {
do {
$t7 = $l8 & 1;
if ($t7) { break 1; }
$t8 = __loadI328U($l7 + 776);
$t9 = ($t8 < 2);
if ($t9) { break 3; }
break 2;
} while (false);
__storeI64($l7 + 560, 0);
__storeI64($l7 + 552, 9);
__storeI32($l7 + 548, 0);
__storeI32($l7 + 544, 266274);
F297::run(($l7 + 488) & 0xFFFFFFFF, ($l7 + 776) & 0xFFFFFFFF, ($l7 + 544) & 0xFFFFFFFF);
__storeI64($l7 + 468, 0);
__storeI32($l7 + 464, 309776);
__storeI64($l7 + 476, 0);
__storeI32($l7 + 484, 0);
__storeI64($l7 + 444, 0);
__storeI32($l7 + 440, 309776);
__storeI64($l7 + 452, 0);
__storeI32($l7 + 460, 0);
F303::run(($l7 + 32) & 0xFFFFFFFF, $l3);
__storeI64($l7 + 396, 0);
__storeI32($l7 + 392, 309776);
__storeI64($l7 + 404, 0);
__storeI32($l7 + 412, 0);
$t10 = __loadI64($l7 + 48);
$l10 = $t10;
__storeI64($l7 + 432, $l10);
$t11 = __loadI64($l7 + 40);
__storeI64($l7 + 424, $t11);
$t12 = __loadI64($l7 + 32);
__storeI64($l7 + 416, $t12);
F306::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 488) & 0xFFFFFFFF, ($l7 + 464) & 0xFFFFFFFF, ($l7 + 440) & 0xFFFFFFFF, ($l7 + 416) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF);
$t13 = __loadI64($l7 + 24);
__storeI64($l7 + 768, $t13);
$t14 = __loadI64($l7 + 16);
__storeI64($l7 + 760, $t14);
$t15 = __loadI64($l7 + 8);
__storeI64($l7 + 752, $t15);
do {
$t16 = __loadI328U($l7 + 488);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F292::run(($l7 + 488) & 0xFFFFFFFF);
} while (false);
do {
$t18 = ($l10 < 1);
if ($t18) { break 1; }
F61::run(($l7 + 416) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 8);
__storeI32($l7 + 372, 0);
__storeI32($l7 + 368, 269864);
F297::run(($l7 + 232) & 0xFFFFFFFF, ($l7 + 776) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
__storeI64($l7 + 360, 0);
__storeI64($l7 + 352, 8);
__storeI32($l7 + 348, 0);
__storeI32($l7 + 344, 269864);
F297::run(($l7 + 288) & 0xFFFFFFFF, $l2, ($l7 + 344) & 0xFFFFFFFF);
$t19 = F302::run(($l7 + 288) & 0xFFFFFFFF, 12.0);
$l3 = $t19;
do {
$t20 = __loadI328U($l7 + 288);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F292::run(($l7 + 288) & 0xFFFFFFFF);
} while (false);
$t22 = F302::run(($l7 + 232) & 0xFFFFFFFF, $l3);
$l3 = $t22;
do {
$t23 = __loadI328U($l7 + 232);
$t24 = ($t23 < 2);
if ($t24) { break 1; }
F292::run(($l7 + 232) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 6);
__storeI32($l7 + 212, 0);
__storeI32($l7 + 208, 267382);
F297::run(($l7 + 152) & 0xFFFFFFFF, ($l7 + 776) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF);
$t25 = F302::run(($l7 + 152) & 0xFFFFFFFF, 8.0);
$l11 = $t25;
do {
$t26 = __loadI328U($l7 + 152);
$t27 = ($t26 < 2);
if ($t27) { break 1; }
F292::run(($l7 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t28 = $l6 & 1;
if ($t28) { break 1; }
__storeI64($l7 + 96, 0);
__storeI64($l7 + 88, 3);
__storeI32($l7 + 84, 0);
__storeI32($l7 + 80, 271677);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 7);
__storeI32($l7 + 60, 0);
__storeI32($l7 + 56, 301302);
F324::run($l0, ($l7 + 752) & 0xFFFFFFFF, $l4 - $l11, $l5, ($l7 + 80) & 0xFFFFFFFF, ($l7 + 776) & 0xFFFFFFFF, $l2, $l3, ($l7 + 56) & 0xFFFFFFFF);
do {
$t29 = __loadI64($l7 + 768);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F61::run(($l7 + 752) & 0xFFFFFFFF);
} while (false);
$t31 = __loadI328U($l7 + 776);
$t32 = ($t31 >= 2);
if ($t32) { break 2; }
break 3;
} while (false);
__storeI64($l7 + 144, 0);
__storeI64($l7 + 136, 6);
__storeI32($l7 + 132, 0);
__storeI32($l7 + 128, 270936);
__storeI64($l7 + 120, 0);
__storeI64($l7 + 112, 7);
__storeI32($l7 + 108, 0);
__storeI32($l7 + 104, 301302);
F324::run($l0, ($l7 + 752) & 0xFFFFFFFF, $l4, ($l3 * (0.5)) + ($l5 + $l11), ($l7 + 128) & 0xFFFFFFFF, ($l7 + 776) & 0xFFFFFFFF, $l2, $l3, ($l7 + 104) & 0xFFFFFFFF);
do {
$t33 = __loadI64($l7 + 768);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F61::run(($l7 + 752) & 0xFFFFFFFF);
} while (false);
$t35 = __loadI328U($l7 + 776);
$t36 = ($t35 < 2);
if ($t36) { break 2; }
} while (false);
F292::run(($l7 + 776) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 832) & 0xFFFFFFFF;
}
}
