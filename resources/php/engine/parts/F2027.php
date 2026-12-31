<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2027 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 88, $l5);
__storeI64($l6 + 80, $l4);
__storeI64($l6 + 72, 8);
__storeI64($l6 + 64, 312);
__storeI64($l6 + 56, 32);
$l5 = $l2 << (16 & 63);
$l7 = $l5 | 3;
$l8 = $l5 | $l3;
$l9 = 437312;
$l10 = ($l1 & 0xFFFFFFFF);
$l11 = ($l10 + 56) & 0xFFFFFFFF;
$l12 = ($l10 + 48) & 0xFFFFFFFF;
$l13 = ($l10 + 40) & 0xFFFFFFFF;
$l14 = ($l10 + 32) & 0xFFFFFFFF;
$l15 = ($l10 + 24) & 0xFFFFFFFF;
$l16 = ($l10 + 16) & 0xFFFFFFFF;
$l17 = ($l10 + 8) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = 0;
$t0 = __loadI64($l10);
$l4 = $t0;
$t1 = ((__shru64($l4, 16)) !== $l2);
if ($t1) { break 3; }
$l19 = $l4 & 65535;
$t2 = ($l19 === 0);
if ($t2) { break 3; }
$t3 = __loadI64($l11);
$l5 = $t3;
__storeI64($l6 + 48, $l5);
$t4 = __loadI64($l12);
__storeI64($l6 + 40, $t4);
$t5 = __loadI64($l13);
$l20 = $t5;
__storeI64($l6 + 32, $l20);
$t6 = __loadI64($l14);
__storeI64($l6 + 24, $t6);
$t7 = __loadI64($l15);
__storeI64($l6 + 16, $t7);
$t8 = __loadI64($l16);
__storeI64($l6 + 8, $t8);
$t9 = __loadI64($l17);
$l21 = $t9;
__storeI64($l6, $l21);
do {
do {
$t10 = ($l3 !== 1);
if ($t10) { break 1; }
$l22 = 1;
$t11 = ($l5 === 4777280506600573010);
if ($t11) { break 2; }
$l22 = ((int)(($l5 === 4777280506599853908))) & ((int)(($l20 === $l9)));
break 2;
} while (false);
$l22 = (((int)(($l5 === 4777280506600573010))) | ((int)(($l5 === 4777280506599853908)))) & ((int)(($l20 === $l9)));
} while (false);
do {
$t12 = ($l19 === $l3);
if ($t12) { break 1; }
$t13 = __loadI64($l10);
$t14 = ((__shru64($t13, 16)) !== $l2);
if ($t14) { break 4; }
$t15 = F2028::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l22);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 4; }
$l18 = (((int)(($l3 === 1))) & ((int)((($l4 & 65534) === 2))));
break 4;
} while (false);
$t17 = __loadI64($l10);
$t18 = ((__shru64($t17, 16)) !== $l2);
if ($t18) { break 3; }
$t19 = F2028::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l22);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 3; }
$t21 = __loadI64($l10);
$l4 = $t21;
__storeI64($l10, (($l4 === $l8)) ? $l7 : $l4);
do {
do {
$t22 = ($l4 !== $l8);
if ($t22) { break 1; }
$t23 = ($l5 !== 4777280506600573010);
if ($t23) { break 2; }
$l5 = __add64($l1, 40);
$t24 = __ltu64($l5, $l1);
if ($t24) { break 4; }
$t25 = __loadI64((($l5 & 0xFFFFFFFF)));
$t26 = ($t25 === ((($l3 === 1)) ? 0 : $l9));
if ($t26) { break 2; }
__storeI64($l10, $l8);
$l18 = 0;
break 5;
} while (false);
$t27 = ($l3 === 1);
if ($t27) { continue 2; }
break 4;
} while (false);
break;
}
do {
$t28 = F2025::run($l21, $l2);
$t29 = $t28 & 1;
if ($t29) { break 1; }
__storeI64($l10, $l8);
break 3;
} while (false);
$l18 = $l21;
break 2;
} while (false);
F38::run(2108502254, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0, $l18);
__storeI64($l0 + 8, -1);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
