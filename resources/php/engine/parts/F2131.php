<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2131 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$l3 = (int)(($l0 === 0));
$t0 = $l3;
if ($t0) { break 1; }
F2558::run($l2);
} while (false);
F2557::run($l2);
do {
$t1 = F2556::run($l1, 16);
$l4 = $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = __loadI64(0 + 1297128);
__storeI64(0 + 1297128, (\is_int($v64 = $t3 + $l1) ? $v64 : __add64($t3, $l1)));
do {
$t4 = $l3;
if ($t4) { break 1; }
$l3 = ($l1 & 0xFFFFFFFF);
$t5 = ($l3 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, ($l4 & 0xFFFFFFFF), ($l0 & 0xFFFFFFFF), $l3);
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F24::run(7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
