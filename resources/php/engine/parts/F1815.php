<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1815 {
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
F59::run(($l4 + 88) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 104);
$l5 = $t0;
__storeI64($l4 + 176, $l5);
$t1 = __loadI64($l4 + 96);
__storeI64($l4 + 168, $t1);
$t2 = __loadI64($l4 + 88);
__storeI64($l4 + 160, $t2);
F60::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF);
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
F61::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 220, $l8);
__storeI32($l4 + 216, $l9);
__storeI64($l4 + 232, $l6);
__storeI64($l4 + 224, $l7);
do {
do {
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l7;
$t8 = ($l7 !== 6);
if ($t8) { break 1; }
$t9 = F20::run(($l8) ? (($l4 + 216) & 0xFFFFFFFF) : $l9, 268421, 6);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = ($l6 < 1);
if ($t11) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2640, 4608533498688228557);
$l3 = 1;
$l9 = 1;
break 2;
} while (false);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 144, 1);
__storeI32($l4 + 140, 0);
__storeI32($l4 + 136, 302843);
do {
do {
do {
$t12 = F76::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$l6 = __add64($l7, -1);
$t14 = __ltu64($l7, $l6);
if ($t14) { break 3; }
F78::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 0, $l6);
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
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
$t20 = __loadI64($l4 + 16);
$l5 = $t20;
$t21 = __loadI64($l4 + 8);
$l7 = $t21;
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F61::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$t23 = ($l7 !== 1);
if ($t23) { break 5; }
$l10 = \unpack('e', \pack('q', $l5))[1];
$t24 = ($l10 < (0.0));
if ($t24) { break 5; }
__storeF64($l0 + 2640, $l2 * (__fdiv($l10, (100.0))));
break 2;
} while (false);
F77::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$t25 = __loadI64($l4 + 56);
$l7 = $t25;
$t26 = __loadI64($l4 + 48);
$l6 = $t26;
do {
$t27 = __loadI64($l4 + 232);
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
do {
$t29 = ($l6 !== 1);
if ($t29) { break 1; }
$l3 = 0;
$t30 = ((\unpack('e', \pack('q', $l7))[1]) < (0.0));
if ($t30) { break 5; }
__storeI64($l0 + 2640, $l7);
$l9 = 0;
$l3 = 1;
break 4;
} while (false);
$t31 = __loadF64($l3 + 8);
$t32 = __loadF64($l3 + 16);
$t33 = __loadF64($l3 + 24);
$t34 = __loadF64($l3 + 40);
$t35 = __loadF64($l3 + 48);
$t36 = __loadF64($l3 + 56);
$t37 = __loadF64($l3 + 64);
$t38 = __loadF64($l3 + 72);
F214::run(($l4 + 184) & 0xFFFFFFFF, $l1, $l2, $t31, $t32, $t33, $t34, $t35, $t36, $t37, $t38);
$l3 = 0;
$t39 = __loadI328U($l4 + 184);
$t40 = ($t39 !== 1);
if ($t40) { break 4; }
$t41 = __loadI328U($l4 + 208);
$t42 = (($t41 & 255) !== 1);
if ($t42) { break 4; }
$t43 = __loadF64($l4 + 192);
$l2 = $t43;
$t44 = (((int)(($l2 >= (0.0)))) === 0);
if ($t44) { break 4; }
__storeF64($l0 + 2640, $l2);
} while (false);
$l3 = 0;
$l9 = 0;
break 2;
} while (false);
F38::run(15334626, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0 + 2867, $l9);
__storeI328($l0 + 2866, $l3);
$l3 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
return $l3;
}
}
