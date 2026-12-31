<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1543 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 72) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 88);
$l5 = $t0;
__storeI64($l4 + 216, $l5);
$t1 = __loadI64($l4 + 80);
__storeI64($l4 + 208, $t1);
$t2 = __loadI64($l4 + 72);
__storeI64($l4 + 200, $t2);
F60::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 64);
$l6 = $t3;
__storeI64($l4 + 192, $l6);
$t4 = __loadI64($l4 + 56);
$l7 = $t4;
__storeI64($l4 + 184, $l7);
$t5 = __loadI32($l4 + 52);
__storeI32($l4 + 180, $t5);
$t6 = __loadI32($l4 + 48);
$l1 = $t6;
__storeI32($l4 + 176, $l1);
$l8 = (int)(($l6 < -6917529027641081856));
$l1 = ($l8) ? (($l4 + 176) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
$l7 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l7;
$t7 = ($l7 === 11);
if ($t7) { break 1; }
$t8 = ($l7 !== 4);
if ($t8) { break 2; }
$t9 = __loadI32($l1);
$t10 = ($t9 !== 1869903201);
if ($t10) { break 2; }
do {
$t11 = ($l6 < 1);
if ($t11) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 0);
__storeI64($l0 + 24, 0);
break 3;
} while (false);
do {
$t13 = F20::run($l1, 264108, 11);
$t14 = $t13;
if ($t14) { break 1; }
do {
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 5);
__storeI64($l0 + 24, 0);
break 3;
} while (false);
$t17 = F20::run($l1, 264084, 11);
$t18 = $t17;
if ($t18) { break 1; }
do {
$t19 = ($l6 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 6);
__storeI64($l0 + 24, 0);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t21 = (($l3 & 1) === 0);
if ($t21) { break 1; }
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, 2);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, 266224);
$t22 = F76::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 3; }
do {
$t24 = ($l5 < 1);
if ($t24) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l7, -2);
$t25 = __ltu64($l7, $l5);
if ($t25) { break 2; }
F78::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l5);
$t26 = __loadI64($l4 + 40);
$l7 = $t26;
__storeI64($l4 + 112, $l7);
$t27 = __loadI64($l4 + 32);
__storeI64($l4 + 104, $t27);
$t28 = __loadI64($l4 + 24);
__storeI64($l4 + 96, $t28);
do {
$t29 = ($l6 < 1);
if ($t29) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t30 = __loadI64($l4 + 16);
$l6 = $t30;
$t31 = __loadI64($l4 + 8);
$l5 = $t31;
do {
$t32 = ($l7 < 1);
if ($t32) { break 1; }
F61::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t33 = ($l5 !== 1);
if ($t33) { break 7; }
$t34 = (((int)(((\unpack('e', \pack('q', $l6))[1]) >= (0.0)))) === 0);
if ($t34) { break 7; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l6);
__storeI328($l0 + 8, 4);
break 6;
} while (false);
$t35 = ($l6 < 1);
if ($t35) { break 4; }
break 3;
} while (false);
F38::run(418918927, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = ($l6 < 1);
if ($t36) { break 2; }
} while (false);
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t37 = __loadF64($l2);
$t38 = __loadF64($l2 + 8);
$t39 = __loadF64($l2 + 16);
$t40 = __loadF64($l2 + 24);
$t41 = __loadF64($l2 + 40);
$t42 = __loadF64($l2 + 48);
$t43 = __loadF64($l2 + 56);
$t44 = __loadF64($l2 + 64);
$t45 = __loadF64($l2 + 72);
F214::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF, $t37, $t38, $t39, $t40, $t41, $t42, $t43, $t44, $t45);
do {
$t46 = ($l5 < 1);
if ($t46) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t47 = __loadI328U($l4 + 144);
$t48 = ($t47 !== 1);
if ($t48) { break 2; }
$t49 = __loadF64($l4 + 160);
$l9 = $t49;
$t50 = __loadF64($l4 + 152);
$l10 = $t50;
do {
$t51 = __loadI328U($l4 + 168);
$l8 = $t51;
$l1 = $l8 & 255;
$t52 = ($l1 !== 1);
if ($t52) { break 1; }
$t53 = (((int)(($l10 >= (0.0)))) === 0);
if ($t53) { break 1; }
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l10);
$l2 = 1;
__storeI328($l0 + 8, 1);
break 3;
} while (false);
do {
$t54 = ($l1 !== 2);
if ($t54) { break 1; }
$t55 = (((int)(($l9 >= (0.0)))) === 0);
if ($t55) { break 1; }
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l9);
__storeI328($l0 + 8, 2);
break 2;
} while (false);
$t56 = (($l8 & 255) !== 3);
if ($t56) { break 2; }
__storeF64($l0 + 24, $l9);
__storeF64($l0 + 16, $l10);
__storeI328($l0 + 8, 3);
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
