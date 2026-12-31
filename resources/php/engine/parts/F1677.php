<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1677 {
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
$l9 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = __add64($l1, 1);
$l11 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l12 = $l3 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l10 = __add64($l10, -1);
$t0 = (((int)(($l10 === 0))) === 0);
if ($t0) { break 1; }
$l12 = 2;
break 3;
} while (false);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$t1 = F674::run($l11, $l2);
$t2 = (($t1 & 1) === 0);
if ($t2) { continue 1; }
break;
}
__storeI64($l9 + 152, 0);
__storeI64($l9 + 144, 0);
__storeI64($l9 + 136, 0);
__storeI64($l9 + 128, 0);
$l13 = ($l8 + 1) & 0xFFFFFFFF;
$l8 = (int)(($l13 === 0));
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = F674::run($l0, $l2);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F120::run(($l9 + 64) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF);
$t6 = __loadI32($l9 + 64);
$t7 = __loadI64($l9 + 72);
F598::run(($l9 + 40) & 0xFFFFFFFF, $t6, $t7);
$t8 = $l8;
if ($t8) { break 5; }
$t9 = __loadI64($l9 + 56);
$l10 = $t9;
$t10 = __loadI64($l9 + 48);
$l14 = $t10;
$t11 = __loadI32($l9 + 44);
$l11 = $t11;
$t12 = __loadI32($l9 + 40);
__storeI32($l9 + 104, $t12);
__storeI32($l9 + 108, $l11);
__storeI64($l9 + 112, $l14);
__storeI64($l9 + 120, $l10);
$t13 = F1651::run(($l9 + 104) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l13);
$l11 = $t13;
do {
$t14 = __loadI64($l9 + 120);
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F61::run(($l9 + 104) & 0xFFFFFFFF);
} while (false);
F118::run(($l9 + 128) & 0xFFFFFFFF);
$t16 = ((($l3 ^ $l11) & 1) === 0);
if ($t16) { break 7; }
__storeI64($l9 + 152, 0);
__storeI64($l9 + 144, 0);
__storeI64($l9 + 136, 0);
__storeI64($l9 + 128, 0);
break 2;
} while (false);
do {
$t17 = __loadI64($l9 + 152);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
F88::run(($l9 + 128) & 0xFFFFFFFF, 32);
} while (false);
F89::run(($l9 + 128) & 0xFFFFFFFF, $l0);
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F120::run(($l9 + 24) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF);
$t19 = __loadI32($l9 + 24);
$t20 = __loadI64($l9 + 32);
F598::run($l9, $t19, $t20);
$t21 = __loadI64($l9 + 16);
$l10 = $t21;
__storeI64($l9 + 96, $l10);
$t22 = __loadI64($l9 + 8);
__storeI64($l9 + 88, $t22);
$t23 = __loadI64($l9);
__storeI64($l9 + 80, $t23);
F118::run(($l9 + 128) & 0xFFFFFFFF);
$t24 = $l8;
if ($t24) { break 2; }
$t25 = F1651::run(($l9 + 80) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l13);
$l0 = $t25;
do {
$t26 = ($l10 < 1);
if ($t26) { break 1; }
F61::run(($l9 + 80) & 0xFFFFFFFF);
} while (false);
$l12 = $l0 & 1;
break 3;
} while (false);
F38::run(564922859, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(564922859, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 160) & 0xFFFFFFFF;
return $l12;
}
}
