<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1848 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l9 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = __loadI64($l2 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l10 = ($l9 + 112) & 0xFFFFFFFF;
$l11 = ((($l9 + 40) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l12 = ((($l9 + 40) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ((($l9 + 144) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l6 !== $l17);
if ($t2) { break 1; }
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$t3 = __loadI64($l7 + 16);
$l18 = $t3;
$t4 = __loadI64($l7 + 8);
$l19 = $t4;
$t5 = __loadI32($l8);
$l13 = $t5;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l5 + (__mul32((($l17 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l14;
$t6 = ($l1 === $l17);
if ($t6) { break 5; }
$l14 = ($l20 + 24) & 0xFFFFFFFF;
$l17 = __add64($l17, 1);
$t7 = __loadI64($l20);
$l21 = $t7;
$t8 = __loadI64((($l20 + 4294967288) & 0xFFFFFFFF));
$t9 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t8) === 0);
if ($t9) { continue 1; }
break;
}
$l20 = ($l20 + 4294967280) & 0xFFFFFFFF;
$t10 = __loadI64($l20 + 16);
$l21 = $t10;
__storeI64($l9 + 56, $l21);
$t11 = __loadI64($l20 + 8);
__storeI64($l9 + 48, $t11);
$t12 = __loadI64($l20);
__storeI64($l9 + 40, $t12);
do {
do {
$t13 = ($l21 > 0);
if ($t13) { break 1; }
$t14 = ($l21 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F179::run(($l9 + 40) & 0xFFFFFFFF);
} while (false);
$t15 = __loadI64($l2 + 16);
__storeI64($l12 + 16, $t15);
$t16 = __loadI64($l2 + 8);
__storeI64($l12 + 8, $t16);
$t17 = __loadI64($l2);
__storeI64($l12, $t17);
F682::run($l12);
$t18 = __loadI64($l4 + 16);
__storeI64($l11 + 16, $t18);
$t19 = __loadI64($l4 + 8);
__storeI64($l11 + 8, $t19);
$t20 = __loadI64($l4);
__storeI64($l11, $t20);
do {
do {
$t21 = __loadI64($l9 + 104);
$l21 = $t21;
$t22 = ($l21 > 0);
if ($t22) { break 1; }
$t23 = ($l21 !== -5764607523034234880);
if ($t23) { break 2; }
} while (false);
F179::run($l11);
} while (false);
__storeI64($l9 + 128, $l16);
__storeI64($l9 + 120, $l6);
__storeI32($l9 + 116, 0);
__storeI32($l9 + 112, $l15);
F683::run($l10);
__storeI32($l9 + 140, $l3);
__storeI32($l9 + 136, $l13);
$t24 = __loadI32($l7);
$l20 = $t24;
do {
$t25 = __ltu64($l19, $l18);
if ($t25) { break 1; }
F68::run(($l9 + 8) & 0xFFFFFFFF, $l20, $l19, $l18, 104, 2197549717);
$t26 = __loadI32($l9 + 8);
$l20 = $t26;
$t27 = __loadI64($l9 + 16);
$l18 = $t27;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l18);
__storeI32($l7, $l20);
} while (false);
__copy($__bloodpdfEngineM, ($l20 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l9 + 40) & 0xFFFFFFFF, 104);
$l19 = __add64($l19, 1);
__storeI64($l7 + 8, $l19);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t28 = ($l13 === 0);
if ($t28) { break 6; }
__storeI32($l8, $l13);
continue 1;
}
} while (false);
$l20 = ($l5 + $l14) & 0xFFFFFFFF;
$t29 = __loadI64($l20 + 16);
$l21 = $t29;
__storeI64($l9 + 160, $l21);
$t30 = __loadI64($l20 + 8);
__storeI64($l9 + 152, $t30);
$t31 = __loadI64($l20);
__storeI64($l9 + 144, $t31);
do {
do {
$t32 = ($l21 > 0);
if ($t32) { break 1; }
$t33 = ($l21 !== -5764607523034234880);
if ($t33) { break 2; }
} while (false);
F179::run(($l9 + 144) & 0xFFFFFFFF);
} while (false);
$t34 = __loadI64((($l20 + 40) & 0xFFFFFFFF));
__storeI64($l13 + 16, $t34);
$t35 = __loadI64((($l20 + 32) & 0xFFFFFFFF));
__storeI64($l13 + 8, $t35);
$t36 = __loadI64((($l20 + 24) & 0xFFFFFFFF));
__storeI64($l13, $t36);
do {
do {
$t37 = __loadI64($l9 + 184);
$l21 = $t37;
$t38 = ($l21 > 0);
if ($t38) { break 1; }
$t39 = ($l21 !== -5764607523034234880);
if ($t39) { break 2; }
} while (false);
F179::run($l13);
} while (false);
do {
$t40 = __ltu64($l17, $l16);
if ($t40) { break 1; }
F68::run(($l9 + 24) & 0xFFFFFFFF, $l15, $l17, $l16, 48, 2197549717);
$t41 = __loadI32($l9 + 24);
$l15 = $t41;
$t42 = __loadI64($l9 + 32);
$l16 = $t42;
} while (false);
__copy($__bloodpdfEngineM, ($l15 + $l14) & 0xFFFFFFFF, ($l9 + 144) & 0xFFFFFFFF, 48);
$l17 = __add64($l17, 1);
$l14 = ($l14 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F417::run($l15, $l6, $l16);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 192) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1098774858, 49);
throw new \RuntimeException('wasm trap: unreachable');
}
}
