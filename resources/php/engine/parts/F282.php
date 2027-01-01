<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F282 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 184, 0);
__storeI64($l3 + 176, 0);
__storeI64($l3 + 168, 0);
$t0 = __loadI32($l1 + 40);
$l4 = $t0;
$t1 = __loadI64($l1 + 48);
$l5 = $t1;
$t2 = __loadI32($l1 + 64);
$t3 = __loadI64($l1 + 72);
$l6 = $t3;
F265::run(($l3 + 148) & 0xFFFFFFFF, (($l6 === 0)) ? 1298624 : $t2, $l6, 1196643650);
do {
do {
do {
$t4 = __loadI328U($l3 + 148);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$l7 = (($l5 === 0)) ? 1298624 : $l4;
$t6 = __loadI32($l3 + 160);
$t7 = __loadI32($l3 + 164);
F268::run(($l3 + 104) & 0xFFFFFFFF, $l7, $l5, $t6, $t7);
do {
$t8 = __loadI328U($l3 + 104);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadI64($l3 + 136);
$l8 = $t10;
$t11 = __loadI64($l3 + 112);
$l6 = $t11;
__storeI32($l3 + 100, $l2);
F269::run(($l3 + 72) & 0xFFFFFFFF, $l7, $l5, $l6, $l8, ($l3 + 100) & 0xFFFFFFFF, 1);
do {
$t12 = __loadI64($l3 + 80);
$l9 = $t12;
$t13 = (((int)(($l9 === 0))) === 0);
if ($t13) { break 1; }
do {
$t14 = __loadI64($l3 + 88);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l3 + 72);
F85::run($t16);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$l6 = ((__ltu64(16, $l9)) ? $l9 : 16) << (9 & 63);
$l6 = (__ltu64(4096, $l6)) ? $l6 : 4096;
__storeI32($l3 + 68, (__ltu64(256, $l9)) ? 131072 : ((((__ltu64($l6, 131072)) ? $l6 : 131072) & 0xFFFFFFFF)));
$t17 = __loadI64($l1 + 384);
$l10 = $t17;
$t18 = __loadI6432U($l1 + 736);
$l11 = $t18;
$t19 = __loadI32($l3 + 72);
$l12 = $t19;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l13 === 128);
if ($t20) { break 1; }
$t21 = ($l13 !== $l10);
if ($t21) { break 2; }
F48::run(1451774395, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t22 = __loadI64($l3 + 88);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
F85::run($l12);
} while (false);
$t24 = __loadI64($l3 + 184);
__storeI64($l0 + 16, $t24);
$t25 = __loadI64($l3 + 176);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l3 + 168);
__storeI64($l0, $t26);
break 5;
} while (false);
$t27 = __loadI32($l1 + 376);
$l14 = ($l13 & 0xFFFFFFFF);
$t28 = __loadI3216U((($t27 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t28;
F75::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 28, 2903548791);
$t29 = __loadI64($l3 + 32);
$l6 = $t29;
$t30 = __loadI32($l3 + 24);
$l4 = $t30;
__storeI64($l4 + 4, 0);
__storeI32($l4, $l14);
__storeI64($l4 + 12, 0);
$l14 = 0;
__storeI32($l4 + 22, 0);
__storeI3216($l4 + 20, $l2);
__storeI3216($l4 + 26, 0);
__storeI64($l3 + 48, 1);
__storeI32($l3 + 44, 0);
__storeI64($l3 + 56, $l6);
__storeI32($l3 + 40, $l4);
do {
do {
$t31 = ($l2 === 0);
if ($t31) { break 1; }
$t32 = __loadI6432U($l1 + 740);
$l15 = __add64($t32, $l11);
$l6 = $l9;
$l4 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l6 === 0);
if ($t33) { break 2; }
$t34 = __loadI3216U($l4);
F1873::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l7, $l5, $l8, $l11, $l15, $t34, 0, 0, 0, 1, ($l3 + 68) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$l6 = __add64($l6, -1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t35 = __loadI64($l3 + 48);
$t36 = ($t35 === 0);
if ($t36) { break 7; }
$t37 = __loadI32($l3 + 40);
$l4 = $t37;
$t38 = __loadI3216U($l4 + 20);
$l14 = $t38;
$t39 = __loadI64($l3 + 56);
$t40 = ($t39 === 0);
if ($t40) { break 2; }
} while (false);
F85::run($l4);
} while (false);
$l4 = 0;
do {
$l16 = $l14 & 65535;
$t41 = ($l16 === $l2);
if ($t41) { break 1; }
$t42 = __loadI3216U($l1 + 772);
$l4 = (($l16 < $t42)) ? $l14 : 0;
} while (false);
$l13 = __add64($l13, 1);
$t43 = F74::run(($l3 + 168) & 0xFFFFFFFF, 2, 2903548791);
__storeI3216($t43, $l4);
continue 1;
}
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1451774395, 103);
throw new \RuntimeException('wasm trap: unreachable');
}
}
