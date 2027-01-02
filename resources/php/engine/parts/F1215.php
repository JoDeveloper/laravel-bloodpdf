<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1215 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = (namespace\__loadI64($l0 + 3088));
if ((($l6 === 0))) { goto B6; }
$l7 = (namespace\__loadI32($l0 + 3080));
if (((((F1193::run($l7, $l3, 0)) & 1) === 0))) { goto B6; }
$t5 = namespace\__loadI32($l1);
$t6 = namespace\__loadI64($l1 + 8);
$t7 = namespace\__loadI64($l1 + 16);
namespace\f150($t5, $t6, $t7);
namespace\__zero24($l1);
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B23; }
namespace\__store24($l4 + 8, 0, $l6, $l7);
F767::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 895123101);
$l7 = (namespace\__loadI32($l4 + 8));
$l3 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l4 + 24)), $l3, $l7);
B23:
F1190::run($l7, $l2);
$l5 = 1;
B6:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l5;
}
}
