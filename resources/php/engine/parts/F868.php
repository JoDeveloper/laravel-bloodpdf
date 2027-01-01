<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F868 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
$t0 = __loadI328U($l0 + 3039);
$t1 = (((($t0 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 3040);
$l1 = 14 >> ($t2 & 31);
} while (false);
return $l1;
}
}
