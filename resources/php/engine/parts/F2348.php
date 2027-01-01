<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2348 {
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
$l9 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = __loadI64($l2 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l10 = ($l9 + 72) & 0xFFFFFFFF;
$l11 = ($l9 + 48) & 0xFFFFFFFF;
$l12 = ($l9 + 24) & 0xFFFFFFFF;
$l13 = ((($l9 + 104) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
__storeI64($l9 + 168, 0);
__storeI64($l9 + 160, 0);
__storeI64($l9 + 152, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
$l14 = ($l0 + 16) & 0xFFFFFFFF;
$t3 = __loadI32($l8);
$l0 = $t3;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l14 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l13;
$t4 = ($l1 === $l6);
if ($t4) { break 5; }
$l13 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t5 = __loadI64($l5);
$l15 = $t5;
$t6 = __loadI64((($l5 + 4294967288) & 0xFFFFFFFF));
$t7 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t6) === 0);
if ($t7) { continue 1; }
break;
}
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t8 = __loadI64($l5 + 16);
$l15 = $t8;
__storeI64($l9 + 16, $l15);
$t9 = __loadI64($l5 + 8);
__storeI64($l9 + 8, $t9);
$t10 = __loadI64($l5);
__storeI64($l9, $t10);
do {
do {
$t11 = ($l15 > 0);
if ($t11) { break 1; }
$t12 = ($l15 !== -5764607523034234880);
if ($t12) { break 2; }
} while (false);
F73::run($l9);
} while (false);
$t13 = __loadI64($l2 + 16);
__storeI64($l12 + 16, $t13);
$t14 = __loadI64($l2 + 8);
__storeI64($l12 + 8, $t14);
$t15 = __loadI64($l2);
__storeI64($l12, $t15);
F1726::run($l12);
$t16 = __loadI64($l4 + 16);
__storeI64($l11 + 16, $t16);
$t17 = __loadI64($l4 + 8);
__storeI64($l11 + 8, $t17);
$t18 = __loadI64($l4);
__storeI64($l11, $t18);
do {
do {
$t19 = __loadI64($l9 + 64);
$l15 = $t19;
$t20 = ($l15 > 0);
if ($t20) { break 1; }
$t21 = ($l15 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F73::run($l11);
} while (false);
$t22 = __loadI64($l9 + 168);
__storeI64($l10 + 16, $t22);
$t23 = __loadI64($l9 + 160);
__storeI64($l10 + 8, $t23);
$t24 = __loadI64($l9 + 152);
__storeI64($l10, $t24);
F1727::run($l10);
__storeI32($l9 + 100, $l3);
__storeI32($l9 + 96, $l0);
$t25 = F74::run($l7, 104, 2197549717);
__copy($__bloodpdfEngineM, $t25, $l9, 104);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t26 = ($l0 === 0);
if ($t26) { break 6; }
__storeI32($l8, $l0);
continue 1;
}
} while (false);
$t27 = __loadI64($l5 + 16);
$l15 = $t27;
__storeI64($l9 + 120, $l15);
$t28 = __loadI64($l5 + 8);
__storeI64($l9 + 112, $t28);
$t29 = __loadI64($l5);
__storeI64($l9 + 104, $t29);
do {
do {
$t30 = ($l15 > 0);
if ($t30) { break 1; }
$t31 = ($l15 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l9 + 104) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
__storeI64($l13 + 16, $t32);
$t33 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64($l13 + 8, $t33);
$t34 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
__storeI64($l13, $t34);
do {
do {
$t35 = __loadI64($l9 + 144);
$l15 = $t35;
$t36 = ($l15 > 0);
if ($t36) { break 1; }
$t37 = ($l15 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run($l13);
} while (false);
$t38 = F74::run(($l9 + 152) & 0xFFFFFFFF, 48, 2197549717);
__copy($__bloodpdfEngineM, $t38, ($l9 + 104) & 0xFFFFFFFF, 48);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t39 = __loadI32($l9 + 152);
$t40 = __loadI64($l9 + 160);
$t41 = __loadI64($l9 + 168);
F326::run($t39, $t40, $t41);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 176) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1098774858, 49);
throw new \RuntimeException('wasm trap: unreachable');
}
}
