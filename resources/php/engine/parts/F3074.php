<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3074 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B6; }
$l2 = (namespace\__loadI64($l0 + 8));
if ((($l2 !== 0))) { goto B10; }
namespace\__zero24($l0);
goto B6;
B10:
$t4 = namespace\__loadI32($l0);
namespace\f2351(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 24, 8, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l2);
B6:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
