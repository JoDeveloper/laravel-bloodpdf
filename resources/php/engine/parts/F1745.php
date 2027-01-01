<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1745 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = ($l5 != (16.0));
if ($t2) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, 0, 40);
__storeI64($l4 + 24, 4607182418800017408);
__storeI64($l4, 4607182418800017408);
F1566::run(($l4 + 48) & 0xFFFFFFFF, $l4, 4278190080);
F1979::run(($l4 + 48) & 0xFFFFFFFF, $l0, $l1, 0.0, 0.0, $l2, $l3 ^ 1);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
F1569::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 544) & 0xFFFFFFFF;
return $l5;
}
}
