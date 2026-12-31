<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F565 {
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
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 4294967295;
do {
$t0 = __loadI64($l1 + 152);
$l5 = $t0;
$t1 = !__ltu64($l2, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 144);
$t3 = __loadI32((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l4 = $t3;
} while (false);
$l6 = 0;
$l2 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 4294967295);
if ($t4) { break 2; }
do {
$t5 = __ltu64($l6, $l7);
if ($t5) { break 1; }
$t6 = ($l6 === -1);
if ($t6) { break 4; }
F68::run($l3, $l8, $l6, $l7, 4, 4200064557);
$t7 = __loadI32($l3);
$l8 = $t7;
$t8 = __loadI64($l3 + 8);
$l7 = $t8;
} while (false);
__storeI32((($l8 + $l2) & 0xFFFFFFFF), $l4);
$t9 = !__ltu64($l4, $l5);
if ($t9) { break 4; }
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t10 = __loadI32($l1 + 144);
$t11 = __loadI32((($t10 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8);
$l4 = $t11;
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
F44::run(2100032278, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2100032278, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
