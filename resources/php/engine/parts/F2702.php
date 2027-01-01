<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2702 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = (((int)(($l2 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$l1 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t2 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t3 = ($t2 > 191);
if ($t3) { break 1; }
$l1 = 1;
$t4 = ($l2 === 1);
if ($t4) { break 1; }
$l1 = (\is_int($v64 = $l2 + -2) ? $v64 : __add64($l2, -2));
$t5 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 > 223);
if ($t6) { break 1; }
$l1 = 2;
$t7 = !((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l1 = (\is_int($v64 = $l2 + -3) ? $v64 : __add64($l2, -3));
$t8 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = (($t8 > 239)) ? $l1 : $l2;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F49::run(35134629);
throw new \RuntimeException('wasm trap: unreachable');
}
}
