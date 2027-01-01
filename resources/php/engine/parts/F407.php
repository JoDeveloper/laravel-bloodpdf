<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F407 {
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
$l3 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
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
$t6 = F583::run($l5);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) <= 2);
if ($t8) { break 1; }
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = __loadI32($l0 + 32);
$l7 = $t9;
$l8 = $l4;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (__ltu64($l9, $l8)) ? $l8 : $l9;
$l5 = ($l9 & 0xFFFFFFFF);
$l2 = ($l7 + (__mul32($l5, 104))) & 0xFFFFFFFF;
$t10 = __loadI32($l1 + 264);
$l11 = $t10;
$t11 = __loadI32($l1 + 256);
$l12 = $t11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l9;
$t12 = ($l4 === $l13);
if ($t12) { break 3; }
$t13 = ($l10 === $l13);
if ($t13) { break 4; }
$l14 = ($l2 + 84) & 0xFFFFFFFF;
$t14 = __loadI32($l14);
$l15 = $t14;
$t15 = ($l15 >= $l11);
if ($t15) { break 5; }
$l9 = __add64($l13, 1);
do {
do {
$l15 = ($l12 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t16 = __loadI328U($l15 + 3036);
$t17 = (($t16 & 6) === 2);
if ($t17) { break 1; }
$t18 = __loadI328U($l15 + 3087);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
} while (false);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t20 = __loadI328U((($l2 + 102) & 0xFFFFFFFF));
$t21 = ($t20 + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { break 3; } elseif ($t21 === 1) { break 1; } elseif ($t21 === 2) { break 3; } else { break 1; }
} while (false);
$t22 = F1898::run($l2, $l1, 0);
$l2 = $t22;
do {
$t23 = __loadI328U($l15 + 3082);
$t24 = F419::run($t23);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
$t26 = __loadI32($l14);
F500::run($l3, $l1, $t26);
__storeI328($l3 + 3082, 0);
$t27 = F139::run($l1, $l3);
$l15 = $t27;
do {
$t28 = __loadI64($l0 + 48);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l3 + 3144, 0);
__storeI64($l3 + 3136, $l8);
__storeI32($l3 + 3132, 0);
__storeI32($l3 + 3128, $l7);
F477::run(($l3 + 3128) & 0xFFFFFFFF, $l8, $l8, 3475218139);
$t30 = __loadI32($l3 + 3128);
$l7 = $t30;
$t31 = __loadI64($l3 + 3136);
$l8 = $t31;
$t32 = __loadI64($l3 + 3144);
__storeI64($l0 + 48, $t32);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l7);
} while (false);
__storeI32((((($l7 + (__mul32($l5, 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l15);
} while (false);
$t33 = !__ltu64($l13, $l8);
if ($t33) { break 5; }
do {
$t34 = __loadI64($l0 + 48);
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l3 + 3144, 0);
__storeI64($l3 + 3136, $l8);
__storeI32($l3 + 3132, 0);
__storeI32($l3 + 3128, $l7);
F477::run(($l3 + 3128) & 0xFFFFFFFF, $l8, $l8, 3475218139);
$t36 = __loadI32($l3 + 3128);
$l7 = $t36;
$t37 = __loadI64($l3 + 3136);
$l8 = $t37;
$t38 = __loadI64($l3 + 3144);
__storeI64($l0 + 48, $t38);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l7);
} while (false);
F407::run(($l7 + (__mul32($l5, 104))) & 0xFFFFFFFF, $l1, $l6);
$t39 = $l2 & 1;
if ($t39) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3152) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1737609069, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1737609069, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1737609069, 129);
throw new \RuntimeException('wasm trap: unreachable');
}
}
