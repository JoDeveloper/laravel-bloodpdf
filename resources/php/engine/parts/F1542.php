<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1542 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadF64($l2 + 8);
$t1 = namespace\__loadF64($l2 + 24);
$t2 = namespace\__loadF64($l3 + 8);
$t3 = namespace\__loadF64($l3 + 24);
F1481::run($l4, $l0, $l1, $t0, $t1, $t2, $t3);
$l1 = 0.0;
if ((((namespace\__loadI64($l4)) !== 1))) { goto B10; }
$t6 = namespace\__loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t7 = namespace\__loadI64($l4 + 8);
$t8 = namespace\__loadF64($l2);
$t9 = namespace\__loadF64($l2 + 16);
$t10 = namespace\__loadF64($l3);
$t11 = namespace\__loadF64($l3 + 16);
$l1 = (F1188::run($t6, \unpack('e', \pack('q', $t7))[1], $t8, $t9, $t10, $t11));
B10:
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l1;
}
}
