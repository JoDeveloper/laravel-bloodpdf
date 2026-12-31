<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F814 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 2992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
do {
do {
do {
$t0 = __loadI64($l1 + 40);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 3728);
$l5 = $t2;
$t3 = __loadI32($l0 + 3720);
$l6 = $t3;
$l7 = 0;
$l8 = $l2 & 1;
$t4 = __loadI32($l1 + 32);
$l9 = $t4;
$t5 = __loadI64($l9 + 40);
$l10 = $t5;
$l11 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === 0);
if ($t6) { break 2; }
$l12 = $l7;
do {
$t7 = $l8;
if ($t7) { break 1; }
$l12 = __add64($l11, -1);
$t8 = __ltu64($l11, $l12);
if ($t8) { break 4; }
} while (false);
$t9 = !__ltu64($l12, $l10);
if ($t9) { break 4; }
$t10 = __loadI32($l9 + 32);
$l13 = ($l12 & 0xFFFFFFFF);
$t11 = __loadI32((($t10 + (__mul32($l13, 104))) & 0xFFFFFFFF) + 84);
$l14 = $t11;
$t12 = ($l14 >= $l5);
if ($t12) { break 5; }
$l7 = __add64($l7, 1);
$l11 = __add64($l11, -1);
$l15 = ($l6 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t13 = __loadI328U($l15 + 2852);
$t14 = (($t13 & 6) === 2);
if ($t14) { continue 1; }
break;
}
$t15 = __loadI328U((($l15 + (($l2 & 1) ? 2896 : 2897)) & 0xFFFFFFFF));
$l8 = $t15;
$t16 = ($l8 > 4);
if ($t16) { break 1; }
$t17 = ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 26) === 0);
if ($t17) { break 1; }
$l5 = ($l0 + 3464) & 0xFFFFFFFF;
F365::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l14);
__storeI328((((($l3 + 8) & 0xFFFFFFFF) + (($l2 & 1) ? 2896 : 2897)) & 0xFFFFFFFF), 0);
$t18 = F168::run($l5, ($l3 + 8) & 0xFFFFFFFF);
$l5 = $t18;
do {
$t19 = __loadI64($l1 + 48);
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l3 + 2968, 0);
__storeI64($l3 + 2984, 0);
__storeI64($l3 + 2976, 1);
__storeI32($l3 + 2968, $l9);
F353::run(($l3 + 2968) & 0xFFFFFFFF, 1, 1, 588137837);
$t21 = __loadI32($l3 + 2968);
$l9 = $t21;
__storeI32($l1 + 32, $l9);
$t22 = __loadI64($l3 + 2976);
__storeI64($l1 + 40, $t22);
$t23 = __loadI64($l3 + 2984);
__storeI64($l1 + 48, $t23);
} while (false);
$t24 = __loadI64($l9 + 40);
$l11 = $t24;
$t25 = !__ltu64($l12, $l11);
if ($t25) { break 5; }
$t26 = __loadI32($l9 + 32);
$l14 = $t26;
do {
$t27 = __loadI64($l9 + 48);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l3 + 2944, 0);
__storeI64($l3 + 2960, 0);
__storeI64($l3 + 2952, $l11);
__storeI32($l3 + 2944, $l14);
F353::run(($l3 + 2944) & 0xFFFFFFFF, $l11, $l11, 588137837);
$t29 = __loadI32($l3 + 2944);
$l14 = $t29;
__storeI32($l9 + 32, $l14);
$t30 = __loadI64($l3 + 2952);
__storeI64($l9 + 40, $t30);
$t31 = __loadI64($l3 + 2960);
__storeI64($l9 + 48, $t31);
} while (false);
__storeI32((($l14 + (__mul32($l13, 104))) & 0xFFFFFFFF) + 84, $l5);
$l4 = $l8;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 2992) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F38::run(294068918, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(294068918, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(294068918, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(294068918, 104);
throw new \RuntimeException('wasm trap: unreachable');
}
}
