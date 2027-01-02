<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F335 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t1 = ((namespace\__loadI328U($l0)) + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { goto B8; } elseif ($t1 === 1) { goto B9; } else { goto B5; }
B9:
$l0 = ($l0 + 8) & 0xFFFFFFFF;
if (((namespace\f341(1218080, $l0)) & 1)) { goto B7; }
namespace\__store24($l3 + 24, 0, 7, 1054722);
goto B6;
B8:
namespace\__store24($l3 + 24, 0, 7, 1054722);
goto B6;
B7:
$l4 = (namespace\__loadI64($l0 + 16));
namespace\__storeI64($l3 + 40, $l4);
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l0)));
if ((($l4 > 0))) { goto B37; }
if ((($l4 !== -5764607523034234880))) { goto B6; }
B37:
namespace\f115(($l3 + 24) & 0xFFFFFFFF);
B6:
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l3 + 52, 0);
namespace\__storeI32($l3 + 48, 1098293);
namespace\__storeI64($l3 + 60, 0);
namespace\__storeI32($l3 + 68, 0);
namespace\f184($l1, ($l3 + 48) & 0xFFFFFFFF);
namespace\__store24($l3, 0, 23, 1094480);
namespace\f184($l3, ($l3 + 48) & 0xFFFFFFFF);
namespace\f184(($l3 + 72) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 88)) < 1))) { goto B62; }
namespace\f64(($l3 + 72) & 0xFFFFFFFF);
B62:
namespace\f179(($l3 + 48) & 0xFFFFFFFF, 1090265, 18, 3117564401);
F326::run($l2, ($l3 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 64)) < 1))) { goto B5; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B5:
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
