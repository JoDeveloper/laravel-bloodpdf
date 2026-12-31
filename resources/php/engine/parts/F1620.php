<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1620 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 40);
$l4 = $t0;
__storeI64($l3 + 152, $l4);
$t1 = __loadI64($l3 + 32);
__storeI64($l3 + 144, $t1);
$t2 = __loadI64($l3 + 24);
__storeI64($l3 + 136, $t2);
F60::run($l3, ($l3 + 136) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 16);
$l5 = $t3;
__storeI64($l3 + 216, $l5);
$t4 = __loadI64($l3 + 8);
$l6 = $t4;
__storeI64($l3 + 208, $l6);
$t5 = __loadI64($l3);
__storeI64($l3 + 200, $t5);
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l7 = ($l0 + 24) & 0xFFFFFFFF;
__storeI64($l3 + 128, 0);
__storeI64($l3 + 120, 20);
__storeI32($l3 + 116, 0);
__storeI32($l3 + 112, 286067);
do {
do {
do {
do {
do {
do {
$t7 = F58::run(($l3 + 112) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
$t8 = $t7;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 3; } else { break 4; }
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F61::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI328($l7 + 16, 0);
$l1 = 1;
break 5;
} while (false);
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F61::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI328($l7 + 16, 0);
$l1 = 2;
break 4;
} while (false);
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F61::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
$l4 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F61::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t13 = ($l4 !== 0);
if ($t13) { break 1; }
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
F64::run(($l3 + 176) & 0xFFFFFFFF, $l1);
$t14 = __loadI32($l3 + 176);
$l1 = $t14;
do {
$t15 = __loadI64($l3 + 184);
$l5 = $t15;
$t16 = ($l5 !== 0);
if ($t16) { break 1; }
$t17 = __loadI64($l3 + 192);
F69::run($l1, 0, $t17);
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
$t18 = __loadF64($l2);
$l8 = $t18;
$t19 = __loadF64($l2 + 8);
$l9 = $t19;
$t20 = __loadF64($l2 + 16);
$l10 = $t20;
$t21 = __loadF64($l2 + 24);
$l11 = $t21;
F74::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l8, $l9, $l10, $l11);
do {
do {
$t22 = __loadI328U($l3 + 80);
$t23 = ($t22 === 1);
if ($t23) { break 1; }
$l12 = 0.0;
$l2 = 0;
$l13 = 0.0;
break 2;
} while (false);
$t24 = __loadI32($l3 + 105);
__storeI32($l3 + 168, $t24);
$t25 = __loadI32($l3 + 108);
__storeI32($l3 + 171, $t25);
$t26 = __loadF64($l3 + 96);
$l13 = $t26;
$t27 = __loadF64($l3 + 88);
$l12 = $t27;
$t28 = __loadI328U($l3 + 104);
$l2 = $t28;
} while (false);
do {
do {
do {
do {
$t29 = ($l5 === 1);
if ($t29) { break 1; }
F74::run(($l3 + 48) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l8, $l9, $l10, $l11);
$t30 = __loadI64($l3 + 192);
F69::run($l1, $l5, $t30);
$t31 = __loadI328U($l3 + 48);
$t32 = $t31;
if ($t32) { break 2; }
break 3;
} while (false);
$t33 = __loadI64($l3 + 192);
F69::run($l1, 1, $t33);
break 2;
} while (false);
$t34 = __loadI32($l3 + 73);
__storeI32($l3 + 160, $t34);
$t35 = __loadI32($l3 + 76);
__storeI32($l3 + 163, $t35);
$t36 = __loadF64($l3 + 64);
$l9 = $t36;
$t37 = __loadF64($l3 + 56);
$l8 = $t37;
$t38 = __loadI328U($l3 + 72);
$l1 = $t38;
break 2;
} while (false);
$l8 = 0.0;
$l1 = 0;
$l9 = 0.0;
} while (false);
do {
$t39 = ($l2 | $l1) & 255;
if ($t39) { break 1; }
$l1 = 0;
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
break 2;
} while (false);
__storeF64($l0, $l12);
__storeF64($l0 + 24, $l8);
__storeI328($l0 + 16, $l2);
$t40 = __loadI32($l3 + 168);
__storeI32($l0 + 17, $t40);
$t41 = __loadI32($l3 + 171);
__storeI32($l0 + 20, $t41);
__storeI328($l0 + 40, $l1);
$t42 = __loadI32($l3 + 160);
__storeI32($l0 + 41, $t42);
$t43 = __loadI32($l3 + 163);
__storeI32($l0 + 44, $t43);
__storeF64($l0 + 8, $l13);
__storeF64($l0 + 32, $l9);
$l1 = 3;
break 2;
} while (false);
__storeI328($l7 + 16, $l1);
} while (false);
__storeI328($l0 + 48, $l1);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
