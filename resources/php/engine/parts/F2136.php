<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2136 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
do {
do {
do {
do {
$t0 = ((($l4 & 0xFFFFFFFF)) + 4294967294) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 3; } elseif ($t0 === 2) { break 2; } else { break 3; }
} while (false);
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = __ltu64($l4, 2);
if ($t2) { break 3; }
$t3 = __ltu64((__add64($l4, -2)), $l1);
if ($t3) { break 3; }
$t4 = __loadI32($l0);
$t5 = __loadI3216U($l2);
__storeI3216((($t4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t5);
return;
} while (false);
$t6 = !__ltu64(3, $l3);
if ($t6) { break 3; }
$t7 = __loadI64($l0 + 8);
$l4 = $t7;
$t8 = __ltu64($l4, 4);
if ($t8) { break 4; }
$t9 = __ltu64((__add64($l4, -4)), $l1);
if ($t9) { break 4; }
$t10 = __loadI32($l0);
$t11 = __loadI32($l2);
__storeI32((($t10 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t11);
return;
} while (false);
$t12 = __loadI32($l0);
$t13 = __loadI64($l0 + 8);
F2016::run($t12, $t13, $l1, $l2, $l3, 0, $l4);
return;
} while (false);
F41::run(449186426, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(449186426, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(449186426, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
