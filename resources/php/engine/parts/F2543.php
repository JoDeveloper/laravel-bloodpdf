<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2543 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
do {
$t0 = __loadI64($l0 + 448);
$l2 = $t0;
$t1 = !__ltu64(1, $l2);
if ($t1) { break 1; }
$l2 = __add64($l2, -1);
__storeI64($l0 + 448, $l2);
$t2 = __loadI64($l0 + 280);
$t3 = __loadI32($l0 + 440);
$t4 = __loadI32((($t3 + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t4;
$t5 = !__ltu64($l3, $t2);
if ($t5) { break 2; }
do {
do {
do {
$t6 = __loadI32($l0 + 272);
$l3 = ($t6 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t7 = __loadI328U($l3 + 27);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 544);
$l4 = $t9;
$t10 = $l4;
if ($t10) { break 2; }
} while (false);
do {
$t11 = __loadI3216U($l3 + 24);
$l3 = $t11;
$t12 = __loadI3216U($l0 + 580);
$t13 = ($l3 !== $t12);
if ($t13) { break 1; }
$t14 = __loadI32($l0 + 552);
$l4 = $t14;
$t15 = $l4;
if ($t15) { break 3; }
} while (false);
$t16 = __loadI3216U($l0 + 582);
$t17 = ($l3 !== $t16);
if ($t17) { break 3; }
$t18 = __loadI32($l0 + 556);
$l3 = $t18;
$t19 = ($l3 === 0);
if ($t19) { break 3; }
__storeI32($l0 + 556, ($l3 + 4294967295) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI32($l0 + 544, ($l4 + 4294967295) & 0xFFFFFFFF);
$t20 = __loadI64($l0 + 400);
$t21 = __loadI3216U((($l3 + 24) & 0xFFFFFFFF));
$l3 = $t21;
$t22 = !__ltu64($l3, $t20);
if ($t22) { break 4; }
$t23 = __loadI32($l0 + 548);
$l4 = $t23;
$t24 = ($l4 === 0);
if ($t24) { break 2; }
__storeI64($l1 + 24, -5764607523034234880);
__storeI32($l1 + 12, 0);
$t25 = __loadI32($l0 + 392);
$l3 = ($t25 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t26 = __loadI32($l3);
$t27 = __loadI64($l3 + 16);
$l2 = $t27;
$l5 = (int)(($l2 < -6917529027641081856));
__storeI32($l1 + 8, ($l5) ? $l3 : $t26);
$t28 = __loadI64($l3 + 8);
__storeI64($l1 + 16, ($l5) ? ((__shru64($l2, 56)) & 31) : $t28);
$t29 = F302::run(($l1 + 8) & 0xFFFFFFFF, 1248360);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 2; }
__storeI32($l0 + 548, ($l4 + 4294967295) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI32($l0 + 552, ($l4 + 4294967295) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1922018177, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922018177, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
