<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2040 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), $l4);
if ($t1) { break 1; }
do {
$t2 = ($l4 !== 8);
if ($t2) { break 1; }
__storeI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
return;
} while (false);
do {
$t3 = __ltu64(3, $l4);
if ($t3) { break 1; }
do {
$t4 = __ltu64($l1, 2);
if ($t4) { break 1; }
$t5 = !__ltu64((__add64($l1, -2)), $l2);
if ($t5) { break 4; }
} while (false);
F41::run(1704382179, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI6432((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
__storeI6432((((($l0 + (((__add64($l4, $l2)) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), __shru64($l3, ((($l4 << (3 & 63)) & 56) ^ 32)));
return;
} while (false);
F42::run(1704382179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI6416((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
do {
$l2 = __add64($l2, 2);
$t6 = !__ltu64($l2, $l1);
if ($t6) { break 1; }
__storeI648((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), __shru64($l3, 16));
return;
} while (false);
F41::run(1704382179, 50);
throw new \RuntimeException('wasm trap: unreachable');
}
}
