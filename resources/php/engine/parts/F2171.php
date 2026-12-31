<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2171 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l0;
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l7);
if ($t0) { break 2; }
$t1 = ($l1 === $l7);
if ($t1) { break 3; }
$t2 = __loadI64($l6);
F19::run($l5, $t2, 0, $l3, 0);
$t3 = __loadI64($l5);
$l8 = __add64($l4, $t3);
__storeI64($l6, $l8);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
$t4 = __loadI64($l5 + 8);
$l4 = __add64((((int)(__ltu64($l8, $l4)))), $t4);
continue 1;
}
} while (false);
do {
$t5 = ($l4 === 0);
if ($t5) { break 1; }
$t6 = !__ltu64($l2, $l1);
if ($t6) { break 3; }
__storeI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$l2 = __add64($l2, 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F41::run(1070558568, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1070558568, 53);
throw new \RuntimeException('wasm trap: unreachable');
}
}
