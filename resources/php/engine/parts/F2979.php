<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2979 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2980::run(($l0 + 80) & 0xFFFFFFFF);
F546::run(($l0 + 104) & 0xFFFFFFFF);
F2981::run(($l0 + 128) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 168)) === 0))) { goto B10; }
$l2 = (namespace\__loadI64($l0 + 160));
if ((($l2 !== 0))) { goto B14; }
$l3 = ($l0 + 152) & 0xFFFFFFFF;
namespace\__zero24($l3);
goto B10;
B14:
$t4 = namespace\__loadI32($l0 + 152);
namespace\f2351(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 48, 8, 1);
$l2 = (namespace\__loadI64($l1 + 8));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l0 + 168, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l0 + 160, $l4);
namespace\__storeI32($l0 + 156, 0);
namespace\__storeI6432($l0 + 152, $l2);
B10:
F2982::run(($l0 + 176) & 0xFFFFFFFF);
F2983::run($l0);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
