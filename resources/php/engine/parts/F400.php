<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F400 {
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
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 1);
__storeI32($l5 + 60, 0);
__storeI32($l5 + 56, 302862);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$l7 = ($l1 + 32) & 0xFFFFFFFF;
$t0 = F165::run($l7, ($l5 + 56) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI32($l5 + 36, 0);
$t2 = __loadI64($l1 + 48);
$l8 = $t2;
__storeI64($l5 + 48, (($l8 === 0)) ? 0 : -5764607523034234880);
$t3 = __loadI32($l1 + 32);
$l9 = (int)(($l8 < -6917529027641081856));
__storeI32($l5 + 32, ($l9) ? $l7 : $t3);
$t4 = __loadI64($l1 + 40);
$l8 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t4;
__storeI64($l5 + 40, $l8);
$t5 = ($l8 === 0);
if ($t5) { break 3; }
F308::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF, 1, $l8, 0, 3676685193);
$t6 = __loadI64($l5 + 8);
$l10 = $t6;
__storeI64($l5 + 104, $l10);
$t7 = __loadI64($l5 + 24);
$l8 = $t7;
__storeI64($l5 + 120, $l8);
$t8 = __loadI64($l5 + 16);
$l11 = $t8;
__storeI64($l5 + 112, $l11);
__storeI64($l5 + 96, $l8);
__storeI64($l5 + 80, $l10);
__storeI64($l5 + 88, $l11);
do {
do {
$t9 = ($l8 > 0);
if ($t9) { break 1; }
$t10 = ($l8 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F179::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t11 = ($l8 < 1);
if ($t11) { break 1; }
F61::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
$t12 = F746::run($l2, ($l5 + 80) & 0xFFFFFFFF);
$l8 = $t12;
$t13 = __loadI64($l2 + 32);
$t14 = !__ltu64($l8, $t13);
if ($t14) { break 2; }
do {
$t15 = __loadI32($l2 + 24);
$t16 = __loadI32((($t15 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t16;
$t17 = !__ltu64($l7, $l4);
if ($t17) { break 1; }
__storeI328($l0 + 40, 1);
__storeI328($l0, 1);
$t18 = __loadI64($l1);
__storeI64($l6, $t18);
$t19 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t19);
$t20 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t20);
$t21 = __loadI64($l1 + 24);
__storeI64($l6 + 24, $t21);
$t22 = __loadI32($l1 + 56);
__storeI32($l0 + 72, $t22);
$l1 = ($l3 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = __loadF64($l1);
__storeF64($l0 + 56, $t23);
$t24 = __loadI32($l1 + 8);
__storeI32($l0 + 48, $t24);
$t25 = __loadI64($l5 + 96);
$t26 = ($t25 < 1);
if ($t26) { break 5; }
F61::run(($l5 + 80) & 0xFFFFFFFF);
break 5;
} while (false);
F41::run(1838342596, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t27 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
$l8 = $t27;
$t28 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t29 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t28) === 0);
if ($t29) { break 1; }
$l2 = ($l0 + 48) & 0xFFFFFFFF;
$t30 = __loadI64($l7 + 16);
__storeI64($l2 + 16, $t30);
$t31 = __loadI64($l7 + 8);
__storeI64($l2 + 8, $t31);
$t32 = __loadI64($l7);
__storeI64($l2, $t32);
do {
do {
$t33 = __loadI64($l0 + 64);
$l8 = $t33;
$t34 = ($l8 > 0);
if ($t34) { break 1; }
$t35 = ($l8 !== -5764607523034234880);
if ($t35) { break 2; }
} while (false);
F179::run($l2);
} while (false);
__storeI328($l0 + 40, 0);
__storeI328($l0, 1);
$t36 = __loadI64($l1);
__storeI64($l6, $t36);
$t37 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t37);
$t38 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t38);
$t39 = __loadI64($l1 + 24);
__storeI64($l6 + 24, $t39);
$t40 = __loadI32($l1 + 56);
__storeI32($l0 + 72, $t40);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 0);
$t41 = __loadI64($l5 + 96);
$t42 = ($t41 < 1);
if ($t42) { break 2; }
F61::run(($l5 + 80) & 0xFFFFFFFF);
break 2;
} while (false);
F41::run(1838342596, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
