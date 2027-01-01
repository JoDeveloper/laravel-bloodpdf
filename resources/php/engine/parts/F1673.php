<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1673 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = \unpack('q', \pack('e', $l0))[1];
if ((namespace\__ltu64(-9218868437227405312, (namespace\__add64($l2, -9218868437227405312))))) { goto B9; }
$t1 = (($l2 > -1)) ? $l0 : (NAN);
$l2 = $l2 & 9223372036854775807;
$l0 = (namespace\__ltu64(9218868437227405312, $l2)) ? $l0 : ((($l2 === 0)) ? (-INF) : $t1);
goto B8;
B9:
F477::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = (namespace\__loadF64($l1 + 8));
$l3 = (namespace\__loadF64($l1 + 16));
$l4 = $l3 * (1.4426950407214463);
$l5 = $l0 + $l4;
$l6 = (namespace\__loadF64($l1 + 24));
$l0 = $l5 + ((($l6 * (1.4426950407214463)) + (($l6 + $l3) * (1.6751713164886512E-10))) + ($l4 + ($l0 - $l5)));
B8:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}
}
