<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F952 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
$t0 = namespace\__loadI64($l1 + 2432);
$l12 = $l3;
if ((!(($l12 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B8; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B8:
$l13 = (namespace\__loadI32($l1 + 4904));
F953::run($l1, $l3, $l9);
$l9 = (namespace\__loadI32($l1 + 4952));
$l14 = ($l9 + 3) & 0xFFFFFFFF;
if ((($l14 < $l9))) { goto B22; }
namespace\__storeI32($l1 + 4952, $l14);
F508::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
$l9 = (namespace\__loadI32($l1 + 4952));
$l7 = ($l9 + 4294967293) & 0xFFFFFFFF;
if ((($l7 > $l9))) { goto B21; }
namespace\__storeI32($l1 + 4952, $l7);
$l15 = (namespace\__loadI64($l1 + 2432));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B20; }
$l9 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B42; }
namespace\__store24($l10 + 8, 0, $l15, $l9);
namespace\f579(($l10 + 8) & 0xFFFFFFFF, $l15, $l15, 2383305967);
$l9 = (namespace\__loadI32($l10 + 8));
$l12 = (namespace\__loadI64($l10 + 16));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l10 + 24)), $l12, $l9);
B42:
namespace\__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
namespace\__storeI32($l1 + 4904, $l13);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
return;
B22:
namespace\f45(1191652983, 16);
namespace\__trap();
B21:
namespace\f45(1191652983, 33);
namespace\__trap();
B20:
namespace\f48(1191652983, 37);
namespace\__trap();
}
}
