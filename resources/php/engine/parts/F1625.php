<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1625 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$l0 = (($l0 + 4294967295) & 0xFFFFFFFF) & 255;
$t0 = ($l0 >= 13);
if ($t0) { break 1; }
$t1 = (((6151 >> ($l0 & 31)) & 1) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t2 = __loadI328U($l1 + 3035);
return 684 >> ($t2 & 31);
}
}
