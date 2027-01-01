<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2771 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = __fdiv($l0, $l2);
F2751::run($l4, $l5, $l2);
$t0 = __loadF64($l4);
$l6 = $t0;
$t1 = __loadF64($l4 + 8);
$l7 = $t1;
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5 + (__fdiv((($l1 + (($l0 - $l6) - $l7)) - ($l5 * $l3)), $l2));
}
}
