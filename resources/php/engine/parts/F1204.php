<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1204 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
$t0 = !__ltu64($l2, $l1);
if ($t0) { break 1; }
$l3 = __add64($l2, 1);
$t1 = !__ltu64($l3, $l1);
if ($t1) { break 2; }
$l4 = __add64($l2, 2);
$t2 = !__ltu64($l4, $l1);
if ($t2) { break 3; }
$l5 = __add64($l2, 3);
$t3 = !__ltu64($l5, $l1);
if ($t3) { break 4; }
$t4 = __loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = __loadI328U((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = (((($t4 << (16 & 31)) & 0xFFFFFFFF) | (($t5 << (24 & 31)) & 0xFFFFFFFF)) | (($t6 << (8 & 31)) & 0xFFFFFFFF)) | $t7;
return $s0;
} while (false);
F48::run(1166255171, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1166255171, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1166255171, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1166255171, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
