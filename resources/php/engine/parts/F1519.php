<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1519 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f552($l4, ($l0 + 1472) & 0xFFFFFFFF, $l3);
$l5 = (namespace\__loadF64($l1 + 32));
$l6 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l7 = (namespace\__loadF64($l1 + 64));
$l8 = (namespace\__loadF64((($l1 + 80) & 0xFFFFFFFF)));
$l9 = (($l5 + $l6) + $l7) + $l8;
if ((((namespace\__loadI64($l4)) !== 1))) { goto B20; }
$t6 = namespace\__loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t7 = namespace\__loadI64($l4 + 8);
$l2 = (F1191::run($t6, \unpack('e', \pack('q', $t7))[1], $l5, $l6, $l7, $l8));
goto B19;
B20:
$l2 = $l2 - $l9;
B19:
$l3 = (F1124::run($l0, $l2, $l3, $l5, $l6, $l7, $l8));
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l9 + $l3;
}
}
