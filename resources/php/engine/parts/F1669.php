<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1669 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1698::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
if (($addr = $l6 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t0;
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 112) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, 96);
$t2 = F68::run($l5, 96, 1966777873);
__copy($__bloodpdfEngineM, $t2, ($l6 + 112) & 0xFFFFFFFF, 96);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 208) & 0xFFFFFFFF;
return (int)(($l3 === 1));
}
}
