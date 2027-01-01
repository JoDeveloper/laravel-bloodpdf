<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2680 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B5; }
$l7 = (namespace\__loadI64($l0 + 16));
$t2 = namespace\__loadI64($l0 + 8);
if ((namespace\__ltu64(((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t2), $l2))) { goto B5; }
if (((($l4 & 1) === 0))) { goto B14; }
$l2 = (F2681::run($l0, $l1, $l2, $l5));
goto B13;
B14:
F2642::run($l6, $l0, $l1, $l2, $l3);
$t6 = namespace\__loadI64($l6 + 8);
$l2 = (((namespace\__loadI64($l6)) === 0)) ? $l2 : $t6;
B13:
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B5:
F49::run(1437661611);
namespace\__trap();
}
}
