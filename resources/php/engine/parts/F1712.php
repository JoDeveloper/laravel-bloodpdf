<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1712 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = !__ltu64($l1, $l2);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l0);
$l0 = ($l3) ? $l0 : $t3;
$t4 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = F1591::run($t4);
$l4 = $t5;
$t6 = (($l4 & 255) !== 1);
if ($t6) { break 1; }
do {
$l1 = __add64($l1, 1);
$t7 = __ltu64($l1, $l2);
if ($t7) { break 1; }
F41::run(1537268260, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = F1591::run($t8);
$l1 = $t9;
$t10 = (($l1 & 255) === 1);
if ($t10) { break 3; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
F41::run(1537268260, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = !__ltu64(4095, $l4);
if ($t11) { break 1; }
F38::run(1537268260, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l0 = ((((($l4 & 0xFFFFFFFF)) >> (4 & 31)) & 255) + (((__shru64($l1, 8)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = (($l0 & 255) !== $l0);
if ($t12) { break 1; }
$s0 = (($l0 & 255) << (8 & 63)) | 1;
return $s0;
} while (false);
F38::run(1537268260, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
