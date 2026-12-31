<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2037 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), (__sub64(20, $l5)));
if ($t1) { break 1; }
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 16);
if ($t2) { break 2; }
__storeI328((($l6 + $l7) & 0xFFFFFFFF), 0);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t3 = F2163::run($l4);
__storeI32($l6, $t3);
$l8 = __divu64($l3, 100000000);
$l7 = ((__add64((__mul64($l4, 4194967296)), $l8)) & 0xFFFFFFFF);
$l4 = __divu($l7, 10000);
$t4 = F2163::run($l4);
__storeI32($l6 + 4, $t4);
$t5 = F2163::run(((__mul32($l4, 4294957296)) + $l7) & 0xFFFFFFFF);
__storeI32($l6 + 8, $t5);
$t6 = __loadI64((($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t6);
$l7 = ((__add64((__mul64($l8, 4194967296)), $l3)) & 0xFFFFFFFF);
$l4 = __divu($l7, 10000);
$t7 = F2163::run($l4);
__storeI32($l6 + 12, $t7);
$l2 = __sub64($l2, $l5);
$t8 = __loadI64($l6 + 8);
__storeI64((((((($l2 & 0xFFFFFFFF)) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $t8);
$l2 = __add64($l2, 16);
$t9 = __ltu64((__add64($l1, -4)), $l2);
if ($t9) { break 2; }
$t10 = F2163::run(((__mul32($l4, 4294957296)) + $l7) & 0xFFFFFFFF);
__storeI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t10);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
return;
} while (false);
F42::run(472632997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(472632997, 82);
throw new \RuntimeException('wasm trap: unreachable');
}
}
