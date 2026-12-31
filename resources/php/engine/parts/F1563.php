<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1563 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1544::run($l0, $l1);
F59::run(($l4 + 48) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l4 + 64);
$l5 = $t0;
__storeI64($l4 + 192, $l5);
$t1 = __loadI64($l4 + 56);
__storeI64($l4 + 184, $t1);
$t2 = __loadI64($l4 + 48);
__storeI64($l4 + 176, $t2);
F60::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 40);
$l6 = $t3;
__storeI64($l4 + 216, $l6);
$t4 = __loadI64($l4 + 32);
__storeI64($l4 + 208, $t4);
$t5 = __loadI64($l4 + 24);
__storeI64($l4 + 200, $t5);
do {
$t6 = ($l5 < 1);
if ($t6) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, 7);
$l7 = 0;
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, 302541);
do {
do {
do {
$t7 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = ($l6 < 1);
if ($t9) { break 2; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 408, 0);
__storeI64($l4 + 400, 1);
__storeI32($l4 + 396, 0);
__storeI32($l4 + 392, 302843);
do {
$t10 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
__storeI64($l4 + 384, 0);
__storeI64($l4 + 376, 4);
__storeI32($l4 + 372, 0);
__storeI32($l4 + 368, 302513);
$l7 = 1;
$t12 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 368) & 0xFFFFFFFF);
$t13 = $t12 & 1;
if ($t13) { break 1; }
__storeI64($l4 + 360, 0);
__storeI64($l4 + 352, 4);
__storeI32($l4 + 348, 0);
__storeI32($l4 + 344, 302570);
$l7 = 1;
$t14 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$t15 = $t14 & 1;
if ($t15) { break 1; }
__storeI64($l4 + 336, 0);
__storeI64($l4 + 328, 4);
__storeI32($l4 + 324, 0);
__storeI32($l4 + 320, 302372);
$l7 = 1;
$t16 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
$t17 = $t16 & 1;
if ($t17) { break 1; }
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 6);
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 302554);
$l7 = 1;
$t18 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
$t19 = $t18 & 1;
if ($t19) { break 1; }
__storeI64($l4 + 288, 0);
__storeI64($l4 + 280, 6);
__storeI32($l4 + 276, 0);
__storeI32($l4 + 272, 302684);
$l7 = 1;
$t20 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
$t21 = $t20 & 1;
if ($t21) { break 1; }
__storeI64($l4 + 264, 0);
__storeI64($l4 + 256, 4);
__storeI32($l4 + 252, 0);
__storeI32($l4 + 248, 302679);
$l7 = 1;
$t22 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF);
$t23 = $t22 & 1;
if ($t23) { break 1; }
__storeI64($l4 + 240, 0);
__storeI64($l4 + 232, 4);
__storeI32($l4 + 228, 0);
__storeI32($l4 + 224, 302581);
$t24 = F210::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF);
$l7 = $t24;
} while (false);
do {
$t25 = ($l6 < 1);
if ($t25) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$t26 = (($l7 & 1) === 0);
if ($t26) { break 2; }
} while (false);
$l7 = ($l4 + 96) & 0xFFFFFFFF;
$t27 = __loadI64($l1 + 16);
$l5 = $t27;
__storeI64($l4 + 88, $l5);
$t28 = __loadI64($l1 + 8);
__storeI64($l4 + 80, $t28);
$t29 = __loadI64($l1);
__storeI64($l4 + 72, $t29);
do {
do {
$t30 = ($l5 > 0);
if ($t30) { break 1; }
$t31 = ($l5 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F179::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI64($l2 + 16);
__storeI64($l7 + 16, $t32);
$t33 = __loadI64($l2 + 8);
__storeI64($l7 + 8, $t33);
$t34 = __loadI64($l2);
__storeI64($l7, $t34);
do {
do {
$t35 = __loadI64($l4 + 112);
$l5 = $t35;
$t36 = ($l5 > 0);
if ($t36) { break 1; }
$t37 = ($l5 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F179::run($l7);
} while (false);
$t38 = __loadF64($l3 + 56);
__storeF64($l4 + 144, $t38);
$t39 = __loadF64($l3 + 48);
__storeF64($l4 + 136, $t39);
$t40 = __loadF64($l3 + 40);
__storeF64($l4 + 128, $t40);
$t41 = __loadF64($l3 + 8);
__storeF64($l4 + 120, $t41);
$t42 = __loadI32($l0);
$l1 = $t42;
do {
$t43 = __loadI64($l0 + 8);
$l5 = $t43;
$t44 = __loadI64($l0 + 16);
$l6 = $t44;
$t45 = __ltu64($l5, $l6);
if ($t45) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, $l6, 80, 740776325);
$t46 = __loadI32($l4 + 8);
$l1 = $t46;
$t47 = __loadI64($l4 + 16);
$l6 = $t47;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, 80);
__storeI64($l0 + 8, __add64($l5, 1));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
