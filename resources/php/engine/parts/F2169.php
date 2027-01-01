<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2169 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2167::run(($l4 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
do {
do {
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, 40);
F1050::run(($l4 + 4) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$t2 = __loadI6432U($l4 + 4);
$l5 = ($t2 << (8 & 63)) | 1;
break 2;
} while (false);
$l5 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return $l5;
}
}
