<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2765 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2755::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l0);
F2755::run(($l2 + 16) & 0xFFFFFFFF, $l1, $l1);
$t0 = __loadF64($l2 + 32);
$l0 = $t0;
$t1 = __loadF64($l2 + 16);
$l3 = $t1;
$l1 = $l0 + $l3;
$t2 = __loadF64($l2 + 40);
$l4 = $t2;
$t3 = __loadF64($l2 + 24);
$l5 = $t3;
$l3 = $l3 - ($l1 - $l0);
$l0 = sqrt(($l1 + (($l4 + $l5) + $l3)));
F2755::run($l2, $l0, $l0);
$t4 = __loadF64($l2 + 8);
$l6 = $t4;
$t5 = __loadF64($l2);
$l7 = $t5;
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0 + (__fdiv(((($l1 - $l7) + ($l4 - $l6)) + ($l5 + $l3)), ($l0 + $l0)));
}
}
