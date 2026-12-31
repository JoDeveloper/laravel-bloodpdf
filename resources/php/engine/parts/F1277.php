<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1277 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
$t0 = __loadI32($l1 + 20);
$t1 = __loadI32($l4 + 24);
$l5 = $t1;
$t2 = ($t0 >= $l5);
if ($t2) { break 1; }
F218::run($l1, $l2, $l3, $l5);
} while (false);
do {
do {
$t3 = ($l5 >= 32);
if ($t3) { break 1; }
$t4 = __loadI64($l4 + 8);
$t5 = __loadI32($l1 + 16);
$l2 = $t5;
$l5 = $l2 & (((4294967295 << ($l5 & 31)) & 0xFFFFFFFF) ^ 4294967295);
$t6 = !__ltu64($l5, $t4);
if ($t6) { break 2; }
do {
do {
$t7 = __loadI32($l4);
$t8 = __loadI32((($t7 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t8;
$l4 = $l5 & 31;
$t9 = ($l4 === 0);
if ($t9) { break 1; }
$t10 = __loadI32($l1 + 20);
$l6 = $t10;
$t11 = ($l6 >= $l4);
if ($t11) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 30);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268083);
__storeI328($l0, 1);
return;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 20, ($l6 - $l4) & 0xFFFFFFFF);
__storeI32($l1 + 16, $l2 >> ($l4 & 31));
__storeI32($l0 + 8, $l5 >> (5 & 31));
return;
} while (false);
F40::run(1910039146, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1910039146, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
