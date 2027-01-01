<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F974 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 88) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 104);
$l5 = $t0;
__storeI64($l4 + 152, $l5);
$t1 = __loadI64($l4 + 96);
__storeI64($l4 + 144, $t1);
$t2 = __loadI64($l4 + 88);
__storeI64($l4 + 136, $t2);
F829::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 80);
$l6 = $t3;
$t4 = __loadI64($l4 + 72);
$l7 = $t4;
$t5 = __loadI32($l4 + 68);
$l8 = $t5;
$t6 = __loadI32($l4 + 64);
$l9 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 136) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 220, $l8);
__storeI32($l4 + 216, $l9);
__storeI64($l4 + 232, $l6);
__storeI64($l4 + 224, $l7);
do {
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l7;
$t8 = ($l7 !== 6);
if ($t8) { break 1; }
$t9 = F21::run(($l8) ? (($l4 + 216) & 0xFFFFFFFF) : $l9, 1055763, 6);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = ($l6 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 3050, 257);
__storeI64($l0 + 2816, 4608533498688228557);
$l9 = 1;
break 2;
} while (false);
do {
do {
do {
$t12 = F830::run(($l4 + 216) & 0xFFFFFFFF, 1246304);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$l6 = __add64($l7, -1);
$t14 = __ltu64($l7, $l6);
if ($t14) { break 2; }
F67::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 0, $l6);
$t15 = __loadI64($l4 + 40);
$l6 = $t15;
__storeI64($l4 + 128, $l6);
$t16 = __loadI64($l4 + 32);
__storeI64($l4 + 120, $t16);
$t17 = __loadI64($l4 + 24);
__storeI64($l4 + 112, $t17);
do {
$t18 = __loadI64($l4 + 232);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
F832::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
$t20 = __loadI64($l4 + 16);
$l5 = $t20;
$t21 = __loadI64($l4 + 8);
$l7 = $t21;
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F64::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$t23 = ($l7 !== 1);
if ($t23) { break 4; }
$l10 = \unpack('e', \pack('q', $l5))[1];
$t24 = ($l10 < (0.0));
if ($t24) { break 4; }
__storeI3216($l0 + 3050, 0);
__storeF64($l0 + 2816, $l2 * (__fdiv($l10, (100.0))));
$l9 = 1;
break 4;
} while (false);
F832::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
$t25 = __loadI64($l4 + 48);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$t27 = __loadI64($l4 + 56);
$l6 = $t27;
$l2 = \unpack('e', \pack('q', $l6))[1];
do {
$t28 = __loadI64($l4 + 232);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
$t30 = ($l2 < (0.0));
if ($t30) { break 3; }
$l9 = 1;
__storeI3216($l0 + 3050, 1);
__storeI64($l0 + 2816, $l6);
break 4;
} while (false);
$t31 = F830::run(($l4 + 216) & 0xFFFFFFFF, 1244048);
$l9 = $t31;
do {
$t32 = __loadI64($l4 + 232);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
do {
$t34 = (($l9 & 1) === 0);
if ($t34) { break 1; }
F831::run(($l4 + 192) & 0xFFFFFFFF, $l1);
$t35 = __loadI328U($l4 + 192);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$t37 = __loadI328U($l4 + 208);
$t38 = $t37 & 1;
if ($t38) { break 1; }
$t39 = __loadF64($l4 + 200);
$l2 = $t39;
$t40 = ($l2 < (0.0));
if ($t40) { break 3; }
$l9 = 1;
__storeI3216($l0 + 3050, 1);
__storeF64($l0 + 2816, $l2);
break 4;
} while (false);
$t41 = __loadF64($l3 + 8);
$t42 = __loadF64($l3 + 16);
$t43 = __loadF64($l3 + 24);
$t44 = __loadF64($l3 + 40);
$t45 = __loadF64($l3 + 64);
$t46 = __loadF64($l3 + 72);
$t47 = __loadF64($l3 + 80);
$t48 = __loadF64($l3 + 88);
F1194::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l2, $t41, $t42, $t43, $t44, $t45, $t46, $t47, $t48, 0.0, 0.0);
$t49 = __loadI328U($l4 + 160);
$t50 = ($t49 !== 1);
if ($t50) { break 2; }
$l9 = 0;
$t51 = __loadI328U($l4 + 184);
$t52 = ($t51 !== 1);
if ($t52) { break 3; }
$t53 = __loadF64($l4 + 168);
$l2 = $t53;
$t54 = (((int)(($l2 >= (0.0)))) === 0);
if ($t54) { break 3; }
__storeI3216($l0 + 3050, 0);
__storeF64($l0 + 2816, $l2);
$l9 = 1;
break 3;
} while (false);
F45::run(15334626, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
return $l9;
}
}
