<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1508 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l3 + 32);
$l5 = $t0;
$t1 = __loadI32($l3 + 24);
$l6 = $t1;
$l5 = ($l6) ? ((($l5 === 0)) ? $l5 : 0) : $l5;
$t2 = __loadI64($l3 + 40);
$l7 = $t2;
$t3 = __ltu64($l5, $l7);
if ($t3) { break 1; }
F68::run(($l4 + 120) & 0xFFFFFFFF, $l6, $l5, $l7, 1, 3886146825);
$t4 = __loadI32($l4 + 120);
$l6 = $t4;
$t5 = __loadI64($l4 + 128);
$l7 = $t5;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 40, $l7);
__storeI32($l3 + 24, $l6);
} while (false);
$l8 = ($l3 + 24) & 0xFFFFFFFF;
__storeI328((($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 120);
$l2 = ($l2 & 1) ? 1 : 4294967196;
do {
$l9 = __add64($l5, 1);
$t6 = __ltu64($l9, $l7);
if ($t6) { break 1; }
F68::run(($l4 + 104) & 0xFFFFFFFF, $l6, $l9, $l7, 1, 3886146825);
$t7 = __loadI32($l4 + 104);
$l6 = $t7;
$t8 = __loadI64($l4 + 112);
$l7 = $t8;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 40, $l7);
__storeI32($l3 + 24, $l6);
} while (false);
__storeI328((($l6 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
__storeI64($l3 + 32, __add64($l5, 2));
$t9 = __loadI64($l8);
$l5 = $t9;
__storeI64($l8, 0);
$t10 = __loadI64($l8 + 8);
$l7 = $t10;
__storeI64($l8 + 8, 0);
$t11 = __loadI64($l8 + 16);
$l9 = $t11;
__storeI64($l8 + 16, 0);
__storeI64($l4 + 136, $l5);
__storeI64($l4 + 144, $l7);
__storeI64($l4 + 152, $l9);
do {
do {
do {
$t12 = ($l1 !== 0);
if ($t12) { break 1; }
$t13 = __loadI32($l4 + 136);
$l6 = $t13;
do {
$t14 = __loadI64($l4 + 144);
$l5 = $t14;
$t15 = __loadI64($l4 + 152);
$l7 = $t15;
$t16 = __ltu64($l5, $l7);
if ($t16) { break 1; }
F68::run(($l4 + 88) & 0xFFFFFFFF, $l6, $l5, $l7, 1, 3457761073);
__storeI64($l4 + 136, 0);
$t17 = __loadI32($l4 + 88);
$l6 = $t17;
__storeI32($l4 + 136, $l6);
$t18 = __loadI64($l4 + 96);
$l7 = $t18;
__storeI64($l4 + 152, $l7);
} while (false);
__storeI328((($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 3);
do {
$l9 = __add64($l5, 1);
$t19 = __ltu64($l9, $l7);
if ($t19) { break 1; }
F68::run(($l4 + 72) & 0xFFFFFFFF, $l6, $l9, $l7, 1, 3457761073);
__storeI64($l4 + 136, 0);
$t20 = __loadI32($l4 + 72);
$l6 = $t20;
__storeI32($l4 + 136, $l6);
$t21 = __loadI64($l4 + 80);
__storeI64($l4 + 152, $t21);
} while (false);
__storeI328((($l6 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
__storeI64($l4 + 144, __add64($l5, 2));
break 2;
} while (false);
do {
$t22 = __ltu64(7, $l1);
if ($t22) { break 1; }
F1635::run($l0, $l1, ($l4 + 136) & 0xFFFFFFFF);
break 2;
} while (false);
F1154::run(($l4 + 136) & 0xFFFFFFFF, __add64((__shru64($l1, 1)), 64));
__storeI32($l4 + 168, 0);
$l5 = 0;
__storeI64($l4 + 160, 0);
$t23 = __loadI64($l4 + 144);
$l10 = $t23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = !__ltu64($l5, $l1);
if ($t24) { break 2; }
$l7 = __add64($l5, 64000);
$l9 = (__ltu64($l7, $l1)) ? $l7 : $l1;
F1636::run(($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l9, $l5), (int)(!__ltu64($l7, $l1)), ($l4 + 160) & 0xFFFFFFFF, $l3, ($l4 + 136) & 0xFFFFFFFF);
$l5 = $l9;
continue 1;
}
} while (false);
F1152::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
$t25 = __loadI64($l4 + 144);
$l5 = $t25;
$l7 = __sub64($l5, $l10);
$t26 = __ltu64($l5, $l7);
if ($t26) { break 2; }
$t27 = !__ltu64((__add64((__add64($l1, (__mul64((__divu64($l1, 65535)), 5)))), 5)), $l7);
if ($t27) { break 1; }
do {
$t28 = __loadI32($l4 + 136);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = !__ltu64($l10, $l5);
if ($t30) { break 1; }
__storeI64($l4 + 144, $l10);
} while (false);
F1635::run($l0, $l1, ($l4 + 136) & 0xFFFFFFFF);
} while (false);
$t31 = F1278::run($l0, $l1);
$l6 = $t31;
$l2 = $l6 >> (24 & 31);
$t32 = __loadI32($l4 + 136);
$l0 = $t32;
do {
$t33 = __loadI64($l4 + 144);
$l5 = $t33;
$t34 = __loadI64($l4 + 152);
$l1 = $t34;
$t35 = __ltu64($l5, $l1);
if ($t35) { break 1; }
F68::run(($l4 + 56) & 0xFFFFFFFF, $l0, $l5, $l1, 1, 3886146825);
__storeI64($l4 + 136, 0);
$t36 = __loadI32($l4 + 56);
$l0 = $t36;
__storeI32($l4 + 136, $l0);
$t37 = __loadI64($l4 + 64);
$l1 = $t37;
__storeI64($l4 + 152, $l1);
} while (false);
__storeI328((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l7 = __add64($l5, 1);
__storeI64($l4 + 144, $l7);
$l2 = $l6 >> (16 & 31);
do {
$t38 = __ltu64($l7, $l1);
if ($t38) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l7, $l1, 1, 3886146825);
__storeI64($l4 + 136, 0);
$t39 = __loadI32($l4 + 40);
$l0 = $t39;
__storeI32($l4 + 136, $l0);
$t40 = __loadI64($l4 + 48);
$l1 = $t40;
__storeI64($l4 + 152, $l1);
} while (false);
__storeI328((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l2 = $l6 >> (8 & 31);
do {
$l7 = __add64($l5, 2);
$t41 = __ltu64($l7, $l1);
if ($t41) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l7, $l1, 1, 3886146825);
__storeI64($l4 + 136, 0);
$t42 = __loadI32($l4 + 24);
$l0 = $t42;
__storeI32($l4 + 136, $l0);
$t43 = __loadI64($l4 + 32);
$l1 = $t43;
__storeI64($l4 + 152, $l1);
} while (false);
__storeI328((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
do {
$l7 = __add64($l5, 3);
$t44 = __ltu64($l7, $l1);
if ($t44) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l7, $l1, 1, 3886146825);
__storeI64($l4 + 136, 0);
$t45 = __loadI32($l4 + 8);
$l0 = $t45;
__storeI32($l4 + 136, $l0);
$t46 = __loadI64($l4 + 16);
__storeI64($l4 + 152, $t46);
} while (false);
__storeI328((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l6);
__storeI64($l4 + 144, __add64($l5, 4));
do {
$t47 = __loadI64($l3 + 40);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l8);
F70::run($t49);
} while (false);
$t50 = __loadI64($l4 + 152);
__storeI64($l8 + 16, $t50);
$t51 = __loadI64($l4 + 144);
__storeI64($l8 + 8, $t51);
$t52 = __loadI64($l4 + 136);
__storeI64($l8, $t52);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1728880536, 84);
throw new \RuntimeException('wasm trap: unreachable');
}
}
