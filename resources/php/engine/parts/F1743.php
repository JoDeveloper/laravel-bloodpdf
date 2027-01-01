<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1743 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l3 & 1) === 0))) { goto B6; }
$l5 = (namespace\__loadF64($l0 + 264));
if ((($l5 != (16.0)))) { goto B5; }
B6:
namespace\__fill($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l4 + 24, 4607182418800017408);
namespace\__storeI64($l4, 4607182418800017408);
F1564::run(($l4 + 48) & 0xFFFFFFFF, $l4, 4278190080);
F1983::run(($l4 + 48) & 0xFFFFFFFF, $l0, $l1, 0.0, 0.0, $l2, $l3 ^ 1);
$l5 = (namespace\__loadF64($l4 + 488));
F1567::run(($l4 + 48) & 0xFFFFFFFF);
B5:
$__bloodpdfEngineG0 = ($l4 + 544) & 0xFFFFFFFF;
return $l5;
}
}
