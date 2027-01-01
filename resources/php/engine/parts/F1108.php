<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1108 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadF64($l2);
$t1 = namespace\__loadF64($l2 + 8);
$t2 = namespace\__loadF64($l2 + 16);
$t3 = namespace\__loadF64($l2 + 24);
F2090::run($l3, $l1, $t0, $t1, $t2, $t3);
$l4 = (namespace\__loadI64($l3));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
