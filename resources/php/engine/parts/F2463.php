<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2463 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, 0);
__storeI64($l5 + 40, 0);
$t0 = F1848::run($l1, 0);
$l6 = $t0;
$t1 = __loadI64($l1 + 16);
$l7 = $t1;
$t2 = __loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l7, 56)) & 31) : $t2;
$t3 = __loadI32($l1);
$l10 = ($l8) ? $l1 : $t3;
$l11 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t4 = !__ltu64($l6, $l9);
if ($t4) { break 1; }
$l12 = ($l6 & 0xFFFFFFFF);
$l8 = ($l10 + $l12) & 0xFFFFFFFF;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l9 !== $l7);
if ($t5) { break 1; }
$l7 = $l9;
break 4;
} while (false);
$t6 = __loadI328U($l8);
$l13 = $t6;
$t7 = ((int)(($l13 < 33))) & (((__shru64(4294981120, $l13)) & 0xFFFFFFFF));
if ($t7) { break 3; }
$t8 = ($l13 === 44);
if ($t8) { break 3; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
do {
do {
$t9 = (($l11 & 1) === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l5 + 56);
$l7 = $t10;
$t11 = __loadI64($l5 + 48);
$l9 = $t11;
$t12 = __loadI32($l5 + 44);
$l8 = $t12;
$t13 = __loadI32($l5 + 40);
$l13 = $t13;
break 2;
} while (false);
$l9 = 0;
do {
do {
$t14 = __loadI64($l5 + 56);
$t15 = (((int)(($t14 === 0))) === 0);
if ($t15) { break 1; }
$l13 = 0;
$l8 = 0;
break 2;
} while (false);
$t16 = __loadI6432U($l5 + 40);
F85::run($t16);
$l8 = 0;
$l13 = 0;
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l8);
__storeI32($l0 + 8, $l13);
__storeI328($l0, 1);
break 3;
} while (false);
do {
do {
$t17 = __ltu64($l7, $l6);
if ($t17) { break 1; }
$t18 = !__ltu64($l9, $l7);
if ($t18) { break 2; }
} while (false);
F48::run(1340468264, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l10 + $l12) & 0xFFFFFFFF;
$t19 = __loadI328S($l8);
$t20 = (__s32($t19) <= __s32(4294967231));
if ($t20) { break 3; }
do {
$t21 = ($l7 === $l9);
if ($t21) { break 1; }
$t22 = __loadI328S((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t23 = (__s32($t22) <= __s32(4294967231));
if ($t23) { break 5; }
} while (false);
__storeI64($l5 + 32, -5764607523034234880);
__storeI32($l5 + 20, 0);
__storeI32($l5 + 16, $l8);
__storeI64($l5 + 24, __sub64($l7, $l6));
F1949::run($l5, ($l5 + 16) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
$t24 = __loadI64($l5);
$t25 = ($t24 !== 1);
if ($t25) { break 1; }
do {
$t26 = __loadI64($l5 + 8);
$l6 = $t26;
$l14 = \unpack('e', \pack('q', $l6))[1];
$t27 = (((int)(($l14 < (0.0)))) === 0);
if ($t27) { break 1; }
do {
$t28 = __loadI64($l5 + 56);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = __loadI6432U($l5 + 40);
F85::run($t30);
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
$t31 = F74::run(($l5 + 40) & 0xFFFFFFFF, 8, 2680936529);
__storeI64($t31, $l6);
$l11 = ((int)(($l14 > (0.0)))) | $l11;
$t32 = F1848::run($l1, $l7);
$l6 = $t32;
continue 2;
} while (false);
break;
}
do {
$t33 = __loadI64($l5 + 56);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = __loadI6432U($l5 + 40);
F85::run($t35);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
return;
} while (false);
F52::run(1340468264, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1340468264, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
