<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F775 {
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
$l3 = ($__bloodpdfEngineG0 - 2992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 > 31);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 40);
$l4 = $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = __loadI3216U($l0 + 100);
$t4 = $t3 & 65535;
if ($t4) { break 1; }
$t5 = __loadI328U($l0 + 102);
$l5 = $t5;
$t6 = F782::run($l5);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) <= 2);
if ($t8) { break 1; }
$t9 = __loadI32($l1 + 264);
$l6 = $t9;
$t10 = __loadI32($l1 + 256);
$l7 = $t10;
$l8 = 0;
$l9 = 0;
$t11 = __loadI32($l0 + 32);
$l10 = $t11;
$l5 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l4 === $l8);
if ($t12) { break 2; }
$t13 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l11 = $t13;
$t14 = ($l11 >= $l6);
if ($t14) { break 3; }
do {
do {
$l12 = ($l7 + (__mul32($l11, 2936))) & 0xFFFFFFFF;
$t15 = __loadI328U($l12 + 2852);
$t16 = (($t15 & 6) === 2);
if ($t16) { break 1; }
$t17 = __loadI328U($l12 + 2901);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
} while (false);
$l8 = __add64($l8, 1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t19 = __loadI328U($l5 + 102);
$t20 = ($t19 + 4294967295) & 0xFFFFFFFF;
if ($t20 === 0) { break 2; } elseif ($t20 === 1) { break 1; } elseif ($t20 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t21 = __loadI328U($l12 + 2896);
$t22 = F387::run($t21);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
F365::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l11);
__storeI328($l3 + 2904, 0);
$t24 = F168::run($l1, ($l3 + 8) & 0xFFFFFFFF);
$l5 = $t24;
do {
$t25 = __loadI64($l0 + 48);
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
__storeI64($l3 + 2968, 0);
__storeI64($l3 + 2984, 0);
__storeI64($l3 + 2976, $l4);
__storeI32($l3 + 2968, $l10);
F353::run(($l3 + 2968) & 0xFFFFFFFF, $l4, $l4, 3475218139);
$t27 = __loadI32($l3 + 2968);
$l10 = $t27;
__storeI32($l0 + 32, $l10);
$t28 = __loadI64($l3 + 2976);
$l4 = $t28;
__storeI64($l0 + 40, $l4);
$t29 = __loadI64($l3 + 2984);
__storeI64($l0 + 48, $t29);
} while (false);
__storeI32((($l10 + (__mul32($l9, 104))) & 0xFFFFFFFF) + 84, $l5);
} while (false);
$t30 = !__ltu64($l8, $l4);
if ($t30) { break 3; }
$l5 = ($l2 + 1) & 0xFFFFFFFF;
do {
$t31 = __loadI64($l0 + 48);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l3 + 2944, 0);
__storeI64($l3 + 2960, 0);
__storeI64($l3 + 2952, $l4);
__storeI32($l3 + 2944, $l10);
F353::run(($l3 + 2944) & 0xFFFFFFFF, $l4, $l4, 3475218139);
$t33 = __loadI32($l3 + 2944);
$l10 = $t33;
__storeI32($l0 + 32, $l10);
$t34 = __loadI64($l3 + 2952);
__storeI64($l0 + 40, $t34);
$t35 = __loadI64($l3 + 2960);
__storeI64($l0 + 48, $t35);
} while (false);
F775::run(($l10 + (__mul32($l9, 104))) & 0xFFFFFFFF, $l1, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 2992) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1737609069, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1737609069, 120);
throw new \RuntimeException('wasm trap: unreachable');
}
}
