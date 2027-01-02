<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1191 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F431::run($l0, $l1, $l2, 0);
$l4 = (namespace\__loadI64($l0 + 4848));
if ((($l4 === 0))) { goto B10; }
$t2 = namespace\__loadF64($l0 + 4600);
$t3 = namespace\__loadF64($l0 + 5000);
$t4 = namespace\__loadF64($l1 + 8);
$l5 = ($t2 + $t3) - $t4;
$l6 = (namespace\__loadF64($l0 + 4872));
$l7 = ($l4 & 0xFFFFFFFF);
$l8 = (namespace\__loadI32($l0 + 4840));
if ((((namespace\__loadI64($l0 + 4856)) !== 0))) { goto B24; }
namespace\__store24($l3 + 8, 0, $l4, $l8);
F1201::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1762266653);
$l8 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 4840, (namespace\__loadI64($l3 + 24)), $l4, $l8);
B24:
F1202::run(((($l8 + ((($l7 * 192) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967104) & 0xFFFFFFFF, $l1, $l6, $l5, $l0, $l2);
B10:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
