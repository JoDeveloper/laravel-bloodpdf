<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2516 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = \unpack('q', \pack('e', $l0))[1];
if ((namespace\__ltu64(-9218868437227405312, (namespace\__add64($l2, -9218868437227405312))))) { goto B5; }
$t1 = (($l2 > -1)) ? $l0 : (NAN);
$l2 = $l2 & 9223372036854775807;
$l0 = (namespace\__ltu64(9218868437227405312, $l2)) ? $l0 : ((($l2 === 0)) ? (-INF) : $t1);
goto B4;
B5:
F531::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = (namespace\__loadF64($l1 + 8));
$t3 = namespace\__loadF64($l1 + 24);
$t4 = namespace\__loadF64($l1 + 16);
$l0 = ($l0 * (0.693147175014019)) + (($t3 + $t4) + (($l0 * (5.545926273775592E-9)) + ($l0 * (2.3190468138462996E-17))));
B4:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}
}
