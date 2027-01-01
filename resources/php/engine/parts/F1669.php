<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1669 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI6432U($l0);
namespace\f2348(($l4 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 40, 8, $l3);
$l2 = (namespace\__loadI64($l4 + 8));
$l1 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 8, $l1);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
