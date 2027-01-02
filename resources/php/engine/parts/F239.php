<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F239 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F228::run(($l3 + 64) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l3 + 64)) === 0))) { goto B8; }
$l4 = (namespace\__loadI64($l3 + 88));
$l5 = (namespace\__loadI64($l3 + 80));
$l1 = (namespace\__loadI32($l3 + 76));
$l2 = (namespace\__loadI32($l3 + 72));
goto B7;
B8:
F231::run(($l3 + 24) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI64($l3 + 24)) !== 1))) { goto B23; }
$t8 = namespace\__loadI64($l3 + 32);
F201::run($l3, \unpack('e', \pack('q', $t8))[1]);
$l4 = (namespace\__loadI64($l3 + 16));
$l5 = (namespace\__loadI64($l3 + 8));
$l1 = (namespace\__loadI32($l3 + 4));
$l2 = (namespace\__loadI32($l3));
goto B7;
B23:
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l3 + 56, $l4);
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l2)));
if ((($l4 > 0))) { goto B47; }
if ((($l4 !== -5764607523034234880))) { goto B46; }
B47:
namespace\f115(($l3 + 40) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 56));
B46:
$l5 = (namespace\__loadI64($l3 + 48));
$l1 = (namespace\__loadI32($l3 + 44));
$l2 = (namespace\__loadI32($l3 + 40));
B7:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
