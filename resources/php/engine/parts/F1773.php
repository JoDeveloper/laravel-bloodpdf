<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1773 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = __add64($l1, 1);
$l7 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l8 = $l3 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, -1);
$t0 = (((int)(($l6 === 0))) === 0);
if ($t0) { break 1; }
$l8 = 2;
break 3;
} while (false);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$t1 = F674::run($l7, $l2);
$t2 = (($t1 & 1) === 0);
if ($t2) { continue 1; }
break;
}
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 0);
__storeI64($l5 + 136, 0);
__storeI64($l5 + 128, 0);
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = (int)(($l9 === 0));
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
F120::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
$t6 = __loadI32($l5 + 64);
$t7 = __loadI64($l5 + 72);
F598::run(($l5 + 40) & 0xFFFFFFFF, $t6, $t7);
$t8 = $l4;
if ($t8) { break 5; }
$t9 = __loadI64($l5 + 56);
$l6 = $t9;
$t10 = __loadI64($l5 + 48);
$l10 = $t10;
$t11 = __loadI32($l5 + 44);
$l7 = $t11;
$t12 = __loadI32($l5 + 40);
__storeI32($l5 + 104, $t12);
__storeI32($l5 + 108, $l7);
__storeI64($l5 + 112, $l10);
__storeI64($l5 + 120, $l6);
$t13 = F1772::run(($l5 + 104) & 0xFFFFFFFF, $l9);
$l7 = $t13;
do {
$t14 = __loadI64($l5 + 120);
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F61::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
F118::run(($l5 + 128) & 0xFFFFFFFF);
$t16 = ((($l3 ^ $l7) & 1) === 0);
if ($t16) { break 7; }
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 0);
__storeI64($l5 + 136, 0);
__storeI64($l5 + 128, 0);
break 2;
} while (false);
do {
$t17 = __loadI64($l5 + 152);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
F88::run(($l5 + 128) & 0xFFFFFFFF, 32);
} while (false);
F89::run(($l5 + 128) & 0xFFFFFFFF, $l0);
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F120::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
$t19 = __loadI32($l5 + 24);
$t20 = __loadI64($l5 + 32);
F598::run($l5, $t19, $t20);
$t21 = __loadI64($l5 + 16);
$l6 = $t21;
__storeI64($l5 + 96, $l6);
$t22 = __loadI64($l5 + 8);
__storeI64($l5 + 88, $t22);
$t23 = __loadI64($l5);
__storeI64($l5 + 80, $t23);
F118::run(($l5 + 128) & 0xFFFFFFFF);
$t24 = $l4;
if ($t24) { break 2; }
$t25 = F1772::run(($l5 + 80) & 0xFFFFFFFF, $l9);
$l0 = $t25;
do {
$t26 = ($l6 < 1);
if ($t26) { break 1; }
F61::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
$l8 = $l0 & 1;
break 3;
} while (false);
F38::run(334659175, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(334659175, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
return $l8;
}
}
