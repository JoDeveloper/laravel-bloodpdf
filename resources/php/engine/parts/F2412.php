<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2412 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$l4 = $l2 & 255;
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$l5 = (__divu(8, $l4));
$l6 = __divu64($l3, $l5);
$t1 = !(($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$t2 = __loadI328U((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = ($t2 >> (((((__mul32($l2, ((((__sub64($l3, ((\is_int($v64 = $l6 * $l5) ? $v64 : __mul64($l6, $l5))))) & 0xFFFFFFFF)) ^ 4294967295))) + 8) & 0xFFFFFFFF) & 255) & 31)) & (((4294967295 << (($l2 & 255) & 31)) & 0xFFFFFFFF) ^ 4294967295);
return $s0;
} while (false);
F46::run(1403665188, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1403665188, 32);
throw new \RuntimeException('wasm trap: unreachable');
}
}
