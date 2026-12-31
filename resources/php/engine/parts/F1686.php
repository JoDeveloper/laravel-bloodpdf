<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1686 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
do {
$t0 = __ltu64(128, $l5);
if ($t0) { break 1; }
$t1 = __loadI32($l6);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = __loadI64($l0 + 152);
$l7 = $t3;
$t4 = !__ltu64($l2, $l7);
if ($t4) { break 1; }
$l8 = __add64($l4, 1);
$l5 = __add64($l5, 1);
$t5 = __loadI32($l0 + 144);
$l9 = $t5;
$t6 = __loadI32((($l9 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l10 = $t6;
$l11 = ($l4 & 0xFFFFFFFF);
$l12 = ($l11 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l10;
$t7 = ($l2 === 4294967295);
if ($t7) { break 6; }
$t8 = __loadI32($l6);
$l13 = $t8;
$t9 = ($l13 === 0);
if ($t9) { break 6; }
$t10 = !__ltu64($l2, $l7);
if ($t10) { break 3; }
$l14 = ($l9 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t11 = __loadI32($l14 + 8);
$l10 = $t11;
$t12 = __loadI328U($l14 + 26);
$t13 = ($t12 !== 1);
if ($t13) { continue 1; }
__storeI32($l6, ($l13 + 4294967295) & 0xFFFFFFFF);
$t14 = __loadI64($l3 + 8);
$l15 = $t14;
$t15 = !__ltu64($l4, $l15);
if ($t15) { break 4; }
do {
$t16 = __loadI32($l3);
$t17 = F162::run($l0, $l1, $l2, ($t16 + $l12) & 0xFFFFFFFF, $l5, $l6);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
do {
$t19 = ($l8 !== $l15);
if ($t19) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t20 = __loadI64($l3 + 32);
$t21 = !__ltu64($l4, $t20);
if ($t21) { break 6; }
$l14 = 1;
$t22 = __loadI32($l3 + 24);
$t23 = __loadI328U((($t22 + $l11) & 0xFFFFFFFF));
$t24 = F1687::run($l0, $l1, $l2, $t23, $l3, $l8, $l5, $l6);
$t25 = $t24 & 1;
if ($t25) { break 8; }
} while (false);
$l14 = 1;
$t26 = F1686::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$t27 = $t26 & 1;
if ($t27) { break 7; }
continue 1;
}
} while (false);
F41::run(1597168157, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597168157, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597168157, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1597168157, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
} while (false);
return $l14;
}
}
