<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F572 {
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
$l3 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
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
$t3 = __loadI328U($l0 + 102);
$l5 = $t3;
$t4 = F582::run($l5);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$t6 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) <= 2);
if ($t6) { break 1; }
$l6 = __add64($l4, -1);
$l5 = ($l4 & 0xFFFFFFFF);
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t7 = __loadI32($l0 + 32);
$l8 = $t7;
$l5 = ((((__mul32($l5, 104)) + $l8) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$t8 = __loadI32($l1 + 264);
$l9 = $t8;
$t9 = __loadI32($l1 + 256);
$l10 = $t9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l6 === -1);
if ($t10) { break 2; }
$t11 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l11 = $t11;
$t12 = ($l11 >= $l9);
if ($t12) { break 3; }
do {
do {
$l12 = ($l10 + (__mul32($l11, 3128))) & 0xFFFFFFFF;
$t13 = __loadI328U($l12 + 3036);
$t14 = (($t13 & 6) === 2);
if ($t14) { break 1; }
$t15 = __loadI328U($l12 + 3087);
$t16 = ($t15 === 0);
if ($t16) { break 2; }
} while (false);
$l5 = ($l5 + 4294967192) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l6 = __add64($l6, -1);
continue 2;
} while (false);
break;
}
do {
$t17 = __loadI328U((($l5 + 102) & 0xFFFFFFFF));
$t18 = ($t17 + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t19 = __loadI328U($l12 + 3083);
$t20 = F419::run($t19);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
F500::run($l3, $l1, $l11);
__storeI328($l3 + 3083, 0);
$t22 = F139::run($l1, $l3);
$l5 = $t22;
do {
$t23 = __loadI64($l0 + 48);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l3 + 3144, 0);
__storeI64($l3 + 3136, $l4);
__storeI32($l3 + 3132, 0);
__storeI32($l3 + 3128, $l8);
F477::run(($l3 + 3128) & 0xFFFFFFFF, $l4, $l4, 3218887857);
$t25 = __loadI32($l3 + 3128);
$l8 = $t25;
$t26 = __loadI64($l3 + 3136);
$l4 = $t26;
$t27 = __loadI64($l3 + 3144);
__storeI64($l0 + 48, $t27);
__storeI64($l0 + 40, $l4);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l8);
} while (false);
__storeI32((((($l8 + (__mul32($l7, 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l5);
} while (false);
$t28 = !__ltu64($l6, $l4);
if ($t28) { break 3; }
$l5 = ($l2 + 1) & 0xFFFFFFFF;
do {
$t29 = __loadI64($l0 + 48);
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l3 + 3144, 0);
__storeI64($l3 + 3136, $l4);
__storeI32($l3 + 3132, 0);
__storeI32($l3 + 3128, $l8);
F477::run(($l3 + 3128) & 0xFFFFFFFF, $l4, $l4, 3218887857);
$t31 = __loadI32($l3 + 3128);
$l8 = $t31;
$t32 = __loadI64($l3 + 3136);
$l6 = $t32;
$t33 = __loadI64($l3 + 3144);
__storeI64($l0 + 48, $t33);
__storeI64($l0 + 40, $l6);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l8);
} while (false);
F572::run(($l8 + (__mul32($l7, 104))) & 0xFFFFFFFF, $l1, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3152) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1609443928, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1609443928, 125);
throw new \RuntimeException('wasm trap: unreachable');
}
}
