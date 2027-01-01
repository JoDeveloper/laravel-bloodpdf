<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1584 {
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
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F1330::run($l0, $l1, $l3);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 2808);
$t3 = __loadF64($l2 + 2824);
$t4 = __loadI328U($l2 + 3102);
$t5 = __loadI328U($l2 + 3103);
$t6 = F1137::run($l0, $l1, $l3, $t2, $t3, $t4, $t5);
$l5 = $t6;
break 2;
} while (false);
$t7 = __loadI64($l3 + 16);
$l6 = $t7;
$t8 = __loadI64($l3 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t8;
$t9 = __loadI32($l3);
$l9 = ($l7) ? $l3 : $t9;
$l5 = 0.0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = !__ltu64($l6, $l8);
if ($t10) { break 3; }
F120::run(($l4 + 48) & 0xFFFFFFFF, $l3, $l6);
do {
do {
$t11 = __loadI32($l4 + 48);
$l7 = $t11;
$t12 = ((($l7 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t12) { break 1; }
$t13 = ($l7 !== 8419);
if ($t13) { break 2; }
} while (false);
$t14 = __loadI64($l4 + 56);
$l6 = $t14;
continue 2;
} while (false);
F1332::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l6);
$t15 = __loadI64($l4 + 32);
$l10 = $t15;
$t16 = __loadI32($l4 + 24);
$l7 = $t16;
do {
do {
do {
$t17 = __loadI3216U($l4 + 40);
$l11 = $t17;
$t18 = ($l11 === 0);
if ($t18) { break 1; }
$t19 = __loadF64($l2 + 2808);
$t20 = __loadF64($l2 + 2824);
$t21 = F124::run($l0, $l7, $l11, $t19, $t20);
$l12 = $t21;
break 2;
} while (false);
do {
do {
$t22 = __ltu64($l10, $l6);
if ($t22) { break 1; }
$t23 = !__ltu64($l8, $l10);
if ($t23) { break 2; }
} while (false);
F48::run(646608537, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l9 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t24 = __loadI328S($l11);
$t25 = (__s32($t24) <= __s32(4294967231));
if ($t25) { break 2; }
do {
$t26 = ($l10 === $l8);
if ($t26) { break 1; }
$t27 = __loadI328S((($l9 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t28 = (__s32($t27) <= __s32(4294967231));
if ($t28) { break 5; }
} while (false);
__storeI64($l4 + 16, -5764607523034234880);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l11);
__storeI64($l4 + 8, __sub64($l10, $l6));
$t29 = __loadF64($l2 + 2808);
$t30 = __loadF64($l2 + 2824);
$t31 = __loadI328U($l2 + 3102);
$t32 = __loadI328U($l2 + 3103);
$t33 = F1137::run($l0, $l7, $l4, $t29, $t30, $t31, $t32);
$l12 = $t33;
} while (false);
$l5 = $l5 + $l12;
$l6 = $l10;
continue 2;
} while (false);
break;
}
F52::run(646608537, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(646608537, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l5;
}
}
