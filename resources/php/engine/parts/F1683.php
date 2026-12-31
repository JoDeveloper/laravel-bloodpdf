<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1683 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 1;
do {
do {
$t0 = F1681::run($l0, $l1);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 160, 8);
__storeI32($l2 + 156, 0);
__storeI32($l2 + 152, 272107);
$t2 = F1385::run($l0, $l1, ($l2 + 152) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 1; }
__storeI64($l2 + 144, 0);
__storeI64($l2 + 136, 6);
__storeI32($l2 + 132, 0);
__storeI32($l2 + 128, 267153);
do {
do {
do {
do {
do {
do {
$t4 = F1682::run($l0, $l1, ($l2 + 128) & 0xFFFFFFFF);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$l4 = $l1;
$t6 = __loadI64($l0 + 152);
$l5 = $t6;
break 2;
} while (false);
$t7 = __loadI64($l0 + 152);
$l5 = $t7;
$l4 = $l1;
$t8 = !__ltu64($l4, $l5);
if ($t8) { break 2; }
$t9 = __loadI32($l0 + 144);
$t10 = __loadI32((($t9 + (__mul32($l1, 28))) & 0xFFFFFFFF));
$l6 = $t10;
$t11 = ($l6 === 4294967295);
if ($t11) { break 1; }
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 8);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 266794);
$l3 = 1;
$t12 = F1682::run($l0, $l6, ($l2 + 104) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, 8);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, 272107);
$t14 = F1385::run($l0, $l6, ($l2 + 80) & 0xFFFFFFFF);
$t15 = $t14 & 1;
if ($t15) { break 6; }
} while (false);
$t16 = !__ltu64($l4, $l5);
if ($t16) { break 2; }
$t17 = __loadI32($l0 + 144);
$l7 = $t17;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l1;
$t18 = __loadI32((($l7 + (__mul32($l8, 28))) & 0xFFFFFFFF));
$l1 = $t18;
$t19 = ($l1 === 4294967295);
if ($t19) { break 6; }
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 8);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 264914);
do {
$t20 = F1682::run($l0, $l1, ($l2 + 56) & 0xFFFFFFFF);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 8);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 272107);
$t22 = F1385::run($l0, $l1, ($l2 + 32) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
$t24 = !__ltu64($l1, $l5);
if ($t24) { break 5; }
$l6 = ((($l7 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = 4294967295;
$t25 = __loadI32($l6);
$l6 = $t25;
$t26 = ($l6 === 4294967295);
if ($t26) { break 2; }
$t27 = !__ltu64($l6, $l5);
if ($t27) { break 8; }
do {
$l10 = ($l7 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$t28 = __loadI328U($l10 + 26);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 6);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 271653);
$l9 = $l6;
$t30 = F1682::run($l0, $l6, ($l2 + 8) & 0xFFFFFFFF);
$t31 = $t30 & 1;
if ($t31) { break 3; }
} while (false);
$l6 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = ($l8 === $l9);
if ($t32) { break 1; }
$l3 = 1;
break 7;
} while (false);
$t33 = __ltu64($l1, $l5);
if ($t33) { continue 1; }
break;
}
F41::run(1009373103, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1009373103, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1009373103, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1009373103, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1009373103, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l3;
}
}
