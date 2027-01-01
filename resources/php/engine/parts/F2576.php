<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2576 {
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
$l9 = ($l1 & 0xFFFFFFFF);
$l10 = ($l9 + 56) & 0xFFFFFFFF;
$l11 = ($l9 + 48) & 0xFFFFFFFF;
$l12 = ($l9 + 40) & 0xFFFFFFFF;
$l13 = ($l9 + 32) & 0xFFFFFFFF;
$l14 = ($l9 + 24) & 0xFFFFFFFF;
$l15 = ($l9 + 16) & 0xFFFFFFFF;
$l16 = ($l9 + 8) & 0xFFFFFFFF;
$l17 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI64($l9);
$l5 = $t0;
$t1 = ((__shru64($l5, 16)) !== $l2);
if ($t1) { break 4; }
$l18 = $l5 & 65535;
$t2 = ($l18 === 0);
if ($t2) { break 4; }
$t3 = __loadI64($l10);
$l4 = $t3;
__storeI64($l6 + 48, $l4);
$t4 = __loadI64($l11);
__storeI64($l6 + 40, $t4);
$t5 = __loadI64($l12);
$l19 = $t5;
__storeI64($l6 + 32, $l19);
$t6 = __loadI64($l13);
__storeI64($l6 + 24, $t6);
$t7 = __loadI64($l14);
__storeI64($l6 + 16, $t7);
$t8 = __loadI64($l15);
__storeI64($l6 + 8, $t8);
$t9 = __loadI64($l16);
$l20 = $t9;
__storeI64($l6, $l20);
do {
do {
do {
do {
do {
$t10 = ($l3 !== 1);
if ($t10) { break 1; }
$t11 = ($l4 === 4777280506599853908);
if ($t11) { break 3; }
$t12 = ($l4 !== 4777280506600573010);
if ($t12) { break 2; }
$l21 = 1;
break 5;
} while (false);
$t13 = ($l4 === 4777280506599853908);
if ($t13) { break 3; }
$t14 = ($l4 === 4777280506600573010);
if ($t14) { break 3; }
} while (false);
$l21 = 0;
break 3;
} while (false);
$t15 = __loadI64(0 + 1298488);
$l22 = $t15;
$l21 = ((int)(($l22 !== 0))) & ((int)(($l19 === $l22)));
break 2;
} while (false);
$t16 = __loadI64(0 + 1298488);
$l22 = $t16;
$l21 = ((int)(($l22 !== 0))) & ((int)(($l19 === $l22)));
} while (false);
do {
$t17 = ($l18 === $l3);
if ($t17) { break 1; }
$t18 = __loadI64($l9);
$t19 = ((__shru64($t18, 16)) !== $l2);
if ($t19) { break 5; }
$t20 = F2577::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l21);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 5; }
$l17 = (((int)(($l3 === 1))) & ((int)((($l5 & 65534) === 2))));
break 5;
} while (false);
$t22 = __loadI64($l9);
$t23 = ((__shru64($t22, 16)) !== $l2);
if ($t23) { break 4; }
$t24 = F2577::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l21);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 4; }
$t26 = __loadI64($l9);
$l5 = $t26;
__storeI64($l9, (($l5 === $l8)) ? $l7 : $l5);
do {
do {
$t27 = ($l5 !== $l8);
if ($t27) { break 1; }
$t28 = ($l4 !== 4777280506600573010);
if ($t28) { break 4; }
$l5 = __add64($l1, 40);
$t29 = __ltu64($l5, $l1);
if ($t29) { break 2; }
$t30 = __loadI64((($l5 & 0xFFFFFFFF)));
$l5 = $t30;
do {
$t31 = ($l3 === 1);
if ($t31) { break 1; }
$t32 = __loadI64(0 + 1298488);
$l3 = $t32;
$t33 = ($l3 === 0);
if ($t33) { break 6; }
$t34 = ($l5 !== $l3);
if ($t34) { break 6; }
break 5;
} while (false);
$t35 = ($l5 === 0);
if ($t35) { break 4; }
break 5;
} while (false);
$t36 = ($l3 === 1);
if ($t36) { continue 2; }
break 5;
} while (false);
break;
}
F45::run(2108502254, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = F2571::run($l20, $l2);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 1; }
$l17 = $l20;
break 2;
} while (false);
__storeI64($l9, $l8);
} while (false);
__storeI64($l0, $l17);
__storeI64($l0 + 8, -1);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
