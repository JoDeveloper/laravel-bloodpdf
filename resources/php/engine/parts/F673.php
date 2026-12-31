<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F673 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadF64($l2 + 264);
$l6 = $t0;
F604::run($l5, $l1, $l2, $l3, $l4);
$t1 = __loadF64($l5);
$l7 = $t1;
$t2 = __loadF64($l5 + 8);
$l6 = (($l6 != $l6)) ? (1.0) : ((($l6 < (0.1))) ? (0.1) : ((($l6 > (2.0))) ? (2.0) : $l6));
__storeF64($l0 + 8, (\ceil((((__fdiv($t2, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
__storeF64($l0, (\ceil((((__fdiv($l7, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
