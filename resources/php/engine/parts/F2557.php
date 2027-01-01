<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2557 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2554::run($l3);
$l5 = (__ltu64(1, $l1)) ? $l1 : 1;
F20::run($l4, $l2, 0, $l5, 0);
do {
do {
do {
$t0 = !__ltu64($l1, 281474976710656);
if ($t0) { break 1; }
$t1 = __loadI64($l4);
$l1 = $t1;
do {
$t2 = __ltu64(($l5 | $l2), 4294967296);
if ($t2) { break 1; }
$t3 = __loadI64($l4 + 8);
$t4 = ($t3 !== 0);
if ($t4) { break 3; }
} while (false);
$t5 = __ltu64(-9, $l1);
if ($t5) { break 3; }
__storeI64($l0, $l1);
__storeI64($l0 + 8, __add64($l1, 8));
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
