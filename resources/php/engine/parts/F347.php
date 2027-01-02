<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F347 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 24) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1 + 297));
if (((((($l5 + 4294967295) & 0xFFFFFFFF) & 255) > 2))) { goto B6; }
$l6 = (namespace\__loadI64($l1 + 8));
if ((($l6 === 0))) { goto B6; }
namespace\__store24($l3 + 8, 0, 106, 1093882);
F178::run(($l3 + 8) & 0xFFFFFFFF, $l6);
namespace\f179(($l3 + 8) & 0xFFFFFFFF, 1090471, 15, 3635275457);
$l2 = (namespace\f69($l2, 24, 3635275457));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 8)));
B6:
$l2 = ($l0 + 48) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l4, (namespace\__loadI64($l1 + 24)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 32)));
$l6 = (namespace\__loadI64($l0 + 40));
if ((($l6 > 0))) { goto B47; }
if ((($l6 !== -5764607523034234880))) { goto B46; }
B47:
namespace\f115($l4);
B46:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 64)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1 + 56)));
namespace\__storeI64($l2, (namespace\__loadI64($l1 + 48)));
$l6 = (namespace\__loadI64($l0 + 64));
if ((($l6 > 0))) { goto B64; }
if ((($l6 !== -5764607523034234880))) { goto B63; }
B64:
namespace\f115($l2);
B63:
namespace\__storeI328($l0 + 72, $l5);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
