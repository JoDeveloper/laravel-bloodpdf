<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2925 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3033::run($l0);
if ((((namespace\__loadI64($l0 + 40)) === 0))) { goto B7; }
$l2 = (namespace\__loadI64($l0 + 32));
if ((($l2 !== 0))) { goto B11; }
$l0 = ($l0 + 24) & 0xFFFFFFFF;
namespace\__zero24($l0);
goto B7;
B11:
$t4 = namespace\__loadI32($l0 + 24);
namespace\f2351(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 1, 1, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 32, $l3);
namespace\__storeI32($l0 + 28, 0);
namespace\__storeI6432($l0 + 24, $l2);
B7:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
