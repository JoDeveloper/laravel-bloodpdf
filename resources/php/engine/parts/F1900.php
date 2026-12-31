<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1900 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 152);
$l3 = $t0;
$t1 = !__ltu64($l1, $l3);
if ($t1) { break 1; }
$l4 = 0;
do {
$t2 = __loadI32($l0 + 144);
$l5 = $t2;
$l6 = ($l5 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U($l6 + 27);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l6 + 16);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
do {
$t7 = __loadI32($l6);
$l6 = $t7;
$t8 = ($l6 === 4294967295);
if ($t8) { break 1; }
$t9 = !__ltu64($l6, $l3);
if ($t9) { break 4; }
$t10 = __loadI328U((($l5 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 27);
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 5);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, 269094);
$l4 = 1;
$t12 = F1385::run($l0, $l1, ($l2 + 24) & 0xFFFFFFFF);
$t13 = $t12 & 1;
if ($t13) { break 1; }
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 6);
__storeI32($l2 + 4, 0);
__storeI32($l2, 264658);
$t14 = F1385::run($l0, $l1, $l2);
$l4 = $t14;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F41::run(1776564397, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1776564397, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
