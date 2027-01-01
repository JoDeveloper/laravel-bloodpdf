<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F259 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
do {
$t0 = !__ltu64($l2, $l1);
if ($t0) { break 1; }
$l3 = __add64($l2, 1);
$t1 = !__ltu64($l3, $l1);
if ($t1) { break 2; }
$t2 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t3 = __loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = (($t2 << (8 & 31)) & 0xFFFFFFFF) | $t3;
return $s0;
} while (false);
F48::run(154624239, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(154624239, 8);
throw new \RuntimeException('wasm trap: unreachable');
}
}
