<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F105 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 === 0))) { goto B9; }
$l4 = $l1;
$l5 = (($l4 >> 9) & 36028797018963967);
$l6 = (namespace\__loadI64($l0 + 8));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B8; }
$l4 = $l4 & 511;
$l1 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B21; }
namespace\__store24($l3 + 8, 0, $l6, $l1);
F106::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 1293618893);
$l1 = (namespace\__loadI32($l3 + 8));
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l6, $l1);
B21:
$l0 = ($l1 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
$l1 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B47; }
namespace\__store24($l3 + 8, 0, $l5, $l1);
F107::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 1293618893);
$l1 = (namespace\__loadI32($l3 + 8));
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l5, $l1);
B47:
namespace\__storeI32((((($l1 + (((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l2);
B9:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B8:
namespace\f48(646809446, 7);
namespace\__trap();
B7:
namespace\f48(646809446, 7);
namespace\__trap();
}
}
