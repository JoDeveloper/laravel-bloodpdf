<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1709 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F1219::run($l0, $l1, $l3);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 2632);
$t3 = __loadF64($l2 + 2648);
$t4 = __loadI328U($l2 + 2916);
$t5 = F160::run($l0, $l1, $l3, $t2, $t3, $t4);
$l5 = $t5;
break 2;
} while (false);
$t6 = __loadI64($l3 + 16);
$l6 = $t6;
$t7 = __loadI64($l3 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t7;
$t8 = __loadI32($l3);
$l9 = ($l7) ? $l3 : $t8;
$l5 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l6;
$t9 = !__ltu64($l10, $l8);
if ($t9) { break 2; }
F238::run(($l4 + 24) & 0xFFFFFFFF, $l3, $l10);
$t10 = __loadI64($l4 + 32);
$l6 = $t10;
$t11 = __loadI32($l4 + 24);
$l7 = $t11;
$t12 = ((($l7 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t12) { continue 1; }
$t13 = ($l7 === 8419);
if ($t13) { continue 1; }
F1722::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l10);
$t14 = __loadI64($l4 + 32);
$l6 = $t14;
$t15 = __loadI32($l4 + 24);
$l7 = $t15;
do {
do {
$t16 = __loadI3216U($l4 + 40);
$l11 = $t16;
$t17 = ($l11 === 0);
if ($t17) { break 1; }
$t18 = __loadF64($l2 + 2632);
$t19 = __loadF64($l2 + 2648);
$t20 = F241::run($l0, $l7, $l11, $t18, $t19);
$l12 = $t20;
break 2;
} while (false);
do {
do {
$t21 = __ltu64($l6, $l10);
if ($t21) { break 1; }
$t22 = !__ltu64($l8, $l6);
if ($t22) { break 2; }
} while (false);
F41::run(646608537, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l11 = ($l9 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t23 = __loadI328S($l11);
$t24 = (__s32($t23) <= __s32(4294967231));
if ($t24) { break 1; }
do {
$t25 = ($l6 === $l8);
if ($t25) { break 1; }
$t26 = __loadI328S((($l9 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t27 = (__s32($t26) <= __s32(4294967231));
if ($t27) { break 3; }
} while (false);
__storeI64($l4 + 16, -5764607523034234880);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l11);
__storeI64($l4 + 8, __sub64($l6, $l10));
$t28 = __loadF64($l2 + 2632);
$t29 = __loadF64($l2 + 2648);
$t30 = __loadI328U($l2 + 2916);
$t31 = F160::run($l0, $l7, $l4, $t28, $t29, $t30);
$l12 = $t31;
break 3;
} while (false);
F46::run(646608537, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(646608537, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l5 + $l12;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l5;
}
}
