<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2250 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1917::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, 1229496);
if ((((namespace\__loadI328U($l3 + 48)) === 0))) { goto B12; }
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l3 + 56)));
F1922::run($l3, ($l3 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 40)) < 1))) { goto B23; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B23:
$t7 = namespace\__loadI64($l3 + 8);
if ((!((3 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B30; }
$l2 = (namespace\__loadI32($l3));
$l4 = (namespace\__loadF64((($l2 + 16) & 0xFFFFFFFF)));
if (((((int)(($l4 > (0.0)))) === 0))) { goto B34; }
$l5 = (namespace\__loadF64((($l2 + 24) & 0xFFFFFFFF)));
if (((((int)(($l5 > (0.0)))) === 0))) { goto B29; }
$l6 = (namespace\__loadF64((($l2 + 8) & 0xFFFFFFFF)));
$l7 = (namespace\__loadF64($l2));
if ((((namespace\__loadI64($l3 + 16)) === 0))) { goto B49; }
namespace\f80($l2);
B49:
namespace\__storeF64($l0 + 32, $l5);
namespace\__storeF64($l0 + 24, $l4);
namespace\__storeF64($l0 + 16, $l6);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeI328($l0, 1);
goto B9;
B34:
if ((((namespace\__loadI64($l3 + 16)) === 0))) { goto B10; }
goto B11;
B30:
if ((((namespace\__loadI64($l3 + 16)) === 0))) { goto B10; }
$l2 = (namespace\__loadI32($l3));
goto B11;
B29:
if (((((int)(((namespace\__loadI64($l3 + 16)) === 0))) === 0))) { goto B11; }
goto B10;
B12:
namespace\__storeI328($l0, 0);
goto B9;
B11:
namespace\f80($l2);
B10:
namespace\__storeI328($l0, 0);
B9:
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
