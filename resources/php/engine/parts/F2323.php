<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2323 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 3088));
if ((($l3 === 0))) { goto B7; }
$l4 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B14; }
namespace\__store24($l2 + 24, 0, $l3, $l4);
F767::run(($l2 + 24) & 0xFFFFFFFF, $l3, $l3, 501931381);
$l4 = (namespace\__loadI32($l2 + 24));
$l3 = (namespace\__loadI64($l2 + 32));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l2 + 40)), $l3, $l4);
B14:
$l3 = (namespace\__loadI64($l4 + 2528));
namespace\__storeI64($l4 + 2528, 0);
$l5 = (namespace\__loadI64($l4 + 2536));
namespace\__storeI64($l4 + 2536, 0);
$l6 = (namespace\__loadI64($l4 + 2544));
namespace\__storeI64($l4 + 2544, 0);
namespace\__storeI64($l2 + 16, $l6);
namespace\__storeI64($l2 + 8, $l5);
namespace\__storeI64($l2, $l3);
F324::run($l1, $l2);
B7:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
