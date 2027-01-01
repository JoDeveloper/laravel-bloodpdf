<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2238 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l3;
F2065::run($l2, $l5);
do {
do {
$t0 = __loadI64($l0 + 8);
$l6 = __add64($l1, $t0);
$t1 = __ltu64($l6, $l1);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 8);
$l1 = $t2;
$t3 = !__ltu64($l5, $l1);
if ($t3) { break 2; }
$t4 = __loadI32($l2);
$l7 = $t4;
do {
$t5 = __loadI64($l2 + 16);
$t6 = ($t5 !== 0);
if ($t6) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l1);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l7);
F537::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l1, 2023233473);
$t7 = __loadI32($l4 + 8);
$l7 = $t7;
$t8 = __loadI64($l4 + 16);
$l1 = $t8;
$t9 = __loadI64($l4 + 24);
__storeI64($l2 + 16, $t9);
__storeI64($l2 + 8, $l1);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l7);
} while (false);
__storeI64((($l7 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
F666::run($l0, $l5);
F98::run($l0, 1094094, 7);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1011616736, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1011616736, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
