<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1223 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1224::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l1);
$l3 = ($l1 & 0xFFFFFFFF);
$l4 = (F1225::run($l0, ($l2 + 32) & 0xFFFFFFFF));
$l1 = (namespace\__loadI64($l0 + 104));
if ((($l1 === 0))) { goto B13; }
$l5 = ($l0 + 96) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l5);
F1226::run(($l2 + 20) & 0xFFFFFFFF, $t3, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 20)) !== 1))) { goto B13; }
$l6 = (namespace\__loadI32($l2 + 24));
$l7 = (namespace\__loadI3216U($l2 + 28));
$l5 = (namespace\f69($l5, 12, 931853697));
namespace\__storeI3216($l5 + 8, $l7);
namespace\__storeI32($l5 + 4, $l6);
namespace\__storeI32($l5, $l4);
B13:
$l1 = (namespace\__loadI64($l0 + 152));
if ((($l1 === 0))) { goto B34; }
$l0 = ($l0 + 144) & 0xFFFFFFFF;
$t11 = namespace\__loadI32($l0);
F1226::run(($l2 + 8) & 0xFFFFFFFF, $t11, $l1, $l3);
if ((((namespace\__loadI328U($l2 + 8)) !== 1))) { goto B34; }
$l3 = (namespace\__loadI32($l2 + 12));
$l5 = (namespace\__loadI3216U($l2 + 16));
$l0 = (namespace\f69($l0, 12, 931853697));
namespace\__storeI3216($l0 + 8, $l5);
namespace\__storeI32($l0 + 4, $l3);
namespace\__storeI32($l0, $l4);
B34:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l4;
}
}
