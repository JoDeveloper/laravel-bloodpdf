<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F676 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, 2);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, 301662);
do {
do {
$t0 = F210::run($l1, ($l2 + 72) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l4 = $t2;
__storeI64($l2 + 64, $l4);
$t3 = __loadI64($l1 + 8);
__storeI64($l2 + 56, $t3);
$t4 = __loadI64($l1);
__storeI64($l2 + 48, $t4);
do {
do {
$t5 = ($l4 > 0);
if ($t5) { break 1; }
$t6 = ($l4 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F179::run(($l2 + 48) & 0xFFFFFFFF);
$t7 = __loadI64($l2 + 64);
$l4 = $t7;
} while (false);
$t8 = __loadI64($l2 + 56);
$l5 = $t8;
$t9 = __loadI32($l2 + 52);
$l1 = $t9;
$t10 = __loadI32($l2 + 48);
$l6 = $t10;
break 2;
} while (false);
$t11 = __loadI32($l1);
$l6 = $t11;
$t12 = __loadI64($l1 + 16);
$l4 = $t12;
$t13 = __loadI64($l1 + 8);
$l7 = (int)(($l4 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l4, 56)) & 31) : $t13;
F520::run(($l2 + 96) & 0xFFFFFFFF, $l8);
$l9 = ($l7) ? $l1 : $l6;
$l10 = ($l9 + 2) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = 0;
$l5 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l5 & 0xFFFFFFFF);
$l6 = ($l10 + $l1) & 0xFFFFFFFF;
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l4 = $l5;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t14 = !__ltu64($l4, $l8);
if ($t14) { break 1; }
$l5 = __add64($l4, 1);
do {
$t15 = __loadI328U($l1);
$l7 = $t15;
$t16 = ($l7 !== 92);
if ($t16) { break 1; }
$t17 = __ltu64($l5, $l8);
if ($t17) { break 3; }
} while (false);
do {
$l1 = $l11 & 255;
$t18 = ($l1 === 0);
if ($t18) { break 1; }
$l11 = (($l7 === $l1)) ? 0 : $l11;
continue 8;
} while (false);
$l11 = $l7;
$t19 = ($l7 === 34);
if ($t19) { continue 7; }
$l11 = $l7;
$t20 = ($l7 === 39);
if ($t20) { continue 7; }
$t21 = ($l7 !== 47);
if ($t21) { break 6; }
$t22 = !__ltu64($l5, $l8);
if ($t22) { break 6; }
$t23 = __loadI328U((($l9 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t24 = ($t23 !== 42);
if ($t24) { break 6; }
$t25 = __ltu64($l4, $l3);
if ($t25) { break 4; }
F90::run(($l2 + 96) & 0xFFFFFFFF, ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l3));
F88::run(($l2 + 96) & 0xFFFFFFFF, 32);
$l4 = __add64($l4, 2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l5 = __add64($l4, 1);
$t26 = __ltu64($l5, $l8);
if ($t26) { break 1; }
$l3 = $l8;
continue 10;
} while (false);
do {
do {
$t27 = __loadI328U($l6);
$t28 = ($t27 !== 42);
if ($t28) { break 1; }
$t29 = __loadI328U((($l6 + 1) & 0xFFFFFFFF));
$t30 = ($t29 === 47);
if ($t30) { break 2; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l4 = $l5;
continue 2;
} while (false);
break;
}
$l3 = __add64($l4, 2);
continue 8;
} while (false);
$t31 = __ltu64($l8, $l3);
if ($t31) { break 4; }
F90::run(($l2 + 96) & 0xFFFFFFFF, ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l3));
F120::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$t32 = __loadI32($l2 + 32);
$t33 = __loadI64($l2 + 40);
F598::run(($l2 + 8) & 0xFFFFFFFF, $t32, $t33);
$t34 = __loadI64($l2 + 24);
$l4 = $t34;
$t35 = __loadI64($l2 + 16);
$l5 = $t35;
$t36 = __loadI32($l2 + 12);
$l1 = $t36;
$t37 = __loadI32($l2 + 8);
$l6 = $t37;
F118::run(($l2 + 96) & 0xFFFFFFFF);
break 8;
} while (false);
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, 2);
continue 1;
}
} while (false);
F41::run(1391325613, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1391325613, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 0;
continue 1;
}
break;
}
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
