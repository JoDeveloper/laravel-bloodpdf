<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2041 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), $l4);
if ($t1) { break 1; }
F2063::run($l5, $l3);
$t2 = __loadI64($l5 + 8);
$l6 = $t2;
$t3 = __loadI64($l5);
$l3 = $t3;
do {
$t4 = ($l4 === 16);
if ($t4) { break 1; }
$l7 = $l4 << (3 & 63);
$l3 = (__shru64($l3, (__sub64(0, $l7)))) | ($l6 << ($l7 & 63));
} while (false);
$t5 = __ltu64($l1, 8);
if ($t5) { break 2; }
$l1 = __add64($l1, -8);
$t6 = __ltu64($l1, $l2);
if ($t6) { break 2; }
__storeI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l2 = __add64((__add64($l2, $l4)), -8);
$t7 = __ltu64($l1, $l2);
if ($t7) { break 3; }
__storeI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l6);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
F42::run(730669753);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(730669753, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(730669753, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
