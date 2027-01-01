<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2074 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI6432U($l0);
namespace\f2351(($l3 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 56, 8, 1889472459);
$l2 = (namespace\__loadI64($l3 + 8));
$l1 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 8, $l1);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
