<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1663 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l0 = (($l0 + 4294967295) & 0xFFFFFFFF) & 255;
if ((($l0 >= 13))) { goto B1; }
if (((((6151 >> ($l0 & 31)) & 1) === 0))) { goto B1; }
$s0 = 1;
return $s0;
B1:
if (($addr = $l1 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
return 684 >> ($t2 & 31);
}
}
