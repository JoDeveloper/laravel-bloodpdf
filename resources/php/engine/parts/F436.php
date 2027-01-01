<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F436 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$l7 = ($l1 + 32) & 0xFFFFFFFF;
$t0 = F66::run($l7, 1240104);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI32($l5 + 28, 0);
$t2 = __loadI64($l1 + 48);
$l8 = $t2;
__storeI64($l5 + 40, (($l8 === 0)) ? 0 : -5764607523034234880);
$t3 = __loadI32($l1 + 32);
$l9 = (int)(($l8 < -6917529027641081856));
__storeI32($l5 + 24, ($l9) ? $l7 : $t3);
$t4 = __loadI64($l1 + 40);
$l8 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t4;
__storeI64($l5 + 32, $l8);
$t5 = ($l8 === 0);
if ($t5) { break 3; }
F531::run($l5, ($l5 + 24) & 0xFFFFFFFF, 1, $l8, 0, 3676685193);
$t6 = __loadI64($l5);
$l10 = $t6;
__storeI64($l5 + 72, $l10);
$t7 = __loadI64($l5 + 16);
$l8 = $t7;
__storeI64($l5 + 88, $l8);
$t8 = __loadI64($l5 + 8);
$l11 = $t8;
__storeI64($l5 + 80, $l11);
__storeI64($l5 + 64, $l8);
__storeI64($l5 + 48, $l10);
__storeI64($l5 + 56, $l11);
do {
do {
$t9 = ($l8 > 0);
if ($t9) { break 1; }
$t10 = ($l8 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F73::run(($l5 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t11 = ($l8 < 1);
if ($t11) { break 1; }
F64::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
$t12 = __loadI32($l2 + 80);
$t13 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
$t14 = F532::run($l2, $t12, $t13, ($l5 + 48) & 0xFFFFFFFF);
$l8 = $t14;
$t15 = __loadI64($l2 + 112);
$t16 = !__ltu64($l8, $t15);
if ($t16) { break 2; }
$t17 = __loadI32($l2 + 104);
$l2 = ($t17 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t18 = ($l2 === 0);
if ($t18) { break 2; }
do {
$t19 = __loadI32($l2);
$l2 = $t19;
$t20 = !__ltu64($l2, $l4);
if ($t20) { break 1; }
__storeI328($l0 + 40, 1);
__storeI328($l0, 1);
$t21 = __loadI64($l1);
__storeI64($l6, $t21);
$t22 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t22);
$t23 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t23);
$t24 = __loadI64($l1 + 24);
__storeI64($l6 + 24, $t24);
$t25 = __loadI32($l1 + 56);
__storeI32($l0 + 72, $t25);
$l1 = ($l3 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t26 = __loadF64($l1);
__storeF64($l0 + 56, $t26);
$t27 = __loadI32($l1 + 8);
__storeI32($l0 + 48, $t27);
$t28 = __loadI64($l5 + 64);
$t29 = ($t28 < 1);
if ($t29) { break 5; }
F64::run(($l5 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
F48::run(1838342596, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t30 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
$l8 = $t30;
$t31 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t32 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t31) === 0);
if ($t32) { break 1; }
$l2 = ($l0 + 48) & 0xFFFFFFFF;
$t33 = __loadI64($l7 + 16);
__storeI64($l2 + 16, $t33);
$t34 = __loadI64($l7 + 8);
__storeI64($l2 + 8, $t34);
$t35 = __loadI64($l7);
__storeI64($l2, $t35);
do {
do {
$t36 = __loadI64($l0 + 64);
$l8 = $t36;
$t37 = ($l8 > 0);
if ($t37) { break 1; }
$t38 = ($l8 !== -5764607523034234880);
if ($t38) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI328($l0 + 40, 0);
__storeI328($l0, 1);
$t39 = __loadI64($l1);
__storeI64($l6, $t39);
$t40 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t40);
$t41 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t41);
$t42 = __loadI64($l1 + 24);
__storeI64($l6 + 24, $t42);
$t43 = __loadI32($l1 + 56);
__storeI32($l0 + 72, $t43);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 0);
$t44 = __loadI64($l5 + 64);
$t45 = ($t44 < 1);
if ($t45) { break 2; }
F64::run(($l5 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
F48::run(1838342596, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
}
}
