<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1684 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 392, 0);
__storeI64($l2 + 384, 15);
__storeI32($l2 + 380, 0);
__storeI32($l2 + 376, 270973);
F157::run(($l2 + 424) & 0xFFFFFFFF, $l0, $l1, ($l2 + 376) & 0xFFFFFFFF);
do {
do {
$t0 = __loadI328U($l2 + 424);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 448);
__storeI64($l2 + 472, $t2);
$t3 = __loadI64($l2 + 440);
__storeI64($l2 + 464, $t3);
$t4 = __loadI64($l2 + 432);
__storeI64($l2 + 456, $t4);
F59::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF);
$t5 = __loadI64($l2 + 96);
$l3 = $t5;
__storeI64($l2 + 368, $l3);
$t6 = __loadI64($l2 + 88);
__storeI64($l2 + 360, $t6);
$t7 = __loadI64($l2 + 80);
__storeI64($l2 + 352, $t7);
do {
$t8 = __loadI64($l2 + 472);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F61::run(($l2 + 456) & 0xFFFFFFFF);
} while (false);
F60::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$t10 = __loadI64($l2 + 72);
$l4 = $t10;
__storeI64($l2 + 152, $l4);
$t11 = __loadI64($l2 + 64);
$l5 = $t11;
__storeI64($l2 + 144, $l5);
$t12 = __loadI32($l2 + 60);
__storeI32($l2 + 140, $t12);
$t13 = __loadI32($l2 + 56);
$l6 = $t13;
__storeI32($l2 + 136, $l6);
do {
$t14 = ($l3 < 1);
if ($t14) { break 1; }
F61::run(($l2 + 352) & 0xFFFFFFFF);
} while (false);
$l7 = 1;
do {
$l8 = (int)(($l4 < -6917529027641081856));
$t15 = ((($l8) ? ((__shru64($l4, 56)) & 31) : $l5) !== 5);
if ($t15) { break 1; }
$t16 = F20::run(($l8) ? (($l2 + 136) & 0xFFFFFFFF) : $l6, 270296, 5);
$l7 = (int)(($t16 !== 0));
} while (false);
do {
$t17 = ($l4 < 1);
if ($t17) { break 1; }
F61::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$l7 = 1;
break 2;
} while (false);
__storeI64($l2 + 344, 0);
__storeI64($l2 + 336, 8);
__storeI32($l2 + 332, 0);
__storeI32($l2 + 328, 272464);
do {
do {
do {
$t19 = F1682::run($l0, $l1, ($l2 + 328) & 0xFFFFFFFF);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
$t21 = F1683::run($l0, $l1);
$t22 = $t21 & 1;
if ($t22) { break 2; }
$l7 = ($l2 + 304) & 0xFFFFFFFF;
break 3;
} while (false);
$l4 = 0;
__storeI64($l2 + 296, 0);
__storeI64($l2 + 288, 5);
$l7 = 0;
__storeI32($l2 + 284, 0);
__storeI32($l2 + 280, 263538);
$t23 = F1682::run($l0, $l1, ($l2 + 280) & 0xFFFFFFFF);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 3; }
__storeI64($l2 + 272, 0);
$l3 = 4;
__storeI64($l2 + 264, 4);
$l7 = 0;
__storeI32($l2 + 260, 0);
__storeI32($l2 + 256, 270504);
F157::run(($l2 + 104) & 0xFFFFFFFF, $l0, $l1, ($l2 + 256) & 0xFFFFFFFF);
$l6 = 263469;
do {
$t25 = __loadI328U($l2 + 104);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$t27 = __loadI64($l2 + 128);
$l4 = $t27;
$t28 = __loadI64($l2 + 120);
$l3 = $t28;
$t29 = __loadI32($l2 + 116);
$l7 = $t29;
$t30 = __loadI32($l2 + 112);
$l6 = $t30;
} while (false);
__storeI64($l2 + 240, $l3);
__storeI32($l2 + 236, $l7);
__storeI32($l2 + 232, $l6);
__storeI64($l2 + 248, $l4);
F59::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$t31 = __loadI64($l2 + 48);
$l3 = $t31;
__storeI64($l2 + 224, $l3);
$t32 = __loadI64($l2 + 40);
__storeI64($l2 + 216, $t32);
$t33 = __loadI64($l2 + 32);
__storeI64($l2 + 208, $t33);
do {
$t34 = ($l4 < 1);
if ($t34) { break 1; }
F61::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
F60::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 208) & 0xFFFFFFFF);
$t35 = __loadI64($l2 + 24);
$l4 = $t35;
__storeI64($l2 + 416, $l4);
$t36 = __loadI64($l2 + 16);
$l5 = $t36;
__storeI64($l2 + 408, $l5);
$t37 = __loadI64($l2 + 8);
__storeI64($l2 + 400, $t37);
do {
$t38 = ($l3 < 1);
if ($t38) { break 1; }
F61::run(($l2 + 208) & 0xFFFFFFFF);
} while (false);
do {
do {
$t39 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t39) { break 1; }
$t40 = ($l4 < 1);
if ($t40) { break 2; }
F61::run(($l2 + 400) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 200, 0);
__storeI64($l2 + 192, 79);
$l7 = 0;
__storeI32($l2 + 188, 0);
__storeI32($l2 + 184, 285296);
$t41 = F1018::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$l6 = $t41;
do {
$t42 = ($l4 < 1);
if ($t42) { break 1; }
F61::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
$t43 = (($l6 & 1) === 0);
if ($t43) { break 4; }
} while (false);
$t44 = F1683::run($l0, $l1);
$t45 = $t44 & 1;
if ($t45) { break 1; }
$l7 = ($l2 + 160) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = 0;
break 2;
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 8);
__storeI32($l7 + 4, 0);
__storeI32($l7, 263018);
$t46 = F1385::run($l0, $l1, $l7);
$l7 = $t46 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 480) & 0xFFFFFFFF;
return $l7;
}
}
