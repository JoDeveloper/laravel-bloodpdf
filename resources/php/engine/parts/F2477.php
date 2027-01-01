<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2477 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l9 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = $l5 & 1;
if ($t0) { break 1; }
$t1 = (($l3 & 255) === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 40);
$l10 = $t2;
$t3 = ($l10 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 264);
$t5 = !__ltu64($l4, $t4);
if ($t5) { break 2; }
$l11 = 0.0;
do {
$t6 = __loadI32($l0 + 256);
$l5 = ($t6 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t7 = __loadI328U($l5 + 1488);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadF64($l5 + 1472);
$t10 = F152::run(0.0, $t9);
$l11 = $t10;
} while (false);
do {
$t11 = __loadI328U($l5 + 1560);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadF64($l5 + 1544);
$t14 = F152::run($l11, $t13);
$l11 = $t14;
} while (false);
$t15 = __loadF64($l2 + 24);
$l12 = $t15;
$t16 = ($l11 <= ($l12 + (0.01)));
if ($t16) { break 1; }
$l13 = 0;
F78::run(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2620178107);
__storeI64($l9 + 112, 0);
__storeI32($l9 + 108, 0);
$t17 = __loadI64($l9 + 40);
__storeI64($l9 + 120, $t17);
$t18 = __loadI64($l9 + 24);
__storeI6432($l9 + 104, $t18);
F78::run($l9, 0, 0, 0, 24, $l10, 0, 2620178107);
__storeI64($l9 + 88, 0);
__storeI32($l9 + 84, 0);
$t19 = __loadI64($l9 + 16);
__storeI64($l9 + 96, $t19);
$t20 = __loadI64($l9);
__storeI6432($l9 + 80, $t20);
$t21 = __loadI32($l2 + 32);
$l3 = ($t21 + 24) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l10 === $l13);
if ($t22) { break 2; }
$t23 = __loadF64($l3);
F895::run(($l9 + 104) & 0xFFFFFFFF, $t23);
do {
do {
$t24 = __ltu64($l13, $l7);
if ($t24) { break 1; }
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = 0;
break 2;
} while (false);
$t25 = __loadI32((($l6 + 18) & 0xFFFFFFFF));
__storeI32($l9 + 72, $t25);
$t26 = __loadI3216U((($l6 + 22) & 0xFFFFFFFF));
__storeI3216($l9 + 76, $t26);
$t27 = __loadI328U((($l6 + 17) & 0xFFFFFFFF));
$l4 = $t27;
$t28 = __loadI328U((($l6 + 16) & 0xFFFFFFFF));
$l15 = $t28;
$t29 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l17 = $t29;
$t30 = __loadI64($l6);
$l16 = $t30;
} while (false);
$t31 = F74::run(($l9 + 80) & 0xFFFFFFFF, 24, 2620178107);
$l5 = $t31;
__storeI328($l5 + 17, $l4);
__storeI328($l5 + 16, $l15);
__storeI64($l5 + 8, $l17);
__storeI64($l5, $l16);
$t32 = __loadI32($l9 + 72);
__storeI32($l5 + 18, $t32);
$t33 = __loadI3216U($l9 + 76);
__storeI3216($l5 + 22, $t33);
$l13 = __add64($l13, 1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l14 = __add64($l14, ((($l4 ^ 4294967295) & 1)));
continue 1;
}
} while (false);
$t34 = __loadI32($l9 + 104);
$l6 = $t34;
$t35 = __loadI64($l9 + 112);
$l13 = $t35;
$t36 = __loadI32($l9 + 80);
$l5 = $t36;
$t37 = __loadI64($l9 + 88);
$l7 = $t37;
$t38 = F152::run(0.0, $l11 - ((__ltu64(1, $l14)) ? ($l8 * (__u64tof((__add64($l14, -1))))) : (0.0)));
F903::run(($l9 + 48) & 0xFFFFFFFF, (($l13 === 0)) ? 1298624 : $l6, $l13, (($l7 === 0)) ? 1298624 : $l5, $l7, $l11 - $l12, 1, $t38);
do {
$t39 = __loadI64($l9 + 96);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
F85::run($l5);
} while (false);
do {
$t41 = __loadI64($l9 + 120);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
F85::run($l6);
} while (false);
$t43 = __loadI32($l9 + 48);
$l6 = $t43;
$t44 = __loadI64($l9 + 56);
$l13 = $t44;
$t45 = F904::run($l0, $l1, $l2, (($l13 === 0)) ? 1298624 : $l6, $l13, 0);
$t46 = __loadI64($l9 + 64);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
F85::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1310089053, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
