<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2448 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
do {
$t0 = __loadI328U($l0 + 865);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 456);
$l2 = $t2;
__storeI64($l0 + 456, 0);
$t3 = __loadI64($l0 + 464);
$l3 = $t3;
__storeI64($l0 + 464, 0);
$t4 = __loadI64($l0 + 472);
$l4 = $t4;
__storeI64($l0 + 472, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 72, 0);
__storeI64($l1 + 80, 0);
$l5 = ($l0 + 280) & 0xFFFFFFFF;
$l6 = ($l2 + 24) & 0xFFFFFFFF;
$t5 = __loadI64($l0 + 656);
$l7 = $t5;
$t6 = __loadI64($l0 + 648);
$l8 = $t6;
$t7 = __loadI32($l0 + 640);
$l9 = $t7;
$t8 = __loadI32($l0 + 480);
$l10 = $t8;
$l11 = 0;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === $l11);
if ($t9) { break 2; }
$t10 = __loadI32($l6);
$l13 = $t10;
$l14 = $l13;
$t11 = !__ltu64($l14, $l8);
if ($t11) { break 4; }
do {
$t12 = ($l7 !== 0);
if ($t12) { break 1; }
__storeI64($l1 + 104, 0);
__storeI64($l1 + 96, $l8);
__storeI32($l1 + 92, 0);
__storeI32($l1 + 88, $l9);
F2449::run(($l1 + 88) & 0xFFFFFFFF, $l8, $l8);
$t13 = __loadI32($l1 + 88);
$l9 = $t13;
$t14 = __loadI64($l1 + 96);
$l8 = $t14;
$t15 = __loadI64($l1 + 104);
$l7 = $t15;
__storeI64($l0 + 656, $l7);
__storeI64($l0 + 648, $l8);
__storeI32($l0 + 644, 0);
__storeI32($l0 + 640, $l9);
} while (false);
$l13 = ($l9 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l13 + 4, ($l11 & 0xFFFFFFFF));
__storeI32($l13, $l10);
F665::run(($l1 + 64) & 0xFFFFFFFF, $l14);
F99::run(($l1 + 64) & 0xFFFFFFFF, 32);
F665::run(($l1 + 64) & 0xFFFFFFFF, $l12);
F99::run(($l1 + 64) & 0xFFFFFFFF, 10);
$t16 = __loadI64((($l6 + 4294967280) & 0xFFFFFFFF));
$l14 = __add64((__add64($t16, $l12)), 1);
$t17 = __ltu64($l14, $l12);
if ($t17) { break 5; }
$l11 = __add64($l11, 1);
$l6 = ($l6 + 32) & 0xFFFFFFFF;
$l12 = $l14;
continue 1;
}
} while (false);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 0);
F98::run(($l1 + 40) & 0xFFFFFFFF, 1093132, 17);
F665::run(($l1 + 40) & 0xFFFFFFFF, $l3);
F98::run(($l1 + 40) & 0xFFFFFFFF, 1091314, 8);
$t18 = __loadI64($l1 + 72);
F665::run(($l1 + 40) & 0xFFFFFFFF, $t18);
$l11 = $l3;
$l6 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l11 === 0);
if ($t19) { break 2; }
$t20 = __loadI64($l6 + 24);
__storeI64($l1 + 32, $t20);
$t21 = __loadI64($l6 + 16);
__storeI64($l1 + 24, $t21);
$t22 = __loadI64($l6 + 8);
__storeI64($l1 + 16, $t22);
$t23 = __loadI64($l6);
__storeI64($l1 + 8, $t23);
do {
$t24 = ($l4 !== 0);
if ($t24) { break 1; }
F287::run(($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = __loadI32($l1 + 8);
$t26 = __loadI64($l1 + 16);
$l12 = $t26;
F214::run(($l1 + 64) & 0xFFFFFFFF, (($l12 === 0)) ? 1298368 : $t25, $l12);
F660::run(($l1 + 8) & 0xFFFFFFFF);
F99::run(($l1 + 64) & 0xFFFFFFFF, 10);
$l11 = __add64($l11, -1);
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t27 = __loadI64(0 + 1298136);
$l11 = $t27;
$l12 = $l11 & 4294967295;
__storeI64(0 + 1298136, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l11 & -4294967296));
F662::run($l2, ($l2) ? ((($l4 === 0)) ? $l3 : 0) : $l3, $l4);
__storeI6432(0 + 1298136, $l11);
$t28 = __loadI32($l1 + 40);
$l6 = $t28;
$t29 = __loadI64($l1 + 48);
$l11 = $t29;
$t30 = __loadI32($l1 + 64);
$l13 = $t30;
$t31 = __loadI64($l1 + 72);
$l12 = $t31;
$t32 = F1077::run($l5, (($l11 === 0)) ? 1298368 : $l6, $l11, (($l12 === 0)) ? 1298368 : $l13, $l12, 1);
do {
$t33 = __loadI64($l1 + 56);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
F85::run($l6);
} while (false);
$t35 = __loadI64($l1 + 80);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
F85::run($l13);
} while (false);
F1078::run($l0);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1577328733, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1577328733, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
