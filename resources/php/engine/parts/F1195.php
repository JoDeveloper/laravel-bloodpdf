<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1195 {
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
$l14 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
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
F38::run(1786421239, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1786421239, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F19::run(($l6 + 64) & 0xFFFFFFFF, $l7, 0, $l1, 0);
do {
$t4 = __loadI64($l6 + 72);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
F38::run(1786421239, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI64($l6 + 64);
$l9 = $t6;
$l9 = (__ltu64($l9, 65536)) ? $l9 : 65536;
} while (false);
do {
$t7 = __loadI64($l0 + 8);
$l10 = $t7;
$t8 = !__ltu64($l10, $l9);
if ($t8) { break 1; }
$t9 = __loadI32($l0);
$l8 = $t9;
do {
$t10 = __loadI64($l0 + 8);
$l7 = $t10;
$l11 = (__ltu64($l7, $l9)) ? $l9 : $l7;
$t11 = __loadI64($l0 + 16);
$l12 = $t11;
$t12 = !__ltu64($l12, $l11);
if ($t12) { break 1; }
$l13 = $l12 << (1 & 63);
F138::run(($l6 + 40) & 0xFFFFFFFF, $l8, $l7, $l12, 1, (($l12 < 1)) ? $l11 : ((__ltu64($l13, $l11)) ? $l11 : $l13), 0, 230584915);
$t13 = __loadI32($l6 + 40);
$l8 = $t13;
$t14 = __loadI64($l6 + 56);
__storeI64($l0 + 16, $t14);
__storeI64($l0 + 8, $l7);
__storeI32($l0, $l8);
} while (false);
do {
do {
do {
$t15 = ($l8 === 0);
if ($t15) { break 1; }
$t16 = __ltu64($l10, $l7);
if ($t16) { break 2; }
} while (false);
$t17 = __loadI64($l0 + 8);
$l10 = $t17;
break 2;
} while (false);
__storeI64($l0 + 8, $l10);
} while (false);
$l9 = (__ltu64($l10, $l9)) ? $l9 : $l10;
$l8 = ($l10 & 0xFFFFFFFF);
$t18 = __loadI64($l0 + 16);
$l7 = $t18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = ($l9 !== $l10);
if ($t19) { break 1; }
$l10 = $l9;
break 3;
} while (false);
$t20 = __loadI32($l0);
$l14 = $t20;
do {
$t21 = __ltu64($l10, $l7);
if ($t21) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l14, $l10, $l7, 1, 3572842479);
$t22 = __loadI32($l6 + 24);
$l14 = $t22;
$t23 = __loadI64($l6 + 32);
$l7 = $t23;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l14);
} while (false);
$l10 = __add64($l10, 1);
__storeI64($l0 + 8, $l10);
__storeI328((($l14 + $l8) & 0xFFFFFFFF), 0);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t24 = __loadI32($l0);
$l14 = $t24;
$l12 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l12 === $l4);
if ($t25) { break 2; }
$l9 = 0;
$l7 = __add64($l2, $l12);
F19::run($l6, $l7, 0, $l1, 0);
$l12 = __add64($l12, 1);
$l8 = (int)(__ltu64($l7, $l2));
$t26 = __loadI64($l6 + 8);
$l0 = (int)(($t26 !== 0));
$t27 = __loadI64($l6);
$l11 = $t27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l5 === $l9);
if ($t28) { continue 2; }
$t29 = $l8;
if ($t29) { break 4; }
$t30 = $l0;
if ($t30) { break 5; }
$l7 = __add64($l3, $l9);
$t31 = __ltu64($l7, $l3);
if ($t31) { break 6; }
$l7 = __add64($l11, $l7);
$t32 = __ltu64($l7, $l11);
if ($t32) { break 7; }
do {
$t33 = !__ltu64($l7, $l10);
if ($t33) { break 1; }
__storeI328((($l14 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l9 = __add64($l9, 1);
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1786421239, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1786421239, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1786421239, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1786421239, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
