<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1835 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = __add64($l2, $l4);
$l8 = (int)(__ltu64($l7, $l2));
do {
do {
do {
do {
do {
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$t1 = $l8;
if ($t1) { break 2; }
break 4;
} while (false);
$t2 = $l8;
if ($t2) { break 2; }
$l9 = 65536;
$t3 = !__ltu64((__divu64(65536, $l1)), $l7);
if ($t3) { break 3; }
break 4;
} while (false);
F45::run(1786421239, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run(($l6 + 48) & 0xFFFFFFFF, $l7, 0, $l1, 0);
do {
$t4 = __loadI64($l6 + 56);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
F45::run(1786421239, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI64($l6 + 48);
$l9 = $t6;
$l9 = (__ltu64($l9, 65536)) ? $l9 : 65536;
} while (false);
do {
$t7 = __loadI64($l0 + 8);
$l10 = $t7;
$t8 = !__ltu64($l10, $l9);
if ($t8) { break 1; }
do {
$t9 = __loadI64($l0 + 16);
$l7 = $t9;
$t10 = !__ltu64($l7, $l9);
if ($t10) { break 1; }
$t11 = __loadI6432U($l0);
$l11 = $l7 << (1 & 63);
F78::run(($l6 + 24) & 0xFFFFFFFF, $t11, $l10, $l7, 1, (__ltu64($l11, $l9)) ? $l9 : $l11, 0, 1164100693);
$t12 = __loadI64($l6 + 24);
$l7 = $t12;
$t13 = __loadI64($l6 + 40);
__storeI64($l0 + 16, $t13);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l7);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = !__ltu64($l10, $l9);
if ($t14) { break 2; }
F908::run($l0, 0);
$t15 = __loadI64($l0 + 8);
$l10 = $t15;
continue 1;
}
} while (false);
$t16 = __loadI32($l0);
$l12 = $t16;
$l13 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l13 === $l4);
if ($t17) { break 2; }
$l9 = 0;
$l7 = __add64($l2, $l13);
F20::run($l6, $l7, 0, $l1, 0);
$l13 = __add64($l13, 1);
$l0 = (int)(__ltu64($l7, $l2));
$t18 = __loadI64($l6 + 8);
$l8 = (int)(($t18 !== 0));
$t19 = __loadI64($l6);
$l11 = $t19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l5 === $l9);
if ($t20) { continue 2; }
$t21 = $l0;
if ($t21) { break 4; }
$t22 = $l8;
if ($t22) { break 5; }
$l7 = __add64($l3, $l9);
$t23 = __ltu64($l7, $l3);
if ($t23) { break 6; }
$l7 = __add64($l11, $l7);
$t24 = __ltu64($l7, $l11);
if ($t24) { break 7; }
do {
$t25 = !__ltu64($l7, $l10);
if ($t25) { break 1; }
__storeI328((($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l9 = __add64($l9, 1);
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1786421239, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
