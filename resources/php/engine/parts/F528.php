<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F528 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = __ltu64($l1, $l3);
if ($t1) { break 1; }
$l4 = __add64($l1, 1);
$t2 = ($l4 === 0);
if ($t2) { break 2; }
F1465::run($l0, __sub64($l4, $l3));
$t3 = __loadI64($l0 + 8);
$l1 = $t3;
$l4 = (__ltu64($l4, $l1)) ? $l1 : $l4;
$l5 = ((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t4 = __loadI64($l0 + 16);
$l3 = $t4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l4 === $l1);
if ($t5) { break 2; }
$t6 = __loadI32($l0);
$l6 = $t6;
do {
$t7 = __ltu64($l1, $l3);
if ($t7) { break 1; }
F68::run($l2, $l6, $l1, $l3, 8, 3176791905);
$t8 = __loadI32($l2);
$l6 = $t8;
$t9 = __loadI64($l2 + 8);
$l3 = $t9;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l3);
__storeI32($l0, $l6);
} while (false);
$l1 = __add64($l1, 1);
__storeI64($l0 + 8, $l1);
__storeI64((($l6 + $l5) & 0xFFFFFFFF), 0);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1588395952, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
